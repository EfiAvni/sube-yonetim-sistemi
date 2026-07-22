<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donem;
use App\Models\Sube;
use App\Services\RaporService;
use App\Helpers\ExcelHelper;
use Illuminate\Support\Str;

class ExcelController extends Controller
{
    private const XLSX_S_NORMAL = 0;
    private const XLSX_S_TITLE = 1;
    private const XLSX_S_SUB = 2;
    private const XLSX_S_HEADER = 3;
    private const XLSX_S_TOTAL = 4;
    private const XLSX_S_DATA_TEXT = 5;
    private const XLSX_S_DATA_NUM = 6;

    private const AY = ['01'=>'Oca','02'=>'Şub','03'=>'Mar','04'=>'Nis','05'=>'May','06'=>'Haz','07'=>'Tem','08'=>'Ağu','09'=>'Eyl','10'=>'Eki','11'=>'Kas','12'=>'Ara'];

    public function karnesIndir(Request $request)
    {
        $donem_id = $request->query('donem');
        $sube_id = $request->query('sube');

        if (!$donem_id || !$sube_id) {
            return response('Dönem ID ve Şube ID gerekli', 400);
        }

        $donem = Donem::find($donem_id);
        if (!$donem) return response('Dönem bulunamadı', 404);

        $rapor = RaporService::getDonemRaporu($donem_id);
        $subeData = null;

        foreach ($rapor['sube_sonuclari'] as $s) {
            if ($s['sube_id'] == $sube_id) {
                $subeData = $s;
                break;
            }
        }

        if (!$subeData) return response('Şube verisi bulunamadı', 404);

        $kategoriler = $rapor['kategoriler'];
        
        $rows = [];
        $num_cols = 1 + 12 + 5;
        $title = [['v' => 'MÜSİAD — ' . $donem->ad . ' — ' . $subeData['sube_adi'], 's' => self::XLSX_S_TITLE]];
        for ($i = 1; $i < $num_cols; $i++) $title[] = ['v' => '', 's' => self::XLSX_S_TITLE];
        $rows[] = $title;

        $rows[] = [['v' => 'Üye Sayısı: ' . $subeData['uye_sayisi'] . ' · Güncelleme: ' . date('d.m.Y'), 's' => self::XLSX_S_SUB]];

        $header = [['v' => 'Kategori', 's' => self::XLSX_S_HEADER]];
        foreach (self::AY as $k) $header[] = ['v' => $k, 's' => self::XLSX_S_HEADER];
        foreach (['TOPLAM','HEDEF','MAX','PUAN','%'] as $h) $header[] = ['v' => $h, 's' => self::XLSX_S_HEADER];
        $rows[] = $header;

        $gt_toplam = 0; $gt_hedef = 0.0; $gt_max = 0.0; $gt_puan = 0.0;
        foreach ($kategoriler as $kat) {
            $row = [['v' => $kat['ad'], 's' => self::XLSX_S_DATA_TEXT]];
            $yillik = 0;

            foreach (array_keys(self::AY) as $k) {
                $val = (int)($subeData['veriler'][$k][$kat['id']] ?? 0);
                $row[] = ['v' => $val, 's' => self::XLSX_S_DATA_NUM];
                $yillik += $val;
            }

            $scores = $subeData['scores'][$kat['id']] ?? [];
            $hedef = $scores['hedef'] ?? 0;
            $puan = $scores['puan'] ?? 0;
            $puan_max = (float)($kat['puan_max'] ?? 0);
            $basarip = $puan_max > 0 ? min(100, round($puan / $puan_max * 100)) : 0;

            $row[] = ['v' => $yillik ?: 0,      's' => self::XLSX_S_DATA_NUM];
            $row[] = ['v' => (int)$hedef,       's' => self::XLSX_S_DATA_NUM];
            $row[] = ['v' => $puan_max,         's' => self::XLSX_S_DATA_NUM];
            $row[] = ['v' => $puan,             's' => self::XLSX_S_DATA_NUM];
            $row[] = ['v' => $basarip . '%',    's' => self::XLSX_S_DATA_NUM];

            $rows[] = $row;
            
            $gt_toplam += $yillik;
            $gt_hedef += $hedef;
            $gt_max += $puan_max;
            $gt_puan += $puan;
        }

        $gt_basarip = $gt_max > 0 ? min(100, round($gt_puan / $gt_max * 100)) : 0;
        $total = [['v' => 'GENEL TOPLAM', 's' => self::XLSX_S_TOTAL]];
        for ($m = 0; $m < 12; $m++) $total[] = ['v' => '', 's' => self::XLSX_S_TOTAL];
        $total[] = ['v' => $gt_toplam,          's' => self::XLSX_S_TOTAL];
        $total[] = ['v' => (int)$gt_hedef,      's' => self::XLSX_S_TOTAL];
        $total[] = ['v' => round($gt_max,  1),  's' => self::XLSX_S_TOTAL];
        $total[] = ['v' => round($gt_puan, 1),  's' => self::XLSX_S_TOTAL];
        $total[] = ['v' => $gt_basarip . '%',   's' => self::XLSX_S_TOTAL];
        $rows[]  = $total;

        $dosya_adi = 'MUSIAD_' . Str::slug($subeData['sube_adi']) . '_' . date('Ymd') . '.xlsx';
        return ExcelHelper::export([['name' => 'Karne', 'rows' => $rows]], $dosya_adi);
    }

