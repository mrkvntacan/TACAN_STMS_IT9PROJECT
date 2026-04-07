<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalTeams  = Team::count();
        $activeTeams = Team::where('status', 'Active')->count();
        $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();

        return view('dashboard', compact('totalTeams', 'activeTeams', 'unreadMessages'));
    }
}
