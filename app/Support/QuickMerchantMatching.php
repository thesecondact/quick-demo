<?php

namespace App\Support;

class QuickMerchantMatching
{
    public static function matches(
        string $description,
        ?string $pattern
    ): bool {
        $pattern = trim((string) $pattern);

        if ($pattern === '') {
            return false;
        }

        if (!str_starts_with($pattern, '@all:')) {
            return mb_stripos($description, $pattern) !== false;
        }

        $terms = json_decode(substr($pattern, 5), true);

        if (!is_array($terms) ||
            !array_is_list($terms) ||
            count($terms) < 2) {
            return false;
        }

        foreach ($terms as $term) {
            if (!is_string($term) || trim($term) === '' ||
                mb_stripos($description, $term) === false) {
                return false;
            }
        }

        return true;
    }
}
