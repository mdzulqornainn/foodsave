<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - FoodSave</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-b from-[#fdeccb] to-[#fde0a0] p-4 font-sans">
    @php
        $input = 'h-10 w-full rounded-full border-0 bg-[#fdf4e6] px-4 text-sm shadow-inset outline-none focus:ring-2 focus:ring-brand-orange';
    @endphp
    <form method="POST" action="{{ route('register.post') }}"
          class="flex w-full max-w-md flex-col rounded-3xl bg-gradient-to-b from-[#fff0d6] to-[#feeac4] px-6 py-10 shadow-card sm:px-12">
        @csrf
        <div class="text-center">
            <h1 class="text-4xl font-semibold tracking-tight text-[#2f2a24] sm:text-5xl">FoodSave</h1>
            <p class="mt-1 text-sm text-[#2f2a24]">Sistem Manajemen Persediaan Makanan Anak Kost</p>
        </div>

        <h2 class="mb-4 mt-6 text-center text-2xl font-medium">Registrasi</h2>

        <div class="mb-3">
            <label for="name" class="mb-2 block text-sm">Nama</label>
            <input id="name" name="name" value="{{ old('name') }}" required autofocus maxlength="100" autocomplete="name" class="{{ $input }}">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="mb-2 block text-sm">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="{{ $input }}">
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="mb-2 block text-sm">Password</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" class="{{ $input }}">
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="mb-2 block text-sm">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password" class="{{ $input }}">
        </div>

        <div class="mt-8 text-center">
            <p class="mb-3 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="underline hover:text-brand-brown">Masuk disini</a></p>
            <button type="submit"
                    class="h-10 w-full max-w-xs rounded-full bg-brand-orange text-lg font-bold tracking-wide text-white shadow-btn transition hover:bg-[#ee9200] active:translate-y-0.5">
                Daftar
            </button>
        </div>
    </form>
</body>
</html>
