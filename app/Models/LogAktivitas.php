<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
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
