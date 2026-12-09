@extends('layouts.app')

@section('title', 'Riwayat Makanan - FoodSave')

@php
    $fmt = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', '.'), '0'), ',');
@endphp

@section('content')
    <section class="card mb-6 px-6 py-6">
        <h1 class="text-xl font-bold tracking-wide sm:text-2xl">Riwayat Makanan</h1>
        <p class="text-sm tracking-wide sm:text-base">Lihat makanan yang sudah dikonsumsi dan terbuang</p>
    </section>

    <section class="mb-8 grid gap-3 sm:grid-cols-3 sm:gap-5">
        <div class="card flex flex-col items-center justify-center px-4 py-6 text-center text-brand-green sm:h-40">
            <div class="text-4xl font-extrabold leading-none sm:text-5xl">{{ $fmt($percent) }}%</div>
            <div class="mt-2 text-sm font-semibold sm:text-base">Persentase Terselamatkan</div>
            @if ($delta !== null)
                <div class="mt-1 text-xs {{ $delta < 0 ? 'text-brand-red' : '' }}">{{ $delta >= 0 ? '+' : '' }}{{ $fmt($delta) }} % dari bulan lalu</div>
            @endif
        </div>
        <div class="card flex flex-col items-center justify-center px-4 py-6 text-center sm:h-40">
            <div class="font-extrabold leading-none"><span class="text-4xl sm:text-5xl">{{ $consumed }}</span> <span class="text-2xl font-semibold sm:text-3xl">Item</span></div>
            <div class="mt-2 text-sm font-semibold sm:text-base">Telah Dikonsumsi</div>
        </div>
        <div class="card flex flex-col items-center justify-center px-4 py-6 text-center text-brand-red sm:h-40">
            <div class="font-extrabold leading-none"><span class="text-4xl sm:text-5xl">{{ $wasted }}</span> <span class="text-2xl font-semibold sm:text-3xl">Item</span></div>
            <div class="mt-2 text-sm font-semibold sm:text-base">Telah Terbuang</div>
        </div>
    </section>

    <form method="GET" action="{{ route('riwayat') }}" class="mb-6 flex flex-col gap-3 md:flex-row md:items-center">
        <label class="relative flex-1">
            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 fill-neutral-500" viewBox="0 0 24 24"><path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9Z"/></svg>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari makanan..."
                   class="h-9 w-full rounded-full border-0 bg-cream-200 pl-9 pr-4 text-sm shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] outline-none focus:ring-2 focus:ring-brand-orange md:max-w-md">
        </label>
        <div class="grid grid-cols-2 gap-3 md:flex">
            <select name="status" onchange="this.form.submit()" aria-label="Status"
                    class="card h-9 cursor-pointer rounded-full border-0 py-0 pl-4 pr-9 text-sm font-medium outline-none focus:ring-2 focus:ring-brand-orange md:w-48">
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>Status: {{ $label }}</option>
                @endforeach
            </select>
            <select name="range" onchange="this.form.submit()" aria-label="Rentang"
                    class="card h-9 cursor-pointer rounded-full border-0 py-0 pl-4 pr-9 text-sm font-medium outline-none focus:ring-2 focus:ring-brand-orange md:w-52">
                @foreach ($ranges as $key => $label)
                    <option value="{{ $key }}" @selected($range === $key)>Rentang: {{ $label }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="hidden grid-cols-[1.4fr_1fr_1.3fr_.9fr_1.1fr] px-2 pb-4 text-center text-base font-semibold md:grid">
        <div>Nama Makanan</div><div>Kategori</div><div>Tanggal Selesai</div><div>Jumlah Habis</div><div>Status Dikonsumsi</div>
    </div>

    <div class="space-y-3">
        @forelse ($foods as $food)
            <div class="card grid grid-cols-2 items-center gap-2 p-4 text-sm md:grid-cols-[1.4fr_1fr_1.3fr_.9fr_1.1fr] md:gap-0 md:py-5 md:text-center md:text-base">
                <div class="font-semibold md:pl-4">{{ $food->name }}</div>
                <div class="text-right md:text-center">{{ $food->category }}</div>
                <div>{{ $food->finished_at->locale('id')->translatedFormat('d F Y') }}</div>
                <div class="text-right md:text-center"><span class="md:hidden">Jumlah: </span>{{ $food->quantity }}</div>
                <div class="col-span-2 md:col-span-1">
                    @if ($food->status === 'terbuang')
                        <span class="inline-block rounded-full bg-[#e48a8a] px-4 py-0.5 text-xs font-medium text-[#b5101a] shadow sm:text-sm">Terbuang</span>
                    @else
                        <span class="inline-block rounded-full bg-[#a8e3a0] px-4 py-0.5 text-xs font-medium text-[#1d7a18] shadow sm:text-sm">Dikonsumsi</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-neutral-500">Belum ada riwayat makanan pada rentang ini.</div>
        @endforelse
    </div>

    <section class="card mt-6 flex items-center gap-4 px-5 py-5">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-cream-100 shadow-soft">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="#9a3f06"><path d="M7 2h10v6l-3 3h-4L7 8V2Zm2 2v3.2L10.8 9h2.4L15 7.2V4H9Zm3 9 1.5 3 3.3.5-2.4 2.3.6 3.2-3-1.6-3 1.6.6-3.2-2.4-2.3 3.3-.5L12 13Z"/></svg>
        </span>
        <div>
            <p class="text-sm font-medium sm:text-base">Persentase Makanan Yang Terselamatkan: <span class="font-bold text-brand-green">{{ $fmt($percent) }}%</span></p>
            <p class="text-xs sm:text-sm">Kamu telah menyelamatkan hingga <span class="text-brand-green">{{ $fmt($percent) }}%</span> makanan yang tidak terbuang. Tingkatkan terus pencapaianmu!</p>
        </div>
    </section>

    <div class="mt-6 flex flex-col items-center justify-between gap-4 px-2 sm:flex-row sm:px-8">
        <p class="text-sm sm:text-base">Menampilkan <b>{{ $foods->firstItem() ?? 0 }}-{{ $foods->lastItem() ?? 0 }}</b> dari <b>{{ $foods->total() }}</b> Riwayat Makanan</p>
        @if ($foods->hasPages())
            @php $pageBtn = 'grid h-9 w-12 place-items-center rounded-xl text-lg font-bold shadow-btn sm:w-16'; @endphp
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3">
                @foreach ($foods->getUrlRange(1, $foods->lastPage()) as $page => $url)
                    @if ($page === $foods->currentPage())
                        <span class="{{ $pageBtn }} bg-brand-orange">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $pageBtn }} bg-white hover:bg-cream-200">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($foods->hasMorePages())
                    <a href="{{ $foods->nextPageUrl() }}" aria-label="Berikutnya" class="{{ $pageBtn }} bg-white hover:bg-cream-200">&rarr;</a>
                @endif
            </div>
        @endif
    </div>
@endsection
