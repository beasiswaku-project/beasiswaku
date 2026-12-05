<?php

namespace Database\Factories;

use App\Enums\StatusPendaftaran;
use App\Enums\StatusPenerima;
use App\Models\Pendaftaran;
use App\Models\Penerima;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penerima>
 */
class PenerimaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pendaftaran_id' => Pendaftaran::factory()->dikirim()->state(['status' => StatusPendaftaran::Diterima]),
            'status' => StatusPenerima::Aktif,
            'tgl_penetapan' => today(),
            'alasan_penetapan' => null,
        ];
    }

    /**
     * Indicate that the scholarship has been revoked.
     */
    public function dicabut(): static
    {
        return $this->state(fn (array $attributes) => ['status' => StatusPenerima::Dicabut]);
    }
}
