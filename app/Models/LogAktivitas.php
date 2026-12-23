<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * An audit entry of an important admin action (KF-35). Entries are written
 * by the system and can never be changed or deleted.
 */
#[Table('log_aktivitas')]
class LogAktivitas extends Model
{
    public const UPDATED_AT = null;

    /**
     * Every action that is logged, with the label shown to admins.
     *
     * @var array<string, string>
     */
    public const AKSI = [
        'penilaian.tambah' => 'Input nilai',
        'penilaian.revisi' => 'Revisi nilai',
        'penilaian.hapus' => 'Hapus nilai',
        'dokumen.verifikasi' => 'Verifikasi dokumen',
        'pendaftaran.ubah_status' => 'Ubah status pendaftaran',
        'penyedia.ubah_status' => 'Ubah status penyedia',
        'program.ubah_status' => 'Ubah status program',
        'penerima.tetapkan' => 'Tetapkan penerima',
        'penerima.ubah_status' => 'Ubah status penerima',
        'penerima.hapus' => 'Hapus penerima',
        'akun.nonaktif' => 'Nonaktifkan akun',
        'konfigurasi_penilaian.tambah' => 'Buat versi konfigurasi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Log aktivitas tidak dapat diubah.'));
        static::deleting(fn () => throw new LogicException('Log aktivitas tidak dapat dihapus.'));
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The readable name of the action.
     */
    public function labelAksi(): string
    {
        return self::AKSI[$this->aksi] ?? $this->aksi;
    }

    /**
     * Filter by actor, action, and date range; empty or invalid values are ignored.
     *
     * @param  Builder<self>  $query
     * @param  array{pelaku?: int|string|null, aksi?: string|null, dari?: string|null, sampai?: string|null}  $filter
     */
    #[Scope]
    protected function filter(Builder $query, array $filter): void
    {
        $query
            ->when($filter['pelaku'] ?? null, fn (Builder $query, int|string $id) => $query->where('user_id', $id))
            ->when($filter['aksi'] ?? null, fn (Builder $query, string $aksi) => $query->where('aksi', $aksi))
            ->when(self::tanggal($filter['dari'] ?? null), fn (Builder $query, string $tanggal) => $query->whereDate('created_at', '>=', $tanggal))
            ->when(self::tanggal($filter['sampai'] ?? null), fn (Builder $query, string $tanggal) => $query->whereDate('created_at', '<=', $tanggal));
    }

    /**
     * The value when it is a valid Y-m-d date, otherwise null.
     */
    private static function tanggal(?string $nilai): ?string
    {
        if ($nilai === null || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }

        [$tahun, $bulan, $hari] = array_map('intval', explode('-', $nilai));

        return checkdate($bulan, $hari, $tahun) ? $nilai : null;
    }

    /**
     * Record who did what to which entity, with the values before and after.
     *
     * @param  array<string, mixed>|null  $dataLama
     * @param  array<string, mixed>|null  $dataBaru
     */
    public static function catat(User $pelaku, string $aksi, Model $entitas, ?array $dataLama = null, ?array $dataBaru = null, ?string $alasan = null): self
    {
        $log = new self;
        $log->user_id = $pelaku->id;
        $log->aksi = $aksi;
        $log->entitas = $entitas->getTable();
        $log->entitas_id = $entitas->getKey();
        $log->data_lama = $dataLama;
        $log->data_baru = $dataBaru;
        $log->alasan = $alasan;
        $log->save();

        return $log;
    }
}
