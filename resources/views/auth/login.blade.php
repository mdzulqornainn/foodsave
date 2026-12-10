<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodSave</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@700&display=swap" rel="stylesheet">
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-b from-[#fdeccb] to-[#fde0a0] p-4 font-sans">
    <form method="POST" action="{{ route('login.post') }}"
          class="flex w-full max-w-md flex-col rounded-3xl bg-gradient-to-b from-[#fff0d6] to-[#feeac4] px-6 py-10 shadow-[-4px_-4px_12px_rgba(255,255,255,.6),8px_10px_10px_rgba(120,100,60,.45)] sm:min-h-[560px] sm:px-12">
        @csrf
        <div class="text-center">
            <h1 class="text-4xl font-semibold tracking-tight text-[#2f2a24] sm:text-5xl">FoodSave</h1>
            <p class="mt-1 text-sm text-[#2f2a24]">Sistem Manajemen Persediaan Makanan Anak Kost</p>
        </div>

        <h2 class="mb-5 mt-8 text-center text-2xl font-medium">Login</h2>

        @if (session('info'))
            <div class="mb-4 rounded-lg border-l-4 border-brand-orange bg-[#fff6e0] px-3 py-2 text-sm">{{ session('info') }}</div>
        @endif

        <div class="mb-4">
            <label for="email" class="mb-2 block text-sm">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="h-10 w-full rounded-full border-0 bg-[#fdf4e6] px-4 text-sm shadow-inset outline-none focus:ring-2 focus:ring-brand-orange">
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="mb-2 block text-sm">Password</label>
            <input type="password" id="password" name="password" required
                   class="h-10 w-full rounded-full border-0 bg-[#fdf4e6] px-4 text-sm shadow-inset outline-none focus:ring-2 focus:ring-brand-orange">
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-10 text-center sm:mt-auto">
            <p class="mb-3 text-sm">Belum punya akun? <a href="{{ route('register') }}" class="underline underline-offset-2 hover:text-brand-orange">Daftar disini</a></p>
            <button type="submit"
                    class="h-10 w-full max-w-xs rounded-full bg-[#f99a00] text-lg font-bold tracking-wide text-white transition hover:bg-[#ee9200] active:translate-y-0.5">
                Login
            </button>
        </div>
    </form>
</body>
</html>
