<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates an announcement. Leaving the program empty makes it global.
 */
class PengumumanRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => $this->string('judul')->squish()->toString(),
            'isi' => $this->string('isi')->trim()->toString(),
            'program_id' => $this->input('program_id') ?: null,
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
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:10000'],
            'program_id' => ['nullable', 'integer', Rule::exists('program', 'id')],
            'tgl_terbit' => ['required', 'date'],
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
            'program_id' => 'program',
            'tgl_terbit' => 'tanggal terbit',
        ];
    }
}
