<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\MerchantRule;
use App\Support\QuickMerchantNames;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuickCsvController extends Controller
{
    public function index(Request $request): View
    {
        $preview = $request->session()->get('quick_csv_preview');
        $existingCategories = [];

        if ($preview &&
            (int) ($preview['user_id'] ?? 0) === (int) $request->user()->id &&
            !empty($preview['rows'])) {

            $keys = array_column($preview['rows'], 'key');

            $existingCategories = Transaction::where(
                'user_id', $request->user()->id
            )
                ->where('account_id', $preview['account_id'])
                ->whereIn('import_key', $keys)
                ->get(['import_key', 'category_id'])
                ->pluck('category_id', 'import_key')
                ->all();
        }

        return view('quick.import', [
            'accounts' => Account::where('user_id', $request->user()->id)
                ->orderBy('name')->get(),
            'preview' => $preview,
            'existingCategories' => $existingCategories,
            'categories' => Category::where('user_id', $request->user()->id)
                ->orderBy('name')->get(),
        ]);
    }

    public function preview(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'account_id' => ['required', 'integer'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $account = Account::where('user_id', $request->user()->id)
            ->findOrFail($data['account_id']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        if (!$handle) {
            throw ValidationException::withMessages([
                'file' => 'Could not open CSV.',
            ]);
        }

        try {
            $first = fgets($handle);
            if ($first === false) {
                throw new \RuntimeException('The CSV is empty.');
            }

            $delimiter = substr_count($first, "\t") > substr_count($first, ',')
                ? "\t" : ',';

            rewind($handle);

            $firstRow = fgetcsv($handle, 0, $delimiter, '"', '');

            if (!$firstRow) {
                throw new \RuntimeException('The CSV is empty.');
            }

            // Detect the common four-column, headerless bank format:
            // Date, Description, Signed Amount, Running Balance.
            $firstDate = $this->parseDate(
                preg_replace('/^\xEF\xBB\xBF/', '', trim(
                    (string) ($firstRow[0] ?? '')
                ))
            );

            $headerless = count($firstRow) === 4
                && $firstDate !== null
                && trim((string) ($firstRow[1] ?? '')) !== ''
                && $this->parseMoney(
                    (string) ($firstRow[2] ?? '')
                ) !== null
                && $this->parseMoney(
                    (string) ($firstRow[3] ?? '')
                ) !== null;

            $firstDataRow = null;

            // QUICK SOFCU CSV FORMAT V2
            $statusCol = null;

            if ($headerless) {
                $dateCol = 0;
                $payeeCol = 1;
                $amountCol = 2;
                $debitCol = null;
                $creditCol = null;

                // Preserve the first transaction.
                $firstRow[0] = preg_replace(
                    '/^\xEF\xBB\xBF/', '',
                    (string) $firstRow[0]
                );
                $firstDataRow = $firstRow;
            } else {
                $headers = array_map(
                    fn ($h) => strtolower(trim(
                        preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)
                    )),
                    $firstRow
                );

                $statusCol = $this->column($headers, [
                    'status', 'transaction status',
                ]);

                $dateCol = $this->column($headers, [
                    'date', 'post date', 'posted date', 'posting date', 'transaction date',
                ]);
                $payeeCol = $this->column($headers, [
                    'description', 'payee', 'merchant', 'name',
                    'transaction description',
                ]);
                $amountCol = $this->column($headers, [
                    'amount', 'transaction amount',
                ]);
                $debitCol = $this->column($headers, [
                    'debit', 'withdrawal', 'withdrawals', 'money out',
                ]);
                $creditCol = $this->column($headers, [
                    'credit', 'deposit', 'deposits', 'money in',
                ]);

                if ($dateCol === null || $payeeCol === null ||
                    ($amountCol === null &&
                    $debitCol === null && $creditCol === null)) {
                    throw new \RuntimeException(
                        'Unrecognized CSV columns. Supported formats include ' .
                        'Date/Description/Amount headers or headerless ' .
                        'Date, Description, Amount, Balance.'
                    );
                }
            }

            $rows = [];
            $occurrences = [];
            $line = $headerless ? 0 : 1;

            while (true) {
                $cells = $firstDataRow ??
                    fgetcsv($handle, 0, $delimiter, '"', '');

                $firstDataRow = null;

                if ($cells === false) {
                    break;
                }

                $line++;

                if (!array_filter($cells, fn ($v) => trim((string) $v) !== '')) {
                    continue;
                }

                if (count($rows) >= 10000) {
                    throw new \RuntimeException(
                        'Maximum 10,000 transactions per import.'
                    );
                }

                // Import finalized transactions only.
                if ($statusCol !== null) {
                    $status = mb_strtolower(trim(
                        (string) ($cells[$statusCol] ?? '')
                    ));

                    if ($status !== 'posted') {
                        continue;
                    }
                }

                $date = $this->parseDate($cells[$dateCol] ?? '');
                $payee = trim((string) ($cells[$payeeCol] ?? ''));

                if ($amountCol !== null) {
                    $cents = $this->parseMoney($cells[$amountCol] ?? '');
                } else {
                    $credit = $creditCol === null ? 0 :
                        $this->parseMoney($cells[$creditCol] ?? '');
                    $debit = $debitCol === null ? 0 :
                        $this->parseMoney($cells[$debitCol] ?? '');

                    $cents = abs($credit) - abs($debit);
                }

                if (!$date || $payee === '' || mb_strlen($payee) > 180 ||
                    $cents === null || $cents === 0) {
                    throw new \RuntimeException(
                        "Invalid transaction on CSV line {$line}."
                    );
                }

                $fingerprint = hash('sha256',
                    $date . '|' . $cents . '|' . mb_strtolower($payee)
                );

                $occurrences[$fingerprint] =
                    ($occurrences[$fingerprint] ?? 0) + 1;

                $key = hash('sha256', $fingerprint . '|' .
                    $occurrences[$fingerprint]);

                $rows[] = [
                    'date' => $date,
                    'payee' => $payee,
                    'amount_cents' => $cents,
                    'key' => $key,
                ];
            }

            if (!$rows) {
                throw new \RuntimeException('No transactions found.');
            }

            $existing = Transaction::where('user_id', $request->user()->id)
                ->where('account_id', $account->id)
                ->whereIn('import_key', array_column($rows, 'key'))
                ->pluck('import_key')->flip();

            $existingTransactions = Transaction::where(
                'user_id', $request->user()->id
            )->where('account_id', $account->id)->get();

            $rows = \App\Support\QuickImportDuplicates::classify(
                $rows, $existingTransactions
            );

            // Learn from previously imported and categorized transactions.
            // Only suggest a category if the merchant's history agrees.
            $history = Transaction::where('user_id', $request->user()->id)
                ->where(function ($query) {
                    $query->whereNotNull('category_id')
                        ->orWhereNotNull('merchant_name');
                })
                ->get(['payee', 'merchant_name', 'category_id']);

            $known = [];

            foreach ($history as $transaction) {
                $merchant = QuickMerchantNames::suggest(
                    $transaction->payee
                );

                $key = mb_strtolower(trim($merchant));

                if ($key === '') {
                    continue;
                }

                $known[$key]['categories'][] =
                    $transaction->category_id;

                if ($transaction->merchant_name !== null &&
                    trim($transaction->merchant_name) !== '') {
                    $known[$key]['names'][] =
                        $transaction->merchant_name;
                }
            }

            $savedRules = MerchantRule::where(
                'user_id', $request->user()->id
            )->get()->keyBy('merchant_key');

            foreach ($rows as &$row) {
                $merchant = QuickMerchantNames::suggest($row['payee']);
                $key = mb_strtolower(trim($merchant));
                $previous = $known[$key] ?? [];

                $categories = array_unique(
                    $previous['categories'] ?? []
                );

                $names = array_unique(
                    $previous['names'] ?? []
                );

                $row['suggested_category_id'] =
                    count($categories) === 1 &&
                    reset($categories) !== null
                        ? reset($categories)
                        : null;

                $row['merchant_name'] =
                    count($names) === 1
                        ? reset($names)
                        : null;

                // Permanent rules override historical suggestions.
                $rule = $savedRules->get(
                    QuickMerchantNames::key($row['payee'])
                );

                // Explicit text matches take priority.
                // Longest matching phrase wins.
                $matches = $savedRules->filter(
                    fn ($candidate) =>
                        \App\Support\QuickMerchantMatching::matches(
                            $row['payee'],
                            $candidate->match_text
                        )
                );

                $textRule = $matches->sort(
                    fn ($a, $b) =>
                        mb_strlen($b->match_text) <=>
                        mb_strlen($a->match_text)
                )->first();

                $rule = $textRule ?: $rule;

                // Visual explanation of the saved rule that matched.
                // This never changes categorization decisions.
                $row['matched_rule_terms'] = [];

                if ($rule && $rule->category_id !== null) {
                    $pattern = trim((string) $rule->match_text);

                    if ($pattern !== '' &&
                        \App\Support\QuickMerchantMatching::matches(
                            $row['payee'], $pattern
                        )) {
                        if (str_starts_with($pattern, '@all:')) {
                            $terms = json_decode(substr($pattern, 5), true);
                            if (is_array($terms)) {
                                $row['matched_rule_terms'] = array_values(
                                    array_filter($terms, 'is_string')
                                );
                            }
                        } else {
                            $row['matched_rule_terms'] = [$pattern];
                        }
                    }
                }

                if ($rule) {
                    $row['suggested_category_id'] = $rule->category_id;
                    $row['merchant_name'] = $rule->merchant_name;
                }
            }
            unset($row);

            $request->session()->put('quick_csv_preview', [
                'user_id' => $request->user()->id,
                'account_id' => $account->id,
                'account_name' => $account->name,
                'created_at' => now()->timestamp,
                'rows' => $rows,
            ]);

            return redirect()->route('quick.import.index');
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages([
                'file' => $e->getMessage(),
            ]);
        } finally {
            fclose($handle);
        }
    }

    public function confirm(Request $request): RedirectResponse
    {
        $preview = $request->session()->get('quick_csv_preview');

        abort_unless($preview &&
            $preview['user_id'] === $request->user()->id &&
            $preview['created_at'] > now()->subHours(12)->timestamp, 422);

        Account::where('user_id', $request->user()->id)
            ->findOrFail($preview['account_id']);

        // QUICK JSON IMPORT SELECTIONS V1
        if ($request->has('import_payload')) {
            $request->validate([
                'import_payload' => ['required', 'string', 'json'],
            ]);

            $payload = json_decode(
                $request->input('import_payload'), true
            );

            abort_unless(is_array($payload), 422);

            $allowed = [
                'categories', 'merchant_names',
                'remember_merchants', 'match_texts',
                'include_rows',
            ];

            foreach ($allowed as $field) {
                abort_if(
                    isset($payload[$field]) &&
                    !is_array($payload[$field]), 422
                );
            }

            $request->merge(
                array_merge(
                    array_fill_keys($allowed, []),
                    array_intersect_key(
                        $payload, array_flip($allowed)
                    ),
                    ['selection_enabled' => '1']
                )
            );
        }

        $data = $request->validate([
            'categories' => ['nullable', 'array'],
            'categories.*' => [
                'nullable',
                'integer',
                \Illuminate\Validation\Rule::exists('categories', 'id')
                    ->where('user_id', $request->user()->id),
            ],
        ]);

        $extra = $request->validate([
            'merchant_names' => ['nullable', 'array'],
            'merchant_names.*' => ['nullable', 'string', 'max:180'],
            'remember_merchants' => ['nullable', 'array'],
            'remember_merchants.*' => ['nullable', 'in:1'],
            'match_texts' => ['nullable', 'array'],
            'match_texts.*' => ['nullable', 'string', 'max:180'],
        ]);

        $selection = $request->validate([
            'selection_enabled' => ['nullable', 'in:1'],
            'include_rows' => ['nullable', 'array'],
            'include_rows.*' => ['in:1'],
        ]);

        $selectionEnabled = isset($selection['selection_enabled']);
        $includedRows = $selection['include_rows'] ?? [];

        $selections = $data['categories'] ?? [];
        $merchantNames = $extra['merchant_names'] ?? [];
        $remember = $extra['remember_merchants'] ?? [];
        $matchTexts = $extra['match_texts'] ?? [];

        $rowCount = count($preview['rows']);

        foreach ([
            $selections, $merchantNames, $remember, $matchTexts
        ] as $values) {
            foreach (array_keys($values) as $index) {
                if (!ctype_digit((string) $index) ||
                    (int) $index >= $rowCount) {
                    throw \Illuminate\Validation\ValidationException::
                        withMessages([
                            'file' => 'Invalid import row selection.',
                        ]);
                }
            }
        }

        foreach (array_keys($includedRows) as $index) {
            if (!ctype_digit((string) $index) ||
                (int) $index >= $rowCount ||
                !empty($preview['rows'][$index]['duplicate'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'include_rows' => 'Invalid transaction selection.',
                ]);
            }
        }

        foreach ($remember as $index => $enabled) {
            $row = $preview['rows'][$index];

            $phrase = trim((string) ($matchTexts[$index] ?? ''));
            $name = trim((string) ($merchantNames[$index] ?? ''));

            if (($selectionEnabled && !isset($includedRows[$index])) ||
                $row['duplicate'] || $phrase === '' || $name === '') {
                throw \Illuminate\Validation\ValidationException::
                    withMessages([
                        'file' => 'Remembered merchants require a name, '
                            .'a matching phrase, and a new transaction.',
                    ]);
            }
        }

        $created = 0;

        DB::transaction(function () use (
            $preview, $selections, $merchantNames,
            $remember, $matchTexts, $selectionEnabled, $includedRows,
            &$created
        ) {
            foreach ($preview['rows'] as $index => $row) {
                if (!empty($row['duplicate'])) {
                    continue;
                }

                if (!empty($row['possible_duplicate']) &&
                    (!$selectionEnabled ||
                     !isset($includedRows[$index]))) {
                    continue;
                }

                if ($selectionEnabled && !isset($includedRows[$index])) {
                    continue;
                }

                $exists = Transaction::where('account_id',
                    $preview['account_id'])
                    ->where('import_key', $row['key'])->exists();

                if ($exists) {
                    continue;
                }

                Transaction::create([
                    'user_id' => $preview['user_id'],
                    'account_id' => $preview['account_id'],
                    'category_id' => array_key_exists($index, $selections)
                        ? ($selections[$index] ?: null)
                        : ($row['suggested_category_id'] ?? null),
                    'posted_on' => $row['date'],
                    'payee' => $row['payee'],
                    'merchant_name' => trim((string) (
                        $merchantNames[$index]
                            ?? $row['merchant_name']
                            ?? QuickMerchantNames::suggest($row['payee'])
                    )),
                    'memo' => null,
                    'amount_cents' => $row['amount_cents'],
                    'import_key' => $row['key'],
                ]);

                // Only remember a merchant when explicitly requested.
                if (isset($remember[$index])) {
                    $phrase = trim((string) $matchTexts[$index]);
                    $name = trim((string) $merchantNames[$index]);

                    $category = array_key_exists($index, $selections)
                        ? ($selections[$index] ?: null)
                        : ($row['suggested_category_id'] ?? null);

                    // Reuse a rule with the same matching phrase,
                    // preserving the existing merchant_key.
                    $rules = MerchantRule::where(
                        'user_id', $preview['user_id']
                    )->get();

                    $matching = $rules->first(
                        fn ($candidate) =>
                            $candidate->match_text !== null &&
                            mb_strtolower(trim($candidate->match_text))
                                === mb_strtolower($phrase)
                    );

                    if (!$matching) {
                        $key = 'manual:' . hash(
                            'sha256', mb_strtolower($phrase)
                        );

                        $matching = MerchantRule::firstOrNew([
                            'user_id' => $preview['user_id'],
                            'merchant_key' => $key,
                        ]);
                    }

                    $matching->match_text = $phrase;
                    $matching->merchant_name = $name;
                    $matching->category_id = $category;
                    $matching->save();
                }

                $created++;
            }

            // quick-reconcile-imported-merchant-names-v1
            // Apply saved merchant nicknames after all import rules
            // have been created. Preserve categories and custom names.
            $savedMerchantRules = MerchantRule::where(
                'user_id', $preview['user_id']
            )->get()->filter(
                fn ($rule) => trim((string) $rule->match_text) !== ''
            )->sort(
                fn ($a, $b) =>
                    mb_strlen((string) $b->match_text)
                    <=> mb_strlen((string) $a->match_text)
            );

            foreach ($preview['rows'] as $index => $previewRow) {
                if (!empty($previewRow['duplicate'])) {
                    continue;
                }

                if ($selectionEnabled && !isset($includedRows[$index])) {
                    continue;
                }

                $transaction = Transaction::where(
                    'user_id', $preview['user_id']
                )->where(
                    'account_id', $preview['account_id']
                )->where(
                    'import_key', $previewRow['key']
                )->first();

                if (!$transaction) {
                    continue;
                }

                $rule = $savedMerchantRules->first(
                    fn ($candidate) =>
                        \App\Support\QuickMerchantMatching::matches(
                            $transaction->payee,
                            $candidate->match_text
                        )
                );

                if (!$rule) {
                    continue;
                }

                $currentName = trim(
                    (string) $transaction->merchant_name
                );

                $suggestedName = QuickMerchantNames::suggest(
                    $transaction->payee
                );

                // Change only uncustomized names. Never overwrite
                // deliberately entered merchant nicknames.
                if (
                    $currentName === '' ||
                    $currentName === $transaction->payee ||
                    $currentName === $suggestedName
                ) {
                    $newName = trim((string) $rule->merchant_name);

                    if ($newName !== '' &&
                        $currentName !== $newName) {
                        $transaction->merchant_name = $newName;
                        $transaction->save();
                    }
                }
            }

        });

        $request->session()->forget('quick_csv_preview');

        return redirect()->route('quick.import.index')
            ->with('status', "{$created} transactions imported.");
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget('quick_csv_preview');

        return redirect()->route('quick.import.index');
    }

    private function column(array $headers, array $names): ?int
    {
        foreach ($names as $name) {
            $index = array_search($name, $headers, true);
            if ($index !== false) {
                return $index;
            }
        }

        return null;
    }

    private function parseDate(string $value): ?string
    {
        $value = trim($value);

        foreach (['!Y-m-d', '!m/d/Y', '!n/j/Y', '!m/d/y', '!n/j/y'] as $format) {
            $date = DateTimeImmutable::createFromFormat($format, $value);

            if ($date && !DateTimeImmutable::getLastErrors()) {
                return $date->format('Y-m-d');
            }
        }

        return null;
    }

    private function parseMoney(string $value): ?int
    {
        $value = trim($value);

        if ($value === '') {
            return 0;
        }

        $negative = str_starts_with($value, '-') ||
            (str_starts_with($value, '(') && str_ends_with($value, ')'));

        $clean = str_replace(['$', ',', '(', ')', ' ', '+', '-'], '', $value);

        // QUICK CSV LEADING DECIMAL FIX
        // Normalize .99 to 0.99 before validating.
        if (str_starts_with($clean, '.')) {
            $clean = '0' . $clean;
        }

        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $clean)) {
            return null;
        }

        [$dollars, $cents] = array_pad(explode('.', $clean, 2), 2, '');
        $result = (int) $dollars * 100 +
            (int) str_pad($cents, 2, '0');

        return $negative ? -$result : $result;
    }
}
