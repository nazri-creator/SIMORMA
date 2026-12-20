<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        if (Auth::check()) {
            return redirect('/'.Auth::user()->peran);
        }

        return view('auth.login');
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // status_aktif ikut diperiksa; akun yang di-soft delete otomatis tidak ditemukan.
        $berhasil = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'status_aktif' => true,
        ]);

        // Pesan sengaja umum agar tidak membocorkan apakah email terdaftar.
        if (! $berhasil) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect('/'.Auth::user()->peran);
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}