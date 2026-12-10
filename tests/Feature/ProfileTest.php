<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_popup_shown_and_password_changed(): void
    {
        $user = User::factory()->create(['password' => Hash::make('12345678')]);

        $this->actingAs($user)->get('/pengingat')->assertSee('Detail Pengguna')->assertSee($user->email);

        $this->actingAs($user)->from('/pengingat')->put('/profil/password', [
            'current_password' => 'salah123', 'password' => 'barubaru1', 'password_confirmation' => 'barubaru1',
        ])->assertSessionHasErrors('current_password', null, 'password');

        $this->actingAs($user)->from('/pengingat')->put('/profil/password', [
            'current_password' => '12345678', 'password' => 'barubaru1', 'password_confirmation' => 'barubaru1',
        ])->assertRedirect(route('pengingat'))->assertSessionHas('popup');

        $this->assertTrue(Hash::check('barubaru1', $user->fresh()->password));
    }
}
