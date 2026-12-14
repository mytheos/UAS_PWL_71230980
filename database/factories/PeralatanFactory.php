<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PeralatanFactory extends Factory
{
    public function definition(): array
    {
        $katalog = [
            'Kamera digital' => 'Fotografi',
            'Tripod' => 'Fotografi',
            'Proyektor' => 'Presentasi',
            'Layar proyeksi' => 'Presentasi',
            'Mikrofon' => 'Audio',
            'Perekam suara' => 'Audio',
            'Multimeter' => 'Elektronika',
            'Solder' => 'Elektronika',
        ];
        $nama = fake()->randomElement(array_keys($katalog));

        return [
            'kode_alat' => fake()->unique()->numerify('ALT-######'),
            'nama_alat' => $nama,
            'kategori' => $katalog[$nama],
            'stok' => fake()->numberBetween(5, 20),
            'kondisi' => 'baik',
        ];
    }
}
