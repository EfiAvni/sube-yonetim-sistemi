<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use App\Models\Sube;
use App\Helpers\CoreHelper;
use Illuminate\Support\Str;

class SubeController extends Controller
{
    public function index(Request $request)
    {
        $birim = session('birim');
        $donemSlug = $request->query('donem');
        $donem_id = null;
        $donem_adi = '';
        $geri_url = 'dashboard';

        $donemler_liste = Donem::where('birim', $birim)->get();
        $donem_slug_map = [];
        $donem_adi_for_slug = '';

        foreach ($donemler_liste as $d) {
            $slug = Str::slug($d->ad);
            $donem_slug_map[$d->id] = $slug;
            if ($slug === $donemSlug || $d->id === $donemSlug) {
                $donem_id = $d->id;
                $donem_adi = $d->ad;
                $donem_adi_for_slug = $d->ad;
            }
        }

        $subeler = Sube::orderBy('sube_adi')->get();
        
        $IL_ILCELER = CoreHelper::getIlIlceler();
        $DUNYA_VERISI = CoreHelper::getDunyaVerisi();
        $ULKELER = CoreHelper::getUlkeler();

        $page_title = $donem_id ? 'Şubeler — ' . $donem_adi : 'Şube Yönetimi';

        return view('subeler', compact('subeler', 'donem_id', 'donem_adi', 'geri_url', 'donemler_liste', 'donem_slug_map', 'IL_ILCELER', 'DUNYA_VERISI', 'ULKELER', 'page_title'));
    }

    public function store(Request $request)
    {
        $action = $request->input('action');
        $redirect = route('subeler', ['donem' => $request->query('donem')]);

        if ($action === 'add') {
            $tip = $request->input('tip') === 'yurtdisi' ? 'yurtdisi' : 'yurtici';
            $ad = trim((string) $request->input('sube_adi'));
            $uye = max(0, (int)$request->input('uye_sayisi', 0));
            $aktif = $request->has('aktif');

            if ($ad === '') {
                return redirect($redirect)->with('error', 'Şube adı boş olamaz.');
            }

            $ulke = $tip === 'yurtici' ? 'Türkiye' : trim((string) $request->input('ulke'));
            $il = $tip === 'yurtici' ? trim((string) $request->input('il')) : trim((string) $request->input('sehir'));
            $ilce = $tip === 'yurtici' ? trim((string) $request->input('ilce')) : null;

            Sube::create([
                'id' => 'sube_' . time() . '_' . rand(100, 999),
                'tip' => $tip,
                'sube_adi' => $ad,
                'ulke' => $ulke,
                'il' => $il,
                'ilce' => $ilce,
                'sehir' => $tip !== 'yurtici' ? $il : null,
                'uye_sayisi' => $uye,
                'aktif' => $aktif,
            ]);
            return redirect($redirect)->with('success', '"' . $ad . '" şubesi eklendi.');
        }

        if ($action === 'update_uye') {
            $id = $request->input('sube_id');
            $uye = max(0, (int)$request->input('uye_sayisi', 0));
            Sube::where('id', $id)->update(['uye_sayisi' => $uye]);
            return redirect($redirect)->with('success', 'Üye sayısı güncellendi.');
        }

        if ($action === 'toggle_aktif') {
            $sube = Sube::find($request->input('sube_id'));
            if ($sube) {
                $sube->aktif = !$sube->aktif;
                $sube->save();
            }
            return redirect($redirect);
        }

        if ($action === 'delete') {
            Sube::where('id', $request->input('sube_id'))->delete();
            return redirect($redirect)->with('success', 'Şube silindi.');
        }

        if ($action === 'update_name') {
            $id = $request->input('sube_id');
            $name = trim($request->input('sube_adi'));
            if ($id && $name) {
                Sube::where('id', $id)->update(['sube_adi' => $name]);
                return redirect($redirect)->with('success', 'Şube adı güncellendi.');
            }
        }

        if ($action === 'delete_multi') {
            $ids = explode(',', $request->input('sube_ids', ''));
            $ids = array_filter(array_map('trim', $ids));
            if (!empty($ids)) {
                Sube::whereIn('id', $ids)->delete();
                return redirect($redirect)->with('success', count($ids) . ' şube silindi.');
            }
        }

        return redirect($redirect);
    }
}
