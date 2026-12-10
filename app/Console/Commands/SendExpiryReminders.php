<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\PushNotifier;
use Illuminate\Console\Command;

class SendExpiryReminders extends Command
{
    protected $signature = 'foodsave:kirim-pengingat';

    protected $description = 'Kirim notifikasi makanan H-3 dan H-1 sebelum kadaluwarsa (jam 07.00, 12.00, 18.00)';

    public function handle(PushNotifier $notifier): int
    {
        $today = now()->startOfDay();
        $total = 0;

        User::where('is_admin', false)
            ->where('reminder_enabled', true)
            ->whereHas('pushSubscriptions')
            ->each(function (User $user) use ($notifier, $today, &$total) {
                $foods = $user->foods()
                    ->where('status', 'tersimpan')
                    ->where('notify', true)
                    ->where(fn ($q) => $q->whereNull('remind_at')->orWhere('remind_at', '<=', $today))
                    ->where(fn ($q) => $q
                        ->whereDate('expiry_date', $today->copy()->addDays(3))
                        ->orWhereDate('expiry_date', $today->copy()->addDay()))
                    ->orderBy('expiry_date')
                    ->get();

                if ($foods->isEmpty()) {
                    return;
                }

                foreach ($foods->groupBy(fn ($f) => $today->diffInDays($f->expiry_date->copy()->startOfDay())) as $days => $group) {
                    $names = $group->take(3)->pluck('name')->implode(', ');
                    $more = $group->count() > 3 ? ' dan ' . ($group->count() - 3) . ' lainnya' : '';
                    $label = $days == 1 ? 'besok' : "{$days} hari lagi";
                    $total += $notifier->send(
                        $user,
                        "H-{$days}: {$group->count()} makanan kadaluwarsa {$label}",
                        "{$names}{$more}. Yuk segera dihabiskan!",
                    );
                }
            });

        $this->info("Notifikasi terkirim ke {$total} perangkat.");

        return self::SUCCESS;
    }
}
