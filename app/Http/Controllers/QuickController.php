<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Support\QuickMerchantNames;
use App\Models\MerchantRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuickController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $accounts = Account::where('user_id', $userId)
            ->withSum('transactions', 'amount_cents')->orderBy('name')->get();
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $selectedAccountId = $request->query('account');
        // Ignore unknown accounts: never reveal another user's financial data.
        $selectedAccount = $accounts->firstWhere('id', $selectedAccountId);
        $search = trim((string) $request->query('q', ''));

        // quick-register-category-filter-v1
        // Categories must belong to the authenticated user.
        $categoryFilter = (string) $request->query('category', '');

        if ($categoryFilter !== '' &&
            $categoryFilter !== 'uncategorized') {
            $allowed = Category::where('user_id', $userId)
                ->whereKey($categoryFilter)
                ->exists();

            if (!$allowed) {
                $categoryFilter = '';
            }
        }

        // QUICK CALENDAR NAVIGATION V1
        $registerYear = (string)$request->query('year', '');
        $registerMonth = (string)$request->query('month', '');

        $calendarDates = Transaction::where('user_id', $userId)
            ->when($selectedAccount, fn ($q) =>
                $q->where('account_id', $selectedAccount->id))
            ->pluck('posted_on')
            ->map(fn ($date) =>
                \Illuminate\Support\Carbon::parse($date));

        $calendarYears = $calendarDates
            ->map(fn ($date) => $date->format('Y'))
            ->unique()->sortDesc()->values();

        if (!$calendarYears->contains($registerYear)) {
            $registerYear = '';
        }

        if (!preg_match('/^(0[1-9]|1[0-2])$/', $registerMonth)) {
            $registerMonth = '';
        }

        $calendarMonths = $calendarDates
            ->filter(fn ($date) =>
                $registerYear === '' ||
                $date->format('Y') === $registerYear)
            ->map(fn ($date) => $date->format('m'))
            ->unique()->values();

        $transactions = Transaction::where('user_id', $userId)
            ->when($categoryFilter === 'uncategorized',
                fn ($query) => $query->whereNull('category_id'))
            ->when($categoryFilter !== '' &&
                $categoryFilter !== 'uncategorized',
                fn ($query) => $query->where(
                    'category_id', $categoryFilter
                ))
            ->when($selectedAccount, fn ($query) => $query->where('account_id', $selectedAccount->id))
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->where('payee', 'like', '%' . $search . '%')
                    ->orWhere('merchant_name', 'like', '%' . $search . '%')
                    ->orWhere('memo', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($category) use ($search) {
                        $category->where('name', 'like', '%' . $search . '%');
                    });
            }))
            ->when($registerYear !== '', fn ($q) =>
                $q->whereYear('posted_on', $registerYear))
            ->when($registerMonth !== '', fn ($q) =>
                $q->whereMonth('posted_on', $registerMonth))
            ->with(['account', 'category'])->orderByDesc('posted_on')->orderByDesc('id')
            ->paginate(30)->withQueryString();
        $spendingDefaults = \App\Support\QuickSpending::defaults($userId);
        return view('quick.index', compact('accounts', 'categories', 'transactions', 'selectedAccount', 'search', 'spendingDefaults',
            'registerYear', 'registerMonth',
            'calendarYears', 'calendarMonths'));
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['checking', 'savings', 'credit_card', 'cash', 'other'])],
            'opening_balance' => ['required', 'regex:/^-?\\d{1,10}(\\.\\d{1,2})?$/'],
        ]);
        Account::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'type' => $data['type'],
            'opening_balance_cents' => $this->toCents($data['opening_balance']),
        ]);
        return back()->with('status', 'Account added.');
    }

    public function updateAccount(Request $request, Account $account): RedirectResponse
    {
        abort_unless($account->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['checking', 'savings', 'credit_card', 'cash', 'other'])],
            'opening_balance' => ['required', 'regex:/^-?\d{1,10}(\.\d{1,2})?$/'],
            'checkpoint_date' => ['nullable', 'required_with:checkpoint_balance', 'date_format:Y-m-d', 'before_or_equal:today'],
            'checkpoint_balance' => ['nullable', 'required_with:checkpoint_date', 'regex:/^-?\d{1,10}(\.\d{1,2})?$/'],
        ]);

        $openingBalanceCents = $this->toCents($data['opening_balance']);

        if (!empty($data['checkpoint_date']) && isset($data['checkpoint_balance'])) {
            $checkpointCents = $this->toCents($data['checkpoint_balance']);

            $transactionTotalCents = (int) $account->transactions()
                ->whereDate('posted_on', '<=', $data['checkpoint_date'])
                ->sum('amount_cents');

            $openingBalanceCents = $checkpointCents - $transactionTotalCents;
        }

        $account->update([
            'name' => $data['name'],
            'type' => $data['type'],
            'opening_balance_cents' => $openingBalanceCents,
        ]);

        return redirect()
            ->route('quick.index', ['account' => $account->id])
            ->with('status', 'Account updated.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'name')->where('user_id', $request->user()->id),
            ],
        ]);
        Category::create(['user_id' => $request->user()->id, 'name' => $data['name']]);
        return back()->with('status', 'Category added.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;
        $data = $request->validate([
            'account_id' => ['required', 'integer', Rule::exists('accounts', 'id')->where('user_id', $userId)],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'posted_on' => ['required', 'date_format:Y-m-d'],
            'payee' => ['required', 'string', 'max:180'],
            'memo' => ['nullable', 'string', 'max:2000'],
            'direction' => ['required', Rule::in(['in', 'out'])],
            'amount' => ['required', 'regex:/^\\d{1,10}(\\.\\d{1,2})?$/'],
        ]);
        $cents = $this->toCents($data['amount']);
        if ($cents === 0) {
            throw ValidationException::withMessages(['amount' => 'Enter a nonzero amount.']);
        }
        Transaction::create([
            'user_id' => $userId,
            'account_id' => $data['account_id'],
            'category_id' => $data['category_id'] ?? null,
            'posted_on' => $data['posted_on'],
            'payee' => $data['payee'],
            'memo' => $data['memo'] ?? null,
            'amount_cents' => $data['direction'] === 'out' ? -$cents : $cents,
        ]);
        return back()->with('status', 'Transaction saved.');
    }

    public function destroyTransaction(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);
        $transaction->delete();
        return back()->with('status', 'Transaction deleted.');
    }

    private function quickMerchantPhrase(string $payee): ?string
    {
        // Extract the merchant portion of common debit-card descriptions.
        // TARASCO MEXICAN RESTAU ... becomes TARASCO.
        $text = preg_replace(
            '/^.*?(?:Debit Card Withdrawal|Card Purchase|POS Purchase)\s*:\s*/i',
            '',
            $payee
        );

        $text = trim($text);

        if (preg_match('/^([A-Z][A-Z0-9]{4,})\b/i', $text, $match)) {
            $phrase = strtoupper($match[1]);

            if (!in_array($phrase, [
                'DEBIT', 'CREDIT', 'WITHDRAWAL', 'PURCHASE',
                'PAYMENT', 'TRANSFER', 'CHECK',
            ], true)) {
                return $phrase;
            }
        }

        return null;
    }

    private function quickMerchantMatches(
        int $userId,
        int $transactionId,
        string $phrase
    ) {
        return Transaction::where('user_id', $userId)
            ->where('id', '!=', $transactionId)
            ->whereNull('category_id')
            ->where('payee', 'like', '%' . $phrase . '%')
            ->get()
            ->filter(fn ($item) => preg_match(
                '/(?<![A-Z0-9])' . preg_quote($phrase, '/') . '(?![A-Z0-9])/i',
                $item->payee
            ));
    }



    private function smartCategorizeTransaction(
        Request $request,
        Transaction $transaction
    ): \Illuminate\Http\JsonResponse {
        $userId = (int) $request->user()->id;

        $data = $request->validate([
            'category_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'merchant_name' => ['nullable', 'string', 'max:180'],
            'match_words' => ['sometimes', 'array', 'max:20'],
            'match_words.*' => ['string', 'max:100'],
            'preview_matches' => ['sometimes', 'boolean'],
            'apply_matches' => ['sometimes', 'boolean'],
            'replace_categories' => ['sometimes', 'boolean'],
            'spending_class' => [
                'sometimes',
                'required',
                Rule::in([
                    ...\App\Support\QuickSpending::CLASSES,
                    'inherit',
                ]),
            ],
            'remember_spending' => ['sometimes', 'boolean'],
        ]);

        $categoryId = $data['category_id'] ?? null;
        $merchant = trim((string) ($data['merchant_name'] ?? ''));

        $words = array_values(array_unique(array_filter(
            array_map('trim', $data['match_words'] ?? []),
            fn ($word) => $word !== ''
        )));

        $savedRule = MerchantRule::where('user_id', $userId)
            ->where(
                'merchant_key',
                QuickMerchantNames::key($transaction->payee)
            )->first();

        if ($request->boolean('preview_matches') && !$request->has('match_words')) {
            $candidates = MerchantRule::where('user_id', $userId)
                ->whereNotNull('match_text')
                ->get()
                ->filter(fn ($rule) =>
                    \App\Support\QuickMerchantMatching::matches(
                        $transaction->payee,
                        $rule->match_text
                    )
                )
                ->sortByDesc(fn ($rule) => mb_strlen($rule->match_text));

            $rule = $candidates->first() ?: $savedRule;

            return response()->json([
                'success' => true,
                'saved_pattern' => $rule?->match_text,
                'saved_category_id' => $rule?->category_id,
                'spending_class' =>
                    \App\Support\QuickSpending::classification(
                        $transaction,
                        \App\Support\QuickSpending::defaults($userId)
                    ),
            ]);
        }

        foreach ($words as $word) {
            abort_unless(
                mb_stripos($transaction->payee, $word) !== false,
                422
            );
        }

        $pattern = count($words) > 1
            ? '@all:' . json_encode($words, JSON_UNESCAPED_UNICODE)
            : ($words[0] ?? null);

        abort_if($pattern !== null && mb_strlen($pattern) > 180, 422);

        $matches = collect();

        if ($categoryId !== null && $pattern !== null) {
            $matches = Transaction::where('user_id', $userId)
                ->where('id', '!=', $transaction->id)
                ->get()
                ->filter(fn ($item) =>
                    \App\Support\QuickMerchantMatching::matches(
                        $item->payee,
                        $pattern
                    )
                );
        }

        $uncategorized = $matches->filter(
            fn ($item) => $item->category_id === null
        );

        // QUICK CATEGORY CORRECTION V1
        $incorrect = $matches->filter(
            fn ($item) => $item->category_id !== null &&
                (int)$item->category_id !== (int)$categoryId
        );

        $correct = $matches->filter(
            fn ($item) => $item->category_id !== null &&
                (int)$item->category_id === (int)$categoryId
        );

        $counts = [
            'incorrect_category_count' => $incorrect->count(),
            'correct_category_count' => $correct->count(),
            'match_count' => $matches->count(),
            'uncategorized_count' => $uncategorized->count(),
            'already_categorized_count' =>
                $matches->count() - $uncategorized->count(),
        ];

        if ($request->boolean('preview_matches')) {
            return response()->json([
                'success' => true,
                ...$counts,
            ]);
        }

        if (isset($data['spending_class'])) {
            abort_unless($transaction->amount_cents < 0, 422);
        }

        $updated = 0;
        $recategorized = 0;
        $updatedIds = [];
        $wasUncategorized = $transaction->category_id === null;

        DB::transaction(function () use (
            $transaction, $userId, $categoryId, $merchant,
            $pattern, $request, $uncategorized, $incorrect, $data,
            &$updated, &$updatedIds, &$recategorized
        ) {
            $transaction->update([
                'category_id' => $categoryId,
                'merchant_name' => $merchant !== '' ? $merchant : null,
            ]);


            // QUICK SPENDING MODAL V1
            if (isset($data['spending_class'])) {
                $class = $data['spending_class'];

                if ($request->boolean('remember_spending')
                    && $class !== 'inherit') {

                    $name = $transaction->display_merchant;

                    DB::table('quick_spending_defaults')->upsert([
                        [
                            'user_id' => $userId,
                            'merchant_key' =>
                                \App\Support\QuickSpending::key($name),
                            'merchant_name' => $name,
                            'classification' => $class,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    ], ['user_id', 'merchant_key'], [
                        'merchant_name',
                        'classification',
                        'updated_at',
                    ]);

                    // Follow the remembered merchant default.
                    $transaction->spending_class = null;
                } else {
                    $transaction->spending_class =
                        $class === 'inherit' ? null : $class;
                }

                $transaction->save();
            }

            if ($pattern !== null) {
                $rule = MerchantRule::firstOrNew([
                    'user_id' => $userId,
                    'merchant_key' => QuickMerchantNames::key(
                        $transaction->payee
                    ),
                ]);

                $rule->merchant_name = $transaction->display_merchant;
                $rule->category_id = $categoryId;
                $rule->match_text = $pattern;
                $rule->save();
            }

            if ($request->boolean('apply_matches') &&
                $categoryId !== null &&
                $pattern !== null) {
                $targets = $uncategorized;

                if ($request->boolean('replace_categories')) {
                    $targets = $targets->concat($incorrect);
                }

                foreach ($targets as $target) {
                    $query = Transaction::where('user_id', $userId)
                        ->whereKey($target->id);

                    if ($target->category_id === null) {
                        $query->whereNull('category_id');
                    } else {
                        $query->where('category_id', $target->category_id);
                    }

                    $changed = $query->update([
                        'category_id' => $categoryId,
                    ]);

                    if ($changed) {
                        $updated++;
                        $updatedIds[] = $target->id;

                        if ($target->category_id !== null) {
                            $recategorized++;
                        }
                    }
                }
            }
        });

        return response()->json([
            'success' => true,
            'category_id' => $transaction->category_id,
            'merchant_name' => $transaction->display_merchant,
            'spending_class' =>
                \App\Support\QuickSpending::classification(
                    $transaction,
                    \App\Support\QuickSpending::defaults($userId)
                ),
            'updated_count' => $updated,
            'updated_ids' => $updatedIds,
            'recategorized_count' => $recategorized,
            'newly_categorized_count' => $updated - $recategorized +
                ($wasUncategorized && $categoryId !== null ? 1 : 0),
            ...$counts,
        ]);
    }

    public function updateTransactionCategory(
        Request $request,
        Transaction $transaction
    ): \Illuminate\Http\JsonResponse {
        abort_unless(
            (int) $transaction->user_id === (int) $request->user()->id,
            404
        );

        if ($request->boolean('smart_categorize')) {
            return $this->smartCategorizeTransaction($request, $transaction);
        }

        $data = $request->validate([
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $request->user()->id),
            ],
        ]);

        $transaction->update([
            'category_id' => $data['category_id'] ?? null,
        ]);

        $rule = MerchantRule::firstOrNew([
            'user_id' => $request->user()->id,
            'merchant_key' => QuickMerchantNames::key($transaction->payee),
        ]);

        if (!$rule->exists || !$rule->merchant_name) {
            $rule->merchant_name = $transaction->display_merchant;
        }

        $rule->category_id = $transaction->category_id;
        $rule->save();

        $phrase = $transaction->category_id !== null
            ? $this->quickMerchantPhrase($transaction->payee)
            : null;

        $matches = $phrase
            ? $this->quickMerchantMatches(
                $request->user()->id,
                $transaction->id,
                $phrase
            )
            : collect();

        return response()->json([
            'success' => true,
            'category_id' => $transaction->category_id,
            'match_count' => $matches->count(),
            'match_phrase' => $matches->isNotEmpty() ? $phrase : null,
            'transaction_id' => $transaction->id,
        ]);
    }

    public function applyMatchingCategory(
        Request $request,
        Transaction $transaction
    ): \Illuminate\Http\JsonResponse {
        $userId = (int) $request->user()->id;

        abort_unless((int) $transaction->user_id === $userId, 404);

        $data = $request->validate([
            'category_id' => [
                'required', 'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'match_phrase' => ['required', 'string', 'max:100'],
        ]);

        abort_unless(
            (int) $transaction->category_id === (int) $data['category_id'],
            422
        );

        $expected = $this->quickMerchantPhrase($transaction->payee);

        abort_unless(
            $expected !== null && $expected === $data['match_phrase'],
            422
        );

        $matches = $this->quickMerchantMatches(
            $userId,
            $transaction->id,
            $expected
        );

        DB::transaction(function () use ($matches, $transaction, $expected, $userId) {
            foreach ($matches as $match) {
                Transaction::where('id', $match->id)
                    ->where('user_id', $userId)
                    ->whereNull('category_id')
                    ->update(['category_id' => $transaction->category_id]);
            }

            $rule = MerchantRule::firstOrNew([
                'user_id' => $userId,
                'merchant_key' => QuickMerchantNames::key($transaction->payee),
            ]);

            $rule->merchant_name = $expected;
            $rule->category_id = $transaction->category_id;
            $rule->match_text = $expected;
            $rule->save();
        });

        return response()->json([
            'success' => true,
            'updated' => $matches->count(),
        ]);
    }

    public function updateTransactionMerchant(
        Request $request,
        Transaction $transaction
    ): \Illuminate\Http\JsonResponse {
        abort_unless(
            $transaction->user_id === $request->user()->id,
            404
        );

        $data = $request->validate([
            'merchant_name' => [
                'nullable', 'string', 'max:180',
            ],
        ]);

        $name = trim((string) ($data['merchant_name'] ?? ''));

        $transaction->update([
            'merchant_name' => $name !== '' ? $name : null,
        ]);

        $rule = MerchantRule::firstOrNew([
            'user_id' => $request->user()->id,
            'merchant_key' => QuickMerchantNames::key($transaction->payee),
        ]);

        $rule->merchant_name = $transaction->display_merchant;

        if (!$rule->exists) {
            $rule->category_id = $transaction->category_id;
        }

        $rule->save();

        return response()->json([
            'success' => true,
            'merchant_name' => $transaction->display_merchant,
        ]);
    }

    private function toCents(string $amount): int
    {
        $negative = str_starts_with($amount, '-');
        $unsigned = ltrim($amount, '-');
        [$dollars, $cents] = array_pad(explode('.', $unsigned, 2), 2, '');
        $value = ((int) $dollars * 100) + (int) str_pad($cents, 2, '0');
        return $negative ? -$value : $value;
    }
}
