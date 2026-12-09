{{--
    Pop-up form Tambah / Ubah Data Makanan.
    Pemakaian:
        <x-food-form-modal :categories="$categories" :locations="$locations" />
    Tombol pemicu:
        Tambah : <button data-food-create>
        Ubah   : <button data-food-edit='{"name":..,"update_url":..}'>
--}}
@props(['id' => 'food-form-modal', 'categories' => [], 'locations' => []])

@php
    $state = session('food_form');
    $isEdit = $errors->any() && ($state['mode'] ?? null) === 'edit';
    $box = 'relative flex items-center rounded-xl bg-[#f8f0e4] shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] focus-within:ring-2 focus-within:ring-brand-orange';
    $control = 'h-11 w-full border-0 bg-transparent pl-11 pr-4 text-sm text-neutral-800 outline-none placeholder:text-[#8a7a72] focus:ring-0';
    $icon = 'pointer-events-none absolute left-4 h-5 w-5';
    $chevron = '<svg class="pointer-events-none absolute right-4 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>';
    $req = '<span class="text-red-600">*</span>';
@endphp

<x-modal :id="$id">
    <div class="flex gap-3 border-b border-brand-brown pb-4">
        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-brown">
            <svg data-form-icon="edit" class="h-4 w-4 {{ $isEdit ? '' : 'hidden' }}" viewBox="0 0 24 24" fill="#fff"><path d="M4 17.2V20h2.8l8.3-8.3-2.8-2.8L4 17.2ZM17.7 9.1a.8.8 0 0 0 0-1.1L16 6.3a.8.8 0 0 0-1.1 0l-1.4 1.4 2.8 2.8 1.4-1.4Z"/></svg>
            <svg data-form-icon="create" class="h-4 w-4 {{ $isEdit ? 'hidden' : '' }}" viewBox="0 0 24 24" fill="#fff"><path d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6V5Z"/></svg>
        </span>
        <div>
            <h2 data-form-title class="text-xl font-bold sm:text-2xl">{{ $isEdit ? 'Ubah Data Makanan' : 'Tambah Data Makanan' }}</h2>
            <p class="text-xs tracking-wide sm:text-sm">Masukkan rincian bahan atau persediaan makanan kos anda untuk menghindari basi dan mubazir</p>
        </div>
    </div>

    <form method="POST" action="{{ route('persediaan.store') }}" data-food-form class="mt-4 space-y-3" novalidate>
        @csrf
        <input type="hidden" name="_method" value="{{ $isEdit ? 'PUT' : 'POST' }}" data-form-method>

        {{-- Nama --}}
        <div>
            <label for="f-name" class="mb-1.5 block px-1 text-sm tracking-wide">Nama Makanan {!! $req !!}</label>
            <div class="{{ $box }}">
                <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="#7a6a64"><path d="M7 2v8a2 2 0 0 1-1 1.7V22H4V11.7A2 2 0 0 1 3 10V2h1v6h1V2h1v6h1V2h0Zm9 0c2.2 0 4 2.7 4 6v6h-2v8h-2V2Z"/></svg>
                <input id="f-name" name="name" value="{{ old('name') }}" required maxlength="100"
                       placeholder="Contoh: Roti Tawar dari mamah / Telur Kampung dari Lidya" class="{{ $control }}">
            </div>
            @error('name') <p data-error class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-3 sm:grid-cols-2 sm:gap-x-6">
            {{-- Stok --}}
            <div>
                <label for="f-qty" class="mb-1.5 block px-1 text-sm tracking-wide">Jumlah/Stok {!! $req !!}</label>
                <div class="{{ $box }}">
                    <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><rect x="3" y="4" width="18" height="5" rx="1"/><path d="M5 9v11h14V9M10 13h4"/></svg>
                    <input id="f-qty" type="number" name="quantity" value="{{ old('quantity') }}" min="1" max="999" required
                           placeholder="Contoh: 1 Butir/1 Potong" class="{{ $control }}">
                </div>
                @error('quantity') <p data-error class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label for="f-cat" class="mb-1.5 block px-1 text-sm tracking-wide">Kategori {!! $req !!}</label>
                <div class="{{ $box }}">
                    <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><path d="M12 3 8 9h8l-4-6Z"/><circle cx="17" cy="17" r="3.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/></svg>
                    <select id="f-cat" name="category" required class="{{ $control }} cursor-pointer appearance-none bg-none pr-10 invalid:text-[#8a7a72]">
                        <option value="" disabled @selected(! old('category'))>Pilih Kategori Persediaan...</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" class="text-neutral-800" @selected(old('category') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    {!! $chevron !!}
                </div>
                @error('category') <p data-error class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="f-date" class="mb-1.5 block px-1 text-sm tracking-wide">Tanggal Kadaluwarsa {!! $req !!}</label>
                <div class="{{ $box }}">
                    <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="#111"><path d="M7 2h2v2h6V2h2v2h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3V2Zm-2 8v9h14v-9H5Zm2 2h2v2H7v-2Zm4 0h2v2h-2v-2Zm4 0h2v2h-2v-2Z"/></svg>
                    <input id="f-date" type="date" name="expiry_date" value="{{ old('expiry_date') }}" required class="{{ $control }}">
                </div>
                @error('expiry_date') <p data-error class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Lokasi --}}
            <div>
                <label for="f-loc" class="mb-1.5 block px-1 text-sm tracking-wide">Lokasi Penyimpanan {!! $req !!}</label>
                <div class="{{ $box }}">
                    <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><rect x="5" y="3" width="14" height="18" rx="1"/><path d="M5 10h14M8 6v2M8 13v3"/></svg>
                    <select id="f-loc" name="storage_location" required class="{{ $control }} cursor-pointer appearance-none bg-none pr-10 invalid:text-[#8a7a72]">
                        <option value="" disabled @selected(! old('storage_location'))>Contoh: Bawah Kasur</option>
                        @foreach ($locations as $l)
                            <option value="{{ $l }}" class="text-neutral-800" @selected(old('storage_location') === $l)>{{ $l }}</option>
                        @endforeach
                    </select>
                    {!! $chevron !!}
                </div>
                @error('storage_location') <p data-error class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Kirim Notifikasi --}}
        <label class="card mt-4 flex cursor-pointer items-center justify-between gap-4 rounded-xl px-5 py-4">
            <span>
                <span class="flex items-center gap-2 font-bold">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="#9a3f06" stroke-width="2"><path d="M6 17V11a6 6 0 1 1 12 0v6l2 2H4l2-2ZM10 21h4M12 8v4M12 14.5v.5"/></svg>
                    Kirim Notifikasi
                </span>
                <span class="mt-1 block text-sm">Sesuaikan jam pengingat konsumsi makanan Anda</span>
            </span>
            <input type="checkbox" name="notify" value="1" class="peer sr-only" @checked(old('notify', $errors->any() ? null : true))>
            <span class="relative h-7 w-12 shrink-0 rounded-full bg-neutral-300 shadow-inner transition peer-checked:bg-[#b5ec8a] peer-focus-visible:ring-2 peer-focus-visible:ring-brand-orange
                         after:absolute after:left-1 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all
                         peer-checked:after:left-6 peer-checked:after:bg-[#3d6b1f]"></span>
        </label>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-5">
            <button type="button" data-modal-close class="card flex items-center gap-2 rounded-xl px-4 py-1.5 font-bold hover:bg-cream-200">
                <span class="text-xl leading-none">&larr;</span> Kembali
            </button>
            <button type="submit" class="flex h-10 items-center gap-2 rounded-xl bg-brand-brown px-4 text-sm text-white shadow-btn transition hover:bg-[#7f3405] active:translate-y-0.5 sm:text-base">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M5 3h11l3 3v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><circle cx="12" cy="14" r="2.5"/><path d="M7 3v4h7V3"/></svg>
                    <span data-form-submit>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Makanan' }}</span>
            </button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    (() => {
        const modal = document.getElementById(@json($id));
        const form = modal.querySelector('[data-food-form]');
        const storeUrl = @json(route('persediaan.store'));

        const open = (food) => {
            const edit = !!food;
            modal.querySelector('[data-form-title]').textContent = edit ? 'Ubah Data Makanan' : 'Tambah Data Makanan';
            modal.querySelector('[data-form-submit]').textContent = edit ? 'Simpan Perubahan' : 'Simpan Makanan';
            modal.querySelector('[data-form-icon="edit"]').classList.toggle('hidden', !edit);
            modal.querySelector('[data-form-icon="create"]').classList.toggle('hidden', edit);
            form.action = edit ? food.update_url : storeUrl;
            form.querySelector('[data-form-method]').value = edit ? 'PUT' : 'POST';
            form.querySelectorAll('[data-error]').forEach((el) => el.remove());

            const f = form.elements;
            f.name.value = edit ? food.name : '';
            f.quantity.value = edit ? food.quantity : '';
            f.category.value = edit ? food.category : '';
            f.expiry_date.value = edit ? food.expiry_date : '';
            f.storage_location.value = edit ? food.storage_location : '';
            f.notify.checked = edit ? !!food.notify : true;
            modal.showModal();
        };

        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-food-create]')) return open(null);
            const btn = e.target.closest('[data-food-edit]');
            if (btn) open(JSON.parse(btn.dataset.foodEdit));
        });

        // Validasi gagal: buka lagi pop-up dengan isian lama
        @if ($errors->any() && $state)
            form.action = @json(($state['mode'] ?? '') === 'edit' ? route('persediaan.update', $state['id']) : route('persediaan.store'));
            modal.showModal();
        @endif
    })();
</script>
@endpush
