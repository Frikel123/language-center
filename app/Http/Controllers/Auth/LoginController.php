<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required|min:8|max:20|string',
            ]
        );

        if (Auth::attempt($credentials)) {
            /** @var Admin $user */
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('home');
            }

            $user->update([
                'last_login_at' => now(),
            ]);

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }



    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}
