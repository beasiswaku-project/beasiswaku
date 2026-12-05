<?php

namespace Database\Factories;

use App\Enums\StatusReview;
use App\Models\LaporanStudi;
use App\Models\Penerima;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaporanStudi>
 */
class LaporanStudiFactory extends Factory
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
            'semester' => fake()->unique()->numberBetween(1, 14),
            'ipk_semester' => fake()->randomFloat(2, 2.5, 4),
            'kendala' => null,
            'bukti_path' => null,
            'status_review' => StatusReview::Menunggu,
            'catatan' => null,
        ];
    }

    /**
     * Indicate that the admin asked for a revision.
     */
    public function revisi(): static
    {
        return $this->state(fn (array $attributes) => ['status_review' => StatusReview::Revisi, 'catatan' => 'Lampirkan KHS resmi.']);
    }

    /**
     * Indicate that the report has been approved.
     */
    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => ['status_review' => StatusReview::Disetujui]);
    }
}
