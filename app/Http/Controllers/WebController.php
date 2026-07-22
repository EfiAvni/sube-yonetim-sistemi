<?php

namespace App\Http\Controllers;

use App\Models\Donem;
use App\Models\Sube;

class WebController extends Controller
{
    public function dashboard()
    {
        $birim = session('birim');
        if (!$birim) return redirect()->route('login');

        // Fetch donemler for this birim
        $donemler = Donem::where('birim', $birim)->orderBy('yil', 'desc')->orderBy('created_at', 'desc')->get();
        
        $aktif_donem = $donemler->where('durum', 'AÇIK')->first();
        
        // This calculates stats, we will implement the logic inside Blade or pass it here
        $istatistikler = [];
        foreach($donemler as $d) {
            $toplam = Sube::count();
            $kayitli = $d->puanlamalar()->distinct('sube_id')->count('sube_id');
            $istatistikler[$d->id] = ['toplam' => $toplam, 'kayitli' => $kayitli];
        }

        return view('dashboard', compact('donemler', 'aktif_donem', 'istatistikler'));
    }
}
