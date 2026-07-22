<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use Illuminate\Support\Str;

class PuanlamaController extends Controller
{
    public function index(Request $request)
    {
        $birim = session('birim');
        $url_donem = $request->query('donem', '');

        $donemler_liste = Donem::where('birim', $birim)->get();
        $donemler = $donemler_liste->toArray();

        $slug_map = [];
        foreach ($donemler as $d) {
            $slug = Str::slug($d['ad']);
            $slug_map[$slug] = $d['id'];
        }

        $page_title = 'Puanlama';

        return view('puanlama', compact('donemler', 'slug_map', 'url_donem', 'page_title'));
    }
}
