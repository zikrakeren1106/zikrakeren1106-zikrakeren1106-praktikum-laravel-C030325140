<?php

namespace App\Support;

class TextList
{
    /**
     * Parse a multi-line text input into a clean list of strings.
     *
     * @return array<int, string>
     */
    public static function parse(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        $lines = preg_split('/\R/', $text) ?: [];

        return collect($lines)
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();
    }
}
