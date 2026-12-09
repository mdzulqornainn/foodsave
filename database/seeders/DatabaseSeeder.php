<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Jumlah makanan contoh untuk setiap pengguna biasa. */
    private const FOODS_PER_USER = 20;

    public function run(): void
    {
        // Produksi (server): hanya buat akun admin dari .env, tanpa data contoh
        if (app()->environment('production') && ! config('foodsave.seed_demo')) {
            $this->seedProductionAdmin();

            return;
        }

        // Semua akun hasil seeding memakai password yang sama
        $password = Hash::make('12345678');

        User::updateOrCreate(
            ['email' => 'admin@foodsave.test'],
            ['name' => 'Rifky', 'password' => $password, 'is_admin' => true]
        );

        // Akun pengguna biasa untuk mencoba halaman Pengingat & Riwayat
        User::updateOrCreate(
            ['email' => 'user@foodsave.test'],
            ['name' => 'Asiq', 'password' => $password, 'is_admin' => false]
        );

        // Data contoh pengguna kost
        if (User::where('is_admin', false)->count() <= 1) {
            User::factory(15)->create(['password' => $password])
                ->each(fn (User $user) => $user->update(['is_active' => fake()->boolean(70)]));
        }

        // Setiap pengguna biasa memiliki tepat 20 makanan:
        // 12 masih tersimpan, 6 sudah dikonsumsi, 2 terbuang
        User::where('is_admin', false)->each(function (User $user) {
            if ($user->foods()->count() === self::FOODS_PER_USER) {
                return;
            }

            $user->foods()->delete();
            Food::factory(12)->create(['user_id' => $user->id, 'status' => 'tersimpan']);
            Food::factory(6)->finished('terselamatkan')->create(['user_id' => $user->id]);
            Food::factory(2)->finished('terbuang')->create(['user_id' => $user->id]);
        });

        // Isi waktu login terakhir contoh untuk Log Aktivitas
        User::where('is_admin', false)->whereNull('last_login_at')->each(
            fn (User $user) => $user->forceFill(['last_login_at' => fake()->dateTimeBetween('-45 days', 'now')])->save()
        );

        // Samakan juga password akun hasil seeding sebelumnya
        User::query()->update(['password' => $password]);
    }

    private function seedProductionAdmin(): void
    {
        $email = config('foodsave.admin.email');
        $password = config('foodsave.admin.password');

        if (! $email || ! $password || strlen($password) < 8) {
            $this->command?->error('Isi ADMIN_EMAIL dan ADMIN_PASSWORD (min. 8 karakter) di .env terlebih dahulu.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => config('foodsave.admin.name'), 'password' => Hash::make($password), 'is_admin' => true, 'is_active' => true]
        );

        $this->command?->info("Akun admin {$email} siap.");
    }
}
