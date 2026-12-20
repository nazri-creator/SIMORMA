<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function splash()
    {
        if (Auth::check()) {
            return redirect('/'.Auth::user()->peran);
        }

        return view('onboarding.splash');
    }

    public function langkah(int $nomor)
    {
        if (Auth::check()) {
            return redirect('/'.Auth::user()->peran);
        }

        $daftar = config('onboarding.langkah');

        abort_unless(isset($daftar[$nomor - 1]), 404);

        return view('onboarding.langkah', [
            'nomor' => $nomor,
            'total' => count($daftar),
            'isi' => $daftar[$nomor - 1],
        ]);
    }
}