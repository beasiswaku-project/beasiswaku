<?php

namespace App\Models;

use App\Enums\StatusJadwal;
use Database\Factories\JadwalWawancaraFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An interview appointment for a registration. The registration and status
 * are set explicitly by the controller; only the date and place are fillable.
 */
#[Table('jadwal_wawancara', timestamps: false)]
#[Fillable(['tanggal', 'lokasi_atau_link'])]
class JadwalWawancara extends Model
{
    /** @use HasFactory<JadwalWawancaraFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => StatusJadwal::Dijadwalkan->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'status' => StatusJadwal::class,
        ];
    }

    /**
     * @return BelongsTo<Pendaftaran, $this>
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function isDijadwalkan(): bool
    {
        return $this->status === StatusJadwal::Dijadwalkan;
    }

    /**
     * Filter by program and status; empty or unknown values are ignored.
     *
     * @param  Builder<self>  $query
     * @param  array{program?: int|string|null, status?: string|null}  $filter
     */
    #[Scope]
    protected function filter(Builder $query, array $filter): void
    {
        $query
            ->when($filter['program'] ?? null, fn (Builder $query, int|string $id) => $query->whereRelation('pendaftaran', 'program_id', $id))
            ->when(StatusJadwal::tryFrom((string) ($filter['status'] ?? '')), fn (Builder $query, StatusJadwal $status) => $query->where('status', $status));
    }
}
