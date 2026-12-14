<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view("pages.auth.signin");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|string"
        ]);

        if(Auth::attempt($credentials))
            {
                $request->session()->regenerate();
                return redirect()->route('dashboard.index')
                    ->withSuccess('You have successfully logged in!');
            }

        return back()->withErrors([
            'email' => 'Your provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout()
    {
        auth()->logout();

        return redirect()->route('guest.index');
    }
}
