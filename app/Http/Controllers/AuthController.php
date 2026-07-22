<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function index()
    {
        if (session()->has('birim')) {
            return redirect()->route('dashboard');
        }
        return view('index');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'birim' => ['required', 'string'],
            'sifre' => ['required', 'string'],
        ]);

        $birim = $data['birim'];
        $sifre = $data['sifre'];

        $labels   = config('birimler.labels', []);
        $sifreler = config('birimler.sifreler', []);

        // Kaba kuvvet saldırılarına karşı: IP + birim başına dakikada 5 deneme.
        $throttleKey = Str::lower($birim) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->route('login')
                ->with('error', "Çok fazla hatalı deneme. Lütfen {$seconds} saniye sonra tekrar deneyin.");
        }

        $hash = $sifreler[$birim] ?? null;

        if (isset($labels[$birim]) && $hash && Hash::check($sifre, $hash)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            session(['birim' => $birim]);
            session(['giris_zamani' => time()]);
            return redirect()->route('dashboard');
        }

        RateLimiter::hit($throttleKey, 60);
        return redirect()->route('login')->with('error', 'Birim veya şifre hatalı.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['birim', 'giris_zamani']);
        $request->session()->regenerate();
        return redirect()->route('login');
    }
}
