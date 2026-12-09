<?php

namespace App\Models;

use Database\Factories\ArtikelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A tips or guide article that helps students apply for scholarships. The
 * author is set explicitly by the controller.
 */
#[Table('artikel', timestamps: false)]
#[Fillable(['judul', 'isi', 'kategori', 'tgl_terbit'])]
class Artikel extends Model
{
    /** @use HasFactory<ArtikelFactory> */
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

    public function isTerbit(): bool
    {
        return $this->tgl_terbit !== null && $this->tgl_terbit->lte(today());
    }

    /**
     * Articles whose publication date has arrived, the newest first.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function terbit(Builder $query): void
    {
        $query->whereNotNull('tgl_terbit')->whereDate('tgl_terbit', '<=', today())->orderByDesc('tgl_terbit')->orderByDesc('id');
    }

    /**
     * Filter articles whose title or content contains the keyword.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, fn (Builder $query) => $query->where(
            fn (Builder $query) => $query
                ->whereLike('judul', "%{$keyword}%")
                ->orWhereLike('isi', "%{$keyword}%")
        ));
    }

    /**
     * Filter articles in the given category.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function dalamKategori(Builder $query, ?string $kategori): void
    {
        $query->when($kategori, fn (Builder $query) => $query->where('kategori', $kategori));
    }
}
