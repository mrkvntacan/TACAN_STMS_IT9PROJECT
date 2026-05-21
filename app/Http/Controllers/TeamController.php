<?php
namespace App\Http\Controllers;

use App\Models\Sport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class TeamController extends Controller
{
    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:100',
            'sport_id'    => 'required|exists:sports,id',
            'coach'       => 'nullable|string|max:100',
            'status'      => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:users,id',
        ];
    }

    public function index()
    {
        $teams = Team::with('sport', 'manager')->latest()->get();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        $sports   = Sport::orderBy('name')->get();
        $managers = User::where('role', 'team_manager')->orderBy('name')->get();
        return view('teams.create', compact('sports', 'managers'));
    }

    public function store(Request $request)
    {
        try {
            Team::create($request->validate($this->rules()));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create team. Please try again.']);
        }
        return redirect()->route('teams.index')->with('success', 'Team created!');
    }

    public function show(Team $team)
    {
        $team->load('sport', 'manager', 'players', 'tournaments');
        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        $sports   = Sport::orderBy('name')->get();
        $managers = User::where('role', 'team_manager')->orderBy('name')->get();
        return view('teams.edit', compact('team', 'sports', 'managers'));
    }

    public function update(Request $request, Team $team)
    {
        try {
            $team->update($request->validate($this->rules()));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update team. Please try again.']);
        }
        return redirect()->route('teams.index')->with('success', 'Team updated!');
    }

    public function destroy(Team $team)
    {
        if ($team->players()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this team because it has associated players.']);
        }
        if ($team->tournaments()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this team because it is registered in tournaments.']);
        }
        try {
            $team->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to delete team. Please try again.']);
        }
        return redirect()->route('teams.index')->with('success', 'Team deleted.');
    }
}
