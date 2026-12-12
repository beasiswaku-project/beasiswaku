<?php

namespace App\Models;

use App\Enums\StatusPenerima;
use Database\Factories\PenerimaFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A registration chosen as a scholarship recipient. Every column is set by
 * the controller (registration, status, date, reason), so nothing is mass assignable.
 */
#[Table('penerima', timestamps: false)]
class Penerima extends Model
{
    /** @use HasFactory<PenerimaFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => StatusPenerima::Aktif->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusPenerima::class,
            'tgl_penetapan' => 'date',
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
     * Disbursements, the newest period first.
     *
     * @return HasMany<Pencairan, $this>
     */
    public function pencairan(): HasMany
    {
        return $this->hasMany(Pencairan::class)->orderByDesc('id');
    }

    /**
     * Semester progress reports, the latest semester first.
     *
     * @return HasMany<LaporanStudi, $this>
     */
    public function laporanStudi(): HasMany
    {
        return $this->hasMany(LaporanStudi::class)->orderByDesc('semester');
    }

    /**
     * The recipient's testimonial, if written.
     *
     * @return HasOne<Testimoni, $this>
     */
    public function testimoni(): HasOne
    {
        return $this->hasOne(Testimoni::class);
    }

    /**
     * A recipient entered by mistake can be removed only while no
     * disbursement has been recorded for them.
     */
    public function isDeletable(): bool
    {
        return ! $this->pencairan()->exists();
    }

    public function isAktif(): bool
    {
        return $this->status === StatusPenerima::Aktif;
    }

    /**
     * Filter recipients whose student name or program title contains the keyword.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, fn (Builder $query) => $query->whereHas(
            'pendaftaran',
            fn (Builder $query) => $query->search($keyword),
        ));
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
            ->when(StatusPenerima::tryFrom((string) ($filter['status'] ?? '')), fn (Builder $query, StatusPenerima $status) => $query->where('status', $status));
    }
}
