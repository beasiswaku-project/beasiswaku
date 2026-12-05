<?php

namespace App\Models;

use Database\Factories\MahasiswaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * A student's academic and economic profile, used for scholarship matching
 * and the economic need score. `user_id` is set from the authenticated user,
 * never from request input, so it is intentionally not fillable.
 */
#[Table('mahasiswa', timestamps: false)]
#[Fillable([
    'wilayah_id',
    'jenjang_id',
    'kampus',
    'penghasilan_ortu',
    'jml_tanggungan',
    'punya_kipk',
    'terdaftar_dtsen',
    'desil_dtsen',
    'kondisi_khusus',
])]
class Mahasiswa extends Model
{
    /** @use HasFactory<MahasiswaFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'penghasilan_ortu' => 'decimal:2',
            'jml_tanggungan' => 'integer',
            'punya_kipk' => 'boolean',
            'terdaftar_dtsen' => 'boolean',
            'desil_dtsen' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Wilayah, $this>
     */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class);
    }

    /**
     * @return BelongsTo<Jenjang, $this>
     */
    public function jenjang(): BelongsTo
    {
        return $this->belongsTo(Jenjang::class);
    }

    /**
     * GPA entries per semester, newest semester first.
     *
     * @return HasMany<RiwayatPendidikan, $this>
     */
    public function riwayatPendidikan(): HasMany
    {
        return $this->hasMany(RiwayatPendidikan::class)->orderByDesc('semester')->orderByDesc('id');
    }

    /**
     * Scholarship registrations, newest first.
     *
     * @return HasMany<Pendaftaran, $this>
     */
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class)->orderByDesc('id');
    }

    /**
     * Achievements and organisation memberships.
     *
     * @return HasMany<Prestasi, $this>
     */
    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class)->orderByDesc('id');
    }

    /**
     * The most recent GPA: the latest semester at the student's current level,
     * falling back to the latest semester at any level.
     */
    public function ipkTerakhir(): ?float
    {
        $riwayat = $this->riwayatPendidikan->firstWhere('jenjang_id', $this->jenjang_id)
            ?? $this->riwayatPendidikan->first();

        return $riwayat?->ipk === null ? null : (float) $riwayat->ipk;
    }

    /**
     * The latest semester recorded at the student's current level, if any.
     */
    public function semesterTerakhir(): ?int
    {
        return $this->riwayatPendidikan->firstWhere('jenjang_id', $this->jenjang_id)?->semester;
    }

    /**
     * Checklist behind the profile completeness indicator, keyed by item label.
     *
     * @return array<string, bool>
     */
    public function kelengkapan(): array
    {
        return [
            'Kampus dan jenjang' => filled($this->kampus) && filled($this->jenjang_id),
            'Wilayah asal' => filled($this->wilayah_id),
            'Data ekonomi keluarga' => $this->penghasilan_ortu !== null && $this->jml_tanggungan >= 1,
            'Status DTSEN' => ! $this->terdaftar_dtsen || filled($this->desil_dtsen),
            'Riwayat IPK' => $this->ipkTerakhir() !== null,
        ];
    }

    /**
     * Percentage (0–100) of completed checklist items.
     */
    public function persentaseKelengkapan(): int
    {
        $items = $this->kelengkapan();

        return (int) round(count(array_filter($items)) / count($items) * 100);
    }

    /**
     * Whether every checklist item is complete, which registration requires.
     */
    public function isLengkap(): bool
    {
        return ! in_array(false, $this->kelengkapan(), true);
    }

    /**
     * Filter profiles whose owner name, email, or campus contains the given keyword.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, fn (Builder $query) => $query->where(
            fn (Builder $query) => $query
                ->whereLike('kampus', "%{$keyword}%")
                ->orWhereHas('user', fn (Builder $query) => $query
                    ->whereLike('nama', "%{$keyword}%")
                    ->orWhereLike('email', "%{$keyword}%"))
        ));
    }

    /**
     * Filter profiles by account status: `aktif`, `nonaktif`, or anything else for all.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function statusAkun(Builder $query, ?string $status): void
    {
        $query->when(
            in_array($status, ['aktif', 'nonaktif'], true),
            fn (Builder $query) => $query->whereHas('user', fn (Builder $query) => $query->where('is_active', $status === 'aktif')),
        );
    }

    /**
     * Scholarships the student has been awarded, through their registrations.
     *
     * @return HasManyThrough<Penerima, Pendaftaran, $this>
     */
    public function penerima(): HasManyThrough
    {
        return $this->hasManyThrough(Penerima::class, Pendaftaran::class);
    }
}
