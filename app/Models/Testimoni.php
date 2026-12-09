<?php

namespace App\Models;

use App\Enums\StatusModerasi;
use Database\Factories\TestimoniFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A recipient's story about their scholarship. Only testimonials approved by
 * an admin are shown publicly; the recipient and status are set explicitly.
 */
#[Table('testimoni', timestamps: false)]
#[Fillable(['isi'])]
class Testimoni extends Model
{
    /** @use HasFactory<TestimoniFactory> */
    use HasFactory;

    /**
     * Minimum length of a testimonial in characters.
     */
    public const int PANJANG_MINIMUM = 30;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status_moderasi' => StatusModerasi::Menunggu->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_moderasi' => StatusModerasi::class,
        ];
    }

    /**
     * @return BelongsTo<Penerima, $this>
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Penerima::class);
    }

    /**
     * Testimonials approved for the public page.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function disetujui(Builder $query): void
    {
        $query->where('status_moderasi', StatusModerasi::Disetujui);
    }
}
