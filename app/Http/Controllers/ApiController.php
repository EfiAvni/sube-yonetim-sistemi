<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    // Dönem'i önce birebir id ile, bulunamazsa oturumdaki birime ait ad-slug'ı ile çözer.
    private function resolveDonem(?string $param): ?Donem
    {
        if (!$param) {
            return null;
        }
        $donem = Donem::find($param);
        if ($donem) {
            return $donem;
        }
        $slug = Str::slug($param);
        foreach (Donem::where('birim', session('birim'))->get() as $d) {
            if (Str::slug($d->ad) === $slug) {
                return $d;
            }
        }
        return null;
    }

    public function donem_olustur(Request $request)
    {
        try {
            $birim = session('birim');
            $ad = trim((string) $request->input('ad'));
            $yil = (int) $request->input('yil');
            $tipi = $request->input('tipi');
            $secili_aylar = $request->input('secili_aylar');

            if ($ad === '') {
                return response()->json(['ok' => false, 'hata' => 'Dönem adı boş olamaz.']);
            }
            if (!in_array($tipi, ['12', 'ozel'], true)) {
                return response()->json(['ok' => false, 'hata' => 'Geçersiz dönem tipi.']);
            }
            if ($yil < 2000 || $yil > 2100) {
                $yil = (int) date('Y');
            }

            $id = 'donem_' . $birim . '_' . time();

            Donem::create([
                'id' => $id,
                'ad' => $ad,
                'yil' => $yil,
                'tipi' => $tipi,
                'secili_aylar' => $secili_aylar,
                'birim' => $birim,
                'durum' => 'AÇIK'
            ]);

            return response()->json(['ok' => true]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'hata' => $e->getMessage()]);
        }
    }

    public function donem_durum_degistir(Request $request)
    {
        try {
            $donem = Donem::find($request->input('donem_id'));
            if ($donem) {
                $donem->durum = $request->input('durum');
                $donem->save();
            }
            return response()->json(['ok' => true]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'hata' => $e->getMessage()]);
        }
    }

    public function donem_sil(Request $request)
    {
        try {
            $donem = Donem::find($request->input('donem_id'));
            if ($donem) {
                $donem->delete();
            }
            return response()->json(['ok' => true]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'hata' => $e->getMessage()]);
        }
    }

    public function kategoriler_kaydet(Request $request)
    {
        try {
            $donem_id = $request->input('donem_id');
            $kategoriler = $request->input('kategoriler', []);
            $action = $request->input('action');

            if ($action === 'move') {
                $kat_id = $request->input('kat_id');
                $direction = $request->input('direction');
                // Optional: logic to move kategori ordering (sira)
                // For now just return ok
                return response()->json(['ok' => true]);
            }

            if (empty($donem_id)) {
                return response()->json(['ok' => false, 'msg' => 'Dönem belirtilmedi.']);
            }

            \App\Models\Kategori::where('donem_id', $donem_id)->delete();

            $count = 0;
            foreach (array_values($kategoriler) as $i => $kat) {
                $ad = trim((string)($kat['ad'] ?? ''));
                if ($ad === '') {
                    continue; // adı boş satırları atla
                }
                \App\Models\Kategori::create([
                    'donem_id' => $donem_id,
                    'kategori_key' => 'k' . ($count + 1),
                    'sira' => $count + 1,
                    'ad' => $ad,
                    'puan_max' => (float)($kat['puan_max'] ?? 0),
                    'hedef' => (float)($kat['hedef'] ?? 0),
                    'hedef_tip' => ($kat['hedef_tip'] ?? 'sabit') === 'uye_oran' ? 'uye_oran' : 'sabit',
                    'aciklama' => $kat['aciklama'] ?? null,
                ]);
                $count++;
            }

            return response()->json(['ok' => true, 'count' => $count]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function kategoriler_kopyala(Request $request)
    {
        try {
            $from_donem = $request->input('from_donem');
            $to_donem = $request->input('to_donem');

            $sourceKats = \App\Models\Kategori::where('donem_id', $from_donem)->get();
            if ($sourceKats->isEmpty()) {
                throw new \Exception("Kaynak dönemde kategori bulunamadı.");
            }

            \App\Models\Kategori::where('donem_id', $to_donem)->delete();

            foreach ($sourceKats as $kat) {
                \App\Models\Kategori::create([
                    'donem_id' => $to_donem,
                    'kategori_key' => $kat->kategori_key,
                    'sira' => $kat->sira,
                    'ad' => $kat->ad,
                    'puan_max' => $kat->puan_max,
                    'hedef' => $kat->hedef,
                    'hedef_tip' => $kat->hedef_tip,
                    'aciklama' => $kat->aciklama,
                ]);
            }

            return response()->json(['ok' => true]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function donem_kategorileri_getir(Request $request)
    {
        try {
            $donem_slug = $request->query('donem');
            $donem = $this->resolveDonem($donem_slug);

            if (!$donem) {
                return response()->json(['ok' => false, 'msg' => 'Dönem bulunamadı']);
            }

            $kategoriler = \App\Models\Kategori::where('donem_id', $donem->id)->orderBy('sira')->get();

            return response()->json([
                'ok' => true,
                'kategoriler' => $kategoriler,
                'aylar' => $donem->secili_aylar ?? [1,2,3,4,5,6,7,8,9,10,11,12],
                'donem_adi' => $donem->ad
            ]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function donem_subelerini_getir(Request $request)
    {
        try {
            $donem_slug = $request->query('donem');
            $donem = $this->resolveDonem($donem_slug);

            if (!$donem) {
                return response()->json(['ok' => false, 'msg' => 'Dönem bulunamadı']);
            }

            // In Laravel structure we are bringing global active branches, and their completion status
            $subeler = \App\Models\Sube::where('aktif', true)->orderBy('sube_adi')->get();
            $katCount = \App\Models\Kategori::where('donem_id', $donem->id)->count();
            $ayCount = is_array($donem->secili_aylar) ? count($donem->secili_aylar) : 12;
            $totalCells = $katCount * $ayCount;

            $subeler_data = [];
            foreach ($subeler as $s) {
                $puanlamas = \App\Models\Puanlama::where('donem_id', $donem->id)->where('sube_id', $s->id)->get();
                $filledCells = 0;
                foreach ($puanlamas as $p) {
                    $veriler = $p->veriler; // array
                    if (is_array($veriler)) {
                        foreach ($veriler as $ay => $kats) {
                            foreach ($kats as $kat_id => $val) {
                                if ($val !== null && $val !== '') {
                                    $filledCells++;
                                }
                            }
                        }
                    }
                }
                
                $pct = $totalCells > 0 ? min(100, round(($filledCells / $totalCells) * 100)) : 0;
                
                $subeler_data[] = [
                    'id' => $s->id,
                    'sube_adi' => $s->sube_adi,
                    'il' => $s->il,
                    'ilce' => $s->ilce,
                    'uye_sayisi' => $s->uye_sayisi,
                    'tamamlanma_pct' => $pct
                ];
            }

            return response()->json(['ok' => true, 'subeler' => $subeler_data]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function sube_verisi_getir(Request $request)
    {
        try {
            $donem_slug = $request->query('donem');
            $donem = $this->resolveDonem($donem_slug);
            $sube_id = $request->query('sube');

            if (!$donem || !$sube_id) {
                return response()->json(['ok' => false, 'msg' => 'Eksik parametre']);
            }

            $sube = \App\Models\Sube::find($sube_id);
            $puanlama = \App\Models\Puanlama::where('donem_id', $donem->id)->where('sube_id', $sube_id)->first();

            $veriler = $puanlama ? $puanlama->veriler : [];
            
            // Calculate tamamlanma_pct
            $katCount = \App\Models\Kategori::where('donem_id', $donem->id)->count();
            $ayCount = is_array($donem->secili_aylar) ? count($donem->secili_aylar) : 12;
            $totalCells = $katCount * $ayCount;
            $filledCells = 0;
            if (is_array($veriler)) {
                foreach ($veriler as $ay => $kats) {
                    foreach ($kats as $kat_id => $val) {
                        if ($val !== null && $val !== '') {
                            $filledCells++;
                        }
                    }
                }
            }
            $pct = $totalCells > 0 ? min(100, round(($filledCells / $totalCells) * 100)) : 0;

            return response()->json([
                'ok' => true,
                'uye_sayisi' => $sube->uye_sayisi ?? 0,
                'veriler' => $veriler,
                'tamamlanma_pct' => $pct,
                'guncelleme' => $puanlama ? $puanlama->updated_at->format('d.m.Y H:i') : null
            ]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function puanlama_kaydet(Request $request)
    {
        try {
            $donem_slug = $request->input('donem_id');
            $donem = $this->resolveDonem($donem_slug);
            $sube_id = $request->input('sube_id');
            $uye_sayisi = max(0, (int) $request->input('uye_sayisi', 0));
            $veriler = $request->input('veriler');
            if (!is_array($veriler)) {
                $veriler = [];
            }

            if (!$donem || !$sube_id) {
                return response()->json(['ok' => false, 'msg' => 'Eksik parametre']);
            }

            $sube = \App\Models\Sube::find($sube_id);
            if ($sube && $sube->uye_sayisi != $uye_sayisi) {
                $sube->uye_sayisi = $uye_sayisi;
                $sube->save();
            }

            $puanlama = \App\Models\Puanlama::updateOrCreate(
                ['donem_id' => $donem->id, 'sube_id' => $sube_id],
                ['veriler' => $veriler]
            );

            // Calculate tamamlanma_pct
            $katCount = \App\Models\Kategori::where('donem_id', $donem->id)->count();
            $ayCount = is_array($donem->secili_aylar) ? count($donem->secili_aylar) : 12;
            $totalCells = $katCount * $ayCount;
            $filledCells = 0;
            if (is_array($veriler)) {
                foreach ($veriler as $ay => $kats) {
                    foreach ($kats as $kat_id => $val) {
                        if ($val !== null && $val !== '') {
                            $filledCells++;
                        }
                    }
                }
            }
            $pct = $totalCells > 0 ? min(100, round(($filledCells / $totalCells) * 100)) : 0;

            return response()->json([
                'ok' => true,
                'sube_adi' => $sube ? $sube->sube_adi : 'Bilinmeyen Şube',
                'tamamlanma_pct' => $pct
            ]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'hata' => $e->getMessage()]);
        }
    }
}
