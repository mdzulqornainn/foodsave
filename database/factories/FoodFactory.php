<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FoodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Telur', 'Mie Instan', 'Roti Tawar Gandum', 'Susu Kedelai', 'Sarden', 'Nugget', 'Sosis Frozen Food', 'Susu Ultra Milk', 'Roti Pisang', 'Tempe', 'Tahu']),
            'category' => fake()->randomElement(['Camilan', 'Lauk', 'Minuman', 'Roti', 'Makanan Pokok']),
            'quantity' => fake()->numberBetween(1, 10),
            'storage_location' => fake()->randomElement(['Meja makan', 'Kulkas', 'Freezer', 'Lemari dapur']),
            'expiry_date' => fake()->dateTimeBetween('now', '+14 days'),
            'status' => fake()->randomElement(['tersimpan', 'tersimpan', 'terselamatkan', 'terbuang']),
        ];
    }

    /** Makanan yang sudah selesai (masuk Riwayat). */
    public function finished(string $status = 'terselamatkan'): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'finished_at' => fake()->dateTimeBetween('-2 months', 'now'),
        ]);
    }
}
