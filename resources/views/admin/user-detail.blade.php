@extends('layouts.app')

@section('title', 'Detail Pengguna - FoodSave')

@section('content')
    <section class="card p-5 sm:p-8">
        <h1 class="text-xl font-bold sm:text-2xl">{{ $user->code }} — {{ $user->name }}</h1>
        <p class="mb-6 mt-1 text-sm text-neutral-600">{{ $user->email }} · {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }} · Terdaftar {{ $user->created_at->format('d M Y') }}</p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left text-sm">
                <thead>
                    <tr class="border-b border-cream-300"><th class="p-3">Makanan</th><th class="p-3">Jumlah</th><th class="p-3">Kadaluwarsa</th><th class="p-3">Status</th></tr>
                </thead>
                <tbody>
                @forelse ($user->foods as $food)
                    <tr class="border-b border-cream-300">
                        <td class="p-3">{{ $food->name }}</td>
                        <td class="p-3">{{ $food->quantity }}</td>
                        <td class="p-3">{{ $food->expiry_date->format('d/m/Y') }}</td>
                        <td class="p-3">{{ ucfirst($food->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-3">Belum ada data makanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="mt-6 inline-block text-sm font-semibold text-brand-brown">&larr; Kembali ke Dashboard</a>
    </section>
@endsection
