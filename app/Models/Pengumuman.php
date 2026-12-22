<?php

namespace App\Models;

use Database\Factories\PengumumanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An official announcement, either for everyone (no program) or for the
 * applicants of one program. The author is set explicitly by the controller.
 */
#[Table('pengumuman', timestamps: false)]
#[Fillable(['program_id', 'judul', 'isi', 'tgl_terbit'])]
class Pengumuman extends Model
{
    /** @use HasFactory<PengumumanFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_terbit' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Program, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function isGlobal(): bool
    {
        return $this->program_id === null;
    }

    public function isTerbit(): bool
    {
        return $this->tgl_terbit !== null && $this->tgl_terbit->lte(today());
    }

    /**
     * Announcements whose publication date has arrived, the newest first.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function terbit(Builder $query): void
    {
        $query->whereNotNull('tgl_terbit')->whereDate('tgl_terbit', '<=', today())->orderByDesc('tgl_terbit')->orderByDesc('id');
    }

    /**
     * Announcements meant for everyone.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function umum(Builder $query): void
    {
        $query->whereNull('program_id');
    }

    /**
     * Announcements a student should see: global ones plus those of the
     * programs they registered for.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function untukMahasiswa(Builder $query, ?Mahasiswa $mahasiswa): void
    {
        $query->where(fn (Builder $query) => $query
            ->whereNull('program_id')
            ->when($mahasiswa, fn (Builder $query, Mahasiswa $mahasiswa) => $query->orWhereIn('program_id', $mahasiswa->pendaftaran()->select('program_id'))));
    }
}
