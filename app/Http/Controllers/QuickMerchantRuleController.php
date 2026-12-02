<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuickMerchantRuleController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $sort = $request->query(
            'sort',
            $request->session()->get('quick_merchant_sort', 'recent')
        );

        if (!in_array($sort, ['alpha', 'recent', 'custom'], true)) {
            $sort = 'recent';
        }

        $request->session()->put('quick_merchant_sort', $sort);

        $rules = MerchantRule::where('user_id', $userId);

        if ($sort === 'alpha') {
            $rules->orderBy('merchant_name')->orderBy('id');
        } elseif ($sort === 'custom') {
            $rules->orderBy('sort_order')->orderBy('id');
        } else {
            $rules->orderByDesc('updated_at')->orderByDesc('id');
        }

        $loadedRules = $rules->get();
        $bankDescriptions = [];

        foreach (
            Transaction::where('user_id', $userId)
                ->select(['id', 'payee', 'merchant_name'])
                ->orderByDesc('id')
                ->cursor() as $transaction
        ) {
            foreach ($loadedRules as $rule) {
                if (isset($bankDescriptions[$rule->id])) {
                    continue;
                }

                $matchesPattern = trim((string) $rule->match_text) !== ''
                    && \App\Support\QuickMerchantMatching::matches(
                        (string) $transaction->payee,
                        (string) $rule->match_text
                    );

                $matchesName = (string) $transaction->merchant_name
                    === (string) $rule->merchant_name;

                if ($matchesPattern || $matchesName) {
                    $bankDescriptions[$rule->id] =
                        (string) $transaction->payee;
                }
            }

            if (count($bankDescriptions) === $loadedRules->count()) {
                break;
            }
        }

        return view('quick.merchant-rules', [
            'sort' => $sort,
            'rules' => $loadedRules,
            'bankDescriptions' => $bankDescriptions,
            'categories' => Category::where('user_id', $userId)
                ->orderBy('name')->get(),
        ]);
    }

    /**
     * Apply an explicitly saved merchant rule to existing transactions.
     * Never overwrite existing categories or custom merchant names.
     */
    private function reconcileExisting(MerchantRule $rule): int
    {
        $phrase = trim((string) $rule->match_text);

        if ($phrase === '') {
            return 0;
        }

        $changed = 0;

        Transaction::where('user_id', $rule->user_id)
            ->orderBy('id')
            ->chunkById(200, function ($transactions) use ($rule, $phrase, &$changed) {
                foreach ($transactions as $transaction) {
                    // Literal, case-insensitive matching. Not a SQL wildcard.
                    if (!\App\Support\QuickMerchantMatching::matches(
                        $transaction->payee, $phrase
                    )) {
                        continue;
                    }

                    $dirty = false;

                    // Preserve genuinely custom merchant names.
                    if (
                        $transaction->merchant_name === null ||
                        trim($transaction->merchant_name) === '' ||
                        $transaction->merchant_name === $transaction->payee
                    ) {
                        if ($transaction->merchant_name !== $rule->merchant_name) {
                            $transaction->merchant_name = $rule->merchant_name;
                            $dirty = true;
                        }
                    }

                    // Never overwrite an existing category.
                    if (
                        $transaction->category_id === null &&
                        $rule->category_id !== null
                    ) {
                        $transaction->category_id = $rule->category_id;
                        $dirty = true;
                    }

                    if ($dirty) {
                        $transaction->save();
                        $changed++;
                    }
                }
            });

        return $changed;
    }

    private function validated(Request $request): array
    {
        $userId = $request->user()->id;

        return $request->validate([
            'apply_existing' => ['nullable', 'in:1'],
            'match_text' => ['required', 'string', 'max:180'],
            'merchant_name' => ['required', 'string', 'max:180'],
            'category_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $userId),
            ],
        ]);
    }


    /**
     * Save a merchant rule independently of CSV confirmation.
     */
    public function learn(Request $request): JsonResponse
    {
        // quick-persistent-rule-preview-fix-v1
        // A merchant-learning rule must have a real category.
        if (!$request->filled('category_id')) {
            throw ValidationException::withMessages([
                'category_id' => 'Choose a category before saving this rule.',
            ]);
        }

        $data = $this->validated($request);

        $pattern = trim($data['match_text']);
        $name = trim($data['merchant_name']);
        $userId = $request->user()->id;

        if ($pattern === '' || $name === '') {
            throw ValidationException::withMessages([
                'match_text' => 'Select merchant keywords and a nickname.',
            ]);
        }

        $key = 'manual:' . hash(
            'sha256',
            mb_strtolower($pattern)
        );

        $rule = DB::transaction(function () use (
            $userId, $pattern, $name, $key, $data
        ) {
            // Reuse the same user's rule if its matching phrase
            // or normalized key is already present.
            $existing = MerchantRule::where('user_id', $userId)
                ->where(function ($query) use ($pattern, $key) {
                    $query->where('match_text', $pattern)
                        ->orWhere('merchant_key', $key);
                })
                ->first();

            if ($existing) {
                $existing->update([
                    'merchant_name' => $name,
                    'category_id' => $data['category_id'] ?? null,
                    'match_text' => $pattern,
                ]);

                return $existing;
            }

            $nextPosition = (int) MerchantRule::where(
                'user_id', $userId
            )->max('sort_order') + 1;

            return MerchantRule::create([
                'user_id' => $userId,
                'merchant_key' => $key,
                'merchant_name' => $name,
                'match_text' => $pattern,
                'category_id' => $data['category_id'] ?? null,
                'sort_order' => $nextPosition,
            ]);
        });

        // Keep the current CSV preview synchronized with the saved rule.
        // This does not import or modify transactions.
        $preview = $request->session()->get('quick_csv_preview');

        if (is_array($preview)
            && (int) ($preview['user_id'] ?? 0) === (int) $userId
            && isset($preview['rows'])
            && is_array($preview['rows'])) {

            $terms = str_starts_with($pattern, '@all:')
                ? json_decode(substr($pattern, 5), true)
                : [$pattern];

            if (!is_array($terms)) {
                $terms = [$pattern];
            }

            foreach ($preview['rows'] as &$row) {
                if (!empty($row['duplicate'])) {
                    continue;
                }

                if (!\App\Support\QuickMerchantMatching::matches(
                    (string) ($row['payee'] ?? ''),
                    $pattern
                )) {
                    continue;
                }

                $row['suggested_category_id'] = $rule->category_id;
                $row['merchant_name'] = $rule->merchant_name;
                $row['matched_rule_terms'] = $terms;
            }
            unset($row);

            $request->session()->put('quick_csv_preview', $preview);
        }

        return response()->json([
            'saved' => true,
            'rule_id' => $rule->id,
            'merchant_name' => $rule->merchant_name,
            'match_text' => $rule->match_text,
            'message' => 'Merchant rule saved.',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $pattern = trim($data['match_text']);
        $name = trim($data['merchant_name']);

        if ($pattern === '' || $name === '') {
            throw ValidationException::withMessages([
                'match_text' => 'Enter a matching phrase and merchant name.',
            ]);
        }

        $userId = $request->user()->id;
        $key = 'manual:' . hash('sha256', mb_strtolower($pattern));

        $nextPosition = (int) MerchantRule::where('user_id', $userId)
            ->max('sort_order') + 1;

        $exists = MerchantRule::where('user_id', $userId)
            ->where(function ($q) use ($key, $pattern) {
                $q->where('merchant_key', $key)
                    ->orWhere('match_text', $pattern);
            })->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'match_text' => 'A rule already uses this matching phrase.',
            ]);
        }

        $rule = MerchantRule::create([
            'user_id' => $userId,
            'merchant_key' => $key,
            'sort_order' => $nextPosition,
            'match_text' => $pattern,
            'merchant_name' => $name,
            'category_id' => $data['category_id'] ?? null,
        ]);

        $count = isset($data['apply_existing'])
            ? $this->reconcileExisting($rule)
            : 0;

        return back()->with('status',
            "Merchant rule created. {$count} existing transaction(s) updated."
        );
    }

    public function update(
        Request $request,
        MerchantRule $merchantRule
    ): RedirectResponse {
        abort_unless(
            $merchantRule->user_id === $request->user()->id,
            404
        );

        $data = $this->validated($request);

        $pattern = trim($data['match_text']);
        $name = trim($data['merchant_name']);

        if ($pattern === '' || $name === '') {
            throw ValidationException::withMessages([
                'match_text' => 'Enter a matching phrase and merchant name.',
            ]);
        }

        $duplicate = MerchantRule::where(
            'user_id', $request->user()->id
        )
            ->where('id', '!=', $merchantRule->id)
            ->where('match_text', $pattern)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'match_text' => 'Another rule already uses that phrase.',
            ]);
        }

        $merchantRule->update([
            'match_text' => $pattern,
            'merchant_name' => $name,
            'category_id' => $data['category_id'] ?? null,
        ]);

        $count = isset($data['apply_existing'])
            ? $this->reconcileExisting($merchantRule)
            : 0;

        return back()->with('status',
            "Merchant rule updated. {$count} existing transaction(s) updated."
        );
    }

    public function move(
        Request $request,
        MerchantRule $merchantRule
    ): RedirectResponse {
        $userId = $request->user()->id;

        abort_unless((int) $merchantRule->user_id === (int) $userId, 404);

        $data = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        DB::transaction(function () use ($userId, $merchantRule, $data) {
            $rules = MerchantRule::where('user_id', $userId)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $index = $rules->search(
                fn ($rule) => $rule->id === $merchantRule->id
            );

            if ($index === false) {
                return;
            }

            $target = $data['direction'] === 'up'
                ? $index - 1
                : $index + 1;

            if ($target < 0 || $target >= $rules->count()) {
                return;
            }

            $first = $rules[$index];
            $second = $rules[$target];

            // Reassign positions in case older rules have gaps.
            foreach ($rules as $i => $rule) {
                $position = $i + 1;

                if ($i === $index) {
                    $position = $target + 1;
                } elseif ($i === $target) {
                    $position = $index + 1;
                }

                if ((int) $rule->sort_order !== $position) {
                    DB::table('merchant_rules')
                        ->where('id', $rule->id)
                        ->update(['sort_order' => $position]);
                }
            }
        });

        return redirect()
            ->route('quick.merchant-rules.index', ['sort' => 'custom']);
    }

    public function destroy(
        Request $request,
        MerchantRule $merchantRule
    ): RedirectResponse {
        abort_unless(
            $merchantRule->user_id === $request->user()->id,
            404
        );

        $merchantRule->delete();

        return back()->with('status',
            'Merchant rule deleted. Existing transactions were preserved.');
    }
}
