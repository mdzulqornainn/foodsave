<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_registrasi_tampil(): void
    {
        $this->get('/register')->assertOk()->assertSee('Registrasi')->assertSee('Konfirmasi Password');
    }

    public function test_daftar_akun_baru_langsung_masuk_sebagai_pengguna_biasa(): void
    {
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi.uji@foodsave.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'budi.uji@foodsave.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
    }

    public function test_validasi_registrasi(): void
    {
        User::factory()->create(['email' => 'sudah.ada@foodsave.test']);

        $this->from('/register')->post('/register', [
            'name' => '',
            'email' => 'sudah.ada@foodsave.test',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertRedirect('/register')->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }
}
