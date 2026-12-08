<?php

namespace App\Support;

class SpreadsheetSanitizer
{
    public static function cell(mixed $value): mixed
    {
        if (!is_string($value) || $value === '' || $value === '-') {
            return $value;
        }

        $trimmed = ltrim($value, " \t\r\n");
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        if (in_array($value[0], ["\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
