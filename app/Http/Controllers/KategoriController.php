<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use App\Models\Kategori;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $birim = session('birim');
        $donemSlug = $request->query('donem');
        $donem_id = null;
        $donem_adi = '';

        $donemler_liste = Donem::where('birim', $birim)->get();
        $donem_slug_map = [];

        foreach ($donemler_liste as $d) {
            $slug = Str::slug($d->ad);
            $donem_slug_map[$d->id] = $slug;
            if ($slug === $donemSlug || $d->id === $donemSlug) {
                $donem_id = $d->id;
                $donem_adi = $d->ad;
            }
        }

        $kategoriler = [];
        $toplam_max_puan = 0;
        
        if ($donem_id) {
            $kategoriler = Kategori::where('donem_id', $donem_id)->orderBy('sira')->get();
            $toplam_max_puan = $kategoriler->sum('puan_max');
            $page_title = 'Kategoriler — ' . $donem_adi;
            $geri_url = 'dashboard';
        } else {
            $page_title = 'Kategori Şablonu';
            $geri_url = '';
        }

        return view('kategoriler', compact('kategoriler', 'toplam_max_puan', 'donem_id', 'donem_adi', 'geri_url', 'donemler_liste', 'donem_slug_map', 'page_title'));
    }
}
