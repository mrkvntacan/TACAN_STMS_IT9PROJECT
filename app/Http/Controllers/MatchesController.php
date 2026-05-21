<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Tournament;
use Illuminate\Http\Request;

class MatchesController extends Controller
{
    /**
     * Show all matches across tournaments (spectator view)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->get('status', 'all');
        $tournamentFilter = $request->get('tournament', 'all');

        $query = GameMatch::with('tournament', 'teamA', 'teamB', 'winner', 'venue')
            ->orderBy('scheduled_at', 'desc');

        // Managers can only see matches from tournaments in their sport category
        if ($user->isTeamManager() && $user->sport_id) {
            $query->whereHas('tournament', fn($q) => $q->where('sport_id', $user->sport_id));
        }

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if ($tournamentFilter !== 'all') {
            $query->where('tournament_id', $tournamentFilter);
        }

        $matches = $query->paginate(20);

        // Managers can only filter by tournaments in their sport
        $tournamentsQuery = Tournament::where('status', '!=', 'cancelled')->orderBy('name');
        if ($user->isTeamManager() && $user->sport_id) {
            $tournamentsQuery->where('sport_id', $user->sport_id);
        }
        $tournaments = $tournamentsQuery->get(['id', 'name']);

        return view('matches.all', compact('matches', 'tournaments', 'statusFilter', 'tournamentFilter'));
    }

    /**
     * Show single match details
     */
    public function show(GameMatch $match)
    {
        $user = auth()->user();

        // Managers can only view matches from tournaments in their sport category
        if ($user->isTeamManager()) {
            if (!$user->sport_id || $match->tournament->sport_id !== $user->sport_id) {
                abort(403, 'You can only access matches from tournaments in your assigned sport category.');
            }
        }

        $match->load('tournament', 'teamA', 'teamB', 'winner', 'venue');
        return view('matches.show', compact('match'));
    }
}
