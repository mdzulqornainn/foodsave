@extends('layouts.app')

@section('title', 'Persediaan Makanan - FoodSave')

@php
    $select = 'h-9 w-full cursor-pointer rounded-full border-0 bg-cream-200 py-0 pl-9 pr-9 text-sm text-neutral-600 shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] outline-none focus:ring-2 focus:ring-brand-orange';
    $shapes = '<svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><path d="M12 3 8 9h8l-4-6Z"/><circle cx="7" cy="17" r="3.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg>';
@endphp

@section('content')
    <section class="card mb-6 flex flex-col gap-4 px-6 py-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold tracking-wide sm:text-2xl">Daftar Persediaan Makanan</h1>
            <p class="text-sm tracking-wide sm:text-base">Kelola stok makanan, pantau tanggal kadaluwarsa makanan anda</p>
        </div>
        <button type="button" data-food-create
                class="flex h-10 shrink-0 items-center justify-center gap-2 rounded-full bg-brand-brown px-5 text-sm font-medium text-white shadow-btn transition hover:bg-[#7f3405] active:translate-y-0.5">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v4h4v2h-4v4h-2v-4H7v-2h4V7h2Z"/></svg>
            Tambah Makanan
        </button>
    </section>

    {{-- Filter --}}
    <form method="GET" action="{{ route('persediaan') }}" class="mb-8 grid gap-3 px-1 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto] lg:gap-6">
        <label class="relative sm:col-span-2 lg:col-span-1">
            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 fill-neutral-500" viewBox="0 0 24 24"><path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9Z"/></svg>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari makanan..."
                   class="h-9 w-full rounded-full border-0 bg-cream-200 pl-9 pr-4 text-sm shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] outline-none focus:ring-2 focus:ring-brand-orange">
        </label>
        <label class="relative">
            {!! $shapes !!}
            <select name="kategori" onchange="this.form.submit()" aria-label="Kategori" class="{{ $select }}">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c }}" @selected($category === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </label>
        <label class="relative">
            {!! $shapes !!}
            <select name="tempat" onchange="this.form.submit()" aria-label="Tempat simpan" class="{{ $select }}">
                <option value="">Semua Tempat Simpan</option>
                @foreach ($locations as $l)
                    <option value="{{ $l }}" @selected($location === $l)>{{ $l }}</option>
                @endforeach
            </select>
        </label>
        <input type="hidden" name="sort" value="{{ $sort }}">
    </form>

    <section class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-lg font-semibold sm:text-xl">Daftar Makanan dan Bahan Makanan</h2>
        <a href="{{ request()->fullUrlWithQuery(['sort' => $sort === 'asc' ? 'desc' : 'asc', 'page' => null]) }}"
           class="card flex h-9 items-center justify-center gap-2 self-start rounded-full px-4 text-sm font-medium sm:self-auto" title="Ubah urutan">
            <svg class="h-4 w-4 fill-brand-orange" viewBox="0 0 24 24"><path d="M3 6h18v2H3zm4 5h10v2H7zm4 5h2v2h-2z"/></svg>
            Tanggal Kadaluwarsa {{ $sort === 'asc' ? '↑' : '↓' }}
        </a>
    </section>

    <div class="hidden grid-cols-[1.5fr_1.1fr_1.4fr_.5fr_.9fr_1.1fr] px-2 pb-4 text-center text-sm font-semibold md:grid lg:text-base">
        <div>Nama Makanan dan Kategori</div><div>Tempat Penyimpanan</div><div>Tanggal Kadaluwarsa</div><div>Stok</div><div>Sisa Hari</div><div>Aksi</div>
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
                $expiry = $food->expiry_date->locale('id')->translatedFormat('d F Y');
                $payload = [
                    'id' => $food->id,
                    'name' => $food->name,
                    'category' => $food->category,
                    'storage_location' => $food->storage_location,
                    'expiry_date' => $food->expiry_date->toDateString(),
                    'expiry_label' => $expiry,
                    'quantity' => $food->quantity,
                    'notify' => $food->notify,
                    'days_label' => $badgeText,
                    'update_url' => route('persediaan.update', $food),
                ];
            @endphp
            <div class="card grid grid-cols-2 items-center gap-2 p-4 text-sm md:grid-cols-[1.5fr_1.1fr_1.4fr_.5fr_.9fr_1.1fr] md:gap-0 md:py-4 md:text-center md:text-base">
                <div class="col-span-2 md:col-span-1 md:pl-4 md:text-left">
                    <div class="font-semibold">{{ $food->name }}</div>
                    <div class="text-xs text-neutral-500">{{ $food->category }}</div>
                </div>
                <div>{{ $food->storage_location }}</div>
                <div class="flex items-center justify-end gap-2 md:justify-center">
                    <svg class="h-4 w-4 fill-neutral-900" viewBox="0 0 24 24"><path d="M7 2h2v2h6V2h2v2h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3V2Zm-2 8v9h14v-9H5Zm2 2h2v2H7v-2Zm4 0h2v2h-2v-2Zm4 0h2v2h-2v-2Z"/></svg>
                    {{ $expiry }}
                </div>
                <div><span class="md:hidden">Stok: </span>{{ $food->quantity }}</div>
                <div class="text-right md:text-center">
                    <span class="inline-block rounded-full px-3 py-0.5 text-xs font-medium shadow sm:text-sm {{ $badgeClass }}">{{ $badgeText }}</span>
                </div>
                <div class="col-span-2 flex justify-end gap-3 md:col-span-1 md:justify-center">
                    <button type="button" data-food-detail='@json($payload)' class="flex flex-col items-center gap-1 text-[11px] font-semibold">
                        <span class="icon-btn"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="#111"><path d="M12 5C6.5 5 2.7 9.4 1.5 12c1.2 2.6 5 7 10.5 7s9.3-4.4 10.5-7C21.3 9.4 17.5 5 12 5Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm0-6a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/></svg></span>
                        Detail
                    </button>
                    <button type="button" data-food-edit='@json($payload)' class="flex flex-col items-center gap-1 text-[11px] font-semibold text-[#b5b51a]">
                        <span class="icon-btn"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="#b5b51a"><path d="M4 17.2V20h2.8l8.3-8.3-2.8-2.8L4 17.2ZM17.7 9.1a.8.8 0 0 0 0-1.1L16 6.3a.8.8 0 0 0-1.1 0l-1.4 1.4 2.8 2.8 1.4-1.4Z"/></svg></span>
                        Edit
                    </button>
                    <button type="button" class="flex flex-col items-center gap-1 text-[11px] font-semibold text-brand-red"
                            data-confirm-delete="{{ route('persediaan.destroy', $food) }}"
                            data-confirm-message="Anda Yakin Ingin Menghapus Data Makanan Ini?">
                        <span class="icon-btn"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="#c0201e"><path d="M9 3h6l1 2h4v2H4V5h4l1-2Zm-3 6h12l-1 12H7L6 9Zm4 2v8h1.5v-8H10Zm3.5 0v8H15v-8h-1.5Z"/></svg></span>
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-neutral-500">Belum ada persediaan makanan. Klik <b>Tambah Makanan</b> untuk mulai mencatat.</div>
        @endforelse
    </div>

    <div class="mt-8 flex flex-col items-center justify-between gap-4 px-2 sm:flex-row sm:px-8">
        <p class="text-sm sm:text-base">Menampilkan <b>{{ $foods->firstItem() ?? 0 }}-{{ $foods->lastItem() ?? 0 }}</b> dari <b>{{ $foods->total() }}</b> Persediaan Makanan</p>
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

    @include('partials.reminder-preference')

    <x-food-form-modal :categories="$categories" :locations="$locations" />

    {{-- Pop-up Detail Makanan --}}
    <x-modal id="food-detail-modal">
        <div class="flex gap-3 border-b border-brand-brown pb-4">
            <svg class="mt-0.5 h-7 w-7 shrink-0" viewBox="0 0 24 24" fill="#9a3f06"><path d="M5 2h14a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm2 5v2h10V7H7Zm0 4v2h10v-2H7Zm0 4v2h7v-2H7Z"/></svg>
            <div>
                <h2 class="text-xl font-bold sm:text-2xl">Detail Makanan</h2>
                <p class="text-xs tracking-wide sm:text-sm">Rincian persediaan makanan anda</p>
            </div>
        </div>
        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
            @foreach (['name' => 'Nama Makanan', 'category' => 'Kategori', 'storage_location' => 'Tempat Penyimpanan', 'expiry_label' => 'Tanggal Kadaluwarsa', 'quantity' => 'Stok', 'days_label' => 'Sisa Hari'] as $key => $label)
                <div class="{{ $key === 'name' ? 'col-span-2' : '' }}">
                    <dt class="mb-1.5 px-1">{{ $label }}</dt>
                    <dd data-detail="{{ $key }}" class="rounded-xl bg-[#f8f0e4] px-4 py-2.5 font-medium shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)]"></dd>
                </div>
            @endforeach
        </dl>
        <div class="mt-6">
            <button type="button" data-modal-close class="card flex items-center gap-2 rounded-xl px-4 py-1.5 text-base font-bold hover:bg-cream-200">
                <span class="text-xl leading-none">&larr;</span> Kembali
            </button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    // Pop-up Detail Makanan
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-food-detail]');
        if (!btn) return;
        const food = JSON.parse(btn.dataset.foodDetail);
        const modal = document.getElementById('food-detail-modal');
        modal.querySelectorAll('[data-detail]').forEach((el) => (el.textContent = food[el.dataset.detail]));
        modal.showModal();
    });
</script>
@endpush
