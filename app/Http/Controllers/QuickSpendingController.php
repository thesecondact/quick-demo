<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use App\Support\QuickSpending;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuickSpendingController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $month = now()->startOfMonth();
        $requested = $request->query('month');

        if (is_string($requested) &&
            preg_match('/^\d{4}-\d{2}$/', $requested)) {
            try {
                $candidate = Carbon::createFromFormat(
                    '!Y-m-d', $requested . '-01'
                );

                if ($candidate->format('Y-m') === $requested &&
                    $candidate->lte(now())) {
                    $month = $candidate;
                }
            } catch (\Throwable $e) {
                // Keep current month.
            }
        }

        $count = max(1, min(60,
            (int) $request->query('months', 6)
        ));

        $accounts = Account::where('user_id', $userId)
            ->orderBy('name')->get();

        $accountId = (string) $request->query('account', '');

        if (!$accounts->contains(
            fn ($a) => (string) $a->id === $accountId
        )) {
            $accountId = '';
        }

        $defaults = QuickSpending::defaults($userId);

        $savedDefaults = DB::table('quick_spending_defaults')
            ->where('user_id', $userId)
            ->orderBy('merchant_name')->get();

        $start = $month->copy()->subMonths($count - 1);

        $transactions = Transaction::where('user_id', $userId)
            ->where('amount_cents', '<', 0)
            ->whereDate('posted_on', '>=', $start->toDateString())
            ->whereDate('posted_on', '<=',
                $month->copy()->endOfMonth()->toDateString())
            ->whereDate('posted_on', '<=', now()->toDateString())
            ->when($accountId !== '', fn ($q) =>
                $q->where('account_id', $accountId))
            ->orderByDesc('posted_on')
            ->with('category')->get();

        $rows = collect();

        for ($i = $count - 1; $i >= 0; $i--) {
            $date = $month->copy()->subMonths($i);
            $row = array_fill_keys(QuickSpending::CLASSES, 0);
            $row['label'] = $date->format('M Y');
            $row['key'] = $date->format('Y-m');

            foreach ($transactions as $transaction) {
                if ($transaction->posted_on->format('Y-m')
                    !== $row['key']) {
                    continue;
                }

                $class = QuickSpending::classification(
                    $transaction, $defaults
                );

                $row[$class] += abs(
                    (int) $transaction->amount_cents
                );
            }

            $row['total'] = $row['usual'] + $row['extra']
                + $row['unclassified'];

            $rows->push($row);
        }

        $selected = $rows->last();
        $maximum = max(1, $rows->max('total'));
        $merchant = trim((string) $request->query('merchant', ''));

        $details = $transactions->filter(fn ($t) =>
            $t->posted_on->format('Y-m') === $month->format('Y-m')
        );

        $merchants = $transactions->map(
            fn ($t) => $t->display_merchant
        )->unique()->sort()->values();

        $colors = [
            'usual'=>'#43bcae',
            'extra'=>'#f3ae61',
            'unclassified'=>'#738399',
            'excluded'=>'#adb4e8',
        ];

        return view('quick.spending', compact(
            'month', 'count', 'accounts', 'accountId',
            'defaults', 'savedDefaults', 'rows', 'selected',
            'maximum', 'details', 'merchant', 'merchants',
            'colors'
        ));
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_unless(
            (int) $transaction->user_id ===
            (int) $request->user()->id, 404
        );

        abort_unless($transaction->amount_cents < 0, 422);

        $data = $request->validate([
            'classification' => [
                'required',
                Rule::in([...QuickSpending::CLASSES, 'inherit'])
            ],
        ]);

        $transaction->spending_class =
            $data['classification'] === 'inherit'
                ? null : $data['classification'];

        $transaction->save();

        return back()->with('status', 'Spending classification saved.');
    }

    public function saveDefault(Request $request)
    {
        $data = $request->validate([
            'merchant_name' => ['required', 'string', 'max:180'],
            'classification' => [
                'required',
                Rule::in([...QuickSpending::CLASSES, 'inherit'])
            ],
        ]);

        $name = trim($data['merchant_name']);
        abort_if($name === '', 422);

        $key = [
            'user_id' => $request->user()->id,
            'merchant_key' => QuickSpending::key($name),
        ];

        if ($data['classification'] === 'inherit') {
            DB::table('quick_spending_defaults')
                ->where($key)->delete();
        } else {
            DB::table('quick_spending_defaults')->upsert([
                array_merge($key, [
                    'merchant_name' => $name,
                    'classification' => $data['classification'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            ], ['user_id', 'merchant_key'], [
                'merchant_name', 'classification', 'updated_at'
            ]);
        }

        return back()->with('status', 'Merchant spending default saved.');
    }
}
