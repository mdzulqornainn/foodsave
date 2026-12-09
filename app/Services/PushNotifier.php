<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotifier
{
    /**
     * Kirim notifikasi ke semua perangkat milik pengguna.
     * Mengembalikan jumlah perangkat yang berhasil dikirimi.
     */
    public function send(User $user, string $title, string $body, string $url = '/pengingat'): int
    {
        $subscriptions = $user->pushSubscriptions()->get();
        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $webPush = new WebPush(['VAPID' => [
            'subject' => config('webpush.subject'),
            'publicKey' => config('webpush.public_key'),
            'privateKey' => config('webpush.private_key'),
        ]]);

        $payload = json_encode(['title' => $title, 'body' => $body, 'url' => $url]);
        foreach ($subscriptions as $sub) {
            $webPush->queueNotification(Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->public_key,
                'authToken' => $sub->auth_token,
            ]), $payload);
        }

        $sent = 0;
        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                $sent++;
            } elseif ($report->isSubscriptionExpired()) {
                // Perangkat sudah mencabut izin / berhenti berlangganan
                PushSubscription::where('endpoint_hash', hash('sha256', $report->getEndpoint()))->delete();
            } else {
                logger()->warning('Push gagal: ' . $report->getReason());
            }
        }

        return $sent;
    }
}
