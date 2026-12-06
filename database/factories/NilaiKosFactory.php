<?php

namespace Database\Factories;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NilaiKos>
 */
class NilaiKosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kos_id' => Kos::factory(),
            'kriteria_id' => Kriteria::factory(),
            'nilai' => fake()->randomFloat(2, 1, 100),
        ];
    }
}
