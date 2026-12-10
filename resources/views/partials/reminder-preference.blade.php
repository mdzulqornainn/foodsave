<section class="card mt-10 px-6 py-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="flex items-center gap-2 text-lg font-bold sm:text-xl">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="#9a3f06" stroke-width="2"><path d="M3 6h9m4 0h5M3 12h3m4 0h11M3 18h11m4 0h3M14 4v4M8 10v4m8 2v4"/></svg>
                Preferensi Pengingat
            </h2>
            <p class="text-sm sm:text-base">Sesuaikan jam pengingat konsumsi makanan Anda</p>
        </div>
        <form method="POST" action="{{ route('pengingat.preference') }}" class="flex items-center gap-4">
            @csrf @method('PATCH')
            <span class="text-sm leading-tight">Aktifkan Pengingat H-3 &amp; H-1<br>Jam 07.00, 12.00 &amp; 18.00</span>
            <button type="submit" role="switch" aria-checked="{{ auth()->user()->reminder_enabled ? 'true' : 'false' }}" aria-label="Aktifkan pengingat"
                    class="relative h-8 w-14 rounded-full shadow-inner transition {{ auth()->user()->reminder_enabled ? 'bg-[#b5ec8a]' : 'bg-neutral-300' }}">
                <span class="absolute top-1 h-6 w-6 rounded-full shadow transition-all {{ auth()->user()->reminder_enabled ? 'left-7 bg-[#3d6b1f]' : 'left-1 bg-white' }}"></span>
            </button>
        </form>
    </div>

    {{-- Notifikasi di perangkat ini (Web Push) --}}
    <div data-push-panel class="mt-5 flex flex-col gap-3 border-t border-cream-300 pt-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="flex items-center gap-2 text-sm">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#9a3f06" stroke-width="2"><path d="M6 17V11a6 6 0 1 1 12 0v6l2 2H4l2-2ZM10 21h4"/></svg>
            <span data-push-status>Memeriksa status notifikasi...</span>
        </p>
        <div class="flex gap-2">
            <button type="button" data-push-enable hidden class="rounded-full bg-brand-orange px-4 py-1.5 text-sm font-semibold text-white shadow-btn hover:bg-[#ee9200]">Aktifkan Notifikasi</button>
            <button type="button" data-push-test hidden class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold shadow-btn hover:bg-cream-200">Kirim Tes</button>
            <button type="button" data-push-disable hidden class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-brand-red shadow-btn hover:bg-cream-200">Matikan</button>
        </div>
    </div>
</section>
