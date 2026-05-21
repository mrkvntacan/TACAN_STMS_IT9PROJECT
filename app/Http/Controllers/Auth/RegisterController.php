<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class RegisterController extends Controller
{
    public function create() { return view('auth.register'); }

    public function store(Request $request)
    {
        $rules = [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:team_manager,spectator',
        ];

        // Require sport_id if registering as team_manager
        if ($request->input('role') === 'team_manager') {
            $rules['sport_id'] = 'required|exists:sports,id';
        }

        $data = $request->validate($rules);

        try {
            $userData = [
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => $data['role'],
            ];

            // Save sport_id for managers
            if ($data['role'] === 'team_manager') {
                $userData['sport_id'] = $data['sport_id'];
            }

            $user = User::create($userData);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['email' => 'Registration failed. Please try again.']);
        }

        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
