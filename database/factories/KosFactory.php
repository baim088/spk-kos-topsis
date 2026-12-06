<?php

namespace Database\Factories;

use App\Models\Kos;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Kos>
 */
class KosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = 'Kos '.fake()->unique()->lastName();

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(100, 9999),
            'jenis_kelamin' => fake()->randomElement(['putra', 'putri', 'campur']),
            'alamat' => fake()->streetAddress(),
            'latitude' => -6.3459038 + fake()->randomFloat(5, -0.02, 0.02),
            'longitude' => 106.6914715 + fake()->randomFloat(5, -0.02, 0.02),
            'deskripsi' => 'AC, Kasur, Lemari, WiFi',
            'tautan_sumber' => 'https://mamikos.com/room/'.fake()->unique()->slug(3),
            'data_lengkap' => false,
            'aktif' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes): array => [
            'aktif' => false,
        ]);
    }
}
