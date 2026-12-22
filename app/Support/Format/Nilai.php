<?php

namespace App\Support\Format;

/**
 * Formats component and final scores (0–100 scale) with Indonesian decimals.
 */
class Nilai
{
    /**
     * A missing or non-numeric score is shown as a dash.
     */
    public static function format(int|float|string|null $nilai, int $desimal = 2): string
    {
        if (! is_numeric($nilai)) {
            return '–';
        }

        return number_format((float) $nilai, $desimal, ',', '.');
    }

    /**
     * Converts input such as "85,5" or "85.5" to a float, or null when it is not a number.
     */
    public static function keAngka(string $teks): ?float
    {
        $teks = str_replace(',', '.', trim($teks));

        return is_numeric($teks) ? (float) $teks : null;
    }
}
