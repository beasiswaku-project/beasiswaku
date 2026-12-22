<?php

namespace Database\Factories;

use App\Enums\StatusJadwal;
use App\Models\JadwalWawancara;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalWawancara>
 */
class JadwalWawancaraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pendaftaran_id' => Pendaftaran::factory()->dikirim(),
            'tanggal' => now()->addWeek()->setTime(9, 0),
            'lokasi_atau_link' => 'https://meet.example.com/'.fake()->lexify('???-????'),
            'status' => StatusJadwal::Dijadwalkan,
        ];
    }

    /**
     * Indicate that the interview has been cancelled.
     */
    public function dibatalkan(): static
    {
        return $this->state(fn (array $attributes) => ['status' => StatusJadwal::Dibatalkan]);
    }
}
