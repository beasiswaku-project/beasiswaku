<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusPenerima;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates changing a recipient's status (aktif, lulus, or dicabut).
 */
class StatusPenerimaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(StatusPenerima::class)],
        ];
    }
}
