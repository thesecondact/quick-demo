<?php

namespace App\Support;

class QuickImportDuplicates
{
    public static function normalize(string $text): string
    {
        $text = mb_strtoupper(trim($text));
        $text = preg_replace('/\s+/', ' ', $text);

        $text = preg_replace(
            '/^(?:RECURRING\s+)?(?:WITHDRAWAL DEBIT CARD(?: DEBIT CARD)?|DEBIT CARD WITHDRAWAL:?|WITHDRAWAL BILL PAYMENT|WITHDRAWAL POS|WITHDRAWAL ACH|DEPOSIT ACH|WITHDRAWAL AT ATM)\s*/',
            '', $text
        );

        $text = preg_replace('/^#\d+\s+/', '', $text);

        $text = preg_replace(
            '/\s+(?:DATE\s+)?\d{1,2}\/\d{1,2}\/\d{2}.*$/',
            '', $text
        );

        $text = preg_replace(
            '/\s+CARD\s+(?:15\s+)?#?\d+.*$/',
            '', $text
        );

        $text = preg_replace(
            '/\bTYPE\s*:/', ':', $text
        );

        return preg_replace('/[^A-Z0-9]+/', '', $text);
    }

    private static function bucket(
        string $date, int $amount
    ): string {
        return $date.'|'.$amount;
    }

    public static function classify(array $rows, $existing): array
    {
        $byKey = $existing->filter(
            fn ($t) => !empty($t->import_key)
        )->keyBy('import_key');

        $groups = $existing->groupBy(
            fn ($t) => self::bucket(
                $t->posted_on->format('Y-m-d'),
                (int)$t->amount_cents
            )
        );

        $used = [];

        // Reserve exact matches first so an existing transaction
        // cannot be consumed twice by different incoming records.
        foreach ($rows as &$row) {
            $row['duplicate'] = false;
            $row['possible_duplicate'] = false;

            $match = $byKey->get($row['key']);

            if ($match && !isset($used[$match->id])) {
                $row['duplicate'] = true;
                $used[$match->id] = true;
            }
        }
        unset($row);

        foreach ($rows as &$row) {
            if ($row['duplicate']) continue;

            $group = $groups->get(
                self::bucket(
                    $row['date'],
                    (int)$row['amount_cents']
                ),
                collect()
            );

            $normalized = self::normalize($row['payee']);

            $matches = $group->filter(
                fn ($t) =>
                    !isset($used[$t->id]) &&
                    strlen($normalized) >= 5 &&
                    self::normalize($t->payee) === $normalized
            );

            if ($matches->count() === 1) {
                $match = $matches->first();

                $row['duplicate'] = true;
                $used[$match->id] = true;
            } elseif ($group->isNotEmpty()) {
                $row['possible_duplicate'] = true;
            }
        }
        unset($row);

        return $rows;
    }
}
