<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    //display login page
    public function create()
    {
        return view('auth.login');
    }

    //process login request
    public function store(Request $request)
    {
        // validate inputs
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // attempt to authenticate the user
        if (Auth::attempt($credentials)) {

            //regenerate the session for security
            $request->session()->regenerate();

            //refirect to the intended page
            return redirect()->intended('dashboard');
        }

        //if authentication fails, redirect back with error message
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    //logout the user
    public function destroy(Request $request)
    {
        Auth::logout();

        //invalidate the session
        $request->session()->invalidate();

        //regenerate the CSRF token
        $request->session()->regenerateToken();

        //redirect to the login page
        return redirect()->route('login');
    }
}
