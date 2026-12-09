<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public const RANGES = [
        'bulan-ini' => 'Bulan ini',
        'bulan-lalu' => 'Bulan lalu',
        '3-bulan' => '3 Bulan terakhir',
        'semua' => 'Semua',
    ];

    public const STATUSES = [
        'semua' => 'Semua',
        'terselamatkan' => 'Dikonsumsi',
        'terbuang' => 'Terbuang',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('q'));
        $status = array_key_exists($request->query('status'), self::STATUSES) ? $request->query('status') : 'semua';
        $range = array_key_exists($request->query('range'), self::RANGES) ? $request->query('range') : 'bulan-ini';

        [$from, $to] = $this->rangeDates($range);
        $history = fn () => Food::where('user_id', $user->id)->whereNotNull('finished_at');
        $inRange = fn ($q) => $q
            ->when($from, fn ($q) => $q->whereDate('finished_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('finished_at', '<=', $to));

        $consumed = $inRange($history()->where('status', 'terselamatkan'))->count();
        $wasted = $inRange($history()->where('status', 'terbuang'))->count();
        $percent = $this->percent($consumed, $wasted);

        // Perbandingan dengan bulan lalu (selalu bulan ini vs bulan lalu)
        $monthly = function ($start, $end) use ($history) {
            $rows = $history()->whereBetween('finished_at', [$start->toDateString(), $end->toDateString()]);
            return $this->percent((clone $rows)->where('status', 'terselamatkan')->count(), (clone $rows)->where('status', 'terbuang')->count());
        };
        $thisMonth = $monthly(now()->startOfMonth(), now()->endOfMonth());
        $lastMonth = $monthly(now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth());
        $delta = ($thisMonth !== null && $lastMonth !== null) ? round($thisMonth - $lastMonth, 1) : null;

        $foods = $inRange($history())
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('finished_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('riwayat.index', [
            'foods' => $foods,
            'consumed' => $consumed,
            'wasted' => $wasted,
            'percent' => $percent ?? 0,
            'delta' => $delta,
            'search' => $search,
            'status' => $status,
            'range' => $range,
            'statuses' => self::STATUSES,
            'ranges' => self::RANGES,
        ]);
    }

    private function percent(int $consumed, int $wasted): ?float
    {
        $total = $consumed + $wasted;
        return $total === 0 ? null : round($consumed / $total * 100, 1);
    }

    private function rangeDates(string $range): array
    {
        return match ($range) {
            'bulan-ini' => [now()->startOfMonth()->toDateString(), null],
            'bulan-lalu' => [now()->subMonthNoOverflow()->startOfMonth()->toDateString(), now()->subMonthNoOverflow()->endOfMonth()->toDateString()],
            '3-bulan' => [now()->subMonthsNoOverflow(2)->startOfMonth()->toDateString(), null],
            default => [null, null],
        };
    }
}
