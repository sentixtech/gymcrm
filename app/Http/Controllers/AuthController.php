<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->intended('/admin');
        }
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            
            // Log attendance for member automatically on check-in if they login
            $user = Auth::user();
            if ($user->hasRole('Member') && $user->member) {
                // optional auto login check-in
            }

            return redirect()->intended('/admin');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'phone' => 'required|string|max:20',
        ]);

        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 'active',
            ]);

            $user->assignRole('Member');

            Member::create([
                'user_id' => $user->id,
                'member_code' => 'MEM-' . strtoupper(uniqid()),
                'dob' => $request->dob,
                'gender' => $request->gender,
                'emergency_contact' => [
                    'name' => 'General Contact',
                    'phone' => $request->phone,
                    'relation' => 'Emergency'
                ],
                'status' => 'active',
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect('/admin')->with('success', 'Registration successful! Welcome to Sentix Gym.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
