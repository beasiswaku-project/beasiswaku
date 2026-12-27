<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusPencairan;
use App\Models\Pencairan;
use App\Models\Penerima;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates recording (POST) or updating (PUT) a disbursement. Each period
 * is recorded once per recipient, and a disbursed record needs its date.
 */
class PencairanRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'periode' => $this->string('periode')->squish()->toString(),
            'jumlah' => preg_replace('/\D/', '', $this->string('jumlah')->before(',')->toString()),
            'tgl_cair' => $this->input('tgl_cair') ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $penerimaId = $this->isMethod('POST') ? $this->penerima()->id : $this->pencairan()->penerima_id;

        return [
            'periode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pencairan')->where('penerima_id', $penerimaId)->ignore($this->isMethod('POST') ? null : $this->pencairan()),
            ],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'status' => ['required', Rule::enum(StatusPencairan::class)],
            'tgl_cair' => ['nullable', 'required_if:status,'.StatusPencairan::Dicairkan->value, 'date', 'before_or_equal:today'],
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
            'tgl_cair' => 'tanggal cair',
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
            'periode.unique' => 'Pencairan untuk periode ini sudah dicatat.',
            'tgl_cair.required_if' => 'Isi tanggal cair untuk pencairan yang sudah cair.',
            'tgl_cair.before_or_equal' => 'Tanggal cair tidak boleh melewati hari ini.',
        ];
    }

    private function penerima(): Penerima
    {
        return $this->route('penerima');
    }

    private function pencairan(): Pencairan
    {
        return $this->route('pencairan');
    }
}
