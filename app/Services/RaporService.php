<?php

namespace App\Services;

use App\Models\Donem;
use App\Models\Sube;
use App\Models\Kategori;
use App\Models\Puanlama;

class RaporService
{
    public static function getDonemRaporu($donem_id)
    {
        $kats = Kategori::where('donem_id', $donem_id)->orderBy('sira')->get();
        $kategoriler = $kats->toArray();
        $toplam_max_puan = $kats->sum('puan_max');

        $subeler_list = Sube::where('aktif', true)->get()->toArray();
        $puanlamalar = Puanlama::where('donem_id', $donem_id)->get();
        $sube_sonuclari = [];

        foreach ($puanlamalar as $p) {
            $sube = Sube::find($p->sube_id);
            if (!$sube) continue;

            $uye_sayisi = $sube->uye_sayisi;
            $veriler = $p->veriler ?? [];

            $sube_scores = [];
            $toplam_puan = 0;

            foreach ($kategoriler as $kat) {
                $yillik = 0;
                for ($m = 1; $m <= 12; $m++) {
                    $k = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $yillik += (int)($veriler[$k][$kat['id']] ?? 0);
                }
                $hedef = self::hesapla_hedef($kat, $uye_sayisi);
                $puan = self::hesapla_puan($yillik, $hedef, $kat['puan_max']);
                $toplam_puan += $puan;
                $sube_scores[$kat['id']] = [
                    'yillik' => $yillik,
                    'hedef'  => $hedef,
                    'puan'   => $puan
                ];
            }

            $oran = $toplam_max_puan > 0 ? round($toplam_puan / $toplam_max_puan * 100, 1) : 0;
            $sube_sonuclari[] = [
                'sube_id'    => $sube->id,
                'sube_adi'   => $sube->sube_adi,
                'il'         => $sube->il,
                'ilce'       => $sube->ilce,
                'uye_sayisi' => $uye_sayisi,
                'toplam'     => round($toplam_puan, 1),
                'max'        => $toplam_max_puan,
                'oran'       => $oran,
                'scores'     => $sube_scores,
                'veriler'    => $veriler
            ];
        }

        usort($sube_sonuclari, fn($a,$b) => $b['toplam'] <=> $a['toplam']);

        $sube_sonuclari = array_filter($sube_sonuclari, function($s) {
            if (empty($s['veriler'])) return false;
            foreach ($s['veriler'] as $aylar) {
                if (is_array($aylar) && !empty($aylar)) return true;
            }
            return false;
        });
        
        return [
            'kategoriler' => $kategoriler,
            'toplam_max_puan' => $toplam_max_puan,
            'sube_sonuclari' => array_values($sube_sonuclari),
            'subeler_list' => $subeler_list
        ];
    }

    private static function hesapla_hedef(array $kat, int $uye_sayisi): float {
        if (($kat['hedef_tip'] ?? 'sabit') === 'uye_oran') {
            return max(1, $uye_sayisi * (float)$kat['hedef']);
        }
        return max(0, (float)$kat['hedef']);
    }

    private static function hesapla_puan(float $yillik, float $hedef, float $puan_max): float {
        if ($hedef <= 0 || $puan_max <= 0) return 0;
        return min($puan_max, ($yillik / $hedef) * $puan_max);
    }
}
