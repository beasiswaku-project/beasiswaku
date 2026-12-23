<?php

namespace App\Models;

use App\Enums\NamaTahap;
use App\Enums\StatusProgram;
use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;

/**
 * A scholarship program offered by a provider. `status` is changed through its
 * own endpoint and `konfigurasi_id` is assigned by the system, so neither is fillable.
 */
#[Table('program', timestamps: false)]
#[Fillable(['penyedia_id', 'kategori_id', 'jenjang_id', 'judul', 'kuota', 'tgl_buka', 'deadline'])]
class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => StatusProgram::Draft->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'tgl_buka' => 'date',
            'deadline' => 'date',
            'status' => StatusProgram::class,
        ];
    }

    /**
     * @return BelongsTo<Kategori, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * @return BelongsTo<Penyedia, $this>
     */
    public function penyedia(): BelongsTo
    {
        return $this->belongsTo(Penyedia::class);
    }

    /**
     * @return BelongsTo<Jenjang, $this>
     */
    public function jenjang(): BelongsTo
    {
        return $this->belongsTo(Jenjang::class);
    }

    /**
     * @return BelongsTo<KonfigurasiPenilaian, $this>
     */
    public function konfigurasi(): BelongsTo
    {
        return $this->belongsTo(KonfigurasiPenilaian::class, 'konfigurasi_id');
    }

    /**
     * Requirements, mandatory ones first.
     *
     * @return HasMany<Persyaratan, $this>
     */
    public function persyaratan(): HasMany
    {
        return $this->hasMany(Persyaratan::class)->orderByDesc('wajib')->orderBy('id');
    }

    /**
     * Selection stages in the order they run.
     *
     * @return HasMany<TahapSeleksi, $this>
     */
    public function tahapSeleksi(): HasMany
    {
        return $this->hasMany(TahapSeleksi::class)->orderBy('urutan');
    }

    /**
     * The activated stage with the given name, if any.
     */
    public function tahap(NamaTahap $nama): ?TahapSeleksi
    {
        return $this->tahapSeleksi->firstWhere('nama_tahap', $nama);
    }

    /**
     * The economic score is locked once the administrative stage has finished
     * (KF-30); later document changes no longer affect it.
     */
    public function isSkorEkonomiTerkunci(): bool
    {
        return (bool) $this->tahap(NamaTahap::Administrasi)?->isSelesai();
    }

    /**
     * Match the student's current profile against this program's requirements
     * (proposal subbab 4.6.3). Document requirements are left out. The program
     * qualifies only when every mandatory requirement is met; the percentage is
     * the share of met non-document requirements, or null when there are none
     * ("terbuka umum").
     *
     * @return array{memenuhi: bool, persentase: int|null, terpenuhi: int, total: int}
     */
    public function hasilPencocokan(Mahasiswa $mahasiswa): array
    {
        $syarat = $this->persyaratan->reject(fn (Persyaratan $persyaratan): bool => $persyaratan->jenis->isDokumen());
        [$terpenuhi, $tidakTerpenuhi] = $syarat->partition(fn (Persyaratan $persyaratan): bool => $persyaratan->isTerpenuhiOleh($mahasiswa));

        return [
            'memenuhi' => $this->jenjang_id === $mahasiswa->jenjang_id
                && $tidakTerpenuhi->doesntContain(fn (Persyaratan $persyaratan): bool => $persyaratan->wajib),
            'persentase' => $syarat->isEmpty() ? null : (int) round($terpenuhi->count() / $syarat->count() * 100),
            'terpenuhi' => $terpenuhi->count(),
            'total' => $syarat->count(),
        ];
    }

    /**
     * Open programs recommended for the student's current profile (proposal
     * subbab 4.6.3): programs for another level are skipped, programs failing
     * a mandatory requirement are hidden, and the rest are sorted by match
     * percentage, then by nearest deadline, with programs without
     * non-document requirements ("terbuka umum") last.
     *
     * @return Collection<int, array{program: self, memenuhi: bool, persentase: int|null, terpenuhi: int, total: int}>
     */
    public static function rekomendasiUntuk(Mahasiswa $profil): Collection
    {
        return static::query()
            ->terbuka()
            ->where('jenjang_id', $profil->jenjang_id)
            ->with(['penyedia', 'kategori', 'jenjang', 'persyaratan'])
            ->get()
            ->map(fn (self $program): array => ['program' => $program, ...$program->hasilPencocokan($profil)])
            ->filter(fn (array $hasil): bool => $hasil['memenuhi'])
            ->sortBy([
                fn (array $a, array $b): int => ($a['persentase'] === null) <=> ($b['persentase'] === null),
                fn (array $a, array $b): int => ($b['persentase'] ?? 0) <=> ($a['persentase'] ?? 0),
                fn (array $a, array $b): int => $a['program']->deadline <=> $b['program']->deadline,
            ])
            ->values()
            ->toBase();
    }

    /**
     * Whether requirements may still change: only before anyone registers.
     */
    public function isPersyaratanTerkunci(): bool
    {
        return $this->pendaftaran()->exists();
    }

    /**
     * @return HasMany<Pendaftaran, $this>
     */
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    /**
     * Recipients chosen for the program, through its registrations.
     *
     * @return HasManyThrough<Penerima, Pendaftaran, $this>
     */
    public function penerima(): HasManyThrough
    {
        return $this->hasManyThrough(Penerima::class, Pendaftaran::class);
    }

    /**
     * A program may only be deleted while nobody has registered for it.
     */
    public function isDeletable(): bool
    {
        return ! $this->pendaftaran()->exists();
    }

    /**
     * Whether students can currently see and apply to the program: status
     * `dibuka`, already opened, and the deadline has not passed.
     */
    public function isTerbuka(): bool
    {
        return $this->status === StatusProgram::Dibuka
            && ($this->tgl_buka === null || $this->tgl_buka->lte(today()))
            && ($this->deadline === null || $this->deadline->gte(today()));
    }

    /**
     * Short text on how close the deadline is, or null when there is none or it has passed.
     */
    public function labelSisaHari(): ?string
    {
        if ($this->deadline === null || $this->deadline->lt(today())) {
            return null;
        }

        $hari = (int) today()->diffInDays($this->deadline);

        return $hari === 0 ? 'Ditutup hari ini' : "{$hari} hari lagi";
    }

    /**
     * Programs students can currently see and apply to; see isTerbuka().
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function terbuka(Builder $query): void
    {
        $query->where('status', StatusProgram::Dibuka)
            ->where(fn (Builder $query) => $query->whereNull('tgl_buka')->orWhereDate('tgl_buka', '<=', today()))
            ->where(fn (Builder $query) => $query->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    /**
     * Filter programs whose title or provider name contains the given keyword.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, fn (Builder $query) => $query->where(
            fn (Builder $query) => $query
                ->whereLike('judul', "%{$keyword}%")
                ->orWhereHas('penyedia', fn (Builder $query) => $query->whereLike('nama_penyedia', "%{$keyword}%"))
        ));
    }

    /**
     * Filter by category, level, and status; empty or unknown values are ignored.
     *
     * @param  Builder<self>  $query
     * @param  array{penyedia?: int|string|null, kategori?: int|string|null, jenjang?: int|string|null, status?: string|null}  $filter
     */
    #[Scope]
    protected function filter(Builder $query, array $filter): void
    {
        $query
            ->when($filter['penyedia'] ?? null, fn (Builder $query, int|string $id) => $query->where('penyedia_id', $id))
            ->when($filter['kategori'] ?? null, fn (Builder $query, int|string $id) => $query->where('kategori_id', $id))
            ->when($filter['jenjang'] ?? null, fn (Builder $query, int|string $id) => $query->where('jenjang_id', $id))
            ->when(StatusProgram::tryFrom((string) ($filter['status'] ?? '')), fn (Builder $query, StatusProgram $status) => $query->where('status', $status));
    }
}
