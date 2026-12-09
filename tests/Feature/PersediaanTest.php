<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PersediaanTest extends TestCase
{
    use DatabaseTransactions;

    private function user(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    public function test_halaman_persediaan_tampil(): void
    {
        $user = $this->user();
        Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'name' => 'Roti Uji']);

        $this->actingAs($user)->get('/persediaan')->assertOk()->assertSee('Roti Uji')->assertSee('Tambah Makanan')->assertSee('Kirim Notifikasi')->assertSee('Lokasi Penyimpanan');
        $this->actingAs($user)->get('/persediaan?kategori=Roti&tempat=Kulkas&sort=desc')->assertOk();
    }

    public function test_tambah_edit_hapus_makanan(): void
    {
        $user = $this->user();
        $data = ['name' => 'Telur Kampung', 'category' => 'Lauk', 'storage_location' => 'Kulkas', 'expiry_date' => now()->addDays(3)->toDateString(), 'quantity' => 4, 'notify' => '1'];

        $this->actingAs($user)->from('/persediaan')->post('/persediaan', $data)->assertRedirect('/persediaan');
        $food = $user->foods()->where('name', 'Telur Kampung')->firstOrFail();
        $this->assertSame('tersimpan', $food->status);
        $this->assertTrue($food->notify);

        $this->actingAs($user)->from('/persediaan')->put("/persediaan/{$food->id}", ['quantity' => 2, 'name' => 'Telur Kampung Lidya', 'notify' => null] + $data)->assertRedirect('/persediaan');
        $this->assertSame(2, $food->fresh()->quantity);
        $this->assertFalse($food->fresh()->notify);

        $this->actingAs($user)->from('/persediaan')->delete("/persediaan/{$food->id}")->assertRedirect('/persediaan');
        $this->assertModelMissing($food);
    }

    public function test_validasi_dan_kepemilikan(): void
    {
        $user = $this->user();
        $this->actingAs($user)->from('/persediaan')->post('/persediaan', ['name' => ''])->assertSessionHasErrors(['name', 'category', 'expiry_date']);

        $other = Food::factory()->create(['user_id' => $this->user()->id]);
        $this->actingAs($user)->delete("/persediaan/{$other->id}")->assertForbidden();
    }
}
