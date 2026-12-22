<?php

namespace App\Models;

use App\Enums\StatusPencairan;
use Database\Factories\PencairanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A record of funds disbursed to a recipient for one period. It only tracks
 * the disbursement; no real payment is made. The recipient and status are set
 * explicitly by the controller.
 */
#[Table('pencairan', timestamps: false)]
#[Fillable(['periode', 'jumlah', 'tgl_cair'])]
class Pencairan extends Model
{
    /** @use HasFactory<PencairanFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => StatusPencairan::Menunggu->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'status' => StatusPencairan::class,
            'tgl_cair' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Penerima, $this>
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Penerima::class);
    }
}
