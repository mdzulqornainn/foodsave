<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\User;
use App\Services\PushNotifier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PwaPushTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_memuat_manifest_dan_service_worker_tersedia(): void
    {
        $this->get('/login')->assertOk()->assertSee('manifest.webmanifest', false);
        $this->assertFileExists(public_path('sw.js'));
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('standalone', $manifest['display']);
    }

    public function test_simpan_dan_hapus_langganan_notifikasi(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $sub = ['endpoint' => 'https://push.example.test/abc', 'keys' => ['p256dh' => 'key', 'auth' => 'auth']];

        $this->actingAs($user)->postJson('/push/subscribe', $sub)->assertOk();
        $this->actingAs($user)->postJson('/push/subscribe', $sub)->assertOk(); // tidak dobel
        $this->assertSame(1, $user->pushSubscriptions()->count());

        $this->actingAs($user)->postJson('/push/unsubscribe', ['endpoint' => $sub['endpoint']])->assertOk();
        $this->assertSame(0, $user->pushSubscriptions()->count());
    }

    public function test_perintah_pengingat_memilih_makanan_yang_tepat(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'reminder_enabled' => true]);
        $user->pushSubscriptions()->create(['endpoint' => 'x', 'endpoint_hash' => hash('sha256', 'x'), 'public_key' => 'k', 'auth_token' => 'a']);
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'notify' => true, 'name' => 'Susu', 'expiry_date' => now()->addDay()]);
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'notify' => false, 'name' => 'Diam', 'expiry_date' => now()->addDay()]);
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'notify' => true, 'name' => 'Jauh', 'expiry_date' => now()->addDays(10)]);
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'notify' => true, 'name' => 'Roti', 'expiry_date' => now()->addDays(3)]);
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'notify' => true, 'name' => 'Lusa', 'expiry_date' => now()->addDays(2)]);

        $sent = [];
        $this->mock(PushNotifier::class)->shouldReceive('send')->andReturnUsing(function ($u, $title, $body) use (&$sent) {
            $sent[] = [$u->id, $title, $body];
            return 1;
        });

        $this->artisan('foodsave:kirim-pengingat')->assertSuccessful();

        $mine = array_values(array_filter($sent, fn ($s) => $s[0] === $user->id));
        $titles = array_column($mine, 1);
        sort($titles);
        // Hanya H-1 dan H-3; H-2, notify=false, dan yang masih jauh tidak dikirim
        $this->assertSame(['H-1: 1 makanan kadaluwarsa besok', 'H-3: 1 makanan kadaluwarsa 3 hari lagi'], $titles);
        $bodies = implode(' ', array_column($mine, 2));
        $this->assertStringContainsString('Susu', $bodies);
        $this->assertStringContainsString('Roti', $bodies);
        $this->assertStringNotContainsString('Lusa', $bodies);
        $this->assertStringNotContainsString('Diam', $bodies);
    }
}
