<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =====================================================
    // HALAMAN LOGIN
    // =====================================================

    public function showLogin()
    {
        return view('auth.login');
    }


    // =====================================================
    // PROSES LOGIN
    // =====================================================

    public function login(Request $request)
    {
        // Validasi email dan password
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
            ],
        ]);


        // Mencoba login
        if (Auth::attempt($credentials)) {

            // Regenerasi session
            $request->session()->regenerate();


            // =================================================
            // JIKA ADMIN
            // =================================================

            if (Auth::user()->role === 'admin') {

                return redirect()
                    ->route('admin.products.index')
                    ->with(
                        'success',
                        'Selamat datang Admin Tronix.'
                    );
            }


            // =================================================
            // JIKA PELANGGAN
            // =================================================

            return redirect()
                ->route('home');
        }


        // =====================================================
        // LOGIN GAGAL
        // =====================================================

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }


    // =====================================================
    // LOGOUT
    // =====================================================

    public function logout(Request $request)
    {
        Auth::logout();


        $request->session()->invalidate();


        $request->session()->regenerateToken();


        return redirect()
            ->route('home');
    }
}