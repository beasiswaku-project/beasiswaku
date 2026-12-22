<?php

namespace Database\Factories;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artikel>
 */
class ArtikelFactory extends Factory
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
            'judul' => 'Tips '.fake()->words(4, true),
            'isi' => fake()->paragraphs(3, true),
            'kategori' => fake()->randomElement(['Pendaftaran', 'Dokumen', 'Wawancara']),
            'tgl_terbit' => today()->subDay(),
        ];
    }

    /**
     * Indicate that the article will be published later.
     */
    public function terjadwal(): static
    {
        return $this->state(fn (array $attributes) => ['tgl_terbit' => today()->addWeek()]);
    }
}
