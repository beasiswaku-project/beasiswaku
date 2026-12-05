<?php

namespace App\Http\Requests\Admin;

use App\Models\KonfigurasiPenilaian;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validates a new scoring configuration version. Weights are entered as whole
 * percentages and each group must add up to exactly 100%; income brackets
 * must increase from the first to the last.
 */
class KonfigurasiPenilaianRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $persen = ['required', 'integer', 'min:0', 'max:100'];

        return [
            ...collect(array_keys(KonfigurasiPenilaian::BOBOT_AWAL))->mapWithKeys(fn (string $komponen): array => ["bobot.{$komponen}" => $persen]),
            ...collect(array_keys(KonfigurasiPenilaian::BOBOT_EKONOMI_AWAL))->mapWithKeys(fn (string $komponen): array => ["bobot_ekonomi.{$komponen}" => $persen]),
            'batas_penghasilan' => ['required', 'array', 'size:'.count(KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL)],
            'batas_penghasilan.*' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'desil_dtsen_maksimum' => ['required', 'integer', 'between:1,10'],
            'kurang_mampu_per_kapita' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if (array_sum($this->input('bobot')) !== 100) {
                    $validator->errors()->add('bobot', 'Jumlah bobot nilai akhir harus 100%.');
                }

                if (array_sum($this->input('bobot_ekonomi')) !== 100) {
                    $validator->errors()->add('bobot_ekonomi', 'Jumlah bobot skor ekonomi harus 100%.');
                }

                $batas = array_map(intval(...), array_values($this->input('batas_penghasilan')));
                $urut = $batas;
                sort($urut);

                if ($batas !== $urut || count(array_unique($batas)) !== count($batas)) {
                    $validator->errors()->add('batas_penghasilan', 'Batas penghasilan harus naik dari baris pertama ke baris terakhir.');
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
            'bobot.*' => 'bobot',
            'bobot_ekonomi.*' => 'bobot skor ekonomi',
            'batas_penghasilan.*' => 'batas penghasilan',
            'desil_dtsen_maksimum' => 'desil DTSEN maksimum',
            'kurang_mampu_per_kapita' => 'ambang kurang mampu',
        ];
    }

    /**
     * Weights converted to fractions, in the shape stored on the configuration.
     *
     * @return array<string, mixed>
     */
    public function bobot(): array
    {
        $pecahan = fn (array $persen): array => array_map(fn (mixed $nilai): float => (int) $nilai / 100, $persen);

        return [
            ...$pecahan($this->safe()->array('bobot')),
            'skor_ekonomi' => $pecahan($this->safe()->array('bobot_ekonomi')),
        ];
    }

    /**
     * Thresholds in the shape stored on the configuration; bracket scores stay fixed (Tabel 4.13).
     *
     * @return array<string, mixed>
     */
    public function ambang(): array
    {
        $batas = array_values($this->safe()->array('batas_penghasilan'));

        return [
            'desil_dtsen_maksimum' => (int) $this->validated('desil_dtsen_maksimum'),
            'kurang_mampu_per_kapita' => (int) $this->validated('kurang_mampu_per_kapita'),
            'batas_penghasilan' => array_map(
                fn (array $bawaan, int $index): array => ['maksimum' => (int) $batas[$index], 'skor' => $bawaan['skor']],
                KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL,
                array_keys(KonfigurasiPenilaian::BATAS_PENGHASILAN_AWAL),
            ),
        ];
    }
}
