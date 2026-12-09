<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PengingatTest extends TestCase
{
    use DatabaseTransactions;

    public function test_tandai_dimakan_memunculkan_popup(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $food = Food::factory()->create(['user_id' => $user->id, 'status' => 'tersimpan', 'expiry_date' => now()->addDay()]);

        $this->actingAs($user)->from('/pengingat')->patch("/pengingat/{$food->id}/dimakan")
            ->assertRedirect('/pengingat')->assertSessionHas('popup', 'Makanan Ditandai Sudah Dimakan');
        $this->assertSame('terselamatkan', $food->fresh()->status);

        $this->actingAs($user)->withSession(['popup' => 'Makanan Ditandai Sudah Dimakan'])->get('/pengingat')
            ->assertOk()->assertSee('Makanan Ditandai Sudah Dimakan')->assertSee('Oke');
    }
}
