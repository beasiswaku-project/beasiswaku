<?php

namespace Database\Factories;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use App\Models\Program;
use App\Models\TahapSeleksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TahapSeleksi>
 */
class TahapSeleksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'nama_tahap' => NamaTahap::Administrasi,
            'urutan' => 1,
            'status' => StatusTahap::BelumMulai,
        ];
    }

    /**
     * Indicate the given stage, placed at its default position.
     */
    public function tahap(NamaTahap $tahap): static
    {
        return $this->state(fn (array $attributes) => [
            'nama_tahap' => $tahap,
            'urutan' => $tahap->urutanBawaan(),
        ]);
    }

    /**
     * Indicate that the stage is running.
     */
    public function berjalan(): static
    {
        return $this->state(fn (array $attributes) => ['status' => StatusTahap::Berjalan]);
    }

    /**
     * Indicate that the stage has finished.
     */
    public function selesai(): static
    {
        return $this->state(fn (array $attributes) => ['status' => StatusTahap::Selesai]);
    }
}
