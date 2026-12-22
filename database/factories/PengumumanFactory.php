<?php

namespace Database\Factories;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengumuman>
 */
class PengumumanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->admin(),
            'program_id' => null,
            'judul' => 'Pengumuman '.fake()->words(3, true),
            'isi' => fake()->paragraph(),
            'tgl_terbit' => today()->subDay(),
        ];
    }

    /**
     * Indicate that the announcement will be published later.
     */
    public function terjadwal(): static
    {
        return $this->state(fn (array $attributes) => ['tgl_terbit' => today()->addWeek()]);
    }
}
