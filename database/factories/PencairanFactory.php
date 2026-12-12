<?php

namespace Database\Factories;

use App\Enums\StatusPencairan;
use App\Models\Pencairan;
use App\Models\Penerima;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pencairan>
 */
class PencairanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'penerima_id' => Penerima::factory(),
            'periode' => 'Semester '.fake()->unique()->numberBetween(1, 1000),
            'jumlah' => fake()->randomElement([1_500_000, 2_400_000, 3_000_000]),
            'status' => StatusPencairan::Menunggu,
            'tgl_cair' => null,
        ];
    }

    /**
     * Indicate that the funds have been disbursed.
     */
    public function dicairkan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusPencairan::Dicairkan,
            'tgl_cair' => today()->subDays(3),
        ]);
    }
}
