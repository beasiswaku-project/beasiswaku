<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusJadwal;
use App\Models\JadwalWawancara;
use App\Models\Pendaftaran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates scheduling (POST) and rescheduling (PUT) an interview. Only a
 * submitted registration whose mandatory documents are all valid can be
 * scheduled, and it can have one active appointment at a time.
 */
class JadwalWawancaraRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'lokasi_atau_link' => $this->string('lokasi_atau_link')->squish()->toString(),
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
            ...$this->isMethod('POST')
                ? ['pendaftaran_id' => ['required', 'integer', Rule::exists('pendaftaran', 'id')]]
                : ['status' => ['required', Rule::enum(StatusJadwal::class)->only(StatusJadwal::dapatDipilihAdmin())]],
            'tanggal' => ['required', 'date', ...$this->isMethod('POST') || $this->input('status') === StatusJadwal::Dijadwalkan->value ? ['after:now'] : []],
            'lokasi_atau_link' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        if (! $this->isMethod('POST')) {
            return [
                function (Validator $validator): void {
                    if (! $this->jadwal()->status->isDapatDiubah()) {
                        $validator->errors()->add('status', 'Jadwal yang sudah dibatalkan tidak dapat diubah. Buat jadwal baru.');
                    }
                },
            ];
        }

        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $pendaftaran = Pendaftaran::query()
                    ->with(['program.persyaratan', 'mahasiswa', 'dokumen', 'jadwalWawancara'])
                    ->find($this->integer('pendaftaran_id'));

                if ($pendaftaran->isDraft()) {
                    $validator->errors()->add('pendaftaran_id', 'Pendaftaran ini belum dikirim.');
                } elseif (! $pendaftaran->isDokumenWajibValid()) {
                    $validator->errors()->add('pendaftaran_id', 'Wawancara hanya dapat dijadwalkan setelah semua dokumen wajib valid.');
                } elseif ($pendaftaran->jadwalWawancara->contains(fn (JadwalWawancara $jadwal): bool => $jadwal->isDijadwalkan())) {
                    $validator->errors()->add('pendaftaran_id', 'Pendaftar ini sudah memiliki jadwal aktif. Jadwalkan ulang jadwal tersebut.');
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
            'pendaftaran_id' => 'pendaftaran',
            'tanggal' => 'tanggal dan jam',
            'lokasi_atau_link' => 'lokasi atau tautan',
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
            'tanggal.after' => 'Tanggal dan jam harus setelah waktu sekarang.',
        ];
    }

    private function jadwal(): JadwalWawancara
    {
        return $this->route('jadwalWawancara');
    }
}
