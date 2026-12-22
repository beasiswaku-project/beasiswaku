<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusModerasi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates an admin's moderation decision on a testimonial.
 */
class ModerasiTestimoniRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status_moderasi' => ['required', Rule::in([StatusModerasi::Disetujui->value, StatusModerasi::Ditolak->value])],
        ];
    }
}
