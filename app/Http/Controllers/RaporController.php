<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use App\Models\Sube;
use App\Models\Kategori;
use App\Models\Puanlama;
use App\Helpers\CoreHelper;
use Illuminate\Support\Str;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $birim = session('birim');
        $page_title = 'Raporlar';

        $donemler_liste = Donem::where('birim', $birim)->get();
        $donemler = $donemler_liste->toArray();

        $secilen_param = $request->query('donem', '');
        $secilen_id = '';

        if ($secilen_param) {
            $slug_to_check = Str::slug($secilen_param);
            foreach ($donemler as $d) {
                if ($d['id'] === $secilen_param || Str::slug($d['ad']) === $slug_to_check) {
                    $secilen_id = $d['id'];
                    break;
                }
            }
        }

        $donem_meta = null;
        foreach ($donemler as $d) {
            if ($d['id'] === $secilen_id) {
                $donem_meta = $d;
                break;
            }
        }

        $kategoriler = [];
        $toplam_max_puan = 0;
        $subeler_list = Sube::where('aktif', true)->get()->toArray();
        $sube_sonuclari = [];
        $kat_analizler = [];

        $AY_ADLARI = [
            '01'=>'Ocak','02'=>'Şubat','03'=>'Mart','04'=>'Nisan',
            '05'=>'Mayıs','06'=>'Haziran','07'=>'Temmuz','08'=>'Ağustos',
            '09'=>'Eylül','10'=>'Ekim','11'=>'Kasım','12'=>'Aralık'
        ];

        $harita_veri = [];

        if ($donem_meta) {
            $kats = Kategori::where('donem_id', $donem_meta['id'])->orderBy('sira')->get();
            $kategoriler = $kats->toArray();
            $toplam_max_puan = $kats->sum('puan_max');

            $puanlamalar = Puanlama::where('donem_id', $donem_meta['id'])->get();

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
                    $hedef = $this->hesapla_hedef($kat, $uye_sayisi);
                    $puan = $this->hesapla_puan($yillik, $hedef, $kat['puan_max']);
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
            $sube_sonuclari = array_values($sube_sonuclari);

            foreach ($kategoriler as $kat) {
                $puanlar = array_column(array_map(fn($s) => $s['scores'][$kat['id']] ?? [], $sube_sonuclari), 'puan');
                $puanlar = array_filter($puanlar, fn($p) => $p !== null);
                if (empty($puanlar)) continue;

                $ort = count($puanlar) > 0 ? array_sum($puanlar) / count($puanlar) : 0;
                $en_iyi_puan  = max($puanlar);
                $en_kotu_puan = min($puanlar);
                $en_iyi_sube  = '';
                $en_kotu_sube = '';

                foreach ($sube_sonuclari as $s) {
                    $p = $s['scores'][$kat['id']]['puan'] ?? 0;
                    if ($p == $en_iyi_puan  && !$en_iyi_sube)  $en_iyi_sube  = $s['sube_adi'];
                    if ($p == $en_kotu_puan && !$en_kotu_sube) $en_kotu_sube = $s['sube_adi'];
                }

                $kat_analizler[$kat['id']] = [
                    'ort'         => round($ort, 1),
                    'en_iyi_puan' => round($en_iyi_puan, 1),
                    'en_iyi_sube' => $en_iyi_sube,
                    'en_kotu_puan'=> round($en_kotu_puan, 1),
                    'en_kotu_sube'=> $en_kotu_sube,
                ];
            }

            $koordinatlar = CoreHelper::getTrSehirKoordinatlari();

            foreach ($sube_sonuclari as $sube) {
                $il = $sube['il'] ?? 'Bilinmiyor';
                $il_key = strtolower(str_replace(['ç', 'ş', 'ı', 'ğ', 'ü', 'ö'], ['c', 's', 'i', 'g', 'u', 'o'], $il));

                if (!isset($harita_veri[$il])) {
                    $lat = 39.0;
                    $lng = 35.0;
                    if (isset($koordinatlar[$il_key])) {
                        $lat = $koordinatlar[$il_key]['lat'];
                        $lng = $koordinatlar[$il_key]['lng'];
                    }

                    $harita_veri[$il] = [
                        'il_adi'   => $il,
                        'lat'      => $lat,
                        'lng'      => $lng,
                        'branches' => [],
                        'success_pct_1' => null,
                        'success_pct_2' => null,
                        'color_1'  => null,
                        'color_2'  => null,
                    ];
                }

                $harita_veri[$il]['branches'][] = [
                    'sube_id'   => $sube['sube_id'],
                    'sube_adi'  => $sube['sube_adi'],
                    'ilce'      => $sube['ilce'] ?? 'Merkez',
                    'uye_sayisi'=> $sube['uye_sayisi'],
                    'toplam'    => round($sube['toplam'], 1),
                    'max'       => $sube['max'],
                    'oran'      => round($sube['oran'], 1),
                    'scores'    => $sube['scores'] ?? []
                ];
            }

            foreach ($harita_veri as $il => &$il_data) {
                $branch_count = count($il_data['branches']);

                if ($branch_count >= 2) {
                    $il_data['success_pct_1'] = $il_data['branches'][0]['oran'];
                    $il_data['success_pct_2'] = $il_data['branches'][1]['oran'];
                    $il_data['color_1'] = $this->get_success_color($il_data['success_pct_1']);
                    $il_data['color_2'] = $this->get_success_color($il_data['success_pct_2']);
                    $il_data['avg_success_pct'] = round(
                        ($il_data['success_pct_1'] + $il_data['success_pct_2']) / 2,
                        1
                    );
                } else if ($branch_count === 1) {
                    $il_data['success_pct_1'] = $il_data['branches'][0]['oran'];
                    $il_data['color_1'] = $this->get_success_color($il_data['success_pct_1']);
                    $il_data['avg_success_pct'] = $il_data['success_pct_1'];
                }
            }
        }

        $toplam_sube = count($sube_sonuclari);
        $ort_puan = $toplam_sube > 0 ? round(array_sum(array_column($sube_sonuclari, 'toplam')) / $toplam_sube, 1) : 0;
        $birinci_sube = $sube_sonuclari[0] ?? null;
        $katilim_oran = $toplam_sube > 0 ? min(100, round($toplam_sube / max(1, count($subeler_list)) * 100)) : 0;

        $subeleri_json = json_encode($sube_sonuclari, JSON_UNESCAPED_UNICODE);
        $kategorileri_json = json_encode($kategoriler, JSON_UNESCAPED_UNICODE);
        $ay_adlari_json = json_encode($AY_ADLARI, JSON_UNESCAPED_UNICODE);
        $kat_analizler_json = json_encode($kat_analizler, JSON_UNESCAPED_UNICODE);

        return view('raporlar', compact(
            'page_title', 'donemler', 'secilen_id', 'donem_meta', 'kategoriler', 'toplam_max_puan',
            'subeler_list', 'sube_sonuclari', 'kat_analizler', 'AY_ADLARI', 'harita_veri',
            'toplam_sube', 'ort_puan', 'birinci_sube', 'katilim_oran',
            'subeleri_json', 'kategorileri_json', 'ay_adlari_json', 'kat_analizler_json'
        ));
    }

    private function hesapla_hedef(array $kat, int $uye_sayisi): float {
        if (($kat['hedef_tip'] ?? 'sabit') === 'uye_oran') {
            return max(1, $uye_sayisi * (float)$kat['hedef']);
        }
        return max(0, (float)$kat['hedef']);
    }

    private function hesapla_puan(float $yillik, float $hedef, float $puan_max): float {
        if ($hedef <= 0 || $puan_max <= 0) return 0;
        return min($puan_max, ($yillik / $hedef) * $puan_max);
    }

    private function get_success_color($pct) {
        if ($pct >= 80) return '#1a6b3a';  
        if ($pct >= 70) return '#2e9e55';  
        if ($pct >= 60) return '#c9a84c';  
        if ($pct >= 50) return '#e8c97a';  
        if ($pct >= 40) return '#c94040';  
        return '#8b1a1a';                  
    }
}
