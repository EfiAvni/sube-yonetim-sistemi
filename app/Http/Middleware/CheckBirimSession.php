<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBirimSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('birim')) {
            return redirect()->route('login');
        }

        $timeout = (int) config('birimler.session_timeout', 0);
        if ($timeout > 0) {
            $giris = (int) session('giris_zamani', 0);
            if ($giris > 0 && (time() - $giris) > $timeout) {
                session()->forget(['birim', 'giris_zamani']);
                return redirect()->route('login')->with('info', 'Oturum süreniz doldu, lütfen tekrar giriş yapın.');
            }
        }

        return $next($request);
    }
}
