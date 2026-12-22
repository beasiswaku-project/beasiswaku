<?php

namespace App\Models;

use App\Enums\JenisPenyedia;
use Database\Factories\PenyediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('penyedia', timestamps: false)]
#[Fillable(['nama_penyedia', 'jenis', 'kontak', 'alamat', 'is_active'])]
class Penyedia extends Model
{
    /** @use HasFactory<PenyediaFactory> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = ['is_active' => true];

    protected function casts(): array
    {
        return [
            'jenis' => JenisPenyedia::class,
            'is_active' => 'boolean',
        ];
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function isDeletable(): bool
    {
        return ! $this->programs()->exists();
    }

    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, fn (Builder $query) => $query->where(
            fn (Builder $query) => $query
                ->whereLike('nama_penyedia', "%{$keyword}%")
                ->orWhereLike('kontak', "%{$keyword}%")
        ));
    }

    /**
     * Filter by active state; any other value shows every provider.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function ofStatus(Builder $query, ?string $status): void
    {
        $query->when(in_array($status, ['aktif', 'nonaktif'], true), fn (Builder $query) => $query->where('is_active', $status === 'aktif'));
    }

    #[Scope]
    protected function ofJenis(Builder $query, ?string $jenis): void
    {
        $query->when(JenisPenyedia::tryFrom((string) $jenis), fn (Builder $query, JenisPenyedia $jenis) => $query->where('jenis', $jenis));
    }
}
