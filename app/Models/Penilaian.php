<?php

namespace App\Models;

use App\Enums\KomponenPenilaian;
use Database\Factories\PenilaianFactory;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * One component score given by an admin during a selection stage. Wrong
 * entries are soft deleted with a reason so the history stays traceable.
 * Columns are set explicitly by the controller, so nothing is mass assignable.
 */
#[Table('penilaian', timestamps: false)]
class Penilaian extends Model
{
    /** @use HasFactory<PenilaianFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'komponen' => KomponenPenilaian::class,
            'nilai' => 'float',
        ];
    }

    /**
     * @return BelongsTo<Pendaftaran, $this>
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /**
     * @return BelongsTo<TahapSeleksi, $this>
     */
    public function tahap(): BelongsTo
    {
        return $this->belongsTo(TahapSeleksi::class, 'tahap_id');
    }
}
