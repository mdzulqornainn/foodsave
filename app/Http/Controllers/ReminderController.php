<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->startOfDay();
        $search = trim((string) $request->query('q'));
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';

        // Makanan yang masih disimpan dan tidak sedang ditunda pengingatnya
        $base = Food::where('user_id', $user->id)
            ->where('status', 'tersimpan')
            ->where(fn ($q) => $q->whereNull('remind_at')->orWhere('remind_at', '<=', $today));

        $groups = [
            ['label' => 'Kadaluwarsa Hari Ini/Besok', 'color' => 'text-brand-red', 'from' => null, 'to' => 1],
            ['label' => 'Kadaluwarsa 2/3 Hari Lagi', 'color' => 'text-[#b5b51a]', 'from' => 2, 'to' => 3],
            ['label' => 'Kadaluwarsa Minggu ini', 'color' => 'text-brand-green', 'from' => 4, 'to' => 7],
        ];
        foreach ($groups as &$group) {
            $items = (clone $base)
                ->when($group['from'] !== null, fn ($q) => $q->whereDate('expiry_date', '>=', $today->copy()->addDays($group['from'])))
                ->whereDate('expiry_date', '<=', $today->copy()->addDays($group['to']))
                ->orderBy('expiry_date')
                ->pluck('name');
            $group['count'] = $items->count();
            $group['names'] = $items->unique()->take(2)->implode(' • ');
        }
        unset($group);

        $foods = (clone $base)
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('expiry_date', $sort)
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('pengingat.index', compact('groups', 'foods', 'search', 'sort', 'user'));
    }

    public function markEaten(Request $request, Food $food)
    {
        abort_unless($food->user_id === $request->user()->id, 403);
        $food->update(['status' => 'terselamatkan', 'finished_at' => now()->toDateString()]);

        return back()->with('popup', 'Makanan Ditandai Sudah Dimakan');
    }

    public function snooze(Request $request, Food $food)
    {
        abort_unless($food->user_id === $request->user()->id, 403);
        $food->update(['remind_at' => now()->addDay()->startOfDay()]);

        return back()->with('info', "Pengingat {$food->name} ditunda sampai besok.");
    }

    public function togglePreference(Request $request)
    {
        $user = $request->user();
        $user->update(['reminder_enabled' => ! $user->reminder_enabled]);

        return back()->with('success', $user->reminder_enabled ? 'Pengingat harian diaktifkan.' : 'Pengingat harian dimatikan.');
    }
}
