<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    private array $rules = [
        'name'          => 'required|string|max:100',
        'sport'         => 'required|string|max:100',
        'coach'         => 'required|string|max:100',
        'players_count' => 'required|integer|min:1',
        'status'        => 'required|in:Active,Inactive',
    ];

    public function index()
    {
        return view('teams.index', ['teams' => Team::latest()->get()]);
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        Team::create($request->validate($this->rules));
        return redirect()->route('teams.index')->with('success', 'Team registered successfully!');
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $team->update($request->validate($this->rules));
        return redirect()->route('teams.index')->with('success', 'Team updated successfully!');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted successfully!');
    }
}
