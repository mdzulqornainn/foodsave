{{--
    Pop-up Detail Pengguna (profil sendiri) + Reset Password.
    Pemicu: tombol data-modal-open="profile-modal"
--}}
@php
    $user = auth()->user();
    $box = 'relative flex items-center rounded-xl bg-[#f8f0e4] shadow-[inset_2px_3px_5px_rgba(0,0,0,.08)] focus-within:ring-2 focus-within:ring-brand-orange';
    $control = 'h-11 w-full border-0 bg-transparent pl-11 pr-4 text-sm text-neutral-800 outline-none placeholder:text-[#8a7a72] focus:ring-0';
    $userIcon = '<svg class="pointer-events-none absolute left-4 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="#7a6a64" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5c1.3-2 3.2-3 5.5-3s4.2 1 5.5 3"/></svg>';
    $badge = '<svg class="h-9 w-9 shrink-0" viewBox="0 0 24 26"><path d="M2 2h20v16h-7l-3 3-3-3H2Z" fill="#a33b00" stroke="#a33b00" stroke-linejoin="round" stroke-width="2"/><circle cx="12" cy="8" r="3.2" fill="#fff"/><path d="M5.5 17c1.4-2.4 3.7-3.5 6.5-3.5s5.1 1.1 6.5 3.5" fill="#fff"/></svg>';
    $pwErrors = $errors->getBag('password');
@endphp

<x-modal id="profile-modal">
    <div class="flex gap-3 border-b border-brand-brown pb-4">
        {!! $badge !!}
        <div>
            <h2 class="text-xl font-bold sm:text-2xl">Detail Pengguna</h2>
            <p class="text-xs tracking-wide sm:text-sm">Informasi akun anda yang terdaftar di FoodSave. Ganti password secara berkala agar akun tetap aman</p>
        </div>
    </div>

    <div class="mt-4 space-y-3">
        <div>
            <label class="mb-1.5 block px-1 text-sm tracking-wide">Nama Pengguna</label>
            <div class="{{ $box }}">{!! $userIcon !!}<input value="{{ $user->name }}" readonly class="{{ $control }} text-[#8a7a72]"></div>
        </div>
        <div>
            <label class="mb-1.5 block px-1 text-sm tracking-wide">Email Pengguna</label>
            <div class="{{ $box }}">{!! $userIcon !!}<input value="{{ $user->email }}" readonly class="{{ $control }} text-[#8a7a72]"></div>
        </div>
        <button type="button" data-modal-close data-modal-open="password-modal"
                class="px-1 pt-2 font-bold tracking-wide text-brand-brown [text-shadow:1px_2px_3px_rgba(0,0,0,.2)] hover:underline">Reset Password</button>
    </div>

    <div class="pt-8">
        <button type="button" data-modal-close class="card flex items-center gap-2 rounded-xl px-4 py-1.5 font-bold hover:bg-cream-200">
            <span class="text-xl leading-none">&larr;</span> Kembali
        </button>
    </div>
</x-modal>

<x-modal id="password-modal" :data-auto-open="$pwErrors->any() ? 'true' : null">
    <div class="flex items-center gap-3 border-b border-brand-brown pb-4">
        {!! $badge !!}
        <h2 class="text-xl font-bold sm:text-2xl">Reset Password</h2>
    </div>

    <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-3">
        @csrf
        @method('PUT')
        @foreach (['current_password' => 'Password Lama', 'password' => 'Password Baru', 'password_confirmation' => 'Konfirmasi Password'] as $field => $label)
            <div>
                <label for="pw-{{ $field }}" class="mb-1.5 block px-1 text-sm tracking-wide">{{ $label }}</label>
                <div class="{{ $box }}">{!! $userIcon !!}
                    <input id="pw-{{ $field }}" type="password" name="{{ $field }}" required
                           autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" class="{{ $control }}">
                </div>
                @if ($pwErrors->has($field)) <p class="mt-1 px-1 text-xs text-red-600">{{ $pwErrors->first($field) }}</p> @endif
            </div>
        @endforeach

        <div class="flex flex-wrap items-center justify-between gap-3 pt-5">
            <button type="button" data-modal-close data-modal-open="profile-modal" class="card flex items-center gap-2 rounded-xl px-4 py-1.5 font-bold hover:bg-cream-200">
                <span class="text-xl leading-none">&larr;</span> Kembali
            </button>
            <button type="submit" class="flex h-10 items-center gap-2 rounded-xl bg-brand-brown px-4 text-sm text-white shadow-btn transition hover:bg-[#7f3405] active:translate-y-0.5 sm:text-base">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M5 3h11l3 3v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><circle cx="12" cy="14" r="2.5"/><path d="M7 3v4h7V3"/></svg>
                Simpan Password
            </button>
        </div>
    </form>
</x-modal>
