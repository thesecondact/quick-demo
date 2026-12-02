<?php

namespace App\Support;

class QuickMerchantNames
{
    public static function key(string $description): string
    {
        return mb_strtolower(trim(self::suggest($description)));
    }

    public static function suggest(string $description): string
    {
        $rules = [
            '/PHOODERY/i' => 'Phoodery',
            '/GUITAR CENTER/i' => 'Guitar Center',
            '/ROCKYMTN\/PACIFIC/i' => 'Pacific Power',
            '/CITY OF GRANTS P/i' => 'City of Grants Pass',
            '/DUTCH BROS/i' => 'Dutch Bros',
            '/APPLE\.COM\/BILL/i' => 'Apple',
            '/REPUBLICSERVICES/i' => 'Republic Services',
        ];

        foreach ($rules as $pattern => $merchant) {
            if (preg_match($pattern, $description)) {
                return $merchant;
            }
        }

        // Unknown merchants retain their original description.
        return $description;
    }
}
