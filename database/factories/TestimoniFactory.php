<?php

namespace Database\Factories;

use App\Enums\StatusModerasi;
use App\Models\Penerima;
use App\Models\Testimoni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimoni>
 */
class TestimoniFactory extends Factory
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
            'isi' => fake()->paragraph(3),
            'status_moderasi' => StatusModerasi::Menunggu,
        ];
    }

    /**
     * Indicate that the testimonial was approved for the public page.
     */
    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => ['status_moderasi' => StatusModerasi::Disetujui]);
    }
}
