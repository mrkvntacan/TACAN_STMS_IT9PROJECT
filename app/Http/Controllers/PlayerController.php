<?php
namespace App\Http\Controllers;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class PlayerController extends Controller
{
    private function rules(): array {
        return [
            'name'          => 'required|string|max:100',
            'position'      => 'nullable|string|max:50',
            'jersey_number' => 'nullable|integer|min:0|max:999',
            'status'        => 'required|in:active,injured,suspended',
        ];
    }

    public function index(Team $team)
    {
        $team->load('players','sport');
        return view('players.index', compact('team'));
    }

    public function create(Team $team) { return view('players.create', compact('team')); }

    public function store(Request $request, Team $team)
    {
        $user = auth()->user();
        if ($user->isTeamManager() && $team->manager_id !== $user->id) {
            return back()->withErrors(['error' => 'You can only add players to your own team.']);
        }
        try {
            $team->players()->create($request->validate($this->rules()));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to add player. Please try again.']);
        }
        return redirect()->route('teams.players', $team)->with('success','Player added!');
    }

    public function edit(Team $team, Player $player) { return view('players.edit', compact('team','player')); }

    public function update(Request $request, Team $team, Player $player)
    {
        $user = auth()->user();
        if ($user->isTeamManager() && $team->manager_id !== $user->id) {
            return back()->withErrors(['error' => 'You can only edit players on your own team.']);
        }
        try {
            $player->update($request->validate($this->rules()));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update player. Please try again.']);
        }
        return redirect()->route('teams.players', $team)->with('success','Player updated!');
    }

    public function destroy(Team $team, Player $player)
    {
        $user = auth()->user();
        if ($user->isTeamManager() && $team->manager_id !== $user->id) {
            return back()->withErrors(['error' => 'You can only remove players from your own team.']);
        }
        try {
            $player->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to remove player. Please try again.']);
        }
        return redirect()->route('teams.players', $team)->with('success','Player removed.');
    }
}
