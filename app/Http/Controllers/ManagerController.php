<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\GameMatch;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    /**
     * Manager Dashboard - focused view for single sport + single team
     */
    public function dashboard()
    {
        $user = auth()->user();
        $team = $user->team();
        $sport = $user->sport;

        // If manager has no team yet, show setup view
        if (!$team) {
            return view('manager.setup', compact('sport'));
        }

        // Load team's tournaments with matches
        $team->load(['sport', 'players', 'tournaments' => function ($q) {
            $q->with('sport', 'organizer')->latest();
        }]);

        // Get upcoming matches for this team
        $upcomingMatches = GameMatch::where(function ($q) use ($team) {
            $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id);
        })
        ->whereIn('status', ['scheduled', 'ongoing'])
        ->with('tournament', 'teamA', 'teamB', 'venue')
        ->orderBy('scheduled_at')
        ->take(5)
        ->get();

        // Get available tournaments in manager's sport category
        $availableTournaments = collect();
        if ($sport) {
            $registeredIds = $team->tournaments->pluck('id');
            $availableTournaments = Tournament::where('sport_id', $sport->id)
                ->where('status', 'upcoming')
                ->whereNotIn('id', $registeredIds)
                ->with('sport', 'organizer')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('manager.dashboard', compact('team', 'sport', 'upcomingMatches', 'availableTournaments'));
    }

    /**
     * Show form to create manager's team (if they don't have one)
     */
    public function createTeam()
    {
        $user = auth()->user();
        
        // Redirect if already has a team
        if ($user->team()) {
            return redirect()->route('manager.dashboard')->with('info', 'You already have a team.');
        }

        $sport = $user->sport;
        return view('manager.create-team', compact('sport'));
    }

    /**
     * Store the manager's team with players
     */
    public function storeTeam(Request $request)
    {
        $user = auth()->user();

        // Prevent duplicate team creation
        if ($user->team()) {
            return back()->withErrors(['error' => 'You already have a team.']);
        }

        // Check if user has sport assigned
        if (!$user->sport_id) {
            return back()->withInput()->withErrors(['error' => 'No sport category assigned to your account. Please contact an administrator.']);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'coach' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'players' => 'nullable|array',
            'players.*.name' => 'required_with:players|string|max:100',
            'players.*.jersey_number' => 'nullable|string|max:10',
            'players.*.position' => 'nullable|string|max:50',
            'players.*.status' => 'nullable|in:active,injured,substitute',
        ]);

        $teamData = [
            'name' => $data['name'],
            'coach' => $data['coach'] ?? null,
            'description' => $data['description'] ?? null,
            'sport_id' => $user->sport_id,
            'manager_id' => $user->id,
            'status' => 'active',
        ];

        try {
            DB::transaction(function () use ($teamData, $data, &$team) {
                // Create team
                $team = \App\Models\Team::create($teamData);

                // Create players if provided
                if (!empty($data['players'])) {
                    foreach ($data['players'] as $playerData) {
                        Player::create([
                            'team_id' => $team->id,
                            'name' => $playerData['name'],
                            'jersey_number' => $playerData['jersey_number'] ?? null,
                            'position' => $playerData['position'] ?? null,
                            'status' => $playerData['status'] ?? 'active',
                        ]);
                    }
                }
            });
        } catch (QueryException $e) {
            $errorMsg = $e->getMessage();
            
            // Check for specific error types
            if (str_contains($errorMsg, 'Duplicate entry') && str_contains($errorMsg, 'manager_id')) {
                return back()->withInput()->withErrors(['error' => 'You already have a team registered.']);
            }
            if (str_contains($errorMsg, 'sport_id')) {
                return back()->withInput()->withErrors(['error' => 'Invalid sport category. Please contact an administrator.']);
            }
            
            // Show actual error for debugging (remove in production)
            return back()->withInput()->withErrors(['error' => 'Database error: ' . $e->getMessage()]);
        }

        $playerCount = !empty($data['players']) ? count($data['players']) : 0;
        $message = "Team '{$team->name}' created successfully!";
        if ($playerCount > 0) {
            $message .= " {$playerCount} player(s) added.";
        }

        return redirect()->route('manager.dashboard')->with('success', $message);
    }

    /**
     * Quick register team to tournament (no dropdown needed)
     */
    public function registerToTournament(Tournament $tournament)
    {
        $user = auth()->user();
        $team = $user->team();

        if (!$team) {
            return back()->withErrors(['error' => 'You need to create a team first.']);
        }

        // Verify sport matches
        if ($tournament->sport_id !== $team->sport_id) {
            return back()->withErrors(['error' => 'This tournament is not in your sport category.']);
        }

        // Check if already registered
        if ($tournament->teams()->where('team_id', $team->id)->exists()) {
            return back()->withErrors(['error' => 'Your team is already registered in this tournament.']);
        }

        // Check capacity
        $approved = $tournament->teams()->wherePivot('status', 'approved')->count();
        if ($approved >= $tournament->max_teams) {
            return back()->withErrors(['error' => 'Tournament is full.']);
        }

        try {
            $status = $user->isAdmin() ? 'approved' : 'pending';
            $tournament->teams()->attach($team->id, ['status' => $status]);
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to register. Please try again.']);
        }

        $message = $status === 'approved' 
            ? "✅ Registered and approved for {$tournament->name}!"
            : "📋 Registration submitted for {$tournament->name}. Waiting for approval.";

        return back()->with('success', $message);
    }

    /**
     * Show form to edit manager's team
     */
    public function editTeam()
    {
        $user = auth()->user();
        $team = $user->team();

        if (!$team) {
            return redirect()->route('manager.setup')->with('info', 'You need to create a team first.');
        }

        return view('manager.edit-team', compact('team'));
    }

    /**
     * Update manager's team
     */
    public function updateTeam(Request $request)
    {
        $user = auth()->user();
        $team = $user->team();

        if (!$team) {
            return redirect()->route('manager.setup')->with('info', 'You need to create a team first.');
        }

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'coach'       => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $team->update($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update team. Please try again.']);
        }

        return redirect()->route('manager.dashboard')->with('success', 'Team updated successfully!');
    }
}
