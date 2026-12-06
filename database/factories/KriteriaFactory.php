<?php

namespace Database\Factories;

use App\Models\Kriteria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kriteria>
 */
class KriteriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'C'.fake()->unique()->numberBetween(10, 999),
            'kunci_sistem' => null,
            'nama' => fake()->words(2, true),
            'satuan' => 'poin',
            'tipe' => fake()->randomElement(['benefit', 'cost']),
            'bobot' => 0.1000,
            'urutan' => fake()->numberBetween(1, 20),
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
