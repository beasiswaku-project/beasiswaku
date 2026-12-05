<?php

namespace App\Models;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use Database\Factories\TahapSeleksiFactory;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A selection stage activated on a program. The program and stage name are
 * fixed when it is activated; order and status are set explicitly by the
 * controller, so nothing is mass assignable.
 */
#[Table('tahap_seleksi', timestamps: false)]
class TahapSeleksi extends Model
{
    /** @use HasFactory<TahapSeleksiFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => StatusTahap::BelumMulai->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nama_tahap' => NamaTahap::class,
            'status' => StatusTahap::class,
            'urutan' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Program, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function isBerjalan(): bool
    {
        return $this->status === StatusTahap::Berjalan;
    }

    public function isSelesai(): bool
    {
        return $this->status === StatusTahap::Selesai;
    }

    /**
     * Scores can only be entered once a stage has started, so a stage that
     * has not started yet can be removed without losing any score.
     */
    public function isDeletable(): bool
    {
        return $this->status === StatusTahap::BelumMulai;
    }
}
