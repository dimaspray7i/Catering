<?php

namespace App\Support;

class Text
{
    /** @return list<string> Non-empty trimmed lines. */
    public static function lines(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value)), 'strlen'));
    }

    /** @return list<array{title: string, text: string}> Lines formatted as "Title | Text". */
    public static function pairs(?string $value): array
    {
        return array_map(function (string $line) {
            [$title, $text] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

            return ['title' => $title, 'text' => $text];
        }, self::lines($value));
    }

    /** @return list<string> Paragraphs separated by blank lines. */
    public static function paragraphs(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', $value)), 'strlen'));
    }

    /** Formats a nutrient amount in grams, e.g. 12.0 => "12 g", 7.5 => "7,5 g". */
    public static function grams(?float $value): string
    {
        return $value === null ? '–' : rtrim(rtrim(number_format($value, 1, ',', '.'), '0'), ',').' g';
    }

    public static function rupiah(?int $amount): ?string
    {
        return $amount === null ? null : 'Rp'.number_format($amount, 0, ',', '.');
    }
}
