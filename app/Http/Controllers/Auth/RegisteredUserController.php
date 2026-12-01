<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // validate the incoming request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // create the user
        $user = User::create($validated);

        // automatically log in the newly registered user
        Auth::login($user);

        //regenerate the session to prevent session fixation attacks
        $request->session()->regenerate();

        //redirect to the dashboard
        return redirect()->route('dashboard');
    }
}
