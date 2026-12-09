{{--
    Pop-up dasar FoodSave.
    Pemakaian:
        <x-modal id="nama-modal" max-width="max-w-xl"> ...isi... </x-modal>
    Buka  : tombol dengan atribut data-modal-open="nama-modal"
    Tutup : tombol dengan atribut data-modal-close, klik di luar kotak, atau tombol Esc
--}}
@props(['id', 'maxWidth' => 'max-w-xl'])

<dialog id="{{ $id }}" data-modal
    {{ $attributes->merge(['class' => "m-auto max-h-[90vh] w-[calc(100%-1.5rem)] {$maxWidth} overflow-y-auto rounded-2xl bg-cream-100 p-0 text-neutral-900 shadow-card backdrop:bg-black/40 backdrop:backdrop-blur-sm"]) }}>
    <div class="p-5 sm:p-8">
        {{ $slot }}
    </div>
</dialog>
