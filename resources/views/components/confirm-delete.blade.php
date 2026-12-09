{{--
    Pop-up konfirmasi hapus. Cukup dipasang sekali (sudah ada di layouts.app).
    Tombol pemicu:
        <button type="button"
                data-confirm-delete="{{ route('...destroy', $item) }}"
                data-confirm-message="Anda Yakin Ingin Menghapus Data Makanan Ini?">Hapus</button>
--}}
@props(['id' => 'confirm-delete', 'message' => 'Anda Yakin Ingin Menghapus Data Ini?'])

<x-modal :id="$id" max-width="max-w-md">
    <div class="flex flex-col items-center py-2 text-center sm:py-4">
        <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="#bb1b1b" aria-hidden="true">
            <path d="M10.3 3.3a2 2 0 0 1 3.4 0l8.4 14.5a2 2 0 0 1-1.7 3H3.6a2 2 0 0 1-1.7-3L10.3 3.3ZM11 9v5h2V9h-2Zm1 7a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4Z"/>
        </svg>

        <h2 data-confirm-text class="mt-4 max-w-xs text-lg font-bold leading-snug tracking-wide sm:text-xl">{{ $message }}</h2>

        <form method="POST" data-confirm-form class="mt-6 flex w-full justify-center gap-4">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="h-10 w-28 rounded-xl bg-[#bb1b1b] text-base font-bold text-white shadow-btn transition hover:bg-[#9e1515] active:translate-y-0.5 sm:w-32">
                Hapus
            </button>
            <button type="button" data-modal-close
                    class="h-10 w-28 rounded-xl bg-white text-base font-bold shadow-btn transition hover:bg-cream-200 active:translate-y-0.5 sm:w-32">
                Batal
            </button>
        </form>
    </div>
</x-modal>
