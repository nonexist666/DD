<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paket Undangan Default
    |--------------------------------------------------------------------------
    |
    | Paket yang dipakai ketika data paket tidak valid atau tidak tersedia.
    |
    */

    'default' => env('INVITATION_DEFAULT_PACKAGE', 'pro'),

    /*
    |--------------------------------------------------------------------------
    | Definisi Paket & Fitur
    |--------------------------------------------------------------------------
    |
    | Satu-satunya sumber kebenaran untuk fitur dan batas setiap paket.
    | Nilai limit `null` berarti tanpa batas.
    |
    */

    'options' => [

        'hemat' => [
            'label' => 'Hemat',
            'description' => 'Dasar dan 1 acara',
            'features' => [
                'events' => true,
                'love_story' => false,
                'gallery' => false,
                'digital_wallet' => false,
                'rsvp' => true,
                'wishes' => true,
            ],
            'limits' => [
                'events' => 1,
                'love_stories' => 0,
                'gallery_photos' => 0,
                'digital_wallets' => 0,
            ],
        ],

        'pro' => [
            'label' => 'Pro',
            'description' => 'Multi acara, cerita cinta, galeri, dompet digital',
            'features' => [
                'events' => true,
                'love_story' => true,
                'gallery' => true,
                'digital_wallet' => true,
                'rsvp' => true,
                'wishes' => true,
            ],
            'limits' => [
                'events' => null,
                'love_stories' => 10,
                'gallery_photos' => 10,
                'digital_wallets' => 5,
            ],
        ],

        'unlimited' => [
            'label' => 'Unlimited',
            'description' => 'Semua fitur lengkap tanpa batas',
            'features' => [
                'events' => true,
                'love_story' => true,
                'gallery' => true,
                'digital_wallet' => true,
                'rsvp' => true,
                'wishes' => true,
            ],
            'limits' => [
                'events' => null,
                'love_stories' => null,
                'gallery_photos' => null,
                'digital_wallets' => null,
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Label Fitur
    |--------------------------------------------------------------------------
    |
    | Dipakai untuk menampilkan ringkasan fitur di halaman customer.
    |
    */

    'feature_labels' => [
        'events' => 'Jadwal Acara',
        'love_story' => 'Kisah Cinta',
        'gallery' => 'Galeri Foto',
        'digital_wallet' => 'Dompet Digital',
        'rsvp' => 'RSVP',
        'wishes' => 'Ucapan & Doa',
    ],

    /*
    |--------------------------------------------------------------------------
    | Label Limit
    |--------------------------------------------------------------------------
    */

    'limit_labels' => [
        'events' => 'Acara',
        'love_stories' => 'Kisah cinta',
        'gallery_photos' => 'Foto galeri',
        'digital_wallets' => 'Dompet digital',
    ],

];
