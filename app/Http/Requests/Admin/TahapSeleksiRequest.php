<?php

namespace App\Http\Requests\Admin;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use App\Models\Program;
use App\Models\TahapSeleksi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates activating a stage on a program (POST) and changing a stage's
 * order or status (PUT). Each stage can be activated once per program and
 * its status only moves forward, so the selection history stays traceable.
 */
class TahapSeleksiRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'nama_tahap' => [
                    'required',
                    Rule::enum(NamaTahap::class),
                    Rule::unique('tahap_seleksi')->where('program_id', $this->program()->id),
                ],
            ];
        }

        return [
            'urutan' => [
                'required',
                'integer',
                'min:1',
                'max:10',
                Rule::unique('tahap_seleksi')->where('program_id', $this->tahap()->program_id)->ignore($this->tahap()),
            ],
            'status' => ['required', Rule::enum(StatusTahap::class)],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        if ($this->isMethod('POST')) {
            return [];
        }

        return [
            function (Validator $validator): void {
                $status = StatusTahap::tryFrom((string) $this->input('status'));

                if ($status && $status->tingkat() < $this->tahap()->status->tingkat()) {
                    $validator->errors()->add('status', 'Status tahap tidak dapat dikembalikan ke '.$status->label().'.');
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
            'nama_tahap' => 'tahap',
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
            'nama_tahap.unique' => 'Tahap ini sudah aktif pada program.',
            'urutan.unique' => 'Urutan ini sudah dipakai tahap lain.',
        ];
    }

    private function program(): Program
    {
        return $this->route('program');
    }

    private function tahap(): TahapSeleksi
    {
        return $this->route('tahap');
    }
}
