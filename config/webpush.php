<?php

return [
    'public_key' => env('VAPID_PUBLIC_KEY'),
    'private_key' => env('VAPID_PRIVATE_KEY'),
    'subject' => env('VAPID_SUBJECT', 'mailto:admin@foodsave.test'),
    // Windows: PHP butuh lokasi openssl.cnf untuk membuat kunci enkripsi notifikasi
    'openssl_conf' => env('WEBPUSH_OPENSSL_CONF'),
    // Jam pengiriman pengingat (H-3 dan H-1 sebelum kadaluwarsa)
    'send_at' => ['07:00', '12:00', '18:00'],
];
