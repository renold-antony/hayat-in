<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function check(Request $request)
    {
        // return $request;
        $user = User::where('email', $request->email)->where('password', $request->password)->first();
        //  return $user;
        if ($user) {
            Auth::login($user);
            return redirect()->route('home');
        } else {
            return redirect()->back()->with('error', 'check email or password');
        }
    }
    public function home()
    {
        // return redirect()->route('home');
        return view('home');
    }
    public function reg()
    {
        return view('reg');
    }
public function sign(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:50',
        'email'    => 'required|string|email|max:50|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
        'phone'    => 'required|string|max:50',
        'refid'    => 'required|string|max:50',
    ]);

    // Hash password before saving
    // return $validated;

    // Create the user
    $user = User::create($validated);

    // Optionally log them in right away
    auth()->login($user);

    return redirect()->route('home')->with('success', 'Account created successfully!');
}
}
