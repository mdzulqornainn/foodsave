<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FoodSave')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto+Mono:wght@700&display=swap" rel="stylesheet">
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-50 font-sans text-neutral-900">
<div class="mx-auto max-w-6xl px-3 py-4 sm:px-6 sm:py-6">
    <nav class="card mb-6 flex flex-wrap items-center justify-between gap-3 px-5 py-3 sm:px-7">
        <a href="{{ route('dashboard') }}" class="text-2xl font-semibold tracking-tight text-brand-brown">FoodSave</a>

        {{-- Menu hanya untuk pengguna biasa; admin tidak memakai menu ini --}}
        @unless (auth()->user()->is_admin)
        <div class="order-3 grid w-full grid-cols-3 gap-1 rounded-full bg-brand-orange p-1 shadow-[3px_4px_6px_rgba(0,0,0,.25)] md:order-none md:w-auto">
            @foreach (['pengingat' => 'Pengingat', 'persediaan' => 'Persediaan', 'riwayat' => 'Riwayat'] as $route => $label)
                <a href="{{ route($route) }}"
                   class="rounded-full px-3 py-1.5 text-center text-xs font-bold tracking-wider text-white transition sm:px-6 sm:text-sm
                          {{ request()->routeIs($route)
                              ? 'bg-[#d65f33] shadow-[inset_0_2px_4px_rgba(0,0,0,.3)]'
                              : 'hover:bg-[#d65f33]/60' }}">{{ $label }}</a>
            @endforeach
        </div>
        @endunless

        <div class="flex items-center gap-2 text-sm font-bold">
            <button type="button" data-modal-open="profile-modal" class="flex items-center gap-2 rounded-full pr-2 transition hover:bg-cream-200" title="Lihat profil">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="#555"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 4a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm0 14a8 8 0 0 1-6.2-2.96C7.2 15.2 9.5 14.5 12 14.5s4.8.7 6.2 2.54A8 8 0 0 1 12 20Z"/></svg>
            <span>{{ auth()->user()->name }}</span>
            </button>
            <span class="h-5 w-px bg-neutral-700"></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="font-semibold text-neutral-600 hover:text-brand-red">Keluar</button>
            </form>
        </div>
    </nav>

    @if (session('info'))
        <div class="mb-4 rounded-xl border-l-4 border-brand-orange bg-[#fff3d9] px-4 py-3 text-sm">{{ session('info') }}</div>
    @endif
    @if (session('success'))
        <div class="mb-4 rounded-xl border-l-4 border-brand-green bg-[#ecf8e8] px-4 py-3 text-sm">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<x-confirm-delete />
<x-profile-modal />
@if (session('popup'))
    <x-alert-modal :message="session('popup')" open />
@endif
@stack('scripts')
</body>
</html>
