<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates choosing a ranked applicant as a recipient (KF-23). Skipping a
 * better-ranked applicant requires a written reason, and going over the
 * program's quota requires an explicit confirmation.
 */
class PenerimaRequest extends FormRequest
{
    private ?Pendaftaran $pendaftaran = null;

    protected function prepareForValidation(): void
    {
        $this->merge([
            'alasan_penetapan' => $this->string('alasan_penetapan')->trim()->toString() ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pendaftaran_id' => ['required', 'integer', Rule::exists('pendaftaran', 'id')],
            'alasan_penetapan' => ['nullable', 'string', 'max:1000'],
            'konfirmasi_kuota' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $pendaftaran = $this->pendaftaran();

                if ($pendaftaran->penerima()->exists()) {
                    $validator->errors()->add('pendaftaran_id', 'Pendaftar ini sudah ditetapkan sebagai penerima.');

                    return;
                }

                if ($pendaftaran->peringkat === null || $pendaftaran->status === StatusPendaftaran::TidakLolos) {
                    $validator->errors()->add('pendaftaran_id', 'Hanya pendaftar yang masuk peringkat yang dapat ditetapkan sebagai penerima.');

                    return;
                }

                if ($this->isDiLuarUrutan() && $this->input('alasan_penetapan') === null) {
                    $validator->errors()->add('alasan_penetapan', 'Masih ada pendaftar dengan peringkat lebih tinggi yang belum ditetapkan. Tuliskan alasan penetapan.');
                }

                if ($this->isMelebihiKuota() && ! $this->boolean('konfirmasi_kuota')) {
                    $validator->errors()->add('konfirmasi_kuota', 'Kuota program sudah terpenuhi. Centang konfirmasi untuk tetap menetapkan.');
                }
            },
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'pendaftaran_id' => 'pendaftar',
            'alasan_penetapan' => 'alasan penetapan',
        ];
    }

    public function pendaftaran(): Pendaftaran
    {
        return $this->pendaftaran ??= Pendaftaran::query()->with('program')->findOrFail($this->integer('pendaftaran_id'));
    }

    /**
     * Whether a better-ranked applicant of the program has not been chosen yet.
     */
    public function isDiLuarUrutan(): bool
    {
        return $this->pendaftaran()->program->pendaftaran()
            ->where('peringkat', '<', $this->pendaftaran()->peringkat)
            ->whereDoesntHave('penerima')
            ->exists();
    }

    /**
     * Whether the program's quota is already filled.
     */
    public function isMelebihiKuota(): bool
    {
        return $this->pendaftaran()->program->penerima()->count() >= $this->pendaftaran()->program->kuota;
    }
}
