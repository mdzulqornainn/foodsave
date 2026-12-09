{{-- Agar FoodSave bisa di-install seperti aplikasi (PWA) --}}
<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="#f99a00">
<link rel="icon" type="image/png" href="/icons/icon-192.png">
<link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="FoodSave">
<meta name="vapid-public-key" content="{{ config('webpush.public_key') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
