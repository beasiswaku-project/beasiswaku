<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusReview;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates an admin's review of a progress report. Asking for a revision
 * needs a note so the recipient knows what to fix.
 */
class ReviewLaporanStudiRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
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
            'status_review' => ['required', Rule::in([StatusReview::Disetujui->value, StatusReview::Revisi->value])],
            'catatan' => ['nullable', 'required_if:status_review,'.StatusReview::Revisi->value, 'string', 'max:1000'],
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
            'status_review' => 'hasil tinjauan',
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
            'catatan.required_if' => 'Tuliskan bagian yang perlu direvisi.',
        ];
    }
}
