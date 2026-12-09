@extends('layouts.app')

@section('title', 'Pengingat Kadaluwarsa - FoodSave')

@section('content')
    <section class="card mb-6 px-6 py-6">
        <h1 class="text-xl font-bold tracking-wide sm:text-2xl">Pengingat Kadaluwarsa</h1>
        <p class="text-sm tracking-wide sm:text-base">Pantau makanan yang harus segera dihabiskan</p>
    </section>

    <section class="mb-8 grid gap-3 sm:grid-cols-3 sm:gap-5">
        @foreach ($groups as $group)
            <div class="card flex flex-col items-center justify-center px-4 py-6 text-center sm:h-40">
                <div class="text-4xl font-extrabold leading-none sm:text-5xl {{ $group['color'] }}">{{ $group['count'] }}</div>
                <div class="mt-2 text-sm font-semibold sm:text-base {{ $group['color'] }}">{{ $group['label'] }}</div>
                <div class="mt-1 truncate text-xs text-neutral-700">{{ $group['names'] ?: 'Tidak ada' }}</div>
            </div>
        @endforeach
    </section>

    <section class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h2 class="text-lg font-semibold sm:text-xl">Daftar Makanan Mendekati Kadaluwarsa</h2>
            <p class="text-sm sm:text-base">Diurutkan berdasarkan Prioritas hari kadaluwarsa terdekat</p>
        </div>
        <form method="GET" action="{{ route('pengingat') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <label class="relative">
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 fill-neutral-500" viewBox="0 0 24 24"><path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9Z"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari makanan..."
                       class="h-9 w-full rounded-full border-0 bg-cream-200 pl-9 pr-4 text-sm shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] outline-none focus:ring-2 focus:ring-brand-orange sm:w-64">
            </label>
            <input type="hidden" name="sort" value="{{ $sort }}">
            <a href="{{ route('pengingat', ['q' => $search ?: null, 'sort' => $sort === 'asc' ? 'desc' : 'asc']) }}"
               class="card flex h-9 items-center justify-center gap-2 rounded-full px-4 text-sm font-medium" title="Ubah urutan">
                <svg class="h-4 w-4 fill-brand-orange" viewBox="0 0 24 24"><path d="M3 6h18v2H3zm4 5h10v2H7zm4 5h2v2h-2z"/></svg>
                Tanggal Kadaluwarsa {{ $sort === 'asc' ? '↑' : '↓' }}
            </a>
        </form>
    </section>

    <div class="hidden grid-cols-[1.4fr_1fr_1.3fr_.9fr_1fr] px-2 pb-4 text-center text-base font-semibold md:grid">
        <div>Nama Makanan</div><div>Tempat Penyimpanan</div><div>Tanggal Kadaluwarsa</div><div>Sisa Hari</div><div>Tindakan Cepat</div>
    </div>

    <div class="space-y-3">
        @forelse ($foods as $food)
            @php
                $days = $food->days_left;
                [$badgeText, $badgeClass] = match (true) {
                    $days < 0 => ['Sudah Lewat', 'bg-neutral-300 text-neutral-700'],
                    $days === 0 => ['Hari Ini', 'bg-[#e48a8a] text-[#b5101a]'],
                    $days <= 1 => ['1 Hari Lagi', 'bg-[#e48a8a] text-[#b5101a]'],
                    $days <= 3 => ["{$days} Hari Lagi", 'bg-[#ecec9a] text-[#8a8a10]'],
                    default => ["{$days} Hari Lagi", 'bg-[#a8e3a0] text-[#1d7a18]'],
                };
            @endphp
            <div class="card grid grid-cols-2 items-center gap-2 p-4 text-sm md:grid-cols-[1.4fr_1fr_1.3fr_.9fr_1fr] md:gap-0 md:py-4 md:text-base">
                <div class="col-span-2 font-semibold md:col-span-1 md:pl-4">{{ $food->name }}</div>
                <div class="md:text-center">{{ $food->storage_location }}</div>
                <div class="flex items-center justify-end gap-2 md:justify-center">
                    <svg class="h-4 w-4 fill-neutral-900" viewBox="0 0 24 24"><path d="M7 2h2v2h6V2h2v2h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3V2Zm-2 8v9h14v-9H5Zm2 2h2v2H7v-2Zm4 0h2v2h-2v-2Zm4 0h2v2h-2v-2Z"/></svg>
                    {{ $food->expiry_date->locale('id')->translatedFormat('d F Y') }}
                </div>
                <div class="md:text-center">
                    <span class="inline-block rounded-full px-3 py-0.5 text-xs font-medium shadow sm:text-sm {{ $badgeClass }}">{{ $badgeText }}</span>
                </div>
                <div class="flex flex-col items-end gap-2 md:items-center">
                    <form method="POST" action="{{ route('pengingat.eaten', $food) }}">
                        @csrf @method('PATCH')
                        <button class="flex w-32 items-center gap-1.5 rounded-md bg-cream-100 px-2 py-1 text-xs font-semibold text-[#1d7a18] shadow-[2px_2px_4px_rgba(0,0,0,.12),-2px_-2px_4px_#fff] hover:bg-[#ecf8e8]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                            Tandai Dimakan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('pengingat.snooze', $food) }}">
                        @csrf @method('PATCH')
                        <button class="flex w-32 items-center gap-1.5 rounded-md bg-cream-100 px-2 py-1 text-xs font-semibold text-neutral-800 shadow-[2px_2px_4px_rgba(0,0,0,.12),-2px_-2px_4px_#fff] hover:bg-cream-200">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="13" r="7"/><path d="M12 10v3l2 2M5 4 2 7m17-3 3 3"/></svg>
                            Ingatkan Nanti
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-neutral-500">Tidak ada makanan yang perlu diingatkan.</div>
        @endforelse
    </div>

    <div class="mt-6 flex flex-col items-center justify-between gap-4 px-2 sm:flex-row sm:px-8">
        <p class="text-sm sm:text-base">Menampilkan <b>{{ $foods->firstItem() ?? 0 }}-{{ $foods->lastItem() ?? 0 }}</b> dari <b>{{ $foods->total() }}</b> Persediaan Makanan</p>
        @if ($foods->hasPages())
            @php $pageBtn = 'grid h-9 w-12 place-items-center rounded-xl text-lg font-bold shadow-btn sm:w-16'; @endphp
            <div class="flex gap-2 sm:gap-3">
                @foreach ($foods->getUrlRange(1, $foods->lastPage()) as $page => $url)
                    @if ($page === $foods->currentPage())
                        <span class="{{ $pageBtn }} bg-brand-orange">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $pageBtn }} bg-white hover:bg-cream-200">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($foods->hasMorePages())
                    <a href="{{ $foods->nextPageUrl() }}" aria-label="Berikutnya" class="{{ $pageBtn }} bg-white hover:bg-cream-200">&rarr;</a>
                @else
                    <span class="{{ $pageBtn }} bg-white opacity-40">&rarr;</span>
                @endif
            </div>
        @endif
    </div>

    @include('partials.reminder-preference')
@endsection
