<?php

return [
    // Birim kodu => ekranda görünen ad
    'labels' => [
        'teskilatlanma' => 'Teşkilatlanma',
        'dis_iliskiler' => 'Dış İlişkiler',
        'genc_musiad'   => 'Genç MÜSİAD',
    ],

    /*
     | Birim kodu => bcrypt parola hash'i.
     | Varsayılan hash'ler geçici parola "2026" içindir — PRODÜKSİYONDA MUTLAKA DEĞİŞTİRİN.
     | Yeni hash üretmek için:  php artisan tinker  ->  Hash::make('yeni-parola')
     | Ürettiğiniz hash'i .env'e TEK TIRNAK içinde ekleyin (dotenv $ karakterini yorumlamasın):
     |   BIRIM_SIFRE_TESKILATLANMA='$2y$12$...'
    */
    'sifreler' => [
        'teskilatlanma' => env('BIRIM_SIFRE_TESKILATLANMA', '$2y$12$EbXaaogjHmY5haH1QaKshuKQESixnu62lN.5Q65nuI2QwiJqSjP7O'),
        'dis_iliskiler' => env('BIRIM_SIFRE_DIS_ILISKILER', '$2y$12$EbXaaogjHmY5haH1QaKshuKQESixnu62lN.5Q65nuI2QwiJqSjP7O'),
        'genc_musiad'   => env('BIRIM_SIFRE_GENC_MUSIAD',   '$2y$12$EbXaaogjHmY5haH1QaKshuKQESixnu62lN.5Q65nuI2QwiJqSjP7O'),
    ],

    // Oturum zaman aşımı (saniye). 0 = kapalı. Varsayılan 2 saat.
    'session_timeout' => (int) env('BIRIM_SESSION_TIMEOUT', 7200),
];
