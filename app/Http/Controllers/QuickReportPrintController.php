<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuickReportPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        $userId = $request->user()->id;

        $data = $request->validate([
            'detail' => ['required', Rule::in(['summary', 'detailed'])],
            'month' => ['required', 'date_format:Y-m'],
            'range_start' => ['nullable', 'date_format:Y-m'],
            'selected_months' => ['nullable', 'string', 'max:100'],
            'account' => ['nullable', 'integer',
                Rule::exists('accounts', 'id')->where('user_id', $userId)],
            'category' => ['nullable', 'string', 'max:40'],
            'merchant' => ['nullable', 'string', 'max:180'],
        ]);

        $monthString = $data['month'];
        $month = Carbon::createFromFormat('!Y-m-d', $monthString . '-01');

        abort_unless($month && $month->format('Y-m') === $monthString, 422);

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




        $accountId = $data['account'] ?? null;
        $categoryFilter = $data['category'] ?? '';
        $merchantFilter = trim($data['merchant'] ?? '');

        if ($categoryFilter !== '' && $categoryFilter !== 'uncategorized') {
            abort_unless(
                ctype_digit($categoryFilter) &&
                Category::where('user_id', $userId)
                    ->whereKey($categoryFilter)->exists(),
                422
            );
        }

        $accountName = $accountId
            ? Account::where('user_id', $userId)
                ->whereKey($accountId)->value('name')
            : 'All accounts';

        $categoryName = $categoryFilter === 'uncategorized'
            ? 'Uncategorized'
            : ($categoryFilter !== ''
                ? Category::where('user_id', $userId)
                    ->whereKey($categoryFilter)->value('name')
                : 'All categories');

        $first = $month->copy()->subMonths(11)->startOfMonth();
        $last = $month->copy()->endOfMonth();

        $all = Transaction::where('user_id', $userId)
            ->when($accountId, fn ($q) => $q->where('account_id', $accountId))
            ->whereDate('posted_on', '>=', $first->toDateString())
            ->whereDate('posted_on', '<=', $last->toDateString())
            ->with('category')
            ->get()
            ->filter(function ($transaction) use ($categoryFilter, $merchantFilter) {
                if ($categoryFilter === 'uncategorized' &&
                    $transaction->category_id !== null) {
                    return false;
                }

                if ($categoryFilter !== '' &&
                    $categoryFilter !== 'uncategorized' &&
                    (string) $transaction->category_id !== $categoryFilter) {
                    return false;
                }

                if ($merchantFilter !== '' &&
                    mb_strtolower($transaction->display_merchant) !==
                    mb_strtolower($merchantFilter)) {
                    return false;
                }

                return true;
            });

        $current = $all
            ->filter(fn ($t) =>
                $selectedMonths->contains(
                    $t->posted_on->format('Y-m')
                )
            )
            ->sortByDesc(fn ($t) =>
                $t->posted_on->format('Y-m-d') . ':' .
                str_pad((string) $t->id, 12, '0', STR_PAD_LEFT)
            )->values();

        $expense = fn ($items) => $items->sum(
            fn ($t) => $t->amount_cents < 0 ? -$t->amount_cents : 0
        );

        $income = fn ($items) => $items->sum(
            fn ($t) => $t->amount_cents > 0 ? $t->amount_cents : 0
        );

        $totalOut = $expense($current);
        $totalIn = $income($current);
        $net = $totalIn - $totalOut;

        $outgoing = $current->filter(fn ($t) => $t->amount_cents < 0);

        $categories = $outgoing->groupBy(
            fn ($t) => $t->category?->name ?? 'Uncategorized'
        )->map(fn ($items, $name) => [
            'name' => $name,
            'count' => $items->count(),
            'cents' => $expense($items),
        ])->sortByDesc('cents')->values();

        $merchants = $outgoing->groupBy(
            fn ($t) => $t->display_merchant
        )->map(fn ($items, $name) => [
            'name' => $name,
            'count' => $items->count(),
            'cents' => $expense($items),
        ])->sortByDesc('cents')->values();

        $months = collect(range(11, 0))->map(function ($offset) use (
            $month, $all, $expense, $income
        ) {
            $date = $month->copy()->subMonths($offset);
            $items = $all->filter(fn ($t) =>
                $t->posted_on->format('Y-m') === $date->format('Y-m')
            );

            return [
                'label' => $date->format('M Y'),
                'in' => $income($items),
                'out' => $expense($items),
                'net' => $income($items) - $expense($items),
            ];
        });

        $money = fn ($cents) =>
            '$' . number_format(abs($cents) / 100, 2);

        return view('quick.reports-print', [
            'detail' => $data['detail'],
            'month' => $month,
            'rangeLabel' => $rangeLabel,
            'accountName' => $accountName,
            'categoryName' => $categoryName,
            'merchantFilter' => $merchantFilter,
            'totalOut' => $totalOut,
            'totalIn' => $totalIn,
            'net' => $net,
            'categories' => $categories,
            'merchants' => $merchants,
            'months' => $months,
            'transactions' => $current,
            'money' => $money,
        ]);
    }
}
