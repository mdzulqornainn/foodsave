<?php

return [
    // Akun admin pertama di server produksi (dipakai DatabaseSeeder)
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
