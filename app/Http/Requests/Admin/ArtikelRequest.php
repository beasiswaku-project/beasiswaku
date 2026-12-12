<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates a tips or guide article.
 */
class ArtikelRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => $this->string('judul')->squish()->toString(),
            'isi' => $this->string('isi')->trim()->toString(),
            'kategori' => $this->string('kategori')->squish()->toString() ?: null,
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
            'isi' => ['required', 'string', 'max:50000'],
            'kategori' => ['nullable', 'string', 'max:100'],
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
            'tgl_terbit' => 'tanggal terbit',
        ];
    }
}
