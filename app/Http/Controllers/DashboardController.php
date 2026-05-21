<?php
namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Role-based redirects for different UX
        if ($user->isTeamManager()) {
            return redirect()->route('manager.dashboard');
        }

        if ($user->isSpectator()) {
            return redirect()->route('matches.index');
        }

        // Admin sees full dashboard
        $stats = [
            'tournaments' => Tournament::count(),
            'teams'       => Team::count(),
            'matches'     => GameMatch::count(),
            'users'       => User::count(),
        ];

        $recent_tournaments = Tournament::with('sport', 'teams', 'organizer')->latest()->take(5)->get();
        $recent_teams       = Team::with('sport', 'players')->latest()->take(8)->get();

        return view('dashboard', compact('stats', 'recent_tournaments', 'recent_teams'));
    }
}
