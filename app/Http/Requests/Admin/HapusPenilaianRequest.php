<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * A wrongly entered score is soft deleted, and the reason must be recorded.
 */
class HapusPenilaianRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'alasan_hapus' => $this->string('alasan_hapus')->trim()->toString(),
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
            'alasan_hapus' => ['required', 'string', 'max:500'],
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
            'alasan_hapus' => 'alasan penghapusan',
        ];
    }
}
