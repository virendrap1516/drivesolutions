<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'phone' => 'required|string|max:20|unique:users,phone',
    ]);

    // ✅ create user
    $user = User::create([
        'name'     => $request->name,
        'phone'    => $request->phone,
        'email'    => $request->phone . '@phone.login',
        'password' => Hash::make('12345678'),
    ]);

    // ✅ 🔥 ADD THIS (MOST IMPORTANT FOR YOUR SYSTEM)
    session(['phone' => $user->phone]);

    // optional (fine to keep)
    Auth::login($user);

    // regenerate session
    $request->session()->regenerate();

    // redirect dashboard
    return redirect()->route('dashboard');
}
}
