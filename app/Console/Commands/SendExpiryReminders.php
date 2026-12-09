<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\PushNotifier;
use Illuminate\Console\Command;

class SendExpiryReminders extends Command
{
    protected $signature = 'foodsave:kirim-pengingat';

    protected $description = 'Kirim notifikasi makanan yang kadaluwarsa dalam 3 hari ke pengguna';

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
                    ->whereDate('expiry_date', '<=', $today->copy()->addDays(3))
                    ->orderBy('expiry_date')
                    ->get();

                if ($foods->isEmpty()) {
                    return;
                }

                $names = $foods->take(3)->pluck('name')->implode(', ');
                $more = $foods->count() > 3 ? ' dan ' . ($foods->count() - 3) . ' lainnya' : '';
                $total += $notifier->send(
                    $user,
                    "{$foods->count()} makanan segera kadaluwarsa",
                    "{$names}{$more}. Yuk segera dihabiskan!",
                );
            });

        $this->info("Notifikasi terkirim ke {$total} perangkat.");

        return self::SUCCESS;
    }
}
