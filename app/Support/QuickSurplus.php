<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class QuickSurplus
{
    public static function estimate(
        Collection $transactions,
        Collection $defaults,
        Carbon $checkpoint,
        int $balance,
        int $lookback = 3
    ): array {
        $lookback = max(1, min(12, $lookback));

        $month = $checkpoint->copy()->startOfMonth();
        $first = $month->copy()->subMonths($lookback);

        $earliest = $transactions->min('posted_on');

        // Do not invent estimates before sufficient history exists.
        if ($earliest === null ||
            Carbon::parse($earliest)->gt($first)) {
            return [
                'available' => false,
                'expected' => null,
                'paid' => null,
                'remaining' => null,
                'surplus' => null,
                'merchants' => collect(),
            ];
        }

        $usual = $transactions->filter(fn ($t) =>
            $t->amount_cents < 0 &&
            $t->posted_on->gte($first) &&
            $t->posted_on->lte($checkpoint) &&
            QuickSpending::classification($t, $defaults) === 'usual'
        );

        $previous = $usual->filter(fn ($t) =>
            $t->posted_on->lt($month)
        );

        $thisMonth = $usual->filter(fn ($t) =>
            $t->posted_on->gte($month)
        );

        $merchantKey = fn ($t) =>
            QuickSpending::key($t->display_merchant);

        $historical = $previous->groupBy($merchantKey);
        $current = $thisMonth->groupBy($merchantKey);

        $merchants = $historical->map(function ($items, $key)
            use ($current, $lookback) {

            // Months with zero spending count toward the average.
            $expected = (int) round(
                abs($items->sum('amount_cents')) / $lookback
            );

            $paid = (int) abs(
                $current->get($key, collect())->sum('amount_cents')
            );

            return [
                'merchant' => $items->last()->display_merchant,
                'expected' => $expected,
                'paid' => $paid,
                'remaining' => max(0, $expected - $paid),
            ];
        })->sortByDesc('remaining')->values();

        $expected = (int) $merchants->sum('expected');
        $paid = (int) abs($thisMonth->sum('amount_cents'));
        $remaining = (int) $merchants->sum('remaining');

        return [
            'available' => true,
            'expected' => $expected,
            'paid' => $paid,
            'remaining' => $remaining,
            'surplus' => $balance - $remaining,
            'merchants' => $merchants,
        ];
    }
}
