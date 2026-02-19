<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // 🔹 PHONE LOGIN
        if ($request->filled('phone')) {

            $request->validate([
                'phone' => 'required|digits:10',
            ]);

            session(['phone' => $request->phone]);

            return redirect()->route('dashboard');
        }

        // 🔹 EMAIL LOGIN
        if ($request->filled('email')) {

            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($request->only('email', 'password'))) {
                $request->session()->regenerate();

                return redirect()->route('dashboard');
            }

            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ]);
        }

        return back()->withErrors([
            'login' => 'Invalid login request.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('phone');

        return redirect()->route('login');
    }
}
