<?php

namespace App\Http\Requests\Admin;

use App\Enums\KomponenPenilaian;
use App\Enums\StatusTahap;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates entering (POST) or revising (PUT) a component score on a 0–100
 * scale. A score can only be entered while its stage is active on the
 * program, and each component is scored once; later changes are revisions.
 */
class PenilaianRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nilai' => str_replace(',', '.', $this->string('nilai')->trim()->toString()),
            'catatan' => $this->string('catatan')->trim()->toString() ?: null,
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
            ...$this->isMethod('POST') ? ['komponen' => ['required', Rule::enum(KomponenPenilaian::class)]] : [],
            'nilai' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
            'catatan' => ['nullable', 'string', 'max:1000'],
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
                $komponen = $this->komponen();
                $tahap = $pendaftaran->program->tahap($komponen->tahap());

                if (! $tahap || $tahap->status === StatusTahap::BelumMulai) {
                    $validator->errors()->add('komponen', "Tahap {$komponen->tahap()->label()} belum aktif, jadi nilai {$komponen->label()} belum dapat diinput.");
                }

                if ($this->isMethod('POST') && $pendaftaran->penilaian()->where('komponen', $komponen)->exists()) {
                    $validator->errors()->add('komponen', "Nilai {$komponen->label()} sudah ada. Revisi nilai tersebut jika perlu diubah.");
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
            'nilai' => 'nilai',
        ];
    }

    public function komponen(): KomponenPenilaian
    {
        return $this->isMethod('POST')
            ? $this->enum('komponen', KomponenPenilaian::class)
            : $this->penilaian()->komponen;
    }

    private function pendaftaran(): Pendaftaran
    {
        return $this->isMethod('POST')
            ? $this->route('pendaftaran')
            : $this->penilaian()->pendaftaran;
    }

    private function penilaian(): Penilaian
    {
        return $this->route('penilaian');
    }
}
