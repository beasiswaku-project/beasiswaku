<?php

namespace App\Models;

use App\Enums\StatusReview;
use Database\Factories\LaporanStudiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A recipient's semester progress report. The recipient, proof file path,
 * and review result are set explicitly, so only the report content is fillable.
 */
#[Table('laporan_studi', timestamps: false)]
#[Fillable(['semester', 'ipk_semester', 'kendala'])]
class LaporanStudi extends Model
{
    /** @use HasFactory<LaporanStudiFactory> */
    use HasFactory;

    /**
     * Folder on the private disk that holds report proof files.
     */
    public const string FOLDER = 'laporan-studi';

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status_review' => StatusReview::Menunggu->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'ipk_semester' => 'decimal:2',
            'status_review' => StatusReview::class,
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
     * The student can change a report until it is approved.
     */
    public function isDapatDiubah(): bool
    {
        return $this->status_review !== StatusReview::Disetujui;
    }

    /**
     * The student can delete a report that has not been reviewed yet.
     */
    public function isDapatDihapus(): bool
    {
        return $this->status_review === StatusReview::Menunggu;
    }
}
