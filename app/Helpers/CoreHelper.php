<?php

namespace App\Helpers;

class CoreHelper
{
    public static function getUlkeler()
    {
        return ['Türkiye', 'Almanya', 'Fransa', 'İngiltere', 'İtalya', 'İspanya', 'Hollanda', 'Belçika', 'Avusturya', 'İsviçre', 'Polonya', 'Çekya', 'Macaristan', 'Romanya', 'Bulgaristan', 'Yunanistan', 'Portekiz', 'İsveç', 'Norveç', 'Danimarka', 'Finlandiya', 'Lüksemburg', 'Malta', 'Kıbrıs', 'ABD', 'Kanada', 'Meksika', 'Brezilya', 'Arjantin', 'Şili', 'Kolombiya', 'Peru', 'Venezüela', 'Avustralya', 'Yeni Zelanda', 'Japonya', 'Güney Kore', 'Çin', 'Hindistan', 'Tayland', 'Malezya', 'Singapur', 'Endonezya', 'Filipinler', 'Vietnam', 'Bangladeş', 'Pakistan'];
    }

    public static function getDunyaVerisi()
    {
        return [
            'Türkiye' => ['şehirler' => ['Ankara', 'İstanbul', 'İzmir', 'Bursa', 'Antalya', 'Konya', 'Gaziantep', 'Kayseri', 'Samsun', 'Trabzon', 'Rize', 'Adana', 'Mersin', 'Diyarbakır', 'Şanlıurfa', 'Van', 'Erzurum', 'Malatya', 'Ağrı', 'Kars', 'Balıkesir', 'Manisa', 'Eskişehir', 'Aydın', 'Muğla', 'Denizli', 'Isparta', 'Burdur', 'Afyon', 'Kütahya', 'Bilecik', 'Sakarya', 'Düzce', 'Bolu', 'Kastamonu', 'Sinop', 'Ordu', 'Giresun', 'Artvin', 'Gümüşhane', 'Bayburt', 'Erzincan', 'Tunceli', 'Adıyaman', 'Kahramanmaraş', 'Hatay']],
            'Almanya' => ['şehirler' => ['Berlin', 'Münih', 'Hamburg', 'Köln', 'Frankfurt', 'Düsseldorf', 'Stuttgart', 'Dortmund', 'Essen', 'Hannover']],
            'Fransa' => ['şehirler' => ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Nice', 'Nantes', 'Strasbourg', 'Montpellier', 'Bordeaux', 'Lille']],
            'İngiltere' => ['şehirler' => ['Londra', 'Manchester', 'Birmingham', 'Leeds', 'Glasgow', 'Liverpool', 'Bristol', 'York', 'Oxford', 'Cambridge']],
            'ABD' => ['şehirler' => ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia']],
            // Add others as needed or keep it minimal
        ];
    }

    public static function getIlIlceler()
    {
        $path = base_path('data/il_ilceler.json');
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?: [];
        }
        return [];
    }

    public static function getTrSehirKoordinatlari()
    {
        return [
            'adana' => ['lat' => 36.9909, 'lng' => 35.3213, 'ad' => 'Adana'],
            'adiyaman' => ['lat' => 37.7648, 'lng' => 38.2761, 'ad' => 'Adıyaman'],
            'afyon' => ['lat' => 38.7507, 'lng' => 30.5567, 'ad' => 'Afyon'],
            'agri' => ['lat' => 39.7191, 'lng' => 43.0503, 'ad' => 'Ağrı'],
            'amasya' => ['lat' => 40.6415, 'lng' => 35.8277, 'ad' => 'Amasya'],
            'ankara' => ['lat' => 39.9334, 'lng' => 32.8597, 'ad' => 'Ankara'],
            'antalya' => ['lat' => 36.9024, 'lng' => 30.7139, 'ad' => 'Antalya'],
            'ardahan' => ['lat' => 41.1107, 'lng' => 42.7022, 'ad' => 'Ardahan'],
            'artvin' => ['lat' => 41.1828, 'lng' => 41.8328, 'ad' => 'Artvin'],
            'aydin' => ['lat' => 37.8447, 'lng' => 27.8469, 'ad' => 'Aydın'],
            'balikesir' => ['lat' => 39.6484, 'lng' => 27.9864, 'ad' => 'Balıkesir'],
            'bartin' => ['lat' => 41.6386, 'lng' => 32.3374, 'ad' => 'Bartın'],
            'batman' => ['lat' => 37.8842, 'lng' => 41.1356, 'ad' => 'Batman'],
            'bayburt' => ['lat' => 40.5077, 'lng' => 40.2269, 'ad' => 'Bayburt'],
            'bilecik' => ['lat' => 40.1390, 'lng' => 29.9796, 'ad' => 'Bilecik'],
            'bingol' => ['lat' => 38.8856, 'lng' => 40.4980, 'ad' => 'Bingöl'],
            'bitlis' => ['lat' => 38.3915, 'lng' => 42.1118, 'ad' => 'Bitlis'],
            'bolu' => ['lat' => 40.7365, 'lng' => 31.6007, 'ad' => 'Bolu'],
            'burdur' => ['lat' => 37.7208, 'lng' => 29.7833, 'ad' => 'Burdur'],
            'bursa' => ['lat' => 40.1826, 'lng' => 29.0669, 'ad' => 'Bursa'],
            'canakkale' => ['lat' => 40.1553, 'lng' => 26.4086, 'ad' => 'Çanakkale'],
            'cankiri' => ['lat' => 40.6039, 'lng' => 33.6136, 'ad' => 'Çankırı'],
            'corum' => ['lat' => 40.5506, 'lng' => 34.9469, 'ad' => 'Çorum'],
            'denizli' => ['lat' => 37.7744, 'lng' => 29.0865, 'ad' => 'Denizli'],
            'diyarbakir' => ['lat' => 37.9144, 'lng' => 40.2306, 'ad' => 'Diyarbakır'],
            'duzce' => ['lat' => 40.8438, 'lng' => 31.3546, 'ad' => 'Düzce'],
            'edirne' => ['lat' => 41.1295, 'lng' => 26.5562, 'ad' => 'Edirne'],
            'elazig' => ['lat' => 38.6810, 'lng' => 39.2264, 'ad' => 'Elazığ'],
            'erzincan' => ['lat' => 39.7464, 'lng' => 39.5006, 'ad' => 'Erzincan'],
            'erzurum' => ['lat' => 39.9047, 'lng' => 41.2679, 'ad' => 'Erzurum'],
            'eskisehir' => ['lat' => 39.7667, 'lng' => 30.5256, 'ad' => 'Eskişehir'],
            'gaziantep' => ['lat' => 37.0604, 'lng' => 37.3861, 'ad' => 'Gaziantep'],
            'giresun' => ['lat' => 40.9128, 'lng' => 38.6355, 'ad' => 'Giresun'],
            'gumushane' => ['lat' => 40.4577, 'lng' => 39.4817, 'ad' => 'Gümüşhane'],
            'hakkari' => ['lat' => 37.5744, 'lng' => 43.7383, 'ad' => 'Hakkari'],
            'hatay' => ['lat' => 36.4018, 'lng' => 36.3557, 'ad' => 'Hatay'],
            'istanbul' => ['lat' => 41.0082, 'lng' => 28.9784, 'ad' => 'İstanbul'],
            'izmir' => ['lat' => 38.4161, 'lng' => 27.1415, 'ad' => 'İzmir'],
            'kahramanmaras' => ['lat' => 37.5808, 'lng' => 36.9273, 'ad' => 'Kahramanmaraş'],
            'karabuk' => ['lat' => 41.2069, 'lng' => 32.6204, 'ad' => 'Karabük'],
            'karaman' => ['lat' => 37.1832, 'lng' => 33.2287, 'ad' => 'Karaman'],
            'kars' => ['lat' => 40.6159, 'lng' => 43.0975, 'ad' => 'Kars'],
            'kastamonu' => ['lat' => 41.3887, 'lng' => 33.7827, 'ad' => 'Kastamonu'],
            'kayseri' => ['lat' => 38.7312, 'lng' => 35.4787, 'ad' => 'Kayseri'],
            'kilis' => ['lat' => 36.7184, 'lng' => 37.1212, 'ad' => 'Kilis'],
            'kirikkale' => ['lat' => 39.1458, 'lng' => 33.5007, 'ad' => 'Kırıkkale'],
            'kirklareli' => ['lat' => 41.7384, 'lng' => 27.2259, 'ad' => 'Kırklareli'],
            'kirsehir' => ['lat' => 39.1425, 'lng' => 34.1709, 'ad' => 'Kırşehir'],
            'kocaeli' => ['lat' => 40.8626, 'lng' => 29.8829, 'ad' => 'Kocaeli'],
            'konya' => ['lat' => 37.8765, 'lng' => 32.5265, 'ad' => 'Konya'],
            'kutahya' => ['lat' => 39.4167, 'lng' => 29.9833, 'ad' => 'Kütahya'],
            'mardin' => ['lat' => 37.3088, 'lng' => 40.7345, 'ad' => 'Mardin'],
            'mersin' => ['lat' => 36.7465, 'lng' => 34.6152, 'ad' => 'Mersin'],
            'muğla' => ['lat' => 37.2150, 'lng' => 28.3636, 'ad' => 'Muğla'],
            'mus' => ['lat' => 38.7433, 'lng' => 41.5063, 'ad' => 'Muş'],
            'nevsehir' => ['lat' => 38.6939, 'lng' => 34.7146, 'ad' => 'Nevşehir'],
            'nigde' => ['lat' => 37.9667, 'lng' => 34.6833, 'ad' => 'Niğde'],
            'ordu' => ['lat' => 40.9839, 'lng' => 37.2794, 'ad' => 'Ordu'],
            'osmaniye' => ['lat' => 37.0707, 'lng' => 36.2520, 'ad' => 'Osmaniye'],
            'rize' => ['lat' => 41.0201, 'lng' => 40.5001, 'ad' => 'Rize'],
            'samsun' => ['lat' => 41.2867, 'lng' => 36.3333, 'ad' => 'Samsun'],
            'siirt' => ['lat' => 37.9333, 'lng' => 41.9333, 'ad' => 'Siirt'],
            'sinop' => ['lat' => 42.0260, 'lng' => 35.1533, 'ad' => 'Sinop'],
            'sivas' => ['lat' => 39.7494, 'lng' => 36.4915, 'ad' => 'Sivas'],
            'tokat' => ['lat' => 40.3167, 'lng' => 36.5500, 'ad' => 'Tokat'],
            'trabzon' => ['lat' => 40.9428, 'lng' => 39.7667, 'ad' => 'Trabzon'],
            'tunceli' => ['lat' => 39.3333, 'lng' => 39.3333, 'ad' => 'Tunceli'],
            'usak' => ['lat' => 38.6829, 'lng' => 29.4050, 'ad' => 'Uşak'],
            'van' => ['lat' => 37.5743, 'lng' => 42.7597, 'ad' => 'Van'],
            'yalova' => ['lat' => 40.6500, 'lng' => 29.2667, 'ad' => 'Yalova'],
            'yozgat' => ['lat' => 39.8200, 'lng' => 34.8044, 'ad' => 'Yozgat'],
            'zonguldak' => ['lat' => 41.4564, 'lng' => 31.7992, 'ad' => 'Zonguldak'],
        ];
    }
}
