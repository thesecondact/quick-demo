<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class QuickSpending
{
    public const CLASSES = [
        'usual', 'extra', 'unclassified', 'excluded'
    ];

    public static function key(string $merchant): string
    {
        return hash('sha256', mb_strtolower(trim($merchant)));
    }

    public static function defaults(int $userId)
    {
        return DB::table('quick_spending_defaults')
            ->where('user_id', $userId)
            ->pluck('classification', 'merchant_key');
    }

    public static function classification($transaction, $defaults): string
    {
        $value = $transaction->spending_class
            ?? $defaults->get(self::key(
                $transaction->display_merchant
            ))
            ?? 'unclassified';

        return in_array($value, self::CLASSES, true)
            ? $value : 'unclassified';
    }
}
