<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) return back()->withErrors(['role' => 'Cannot change your own role.']);
        $request->validate(['role' => 'required|in:admin,team_manager,spectator']);
        try {
            $user->update(['role' => $request->role]);
        } catch (QueryException $e) {
            Log::error('Failed to update user role (id: '.$user->id.'): '.$e->getMessage(), ['exception' => $e]);
            report($e);
            return back()->withErrors(['error' => 'Failed to update role. Please try again.']);
        }
        return back()->with('success', "Role updated to {$request->role}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->withErrors(['delete' => 'Cannot delete yourself.']);
        if ($user->teams()->exists()) {
            return back()->withErrors(['delete' => 'Cannot delete this user because they manage one or more teams.']);
        }
        if ($user->tournaments()->exists()) {
            return back()->withErrors(['delete' => 'Cannot delete this user because they organize one or more tournaments.']);
        }
        try {
            $user->delete();
        } catch (QueryException $e) {
            Log::error('Failed to delete user (id: '.$user->id.'): '.$e->getMessage(), ['exception' => $e]);
            report($e);
            return back()->withErrors(['error' => 'Failed to delete user. Please try again.']);
        }
        return back()->with('success','User deleted.');
    }
}
