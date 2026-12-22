<?php

namespace App\Http\Requests\Mahasiswa;

use App\Enums\StatusPenerima;
use App\Models\Testimoni;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates writing (POST) or editing (PUT) a testimonial. A recipient whose
 * scholarship was not revoked writes one testimonial per scholarship.
 * Ownership is checked before validation.
 */
class TestimoniRequest extends FormRequest
{
    /**
     * Only the owner may edit an existing testimonial.
     */
    public function authorize(): bool
    {
        return $this->isMethod('POST') || $this->user()->can('update', $this->route('testimoni'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'isi' => $this->string('isi')->trim()->toString(),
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
            ...$this->isMethod('POST') ? ['penerima_id' => [
                'required',
                'integer',
                Rule::in($this->user()->mahasiswa?->penerima()->where('penerima.status', '!=', StatusPenerima::Dicabut)->pluck('penerima.id')->all() ?? []),
                Rule::unique('testimoni', 'penerima_id'),
            ]] : [],
            'isi' => ['required', 'string', 'min:'.Testimoni::PANJANG_MINIMUM, 'max:2000'],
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
            'isi' => 'testimoni',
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
            'penerima_id.in' => 'Testimoni hanya dapat ditulis oleh penerima beasiswa.',
            'penerima_id.unique' => 'Kamu sudah menulis testimoni untuk beasiswa ini. Ubah testimoni yang ada.',
        ];
    }
}
