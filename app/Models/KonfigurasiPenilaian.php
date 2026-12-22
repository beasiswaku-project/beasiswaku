<?php

namespace App\Models;

use Database\Factories\KonfigurasiPenilaianFactory;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * A versioned set of scoring weights and thresholds (KF-36). Rows are
 * append-only, so the table only has a `created_at` column. Missing keys fall
 * back to the proposal's defaults so older versions keep working.
 */
#[Table('konfigurasi_penilaian')]
class KonfigurasiPenilaian extends Model
{
    /** @use HasFactory<KonfigurasiPenilaianFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    /**
     * Final score weights from the proposal (subbab 4.6.2), used for the first version.
     *
     * @var array<string, float>
     */
    public const array BOBOT_AWAL = [
        'ekonomi' => 0.40,
        'ipk' => 0.20,
        'prestasi' => 0.15,
        'esai' => 0.10,
        'wawancara' => 0.15,
    ];

    /**
     * Economic score weights from the proposal (subbab 4.6.1), stored under
     * the `skor_ekonomi` key of `bobot`.
     *
     * @var array<string, float>
     */
    public const array BOBOT_EKONOMI_AWAL = [
        'penghasilan' => 0.50,
        'bantuan' => 0.25,
        'wilayah' => 0.25,
    ];

    /**
     * Per-capita income brackets from Tabel 4.13: an income up to `maksimum`
     * scores `skor`; anything above the last bracket scores 0.
     *
     * @var list<array{maksimum: int, skor: int}>
     */
    public const array BATAS_PENGHASILAN_AWAL = [
        ['maksimum' => 500_000, 'skor' => 100],
        ['maksimum' => 1_000_000, 'skor' => 80],
        ['maksimum' => 1_500_000, 'skor' => 60],
        ['maksimum' => 2_000_000, 'skor' => 40],
        ['maksimum' => 3_000_000, 'skor' => 20],
    ];

    /**
     * Thresholds from the proposal (subbab 4.6.1 and 4.6.4), used for the first version.
     *
     * @var array<string, mixed>
     */
    public const array AMBANG_AWAL = [
        'desil_dtsen_maksimum' => 4,
        'kurang_mampu_per_kapita' => 1_000_000,
        'batas_penghasilan' => self::BATAS_PENGHASILAN_AWAL,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bobot' => 'array',
            'ambang' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Programs scored with this version.
     *
     * @return HasMany<Program, $this>
     */
    public function program(): HasMany
    {
        return $this->hasMany(Program::class, 'konfigurasi_id');
    }

    /**
     * The newest configuration version, creating version 1 with the proposal's
     * defaults when none exists yet. New programs are linked to this version.
     */
    public static function versiTerbaru(User $pembuat): self
    {
        return static::query()->orderByDesc('versi')->first()
            ?? static::query()->forceCreate([
                'versi' => 1,
                'bobot' => [...self::BOBOT_AWAL, 'skor_ekonomi' => self::BOBOT_EKONOMI_AWAL],
                'ambang' => self::AMBANG_AWAL,
                'dibuat_oleh' => $pembuat->id,
            ]);
    }

    /**
     * Store a new version numbered after the newest one. Versions are
     * append-only: existing versions are never changed (subbab 4.6.5).
     *
     * @param  array<string, mixed>  $bobot
     * @param  array<string, mixed>  $ambang
     */
    public static function buatVersiBaru(User $pembuat, array $bobot, array $ambang): self
    {
        return DB::transaction(function () use ($pembuat, $bobot, $ambang): self {
            $versi = static::query()->forceCreate([
                'versi' => (int) static::query()->lockForUpdate()->max('versi') + 1,
                'bobot' => $bobot,
                'ambang' => $ambang,
                'dibuat_oleh' => $pembuat->id,
            ]);

            LogAktivitas::catat($pembuat, 'konfigurasi_penilaian.tambah', $versi, dataBaru: ['versi' => $versi->versi, 'bobot' => $bobot, 'ambang' => $ambang]);

            return $versi;
        });
    }

    /**
     * Final score weights, falling back to the proposal's defaults for any missing key.
     *
     * @return array{ekonomi: float, ipk: float, prestasi: float, esai: float, wawancara: float}
     */
    public function bobotNilaiAkhir(): array
    {
        return array_map(floatval(...), array_merge(self::BOBOT_AWAL, Arr::only($this->bobot ?? [], array_keys(self::BOBOT_AWAL))));
    }

    /**
     * Economic score weights, falling back to the proposal's defaults.
     *
     * @return array{penghasilan: float, bantuan: float, wilayah: float}
     */
    public function bobotSkorEkonomi(): array
    {
        return array_map(floatval(...), array_merge(self::BOBOT_EKONOMI_AWAL, Arr::only($this->bobot['skor_ekonomi'] ?? [], array_keys(self::BOBOT_EKONOMI_AWAL))));
    }

    /**
     * Per-capita income brackets, sorted from the lowest limit.
     *
     * @return list<array{maksimum: int, skor: int}>
     */
    public function batasPenghasilan(): array
    {
        return collect($this->ambang['batas_penghasilan'] ?? self::BATAS_PENGHASILAN_AWAL)
            ->map(fn (array $batas): array => ['maksimum' => (int) $batas['maksimum'], 'skor' => (int) $batas['skor']])
            ->sortBy('maksimum')
            ->values()
            ->all();
    }

    /**
     * Highest DTSEN decile that counts as receiving assistance.
     */
    public function desilDtsenMaksimum(): int
    {
        return (int) ($this->ambang['desil_dtsen_maksimum'] ?? self::AMBANG_AWAL['desil_dtsen_maksimum']);
    }

    /**
     * Per-capita income at or below which a recipient counts as low income (subbab 4.6.4).
     */
    public function ambangKurangMampu(): int
    {
        return (int) ($this->ambang['kurang_mampu_per_kapita'] ?? self::AMBANG_AWAL['kurang_mampu_per_kapita']);
    }
}
