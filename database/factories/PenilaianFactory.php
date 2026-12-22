<?php

namespace Database\Factories;

use App\Enums\KomponenPenilaian;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Models\TahapSeleksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penilaian>
 */
class PenilaianFactory extends Factory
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
            'tahap_id' => TahapSeleksi::factory()->berjalan(),
            'komponen' => KomponenPenilaian::Prestasi,
            'nilai' => fake()->numberBetween(50, 100),
            'catatan' => null,
        ];
    }
}
