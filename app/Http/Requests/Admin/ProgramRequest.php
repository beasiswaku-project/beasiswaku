<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusPenerima;
use App\Models\Jenjang;
use App\Models\Kategori;
use App\Models\Penyedia;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates both creating and updating a scholarship program. Access is
 * already restricted to admins by the `role:admin` route middleware.
 */
class ProgramRequest extends FormRequest
{
    /**
     * Recipients that still count against the quota (revoked ones do not).
     */
    private function jumlahPenerima(): int
    {
        return $this->route('program')?->penerima()->where('penerima.status', '!=', StatusPenerima::Dicabut)->count() ?? 0;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => $this->string('judul')->squish()->toString(),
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
            'penyedia_id' => ['required', 'integer', Rule::exists(Penyedia::class, 'id')->where(
                fn ($query) => $query->where(fn ($query) => $query
                    ->where('is_active', true)
                    // A program being edited may keep its current provider.
                    ->orWhere('id', $this->route('program')?->penyedia_id))
            )],
            'kategori_id' => ['required', 'integer', Rule::exists(Kategori::class, 'id')],
            'jenjang_id' => ['required', 'integer', Rule::exists(Jenjang::class, 'id')],
            'kuota' => ['required', 'integer', 'between:1,100000', 'min:'.$this->jumlahPenerima()],
            'tgl_buka' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after_or_equal:tgl_buka'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'penyedia_id.exists' => 'Penyedia tidak ditemukan atau sedang nonaktif.',
            'kuota.min' => 'Kuota tidak boleh di bawah jumlah penerima saat ini (:min).',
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
            'penyedia_id' => 'penyedia',
            'kategori_id' => 'kategori',
            'jenjang_id' => 'jenjang sasaran',
            'tgl_buka' => 'tanggal buka',
        ];
    }
}
