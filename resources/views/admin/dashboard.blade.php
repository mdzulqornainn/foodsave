@extends('layouts.app')

@section('title', 'Dashboard Admin - FoodSave')

@section('content')
    <section class="card mb-6 px-6 py-6">
        <h1 class="text-xl font-bold tracking-wide sm:text-2xl">Dashboard Admin</h1>
        <p class="text-sm tracking-wide sm:text-base">Ringkasan Pengguna Aplikasi FoodSave</p>
    </section>

    @php
        $cards = [
            ['value' => $stats['active_users'], 'label' => 'Pengguna Aktif', 'color' => ''],
            ['value' => $stats['stored'], 'label' => 'Total Pangan Tersimpan', 'color' => ''],
            ['value' => $stats['saved'], 'label' => 'Makanan Terselamatkan', 'color' => 'text-brand-green'],
            ['value' => $stats['wasted'], 'label' => 'Makanan Terbuang', 'color' => 'text-brand-red'],
        ];
    @endphp
    <section class="mb-8 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($cards as $card)
            <div class="card flex h-32 flex-col items-center justify-center px-3 text-center sm:h-40 {{ $card['color'] }}">
                <div class="text-4xl font-extrabold leading-none tracking-tight sm:text-5xl">{{ $card['value'] }}</div>
                <div class="mt-2 text-sm font-semibold leading-tight sm:text-base">{{ $card['label'] }}</div>
            </div>
        @endforeach
    </section>

    <section class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h2 class="text-lg font-semibold sm:text-xl">Daftar Makanan Mendekati Kadaluwarsa</h2>
            <p class="text-sm sm:text-base">Diurutkan berdasarkan Prioritas hari kadaluwarsa terdekat</p>
        </div>
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <label class="relative">
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 fill-neutral-500" viewBox="0 0 24 24"><path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9Z"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengguna..."
                       class="h-9 w-full rounded-full border-0 bg-cream-200 pl-9 pr-4 text-sm shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] outline-none focus:ring-2 focus:ring-brand-orange sm:w-64">
            </label>
            <input type="hidden" name="sort" value="{{ $sort === 'asc' ? 'oldest' : 'newest' }}">
            <a href="{{ route('admin.dashboard', ['q' => $search ?: null, 'sort' => $sort === 'asc' ? 'newest' : 'oldest']) }}"
               class="card flex h-9 items-center justify-center gap-2 rounded-full px-4 text-sm font-medium" title="Ubah urutan">
                <svg class="h-4 w-4 fill-brand-orange" viewBox="0 0 24 24"><path d="M3 6h18v2H3zm4 5h10v2H7zm4 5h2v2h-2z"/></svg>
                Tanggal Daftar {{ $sort === 'asc' ? '↑' : '↓' }}
            </a>
        </form>
    </section>

    <div class="hidden grid-cols-[1fr_1fr_1.6fr_1fr_1fr] px-2 pb-4 text-center text-base font-semibold md:grid">
        <div>ID Pengguna</div><div>Nama Pengguna</div><div>Email Pengguna</div><div>Status Akun</div><div>Aksi</div>
    </div>

    <div class="space-y-3">
        @forelse ($users as $user)
            <div class="card grid grid-cols-2 items-center gap-2 p-4 text-sm md:grid-cols-[1fr_1fr_1.6fr_1fr_1fr] md:gap-0 md:py-5 md:text-center md:text-base">
                <div class="font-semibold">{{ $user->code }}</div>
                <div class="text-right md:text-center">{{ $user->name }}</div>
                <div class="col-span-2 truncate text-neutral-700 md:col-span-1 md:px-2 md:text-neutral-900" title="{{ $user->email }}">{{ $user->email }}</div>
                <div>
                    <span class="inline-block rounded-full px-3 py-0.5 text-xs font-medium shadow sm:text-sm {{ $user->is_active ? 'bg-[#a8e3a0] text-[#1d7a18]' : 'bg-[#e48a8a] text-[#b5101a]' }}">
                        {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
                <div class="flex justify-end gap-3 md:justify-center">
                    <a href="{{ route('admin.users.show', $user) }}" class="js-detail flex flex-col items-center gap-1 text-[11px] font-semibold"
                       data-code="{{ $user->code }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                       data-active="{{ $user->is_active ? '1' : '0' }}"
                       data-log="{{ $user->last_login_at ? 'Terakhir akses ' . $user->last_login_at->locale('id')->diffForHumans() : 'Belum pernah login' }}">
                        <span class="icon-btn"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="#111"><path d="M12 5C6.5 5 2.7 9.4 1.5 12c1.2 2.6 5 7 10.5 7s9.3-4.4 10.5-7C21.3 9.4 17.5 5 12 5Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm0-6a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/></svg></span>
                        Detail
                    </a>
                    <button type="button" class="flex flex-col items-center gap-1 text-[11px] font-semibold text-brand-red"
                            data-confirm-delete="{{ route('admin.users.destroy', $user) }}"
                            data-confirm-message="Anda Yakin Ingin Menghapus Pengguna {{ $user->name }}?">
                        <span class="icon-btn"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="#c0201e"><path d="M9 3h6l1 2h4v2H4V5h4l1-2Zm-3 6h12l-1 12H7L6 9Zm4 2v8h1.5v-8H10Zm3.5 0v8H15v-8h-1.5Z"/></svg></span>
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-neutral-500">Tidak ada pengguna yang cocok.</div>
        @endforelse
    </div>

    <div class="mt-6 flex flex-col items-center justify-between gap-4 px-2 sm:flex-row sm:px-8">
        <p class="text-sm sm:text-base">Menampilkan <b>{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</b> dari <b>{{ $users->total() }}</b> Pengguna Aplikasi</p>
        @if ($users->hasPages())
            <div class="flex gap-2 sm:gap-3">
                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if ($page === $users->currentPage())
                        <span class="grid h-9 w-12 place-items-center rounded-xl bg-[#efe8dc] text-lg font-bold shadow-[inset_3px_3px_6px_rgba(0,0,0,.2)] sm:w-16">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="grid h-9 w-12 place-items-center rounded-xl bg-white text-lg font-bold shadow-btn hover:bg-cream-200 sm:w-16">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" aria-label="Berikutnya" class="grid h-9 w-12 place-items-center rounded-xl bg-white text-lg font-bold shadow-btn hover:bg-cream-200 sm:w-16">&rarr;</a>
                @else
                    <span class="grid h-9 w-12 place-items-center rounded-xl bg-white text-lg font-bold opacity-40 shadow-btn sm:w-16">&rarr;</span>
                @endif
            </div>
        @endif
    </div>

    {{-- Pop-up Detail Pengguna --}}
    @php
        $field = 'flex items-center gap-3 rounded-xl bg-[#f8f0e4] px-4 py-2.5 text-sm shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)]';
    @endphp
    <x-modal id="detail-modal">
            <div class="flex gap-3 border-b border-brand-brown pb-4 sm:gap-4">
                <svg class="mt-0.5 h-7 w-7 shrink-0" viewBox="0 0 24 24" fill="#9a3f06"><path d="M5 2h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-4l-3 3-3-3H5a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm7 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5.5 11h11c-.6-2.3-2.9-3.5-5.5-3.5s-4.9 1.2-5.5 3.5Z"/></svg>
                <div>
                    <h2 class="text-xl font-bold sm:text-2xl">Detail Pengguna</h2>
                    <p class="text-xs tracking-wide sm:text-sm">Rincian akun pengguna aplikasi FoodSave</p>
                </div>
            </div>

            <div class="mt-4 space-y-3">
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3 px-1 text-sm">
                        <span class="tracking-wide">ID Pengguna</span>
                        <span id="m-status" class="rounded-full px-4 py-0.5 text-xs font-medium shadow sm:text-sm"></span>
                    </div>
                    <div class="{{ $field }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#9a3f06" stroke-width="2"><path d="M3 6h9m4 0h5M3 12h3m4 0h11M3 18h11m4 0h3M14 4v4M8 10v4m8 2v4"/></svg>
                        <span id="m-code"></span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 px-1 text-sm tracking-wide">Nama Pengguna</div>
                    <div class="{{ $field }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5c1.2-2 3.2-3 5.5-3s4.3 1 5.5 3"/></svg>
                        <span id="m-name"></span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 px-1 text-sm tracking-wide">Email Pengguna</div>
                    <div class="{{ $field }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <span id="m-email" class="truncate"></span>
                    </div>
                </div>
                <div>
                    <div class="mb-1.5 px-1 text-sm tracking-wide">Log Aktivitas</div>
                    <div class="{{ $field }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#9a3f06" stroke-width="2"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l-2 2M12 2v3"/></svg>
                        <span id="m-log"></span>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <button type="button" data-modal-close class="card flex items-center gap-2 rounded-xl px-4 py-1.5 text-base font-bold hover:bg-cream-200">
                    <span class="text-xl leading-none">&larr;</span> Kembali
                </button>
            </div>
    </x-modal>

    @push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('detail-modal');
            const set = (id, text) => (document.getElementById(id).textContent = text);

            document.querySelectorAll('.js-detail').forEach((link) => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const d = link.dataset;
                    const active = d.active === '1';
                    set('m-code', d.code);
                    set('m-name', d.name);
                    set('m-email', d.email);
                    set('m-log', d.log);
                    const status = document.getElementById('m-status');
                    status.textContent = 'Status Akun: ' + (active ? 'Aktif' : 'Tidak Aktif');
                    status.className = 'rounded-full px-4 py-0.5 text-xs font-medium shadow sm:text-sm '
                        + (active ? 'bg-[#a8e3a0] text-[#1d7a18]' : 'bg-[#e48a8a] text-[#b5101a]');
                    modal.showModal();
                });
            });
        })();
    </script>
    @endpush
@endsection
