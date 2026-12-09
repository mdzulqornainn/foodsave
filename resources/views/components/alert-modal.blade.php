{{--
    Pop-up pemberitahuan dengan satu tombol "Oke".
    Otomatis tampil (sudah dipasang di layouts.app) bila controller mengirim:
        return back()->with('popup', 'Makanan Ditandai Sudah Dimakan');
    Bisa juga dipakai manual: <x-alert-modal id="..." message="..." />
--}}
@props(['id' => 'alert-modal', 'message' => '', 'open' => false])

<x-modal :id="$id" max-width="max-w-md">
    <div class="flex flex-col items-center py-2 text-center sm:py-4">
        <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="12" fill="#28b81c"/>
            <path d="m8 12.3 2.6 2.5L16 8.4" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>

        <h2 class="mt-4 max-w-xs text-lg font-bold leading-snug tracking-wide sm:text-xl">{{ $message }}</h2>

        <button type="button" data-modal-close autofocus
                class="mt-6 h-10 w-28 rounded-xl bg-white text-base font-bold shadow-btn transition hover:bg-cream-200 active:translate-y-0.5 sm:w-32">
            Oke
        </button>
    </div>
</x-modal>

@if ($open)
    <script>document.getElementById(@json($id)).showModal();</script>
@endif
