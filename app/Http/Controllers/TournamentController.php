<?php
namespace App\Http\Controllers;

use App\Models\Sport;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\TournamentService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;

class TournamentController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'name'                    => 'required|string|max:150',
            'sport_id'                => 'required|exists:sports,id',
            'start_date'              => 'required|date',
            'end_date'                => 'required|date|after_or_equal:start_date',
            'max_teams'               => 'required|integer|min:2|max:64',
            'description'             => 'nullable|string',
            
            // Prize Distribution (IDs referencing prizes table)
            'champion_prize_id'       => 'nullable|exists:prizes,id',
            'first_runner_up_prize_id'  => 'nullable|exists:prizes,id',
            'second_runner_up_prize_id' => 'nullable|exists:prizes,id',
            'third_runner_up_prize_id'  => 'nullable|exists:prizes,id',
            'consolation_prize_id'    => 'nullable|exists:prizes,id',
            
            // Bracket Configuration
            'bracket_type'            => 'nullable|in:single_elimination,double_elimination,round_robin,custom',
            'has_quarterfinals'       => 'nullable|boolean',
            'has_semifinals'          => 'nullable|boolean',
            'has_finals'              => 'nullable|boolean',
            'has_lower_bracket'       => 'nullable|boolean',
            'has_upper_bracket'       => 'nullable|boolean',
            
            'status'                  => $isUpdate ? 'required|in:upcoming,ongoing,completed,cancelled' : 'nullable',
        ];
    }

    public function index()
    {
        $user = auth()->user();
        $typeFilter   = request('type', 'all');
        $sportFilter  = request('sport_id', 'all');
        $statusFilter = request('status', 'all');

        $query = Tournament::with('sport', 'organizer')->latest();

        // Managers can ONLY see tournaments in their assigned sport category
        if ($user->isTeamManager()) {
            if ($user->sport_id) {
                $query->where('sport_id', $user->sport_id);
            } else {
                // If manager has no sport assigned, show no tournaments
                $query->whereNull('sport_id'); // This will return empty results
            }
            // Override sport filter - managers cannot filter by other sports
            $sportFilter = $user->sport_id ?? 'all';
        } else {
            // Admin/Spectator: apply normal sport filter if provided
            if ($sportFilter !== 'all') {
                $query->where('sport_id', $sportFilter);
            }
        }

        if ($typeFilter !== 'all') {
            $query->whereHas('sport', fn($q) => $q->where('type', $typeFilter));
        }
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $tournaments = $query->get();
        $sports      = Sport::orderBy('name')->get();

        return view('tournaments.index', compact('tournaments', 'sports', 'typeFilter', 'sportFilter', 'statusFilter'));
    }

    public function create()
    {
        $sports = Sport::orderBy('name')->get();
        $prizes = \App\Models\Prize::where('is_active', true)->orderBy('name')->get();
        return view('tournaments.create', compact('sports', 'prizes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        try {
            $newSport = Sport::findOrFail($data['sport_id']);
        } catch (ModelNotFoundException $e) {
            return back()->withInput()->withErrors(['sport_id' => 'The selected sport does not exist.']);
        }

        $tournamentService = app(TournamentService::class);
        $conflicting = $tournamentService->getConflictingTournament($data, null, $newSport->type);

        if ($conflicting) {
            return back()->withInput()->withErrors([
                'sport_id' => "Sport conflict: A " . $conflicting->sport->type . " tournament \"{$conflicting->name}\" is already scheduled during these dates. "
                    . ucfirst($newSport->type) . " and " . $conflicting->sport->type . " tournaments cannot overlap. "
                    . "Choose different dates or cancel the conflicting tournament first.",
            ]);
        }

        // Convert checkbox values to boolean
        $data['has_quarterfinals'] = $request->has('has_quarterfinals');
        $data['has_semifinals']    = $request->has('has_semifinals');
        $data['has_finals']        = $request->has('has_finals');
        $data['has_lower_bracket'] = $request->has('has_lower_bracket');
        $data['has_upper_bracket'] = $request->has('has_upper_bracket');

        try {
            $data['organizer_id'] = auth()->id();
            $data['status']       = 'upcoming';
            Tournament::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create tournament. Please try again.']);
        }

        return redirect()->route('tournaments.index')->with('success', "Tournament \"{$data['name']}\" created successfully!");
    }

    public function show(Tournament $tournament)
    {
        $user = auth()->user();

        // Managers can only view tournaments in their assigned sport category
        if ($user->isTeamManager()) {
            if (!$user->sport_id || $tournament->sport_id !== $user->sport_id) {
                abort(403, 'You can only access tournaments in your assigned sport category.');
            }
        }

        $tournament->load('sport', 'organizer', 'matches.teamA', 'matches.teamB', 'matches.winner');
        $teams = $tournament->teams()->withPivot('status')->get();

        if ($user->isTeamManager()) {
            $allTeams = Team::with('sport')
                ->where('sport_id', $tournament->sport_id)
                ->where('status', 'active')
                ->where('manager_id', $user->id)
                ->get();
        } else {
            $allTeams = Team::with('sport')
                ->where('sport_id', $tournament->sport_id)
                ->where('status', 'active')
                ->get();
        }

        return view('tournaments.show', compact('tournament', 'teams', 'allTeams'));
    }

    public function edit(Tournament $tournament)
    {
        $sports = Sport::orderBy('name')->get();
        $prizes = \App\Models\Prize::where('is_active', true)->orderBy('name')->get();
        return view('tournaments.edit', ['tournament' => $tournament, 'sports' => $sports, 'prizes' => $prizes, 'isEdit' => true]);
    }

    public function update(Request $request, Tournament $tournament)
    {
        $data = $request->validate($this->rules(true));

        try {
            $newSport = Sport::findOrFail($data['sport_id']);
        } catch (ModelNotFoundException $e) {
            return back()->withInput()->withErrors(['sport_id' => 'The selected sport does not exist.']);
        }

        $tournamentService = app(TournamentService::class);
        $conflicting = $tournamentService->getConflictingTournament($data, $tournament->id, $newSport->type);

        if ($conflicting) {
            return back()->withInput()->withErrors([
                'sport_id' => "Sport conflict: A " . $conflicting->sport->type . " tournament \"{$conflicting->name}\" overlaps these dates. "
                    . "Cannot mix " . ucfirst($newSport->type) . " and " . $conflicting->sport->type . " tournaments in the same period.",
            ]);
        }

        // Convert checkbox values to boolean
        $data['has_quarterfinals'] = $request->has('has_quarterfinals');
        $data['has_semifinals']    = $request->has('has_semifinals');
        $data['has_finals']        = $request->has('has_finals');
        $data['has_lower_bracket'] = $request->has('has_lower_bracket');
        $data['has_upper_bracket'] = $request->has('has_upper_bracket');

        try {
            $tournament->update($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update tournament. Please try again.']);
        }

        return redirect()->route('tournaments.show', $tournament)->with('success', "Tournament \"{$tournament->name}\" updated successfully!");
    }

    public function destroy(Tournament $tournament)
    {
        if ($tournament->matches()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this tournament because it has scheduled matches.']);
        }
        if ($tournament->teams()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this tournament because teams are registered. Remove teams first.']);
        }
        $name = $tournament->name;
        $tournament->delete();
        return redirect()->route('tournaments.index')->with('success', "Tournament \"{$name}\" deleted.");
    }

    public function registerTeam(Request $request, Tournament $tournament)
    {
        $request->validate(['team_id' => 'required|exists:teams,id']);
        $user = auth()->user();

        try {
            $team = Team::findOrFail($request->team_id);
        } catch (ModelNotFoundException $e) {
            return back()->withErrors(['team_id' => 'The selected team does not exist.']);
        }

        if ($team->sport_id !== $tournament->sport_id) {
            return back()->withErrors(['team_id' => 'This team does not belong to the same sport as the tournament.']);
        }

        if ($user->isTeamManager() && $team->manager_id !== $user->id) {
            return back()->withErrors(['team_id' => 'You can only register your own team.']);
        }

        $already = $tournament->teams()->where('team_id', $request->team_id)->exists();
        if ($already) {
            return back()->withErrors(['team_id' => 'This team is already registered in this tournament.']);
        }

        $approved = $tournament->teams()->wherePivot('status', 'approved')->count();
        if ($approved >= $tournament->max_teams) {
            return back()->withErrors(['team_id' => 'Tournament is full. Maximum team limit reached.']);
        }

        try {
            $status = $user->isAdmin() ? 'approved' : 'pending';
            $tournament->teams()->attach($request->team_id, ['status' => $status]);
        } catch (QueryException $e) {
            return back()->withErrors(['team_id' => 'Failed to register team. Please try again.']);
        }

        return back()->with('success', $status === 'approved'
            ? "✅ {$team->name} has been registered and approved!"
            : "📋 Registration submitted for {$team->name}. Waiting for admin approval.");
    }

    public function updateRegistration(Request $request, Tournament $tournament, Team $team)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        if ($request->status === 'approved') {
            $approved = $tournament->teams()->wherePivot('status', 'approved')->count();
            if ($approved >= $tournament->max_teams) {
                return back()->withErrors(['status' => 'Cannot approve: tournament is already at maximum team capacity.']);
            }
        }

        try {
            $tournament->teams()->updateExistingPivot($team->id, ['status' => $request->status]);
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to update registration status. Please try again.']);
        }

        $msg = $request->status === 'approved'
            ? "✅ {$team->name} registration approved."
            : "❌ {$team->name} registration rejected.";

        return back()->with('success', $msg);
    }

    public function removeTeam(Tournament $tournament, Team $team)
    {
        try {
            $tournament->teams()->detach($team->id);
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to remove team from tournament. Please try again.']);
        }
        return back()->with('success', "{$team->name} has been removed from the tournament.");
    }

    public function generateBracket(Tournament $tournament)
    {
        $bracketService = app(\App\Services\BracketService::class);

        try {
            $result = $bracketService->generate($tournament);
            
            $type = str_replace('_', ' ', $result['type']);
            return back()->with('success', "🎯 {$type} bracket generated! {$result['matches_created']} match(es) scheduled.");
        } catch (\Exception $e) {
            return back()->withErrors(['bracket' => $e->getMessage()]);
        }
    }

    public function showBracket(Tournament $tournament)
    {
        $bracketService = app(\App\Services\BracketService::class);
        
        // Eager load prizes
        $tournament->load(['championPrize', 'firstRunnerUpPrize', 'secondRunnerUpPrize', 'thirdRunnerUpPrize', 'consolationPrize']);
        
        $bracketStructure = $bracketService->getBracketStructure($tournament);
        $standings = null;
        
        if ($tournament->bracket_type === 'round_robin') {
            $standings = $bracketService->calculateRoundRobinStandings($tournament);
        }
        
        return view('tournaments.bracket', compact('tournament', 'bracketStructure', 'standings'));
    }
}
