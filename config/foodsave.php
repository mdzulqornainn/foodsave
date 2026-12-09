<?php

return [
    // true = isi data dummy (pengguna & makanan contoh, semua password 12345678) walau di produksi
    'seed_demo' => (bool) env('SEED_DEMO', false),

    // Akun admin pertama di server produksi (dipakai DatabaseSeeder)
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
