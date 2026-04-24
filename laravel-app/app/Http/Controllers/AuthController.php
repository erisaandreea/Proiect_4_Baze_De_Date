<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Events\UserLoggedIn;          // ← adauga asta

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
            ]);

            $remember = $request->has('remember');

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
                $request->session()->regenerate();

                session(['user_email' => Auth::user()->email]);
                session(['user_rol'   => Auth::user()->rol]);

                event(new UserLoggedIn(Auth::user()));  // ← adauga asta

                if (Auth::user()->rol === 'admin') {
                    return redirect()->route('admin');
                }

                return redirect()->route('welcome');
            }

            return back()->withErrors([
                'email' => 'Email sau parola incorecta!',
            ]);
        }

        return view('pages.contact');
    }

    public function register(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'email'    => 'required|email|unique:users',
                'password' => 'required|min:6|confirmed',
            ]);

            User::create([
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'rol'      => 'user',
            ]);

            return redirect()->route('login')->with('success', 'Cont creat! Te poti loga.');
        }

        return view('auth.register');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}