    public function topluIndir(Request $request)
    {
        $donem_id = $request->query('donem');
        if (!$donem_id) return response('Dönem ID gerekli', 400);

        $donem = Donem::find($donem_id);
        if (!$donem) return response('Dönem bulunamadı', 404);

        $rapor = RaporService::getDonemRaporu($donem_id);
        $sheets = [];

        foreach ($rapor['sube_sonuclari'] as $subeData) {
            $rows = [];
            $num_cols = 1 + 12 + 5;
            $title = [['v' => 'MÜSİAD — ' . $donem->ad . ' — ' . $subeData['sube_adi'], 's' => self::XLSX_S_TITLE]];
            for ($i = 1; $i < $num_cols; $i++) $title[] = ['v' => '', 's' => self::XLSX_S_TITLE];
            $rows[] = $title;

            $rows[] = [['v' => 'Üye Sayısı: ' . $subeData['uye_sayisi'] . ' · Güncelleme: ' . date('d.m.Y'), 's' => self::XLSX_S_SUB]];

            $header = [['v' => 'Kategori', 's' => self::XLSX_S_HEADER]];
            foreach (self::AY as $k) $header[] = ['v' => $k, 's' => self::XLSX_S_HEADER];
            foreach (['TOPLAM','HEDEF','MAX','PUAN','%'] as $h) $header[] = ['v' => $h, 's' => self::XLSX_S_HEADER];
            $rows[] = $header;

            $gt_toplam = 0; $gt_hedef = 0.0; $gt_max = 0.0; $gt_puan = 0.0;
            foreach ($rapor['kategoriler'] as $kat) {
                $row = [['v' => $kat['ad'], 's' => self::XLSX_S_DATA_TEXT]];
                $yillik = 0;
                foreach (array_keys(self::AY) as $k) {
                    $val = (int)($subeData['veriler'][$k][$kat['id']] ?? 0);
                    $row[] = ['v' => $val, 's' => self::XLSX_S_DATA_NUM];
                    $yillik += $val;
                }

                $scores = $subeData['scores'][$kat['id']] ?? [];
                $hedef = $scores['hedef'] ?? 0;
                $puan = $scores['puan'] ?? 0;
                $puan_max = (float)($kat['puan_max'] ?? 0);
                $basarip = $puan_max > 0 ? min(100, round($puan / $puan_max * 100)) : 0;

                $row[] = ['v' => $yillik ?: 0,      's' => self::XLSX_S_DATA_NUM];
                $row[] = ['v' => (int)$hedef,       's' => self::XLSX_S_DATA_NUM];
                $row[] = ['v' => $puan_max,         's' => self::XLSX_S_DATA_NUM];
                $row[] = ['v' => $puan,             's' => self::XLSX_S_DATA_NUM];
                $row[] = ['v' => $basarip . '%',    's' => self::XLSX_S_DATA_NUM];
                $rows[] = $row;
                
                $gt_toplam += $yillik; $gt_hedef += $hedef; $gt_max += $puan_max; $gt_puan += $puan;
            }

            $gt_basarip = $gt_max > 0 ? min(100, round($gt_puan / $gt_max * 100)) : 0;
            $total = [['v' => 'GENEL TOPLAM', 's' => self::XLSX_S_TOTAL]];
            for ($m = 0; $m < 12; $m++) $total[] = ['v' => '', 's' => self::XLSX_S_TOTAL];
            $total[] = ['v' => $gt_toplam,          's' => self::XLSX_S_TOTAL];
            $total[] = ['v' => (int)$gt_hedef,      's' => self::XLSX_S_TOTAL];
            $total[] = ['v' => round($gt_max,  1),  's' => self::XLSX_S_TOTAL];
            $total[] = ['v' => round($gt_puan, 1),  's' => self::XLSX_S_TOTAL];
            $total[] = ['v' => $gt_basarip . '%',   's' => self::XLSX_S_TOTAL];
            $rows[]  = $total;

            $sheets[] = ['name' => mb_substr($subeData['sube_adi'], 0, 31), 'rows' => $rows];
        }

        $dosya_adi = 'MUSIAD_Toplu_' . Str::slug($donem->ad) . '_' . date('Ymd') . '.xlsx';
        return ExcelHelper::export($sheets, $dosya_adi);
    }

