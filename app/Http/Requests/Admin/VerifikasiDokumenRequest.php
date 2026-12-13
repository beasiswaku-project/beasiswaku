<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates an admin's verification of a document. A rejection needs a note
 * so the student knows what to fix, and documents of a draft registration
 * still belong to the student until it is submitted.
 */
class VerifikasiDokumenRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'catatan_admin' => $this->string('catatan_admin')->trim()->toString() ?: null,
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
            'status_verifikasi' => ['required', Rule::enum(StatusVerifikasi::class)],
            'catatan_admin' => ['nullable', 'required_if:status_verifikasi,'.StatusVerifikasi::TidakValid->value, 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var Dokumen $dokumen */
                $dokumen = $this->route('dokumen');

                if ($dokumen->pendaftaran->isDraft()) {
                    $validator->errors()->add('status_verifikasi', 'Dokumen pada pendaftaran draf belum dapat diverifikasi.');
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
            'status_verifikasi' => 'status verifikasi',
            'catatan_admin' => 'catatan',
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
            'catatan_admin.required_if' => 'Tuliskan alasan penolakan agar mahasiswa dapat memperbaiki dokumennya.',
        ];
    }
}
