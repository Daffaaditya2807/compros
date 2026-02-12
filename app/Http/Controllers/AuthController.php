<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect('/admin'); // atau redirect ke halaman dashboard
        }
        $logo = Company::first()->logo_text ?? '';
        return view('login', compact('logo'));
    }

    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        } else {
            if (!User::where('email', $credentials['email'])->exists()) {
                return back()->with('loginError', 'Akun dengan email tersebut tidak ditemukan.');
            }

            return back()->with('loginError', 'Password salah, silakan coba lagi.');
        }
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin');
    }
}