    public function karsilastirmaIndir(Request $request)
    {
        $donem_id = $request->query('donem');
        $subelerStr = $request->query('subeler');
        $tip = $request->query('tip');
        $kat_id = $request->query('kategori');

        if (!$donem_id || !$subelerStr || !$tip) {
            return response('Eksik parametre', 400);
        }

        $donem = Donem::find($donem_id);
        if (!$donem) return response('Dönem bulunamadı', 404);

        $rapor = RaporService::getDonemRaporu($donem_id);
        
        $subelerParam = explode(',', $subelerStr);
        $secilenSubeler = [];
        foreach ($rapor['sube_sonuclari'] as $s) {
            if (in_array($s['sube_id'], $subelerParam)) {
                $secilenSubeler[] = $s;
            }
        }

        if (empty($secilenSubeler)) return response('Şube bulunamadı', 404);

        $rows = [];
        
        if ($tip === 'kategori') {
            $katInfo = null;
            foreach ($rapor['kategoriler'] as $k) {
                if ($k['id'] == $kat_id) { $katInfo = $k; break; }
            }
            if (!$katInfo) return response('Kategori bulunamadı', 404);

            $title = [['v' => 'KARŞILAŞTIRMA — ' . $katInfo['ad'], 's' => self::XLSX_S_TITLE]];
            $num_cols = count($secilenSubeler) + 1;
            for ($i = 1; $i < $num_cols; $i++) $title[] = ['v' => '', 's' => self::XLSX_S_TITLE];
            $rows[] = $title;

            $header = [['v' => 'Ay', 's' => self::XLSX_S_HEADER]];
            foreach ($secilenSubeler as $s) {
                $header[] = ['v' => $s['sube_adi'], 's' => self::XLSX_S_HEADER];
            }
            $rows[] = $header;

            foreach (self::AY as $ayNum => $ayAd) {
                $row = [['v' => $ayAd, 's' => self::XLSX_S_DATA_TEXT]];
                foreach ($secilenSubeler as $s) {
                    $val = (int)($s['veriler'][$ayNum][$katInfo['id']] ?? 0);
                    $row[] = ['v' => $val, 's' => self::XLSX_S_DATA_NUM];
                }
                $rows[] = $row;
            }

            $totRow = [['v' => 'TOPLAM', 's' => self::XLSX_S_TOTAL]];
            foreach ($secilenSubeler as $s) {
                $tot = $s['scores'][$katInfo['id']]['yillik'] ?? 0;
                $totRow[] = ['v' => $tot, 's' => self::XLSX_S_TOTAL];
            }
            $rows[] = $totRow;

        } else {
            $title = [['v' => 'GENEL KARŞILAŞTIRMA — ' . $donem->ad, 's' => self::XLSX_S_TITLE]];
            $num_cols = count($secilenSubeler) + 1;
            for ($i = 1; $i < $num_cols; $i++) $title[] = ['v' => '', 's' => self::XLSX_S_TITLE];
            $rows[] = $title;

            $header = [['v' => 'Kategori', 's' => self::XLSX_S_HEADER]];
            foreach ($secilenSubeler as $s) {
                $header[] = ['v' => $s['sube_adi'], 's' => self::XLSX_S_HEADER];
            }
            $rows[] = $header;

            foreach ($rapor['kategoriler'] as $kat) {
                $row = [['v' => $kat['ad'], 's' => self::XLSX_S_DATA_TEXT]];
                foreach ($secilenSubeler as $s) {
                    $puan = $s['scores'][$kat['id']]['puan'] ?? 0;
                    $row[] = ['v' => $puan, 's' => self::XLSX_S_DATA_NUM];
                }
                $rows[] = $row;
            }

            $totRow = [['v' => 'GENEL TOPLAM', 's' => self::XLSX_S_TOTAL]];
            foreach ($secilenSubeler as $s) {
                $totRow[] = ['v' => $s['toplam'], 's' => self::XLSX_S_TOTAL];
            }
            $rows[] = $totRow;
        }

        $dosya_adi = 'Karsilastirma_' . date('Ymd_His') . '.xlsx';
        return ExcelHelper::export([['name' => 'Karşılaştırma', 'rows' => $rows]], $dosya_adi);
    }
}
