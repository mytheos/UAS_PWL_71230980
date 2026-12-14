<?php

namespace Database\Factories;

use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransaksiPeminjamanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'peralatan_id' => Peralatan::factory(),
            'jumlah' => fake()->numberBetween(1, 3),
            'tanggal_pinjam' => fake()->dateTimeBetween('-1 month', 'today')->format('Y-m-d'),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ];
    }

    public function dikembalikan(): static
    {
        return $this->state(fn (array $attributes) => [
            'tanggal_kembali' => fake()->dateTimeBetween($attributes['tanggal_pinjam'], 'now')->format('Y-m-d'),
            'status' => 'dikembalikan',
        ]);
    }
}
