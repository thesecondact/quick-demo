<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuickReportsController extends Controller
{
    public function waterLevel(Request $request): View
    {
        $request->query->set('water_level', '1');
        $request->attributes->set('quick_water_page', true);

        return $this->index($request);
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $accounts = Account::where('user_id', $userId)
            ->orderBy('name')->get();

        $categories = Category::where('user_id', $userId)
            ->orderBy('name')->get();

        $accountId = (string) $request->query('account', '');
        if ($accountId !== '' &&
            !$accounts->contains(fn ($a) => (string) $a->id === $accountId)) {
            $accountId = '';
        }

        $requestedMonth = (string) $request->query('month', '');

        try {
            if ($requestedMonth !== '' &&
                preg_match('/^\d{4}-\d{2}$/', $requestedMonth)) {
                $month = Carbon::createFromFormat(
                    '!Y-m-d', $requestedMonth . '-01'
                );

                if ($month->format('Y-m') !== $requestedMonth) {
                    throw new \InvalidArgumentException('Invalid month');
                }
            } else {
                $month = now()->startOfMonth();
            }
        } catch (\Throwable $e) {
            $month = now()->startOfMonth();
        }

        $month = $month->startOfMonth();

        // QUICK REPORT MONTH RANGE V1
        $rangeStart = $month->copy();
        $rangeInput = $request->query('range_start');

        if (is_string($rangeInput) &&
            preg_match('/^\d{4}-\d{2}$/', $rangeInput)) {
            try {
                $candidate = Carbon::createFromFormat(
                    '!Y-m-d', $rangeInput . '-01'
                );

                if ($candidate->format('Y-m') === $rangeInput &&
                    $candidate->lte($month) &&
                    $candidate->gte($month->copy()->subMonths(11))) {
                    $rangeStart = $candidate;
                }
            } catch (\Throwable $e) {
                // Invalid ranges fall back to a single month.
            }
        }

        $rangeActive = $rangeStart->lt($month);

        $rangeLabel = $rangeActive
            ? $rangeStart->format('M Y') . ' – ' . $month->format('M Y')
            : $month->format('F Y');

        $rangeKey = $rangeActive
            ? $rangeStart->format('Y-m') : '';

        // QUICK MULTISELECT MONTHS V2
        $selectedMonths = collect();
        $cursor = $rangeStart->copy();

        while ($cursor->lte($month)) {
            $selectedMonths->push($cursor->format('Y-m'));
            $cursor->addMonth();
        }

        $explicitMonths = $request->query('selected_months');

        if (is_string($explicitMonths) &&
            strlen($explicitMonths) <= 100) {

            $validMonths = collect(explode(',', $explicitMonths))
                ->filter(fn ($key) =>
                    preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $key) &&
                    $key >= $month->copy()->subMonths(11)->format('Y-m') &&
                    $key <= $month->format('Y-m'))
                ->unique()->sort()->values();

            if ($validMonths->isNotEmpty() &&
                $validMonths->contains($month->format('Y-m'))) {
                $selectedMonths = $validMonths;
            }
        }

        $selectedMonthsKey = $selectedMonths->count() > 1
            ? $selectedMonths->implode(',') : '';

        $selectedMonthsLabel = $selectedMonths
            ->map(fn ($key) =>
                Carbon::createFromFormat(
                    '!Y-m-d', $key . '-01'
                )->format('M Y'))
            ->implode(', ');

        if ($selectedMonths->count() > 1) {
            $rangeLabel = $selectedMonthsLabel;
        }




        $categoryFilter = (string) $request->query('category', '');

        if ($categoryFilter !== '' &&
            $categoryFilter !== 'uncategorized' &&
            !$categories->contains(
                fn ($c) => (string) $c->id === $categoryFilter
            )) {
            $categoryFilter = '';
        }

        $merchantFilter = trim((string) $request->query('merchant', ''));

        $start = $month->copy()->subMonths(11)->startOfMonth();
        $end = $month->copy()->endOfMonth();

        // Read-only query, scoped to the authenticated user.
        $transactions = Transaction::where('user_id', $userId)
            ->when($accountId !== '', fn ($query) =>
                $query->where('account_id', $accountId))
            ->whereDate('posted_on', '>=', $start->toDateString())
            ->whereDate('posted_on', '<=', $end->toDateString())
            ->with('category')
            ->get();

        $categoryName = fn ($t) =>
            $t->category?->name ?? 'Uncategorized';

        $merchantName = fn ($t) =>
            trim((string) $t->display_merchant) ?: $t->payee;

        // Apply the category filter to both breakdown and trend.
        $filtered = $transactions->filter(function ($t) use (
            $categoryFilter, $merchantFilter, $merchantName
        ) {
            if ($categoryFilter === 'uncategorized' &&
                $t->category_id !== null) {
                return false;
            }

            if ($categoryFilter !== '' &&
                $categoryFilter !== 'uncategorized' &&
                (string) $t->category_id !== $categoryFilter) {
                return false;
            }

            if ($merchantFilter !== '' &&
                mb_strtolower($merchantName($t)) !==
                    mb_strtolower($merchantFilter)) {
                return false;
            }

            return true;
        });

        $current = $filtered->filter(fn ($t) =>
            $selectedMonths->contains(
                $t->posted_on->format('Y-m')
            )
        );

        $expense = fn ($set) => $set->sum(
            fn ($t) => $t->amount_cents < 0
                ? abs($t->amount_cents) : 0
        );

        $income = fn ($set) => $set->sum(
            fn ($t) => $t->amount_cents > 0
                ? $t->amount_cents : 0
        );

        $totalExpense = $expense($current);
        $totalIncome = $income($current);
        $net = $totalIncome - $totalExpense;

        // QUICK REPORT SPENDING SCOPE V1
        // Spending breakdowns omit excluded transactions
        // unless the user explicitly requests them.
        // Actual cash flow remains unchanged.
        $reportSpendingScope = (string)
            $request->query('spending_scope', 'ordinary');

        if (!in_array(
            $reportSpendingScope,
            ['ordinary', 'all', 'excluded'],
            true
        )) {
            $reportSpendingScope = 'ordinary';
        }

        $reportSpendingDefaults =
            \App\Support\QuickSpending::defaults($userId);

        $spending = $current->filter(function ($t) use (
            $reportSpendingScope,
            $reportSpendingDefaults
        ) {
            if ($t->amount_cents >= 0) {
                return false;
            }

            $classification =
                \App\Support\QuickSpending::classification(
                    $t, $reportSpendingDefaults
                );

            return match ($reportSpendingScope) {
                'excluded' => $classification === 'excluded',
                'all' => true,
                default => $classification !== 'excluded',
            };
        });

        $categoryTotals = $spending
            ->groupBy($categoryName)
            ->map(fn ($set, $name) => [
                'name' => $name,
                'cents' => $expense($set),
                'category_id' => $set->first()->category_id,
                'color' => $set->first()->category?->color
                    ?: '#43bcae',
                'count' => $set->count(),
            ])
            ->sortByDesc('cents')
            ->values();

        $merchantTotals = $spending
            ->groupBy($merchantName)
            ->map(fn ($set, $name) => [
                'name' => $name,
                'cents' => $expense($set),
                'count' => $set->count(),
            ])
            ->sortByDesc('cents')
            ->values();

        $months = collect(range(11, 0))->map(function ($offset) use (
            $month, $filtered, $expense, $income
        ) {
            $date = $month->copy()->subMonths($offset);
            $set = $filtered->filter(fn ($t) =>
                $t->posted_on->format('Y-m') === $date->format('Y-m')
            );

            return [
                'key' => $date->format('Y-m'),
                'label' => $date->format('M Y'),
                'short' => $date->format('M'),
                'expense' => $expense($set),
                'income' => $income($set),
                'net' => $income($set) - $expense($set),
            ];
        });

        $maxExpense = max(1, $months->max('expense') ?: 0);
        $maxCategory = max(1, $categoryTotals->max('cents') ?: 0);

        $allMerchants = $transactions
            ->map($merchantName)->unique()->sort()->values();

        $details = $current
            ->sortByDesc(fn ($t) =>
                $t->posted_on->format('Y-m-d') . '-' .
                str_pad((string) $t->id, 12, '0', STR_PAD_LEFT)
            )
            ->take(100);

        $money = fn ($cents) =>
            '$' . number_format(abs($cents) / 100, 2);



        // QUICK WATER LEVEL V1
        $waterDate = now()->startOfDay();
        $waterInput = $request->query('water_date');

        if (is_string($waterInput) &&
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $waterInput)) {
            try {
                $candidate = Carbon::createFromFormat('!Y-m-d', $waterInput);
                if ($candidate->toDateString() === $waterInput &&
                    $candidate->lte(now()->startOfDay())) {
                    $waterDate = $candidate;
                }
            } catch (\Throwable $e) {
                // Invalid dates fall back to today.
            }
        }

        $waterMonths = max(1, min(119,
            (int) $request->query('water_months', 6)
        ));

        $waterActive = $request->query('water_level') === '1';

        if ($waterActive) {
            $request->query->set('trend_mode', 'balance');
            $request->query->set('trend_day', $waterDate->day);
            $request->query->set(
                'trend_end', $waterDate->format('Y-m')
            );
            $request->query->set(
                'trend_start',
                $waterDate->copy()->startOfMonth()
                    ->subMonths($waterMonths)->format('Y-m')
            );
        }

        // Historical Trends: independent of the existing monthly report.
        $trendMode = (string) $request->query('trend_mode', 'balance');
        if (!in_array($trendMode, ['balance', 'merchant', 'category', 'income'], true)) {
            $trendMode = 'balance';
        }

        $parseTrendMonth = function ($value, $fallback) {
            if (!is_string($value) || !preg_match('/^\d{4}-\d{2}$/', $value)) {
                return $fallback->copy();
            }
            try {
                $date = Carbon::createFromFormat('!Y-m-d', $value . '-01');
                return $date->format('Y-m') === $value
                    ? $date->startOfMonth() : $fallback->copy();
            } catch (\Throwable $e) {
                return $fallback->copy();
            }
        };

        $trendEnd = $parseTrendMonth(
            $request->query('trend_end'),
            now()->startOfMonth()
        );
        $trendStart = $parseTrendMonth(
            $request->query('trend_start'),
            $trendEnd->copy()->subMonths(11)
        );

        if ($trendStart->gt($trendEnd)) {
            $trendStart = $trendEnd->copy();
        }
        if ($trendStart->diffInMonths($trendEnd) > 119) {
            $trendStart = $trendEnd->copy()->subMonths(119);
        }

        $trendDay = (int) $request->query('trend_day', 31);
        $trendDay = max(1, min(31, $trendDay));

        $trendAccount = (string) $request->query('trend_account', '');
        if ($trendAccount !== '' &&
            !$accounts->contains(fn ($a) => (string) $a->id === $trendAccount)) {
            $trendAccount = '';
        }

        $trendCategory = (string) $request->query('trend_category', '');
        if ($trendCategory !== '' &&
            !$categories->contains(fn ($a) => (string) $a->id === $trendCategory)) {
            $trendCategory = '';
        }

        $trendMerchant = trim((string) $request->query('trend_merchant', ''));

        $trendQuery = Transaction::where('user_id', $userId)
            ->when($trendAccount !== '', fn ($q) =>
                $q->where('account_id', $trendAccount))
            ->whereDate('posted_on', '<=', $trendEnd->copy()->endOfMonth()->toDateString());

        // Balance history requires all earlier transactions.
        if ($trendMode !== 'balance') {
            $trendQuery->whereDate(
                'posted_on', '>=', $trendStart->toDateString()
            );
        }

        $trendTransactions = $trendQuery->get();

        $trendMerchants = Transaction::where('user_id', $userId)
            ->when($trendAccount !== '', fn ($q) =>
                $q->where('account_id', $trendAccount))
            ->get()
            ->map(fn ($t) => $t->display_merchant)
            ->filter()->unique()->sort()->values();

        $trendRows = collect();
        $trendCharges = collect();

        $trendFirstTransaction = Transaction::where('user_id', $userId)
            ->when($trendAccount !== '', fn ($q) =>
                $q->where('account_id', $trendAccount))
            ->min('posted_on');

        $trendToday = now()->startOfDay();

        $trendAccounts = $accounts->filter(fn ($a) =>
            $trendAccount === '' || (string) $a->id === $trendAccount
        );

        for ($date = $trendStart->copy(); $date->lte($trendEnd); $date->addMonth()) {
            if ($date->gt($trendToday->copy()->startOfMonth())) {
                break;
            }

            $checkpoint = $date->copy()->day(
                min($trendDay, $date->daysInMonth)
            );

            // Never present a future checkpoint as completed.
            // QUICK WATER HISTORICAL CUTOFF V1
            // For Water Level, stop at the selected date.
            // Ordinary Reports retain their original cutoff.
            $effectiveTrendCutoff = $waterActive
                ? $waterDate->copy()
                : $trendToday;

            if ($checkpoint->gt($effectiveTrendCutoff)) {
                $checkpoint = $effectiveTrendCutoff->copy();
            }

            // Do not produce rows for entirely future months.
            if ($date->startOfMonth()->gt($trendToday)) {
                break;
            }

            $set = $trendTransactions->filter(fn ($t) =>
                $t->posted_on->lte($checkpoint)
            );

            if ($trendMode === 'balance') {
                $value = (int) $trendAccounts->sum('opening_balance_cents')
                    + (int) $set->sum('amount_cents');
            } else {
                $set = $set->filter(fn ($t) =>
                    $t->posted_on->format('Y-m') === $date->format('Y-m')
                );

                if ($trendMode === 'merchant') {
                    $set = $set->filter(fn ($t) =>
                        $trendMerchant !== '' &&
                        mb_strtolower($t->display_merchant) ===
                        mb_strtolower($trendMerchant)
                    );

                    foreach ($set->sortBy('posted_on') as $t) {
                        $trendCharges->push([
                            'date' => $t->posted_on->format('M j, Y'),
                            'amount' => (int) $t->amount_cents,
                            'merchant' => $t->display_merchant,
                        ]);
                    }
                }

                if ($trendMode === 'category' && $trendCategory !== '') {
                    $set = $set->where('category_id', (int) $trendCategory);
                }

                $value = $trendMode === 'income'
                    ? (int) $set->filter(fn ($t) => $t->amount_cents > 0)
                        ->sum('amount_cents')
                    : (int) $set->filter(fn ($t) => $t->amount_cents < 0)
                        ->sum(fn ($t) => abs($t->amount_cents));
            }

            $trendRows->push([
                'date' => $checkpoint->format('M j, Y'),
                'month' => $date->format('M Y'),
                'value' => $value,
                'partial' => $date->format('Y-m') ===
                    $trendToday->format('Y-m') &&
                    $trendDay > $trendToday->day,
                'before_history' => $trendFirstTransaction === null ||
                    $checkpoint->toDateString() < substr((string) $trendFirstTransaction, 0, 10),
            ]);
        }


        // QUICK WATER HISTORY BOUNDARY V1
        $waterUnavailableCount = 0;

        if ($request->attributes->get('quick_water_page')) {
            $waterUnavailableCount = $trendRows->filter(
                fn ($row) => $row['before_history']
            )->count();

            $trendRows = $trendRows->filter(
                fn ($row) => !$row['before_history']
            )->values();

            // Fit the chart to the available history.
            if ($trendRows->isNotEmpty()) {
                $trendStart = Carbon::parse(
                    $trendRows->first()['date']
                )->startOfMonth();
            }
        }


        // QUICK WATER MISSING HISTORY GUARD V1
        // Do not extrapolate a historical balance past
        // the last transaction recorded in Quick.
        // This affects Water Level only, not Reports.
        $waterLatestTransactionDate = null;
        $waterFutureUnavailableCount = 0;

        if ($request->attributes->get('quick_water_page')) {
            $waterLatestTransactionDate =
                $trendTransactions->max(
                    fn ($transaction) =>
                        $transaction->posted_on->toDateString()
                );

            $waterFutureUnavailableCount =
                $trendRows->filter(
                    fn ($row) =>
                        $waterLatestTransactionDate === null ||
                        Carbon::parse($row['date'])->toDateString()
                            > $waterLatestTransactionDate
                )->count();

            $trendRows = $trendRows->filter(
                fn ($row) =>
                    $waterLatestTransactionDate !== null &&
                    Carbon::parse($row['date'])->toDateString()
                        <= $waterLatestTransactionDate
            )->values();
        }

        // QUICK AVAILABLE SURPLUS V1
        $surplusEnabled =
            $request->query('surplus', '1') !== '0';

        $surplusLookback = max(1, min(12,
            (int) $request->query('surplus_months', 3)
        ));


        // QUICK FULL MONTHLY RESERVE V2
        $surplusMode = $request->query('surplus_mode', 'remaining');

        if (!in_array($surplusMode, ['full', 'remaining'], true)) {
            $surplusMode = 'full';
        }

        $surplusLatest = null;


        if ($request->attributes->get('quick_water_page') &&
            $surplusEnabled) {

            $usualDefaults =
                \App\Support\QuickSpending::defaults($userId);

            $trendRows = $trendRows->map(function ($row) use (
                $trendTransactions, $usualDefaults,
                $surplusLookback, $surplusMode
            ) {
                $estimate = \App\Support\QuickSurplus::estimate(
                    $trendTransactions,
                    $usualDefaults,
                    Carbon::parse($row['date'])->startOfDay(),
                    (int) $row['value'],
                    $surplusLookback
                );


                $estimate['reserve'] = null;
                $estimate['available_surplus'] = null;

                if ($estimate['available']) {
                    $estimate['reserve'] =
                        $surplusMode === 'full'
                            ? $estimate['expected']
                            : $estimate['remaining'];

                    $estimate['available_surplus'] =
                        (int) $row['value'] - $estimate['reserve'];
                }

                $row['surplus_estimate'] = $estimate;


                return $row;
            });

            $surplusLatest =
                $trendRows->last()['surplus_estimate'] ?? null;
        }

        $trendMax = max(1, (int) $trendRows->max(fn ($r) => abs($r['value'])));
        $trendPrevious = null;

        // Graph coordinates are calculated on the server, not in JavaScript.
        $makeTrendPoints = function ($values) {
            $values = collect($values)->values();
            $count = $values->count();

            if (!$count) {
                return collect();
            }

            $min = (float) $values->min();
            $max = (float) $values->max();
            $range = max(1.0, $max - $min);

            return $values->map(function ($value, $i) use (
                $count, $min, $range
            ) {
                return [
                    'x' => $count === 1 ? 50 :
                        5 + (90 * $i / ($count - 1)),
                    'y' => 85 - (70 * ((float) $value - $min) / $range),
                ];
            });
        };

        $trendGraphPoints = $makeTrendPoints(
            $trendRows->pluck('value')
        );

        // Individual negative merchant charges become positive price values.
        $trendChargeGraph = $makeTrendPoints(
            $trendCharges->filter(fn ($t) => $t['amount'] < 0)
                ->pluck('amount')
                ->map(fn ($amount) => abs($amount))
        );

        $trendChargeGraphRows = $trendCharges
            ->filter(fn ($t) => $t['amount'] < 0)
            ->values();


        $waterKnown = $trendRows->filter(
            fn ($row) => !$row['before_history']
        )->values();

        $waterSummary = [
            'count' => $waterKnown->count(),
            'latest' => $waterKnown->last()['value'] ?? null,
            'average' => $waterKnown->avg('value'),
            'highest' => $waterKnown->max('value'),
            'lowest' => $waterKnown->min('value'),
            'change' => $waterKnown->count() > 1
                ? $waterKnown->last()['value'] -
                    $waterKnown->first()['value']
                : null,
        ];

        return view(
            $request->attributes->get('quick_water_page')
                ? 'quick.water-level'
                : 'quick.reports',
            compact(
            'accounts', 'categories', 'accountId',
            'month', 'categoryFilter', 'merchantFilter',
            'rangeStart', 'rangeActive', 'rangeLabel', 'rangeKey',
            'selectedMonths', 'selectedMonthsKey',
            'allMerchants', 'categoryTotals', 'merchantTotals',
            'spending', 'reportSpendingDefaults',
            'reportSpendingScope',
            'months', 'maxExpense', 'maxCategory',
            'totalExpense', 'totalIncome', 'net',
            'details', 'money', 'categoryName', 'merchantName',
            'current',
            'trendMode', 'trendStart', 'trendEnd', 'trendDay',
            'trendAccount', 'trendCategory', 'trendMerchant',
            'trendMerchants', 'trendRows', 'trendCharges', 'trendMax',
            'trendPrevious', 'trendGraphPoints', 'trendChargeGraph',
            'trendChargeGraphRows', 'trendFirstTransaction',
            'waterDate', 'waterMonths', 'waterActive', 'waterSummary',
            'waterUnavailableCount',
            'waterLatestTransactionDate', 'waterFutureUnavailableCount',
            'surplusEnabled', 'surplusLookback', 'surplusLatest', 'surplusMode'
        ));
    }
}
