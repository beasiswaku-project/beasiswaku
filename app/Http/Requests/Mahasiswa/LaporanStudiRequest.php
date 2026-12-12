<?php

namespace App\Http\Requests\Mahasiswa;

use App\Enums\StatusPenerima;
use App\Models\LaporanStudi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates sending (POST) or revising (PUT) a semester progress report.
 * A report is sent for one of the student's own active scholarships, once
 * per semester, with a proof file. Ownership is checked before validation.
 */
class LaporanStudiRequest extends FormRequest
{
    /**
     * Maximum proof file size in kilobytes.
     */
    public const int MAKS_UKURAN_BUKTI_KB = 2048;

    /**
     * Only the owner may revise an existing report.
     */
    public function authorize(): bool
    {
        return $this->isMethod('POST') || $this->user()->can('update', $this->laporan());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ipk_semester' => str_replace(',', '.', $this->string('ipk_semester')->trim()->toString()),
            'kendala' => $this->string('kendala')->trim()->toString() ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $penerimaId = $this->isMethod('POST') ? $this->integer('penerima_id') : $this->laporan()->penerima_id;

        return [
            ...$this->isMethod('POST') ? ['penerima_id' => [
                'required',
                'integer',
                Rule::in($this->user()->mahasiswa?->penerima()->where('penerima.status', StatusPenerima::Aktif)->pluck('penerima.id')->all() ?? []),
            ]] : [],
            'semester' => [
                'required',
                'integer',
                'between:1,14',
                Rule::unique('laporan_studi')->where('penerima_id', $penerimaId)->ignore($this->isMethod('POST') ? null : $this->laporan()),
            ],
            'ipk_semester' => ['required', 'numeric', 'between:0,4', 'decimal:0,2'],
            'kendala' => ['nullable', 'string', 'max:2000'],
            'bukti' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'extensions:pdf,jpg,jpeg,png',
                'max:'.self::MAKS_UKURAN_BUKTI_KB,
            ],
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
            'penerima_id' => 'beasiswa',
            'ipk_semester' => 'IPK semester',
            'bukti' => 'file bukti',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'penerima_id.in' => 'Laporan hanya dapat dikirim untuk beasiswa aktif milikmu.',
            'semester.unique' => 'Laporan untuk semester ini sudah dikirim.',
        ];
    }

    private function laporan(): LaporanStudi
    {
        return $this->route('laporanStudi');
    }
}
