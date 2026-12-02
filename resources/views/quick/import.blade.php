<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CSV Import — Quick</title>
    <style>
        body{font-family:system-ui,-apple-system,sans-serif;background:#0c1220;color:#e7edf6;margin:0;color-scheme:dark}
        main{max-width:1100px;margin:35px auto;padding:0 22px}
        h1{margin-bottom:5px}
        .panel{background:#172338;border:1px solid #2b3a50;border-radius:12px;padding:24px;margin-top:22px}
        .muted{color:#a1b1c5}
        .success{color:#75e0b7}
        .error{color:#ffb4c0}
        a{color:#65dac8}
        label{display:block;font-weight:600;margin:16px 0 6px}
        input,select{padding:10px;border:1px solid #3b4b60;border-radius:7px;max-width:100%;background:#101a2a;color:#e7edf6}
        button{background:#43bcae;color:#081b1c;border:0;border-radius:7px;padding:11px 18px;cursor:pointer;margin-top:18px}
        button.secondary{background:#273951;color:#dce8f6}
        table{width:100%;border-collapse:collapse;font-size:14px}
        th,td{text-align:left;padding:10px;border-bottom:1px solid #29374c}
        th{background:#152034}
        .duplicate{background:#3b3028;color:#f7c79b}
        .money{text-align:right;white-space:nowrap}
        .table-wrap{overflow-x:auto}
        .category-select{min-width:150px;width:100%}
        .import-tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:16px 0}
        .import-tools input{min-width:200px}
        .import-tools button{margin:0}
        .import-tools a{margin-left:auto}
        .inline-error{color:#ffb4c0}
        .inline-success{color:#75e0b7}

        .merchant-name {
            font-weight:700;
            font-size:13px;
            color:#e7edf6;
        }
        .original-description {
            margin-top:6px;
            font-size:11px;
            color:#90a5bd;
        }
        .original-description summary {
            cursor:pointer;
        }
        .original-description div {
            padding:7px 0;
            line-height:1.5;
            overflow-wrap:anywhere;
        }
        .existing-category {
            display:block;
            font-weight:600;
            color:#c7d7e7;
        }
        .existing-category + small {
            display:block;
            margin-top:4px;
        }
        td {
            vertical-align:middle;
        }

        .merchant-import-options {
            margin-top:9px;
            min-width:175px;
        }
        .remember-label {
            display:flex;
            align-items:center;
            gap:7px;
            font-size:12px;
            font-weight:500;
            margin:0;
            cursor:pointer;
        }
        .remember-label input {
            width:auto;
            margin:0;
            accent-color:#43bcae;
        }
        .remember-fields {
            margin-top:10px;
            padding:10px;
            background:#101a2a;
            border:1px solid #33465d;
            border-radius:8px;
        }
        .remember-fields[hidden] {
            display:none;
        }
        .remember-fields label {
            font-size:11px;
            margin:8px 0 4px;
        }
        .remember-fields input {
            width:100%;
            font-size:12px;
        }

        .apply-merchant-matches {
            background:#273951;
            color:#c9f5ef;
            padding:8px 12px;
            font-size:11px;
            margin-top:11px;
            width:100%;
        }
        .apply-merchant-matches:hover {
            background:#36516b;
        }
        .match-result {
            font-size:11px;
            color:#75e0b7;
            margin-top:7px;
            line-height:1.5;
        }

        .import-row-check, #select-all-imports {
            width:16px;
            height:16px;
            accent-color:#43bcae;
            cursor:pointer;
        }
        .import-row-check:disabled {cursor:not-allowed;opacity:.35}
        tr.import-excluded:not(.duplicate) {opacity:.43}
        tr.import-excluded:not(.duplicate) .merchant-name {
            text-decoration:line-through;
        }
        .import-selection-count {color:#a9c4da;font-size:13px}

/* Wider CSV review workspace */
main {
    max-width: 1450px;
}

/* Give the transaction description room to breathe */
.table-wrap table {
    width: 100%;
    table-layout: fixed;
    min-width: 1050px;
}

.table-wrap th:nth-child(1),
.table-wrap td:nth-child(1) {
    width: 38px;
    text-align: center;
    padding-left: 5px;
    padding-right: 5px;
}

.table-wrap th:nth-child(2),
.table-wrap td:nth-child(2) {
    width: 110px;
}

.table-wrap th:nth-child(3),
.table-wrap td:nth-child(3) {
    width: auto;
}

.table-wrap th:nth-child(4),
.table-wrap td:nth-child(4) {
    width: 115px;
}

.table-wrap th:nth-child(5),
.table-wrap td:nth-child(5) {
    width: 225px;
}

.table-wrap th:nth-child(6),
.table-wrap td:nth-child(6) {
    width: 120px;
}

.table-wrap td {
    overflow-wrap: anywhere;
}

.category-select {
    width: 100%;
}

@media (max-width: 1100px) {
    main {
        padding: 0 15px;
    }
}


        /* Bulk categorization */
        .bulk-category-toolbar {
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            padding:12px 14px;
            margin:12px 0;
            background:#101a2a;
            border:1px solid #34445c;
            border-radius:10px;
        }
        .bulk-category-toolbar strong {
            white-space:nowrap;
            font-size:13px;
        }
        .bulk-category-toolbar select {
            min-width:180px;
        }
        .bulk-category-toolbar button {
            margin:0;
            white-space:nowrap;
        }
        #bulk-category-feedback {
            color:#75e0b7;
            font-size:12px;
        }

        /* Keep headings visible while scrolling */
        .table-wrap {
            overflow-x:auto;
        }
        .table-wrap thead th {
            position:sticky;
            top:0;
            z-index:5;
            background:#152034;
            box-shadow:0 1px 0 #35445b;
        }


        /* Merchant memory highlighting */
        .category-select.category-remembered {
            background:#3b2b19;
            border:1px solid #d99436;
            color:#ffd18a;
            font-weight:650;
        }
        .remembered-label {
            display:block;
            margin-top:5px;
            font-size:10px;
            font-weight:650;
            color:#efa94d;
        }


.import-category-dot {
    display:inline-block;
    width:10px;
    height:10px;
    border-radius:3px;
    margin-right:5px;
    vertical-align:middle;
}


/* Category colors on the entire CSV dropdown */
.category-select,
.category-select.category-remembered {
    background:#101a2a;
    border:1px solid #3b4b60;
    color:#f0f5fb;
    font-weight:600;
}

.category-select[data-active-color] {
    background:color-mix(
        in srgb,
        var(--active-category-color) 35%,
        #101a2a
    ) !important;
    border:2px solid var(--active-category-color) !important;
    color:#ffffff !important;
}

.import-category-dot {
    display:none !important;
}


/* quick-hide-redundant-bank-description-v1 */
tr:has(.quick-inline-word-bank) details {
    display:none !important;
}


/* quick-word-row-alignment-v1 */

/* Center all table cells vertically. */
table.quick-import-balanced tbody td {
    vertical-align:middle !important;
}

/* Eliminate unnecessary spacing around clickable words. */
table.quick-import-balanced .quick-inline-word-bank {
    margin:0 !important;
    padding:0 !important;
    align-items:center;
    align-content:center;
    row-gap:4px;
}

/* Keep word buttons compact and aligned. */
table.quick-import-balanced .quick-inline-word {
    margin:0 !important;
    line-height:1.2 !important;
    vertical-align:middle;
}

/* Consistent vertical spacing for all transaction rows. */
table.quick-import-balanced tbody td {
    padding-top:10px !important;
    padding-bottom:10px !important;
}


/* quick-category-button-alignment-v1 */

/* Center category controls vertically in every transaction row. */
table.quick-import-balanced tbody td:nth-child(5) {
    vertical-align:middle !important;
}

/* Remove extra margins from the category button. */
table.quick-import-balanced tbody td:nth-child(5) button {
    margin-top:0 !important;
    margin-bottom:0 !important;
    vertical-align:middle;
}

/* Keep the category controls aligned without adding height. */
table.quick-import-balanced tbody td:nth-child(5) .category-select {
    margin:0 !important;
}

/* Ensure auto-recognized category buttons behave the same way. */
table.quick-import-balanced .quick-auto-categorized-row td:nth-child(5) {
    vertical-align:middle !important;
}


/* quick-compact-csv-upload-v1 */

.quick-compact-csv-panel {
    padding:14px 18px !important;
}

.quick-compact-csv-form {
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:nowrap;
    min-width:0;
}

.quick-compact-csv-form h2 {
    flex:0 0 auto;
    margin:0 18px 0 0;
    font-size:19px;
    white-space:nowrap;
}

.quick-compact-csv-form .quick-csv-compact-label {
    display:none;
}

.quick-compact-csv-form select {
    flex:0 0 145px;
    width:145px;
    min-width:0;
    margin:0;
}

.quick-compact-csv-form input[type="file"] {
    flex:1 1 auto;
    width:100%;
    min-width:160px;
    box-sizing:border-box;
    margin:0;
}

.quick-compact-csv-form .quick-csv-preview-button {
    flex:0 0 auto;
    white-space:nowrap;
    margin:0;
    padding:11px 17px;
}

@media(max-width:760px) {
    .quick-compact-csv-form {
        flex-wrap:wrap;
    }

    .quick-compact-csv-form h2 {
        width:100%;
        margin:0 0 4px;
    }

    .quick-compact-csv-form .quick-csv-compact-label {
        display:block;
        width:100%;
        margin:4px 0 0;
        font-size:12px;
    }

    .quick-compact-csv-form select,
    .quick-compact-csv-form input[type="file"] {
        flex:1 1 100%;
        width:100%;
    }
}


/* quick-remove-import-category-creation-v1 */
.import-tools,
#category-message {
    display:none !important;
}


/* quick-review-compact-header-v1 */
.quick-review-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:12px;
}

.quick-review-header h2 {
    font-size:21px;
    margin:0;
    white-space:nowrap;
}

.quick-review-header .quick-review-bulk-toolbar {
    display:flex;
    align-items:center;
    gap:9px;
    flex-wrap:wrap;
    margin:0;
    padding:0;
    border:0;
    background:transparent;
}

.quick-review-header .quick-review-bulk-toolbar select {
    width:175px;
}

.quick-review-header .quick-review-bulk-toolbar button {
    margin:0;
}

.quick-review-summary {
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:8px 20px;
    margin:15px 0 8px;
    font-size:12px;
    color:#9eb3c9;
}

@media(max-width:900px) {
    .quick-review-header h2 {
        white-space:normal;
    }
}

</style>

<style id="quick-smart-categorizer-styles">
#confirm-import-form tr[data-is-duplicate="0"]
.category-select,
#confirm-import-form tr[data-is-duplicate="0"]
.merchant-import-options,
#confirm-import-form tr[data-is-duplicate="0"]
.remembered-label {
    display: none !important;
}

.quick-categorize-button {
    background: #263c55;
    border: 1px solid #405977;
    color: #e7edf7;
    padding: 8px 12px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
    max-width: 190px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.quick-categorize-button:hover {
    border-color: #43bcae;
}

.quick-categorize-button.has-category {
    border-color: #43bcae;
    background: #194a4d;
}

.quick-smart-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, .78);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
}

.quick-smart-dialog {
    background: #17243a;
    color: #e9edf5;
    border: 1px solid #3b4b64;
    border-radius: 14px;
    width: min(670px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    padding: 22px;
    box-shadow: 0 24px 70px #0008;
}

.quick-smart-dialog h2 {
    margin: 0 0 8px;
}

.quick-smart-dialog p {
    color: #aab9cc;
    font-size: 13px;
}

.quick-smart-section {
    margin-top: 20px;
}

.quick-smart-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 10px;
}

.quick-smart-grid button {
    border: 1px solid #40506a;
    background: #24354d;
    color: #edf3fa;
    border-radius: 7px;
    padding: 8px 11px;
    cursor: pointer;
    font-size: 13px;
}

.quick-smart-grid button.chosen {
    background: #23635e;
    border-color: #43bcae;
}

.quick-smart-grid button:hover {
    border-color: #69a9ed;
}

.quick-smart-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.quick-smart-dialog .quick-smart-actions button {
    padding: 10px 16px;
}

.quick-smart-remember {
    margin-top: 18px;
    padding: 12px;
    border: 1px solid #40506a;
    border-radius: 8px;
}

.quick-smart-remember input[type="text"] {
    width: 100%;
    margin-top: 7px;
    margin-bottom: 10px;
}

.quick-smart-dialog [hidden] {
    display: none !important;
}
</style>


<style id="quick-smart-compact-fields">
.quick-smart-fields-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    align-items: end;
}
.quick-smart-field {
    min-width: 0;
}
.quick-smart-field label {
    display: block;
    margin: 0 0 5px;
    font-size: 13px;
}
.quick-smart-field input {
    display: block;
    box-sizing: border-box;
    width: 100%;
    margin: 0;
}
.quick-smart-remember {
    padding-top: 8px;
    padding-bottom: 4px;
}
.quick-smart-remember p {
    margin: 8px 0 0;
    font-size: 12px;
}
@media (max-width: 540px) {
    .quick-smart-fields-row {
        grid-template-columns: 1fr;
    }
}
</style>

</head>
<body>
<main>
    <p><a href="{{ route('quick.index') }}">← Back to Quick</a></p>
    <h1>Import Bank Transactions</h1>
    <p class="muted">Upload your bank's CSV, review it, then confirm.</p>

    @if(session('status'))
        <p class="success">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <div class="panel error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="panel quick-compact-csv-panel">
        <form class="quick-compact-csv-form"
              action="{{ route('quick.import.preview') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <h2>1. Select CSV</h2>

            <label for="account_id" class="quick-csv-compact-label">
                Account
            </label>
            <select id="account_id" name="account_id" required>
                <option value="">Choose an account</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}"
                        @selected(
                            old('account_id', $accounts->count() === 1
                                ? $accounts->first()->id
                                : null) == $account->id
                        )>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>

            <label for="file" class="quick-csv-compact-label">
                CSV file
            </label>
            <input id="file" type="file" name="file" accept=".csv,.txt,text/csv"
                   required>

            <button type="submit" class="quick-csv-preview-button">
                Preview Import
            </button>
        </form>
    </section>

    @if($preview)
        @php
            $rows = $preview['rows'];

            // quick-refresh-saved-rule-categories-v1
            // The CSV preview is stored in the session. Refresh its
            // suggested values from the live merchant rules on every
            // page load so freshly saved learning is immediately visible.
            $liveRules = \App\Models\MerchantRule::where(
                'user_id', auth()->id()
            )->get()
             ->filter(fn ($rule) =>
                 trim((string) $rule->match_text) !== ''
             )
             ->sortByDesc(fn ($rule) =>
                 mb_strlen((string) $rule->match_text)
             );

            foreach ($rows as &$previewRow) {
                if (!empty($previewRow['duplicate'])) {
                    continue;
                }

                $liveRule = $liveRules->first(
                    fn ($rule) =>
                        \App\Support\QuickMerchantMatching::matches(
                            (string) ($previewRow['payee'] ?? ''),
                            (string) $rule->match_text
                        )
                );

                if (!$liveRule) {
                    continue;
                }

                $previewRow['suggested_category_id'] =
                    $liveRule->category_id;

                $previewRow['merchant_name'] =
                    $liveRule->merchant_name;

                $pattern = trim((string) $liveRule->match_text);

                if (str_starts_with($pattern, '@all:')) {
                    $terms = json_decode(substr($pattern, 5), true);
                    $previewRow['matched_rule_terms'] =
                        is_array($terms) ? $terms : [];
                } else {
                    $previewRow['matched_rule_terms'] = [$pattern];
                }
            }
            unset($previewRow);

            $duplicates = collect($rows)->where('duplicate', true)->count();
            $possible = collect($rows)
                ->where('possible_duplicate', true)->count();
            $new = count($rows) - $duplicates - $possible;
        @endphp

        <section class="panel">
            <form data-repair="quick-restore-confirm-form-structure-v1" method="POST"
                  action="{{ route('quick.import.confirm') }}"
                  id="confirm-import-form">
                @csrf
                <input type="hidden"
                       name="selection_enabled"
                       value="1">

            <div class="quick-review-header">
                <h2>2. Review Transactions — {{ $preview['account_name'] }}</h2>
            <div class="bulk-category-toolbar quick-review-bulk-toolbar">
                <strong>Bulk categorize</strong>
                <select id="bulk-category-select"
                        aria-label="Category for selected transactions">
                    <option value="">Uncategorized</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                <button type="button" id="apply-bulk-category">
                    Apply to selected
                </button>
                <span id="bulk-category-feedback" role="status"></span>
            </div>

            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="select-all-imports"
                                       checked aria-label="Select all new transactions">
                            </th>
                            <th>Date</th>
                            <th>Description</th>
                            <th class="money">Amount</th>
                            <th>Category</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $highlightRules = \App\Models\MerchantRule::where(
                                'user_id', auth()->id()
                            )->get();

                            $highlightRules = $highlightRules->sort(
                                fn ($a, $b) =>
                                    mb_strlen((string)$b->match_text)
                                    <=>
                                    mb_strlen((string)$a->match_text)
                            );
                        @endphp
                        @foreach($rows as $row)
                            @php
                                $highlightRule = $highlightRules->first(
                                    fn ($rule) =>
                                        $rule->category_id !== null &&
                                        \App\Support\QuickMerchantMatching::matches(
                                            $row['payee'],
                                            $rule->match_text
                                        )
                                );

                                $highlightTerms = [];

                                if ($highlightRule) {
                                    $pattern = trim(
                                        (string)$highlightRule->match_text
                                    );

                                    if (str_starts_with($pattern, '@all:')) {
                                        $terms = json_decode(
                                            substr($pattern, 5), true
                                        );

                                        if (is_array($terms)) {
                                            $highlightTerms = $terms;
                                        }
                                    } elseif ($pattern !== '') {
                                        $highlightTerms = [$pattern];
                                    }
                                }
                            @endphp
                            <tr
                                @class(['duplicate' => $row['duplicate']])
                                data-bank-description="{{ $row['payee'] }}"
                                data-matched-rule-terms="{{ json_encode($highlightTerms) }}"
                                data-import-index="{{ $loop->index }}"
                                 data-possible-duplicate="{{ !empty($row['possible_duplicate']) ? '1' : '0' }}"
                                data-is-duplicate="{{ $row['duplicate'] ? '1' : '0' }}">
                                <td>
                                    <input type="checkbox"
                                        class="import-row-check"
                                        name="include_rows[{{ $loop->index }}]"
                                        value="1"
                                        aria-label="Include {{ $row['payee'] }}"
                                        @checked(!$row['duplicate'] && empty($row['possible_duplicate']))
                                        @disabled($row['duplicate'])>
                                </td>
                                <td>{{ $row['date'] }}</td>
                                <td>
                                    @php
                                        $merchant = $row['merchant_name']
                                            ?? \App\Support\QuickMerchantNames::suggest(
                                                $row['payee']
                                            );
                                    @endphp

                                    <strong class="merchant-name">
                                        {{ $merchant }}
                                    </strong>

                                    <details class="original-description">
                                        <summary>Original bank description</summary>
                                        <div>{{ $row['payee'] }}</div>
                                    </details>
                                </td>
                                <td class="money">
                                    {{ $row['amount_cents'] < 0 ? '-' : '+' }}${{
                                        number_format(abs($row['amount_cents']) / 100, 2)
                                    }}
                                </td>
                                <td>
                                    @if(!$row['duplicate'])

                                    <select
                                            @class([
                                                'category-select',
                                                'category-remembered' => !empty($row['suggested_category_id']),
                                            ])
                                            name="categories[{{ $loop->index }}]">
                                        <option value=""
                                            @selected(empty($row['suggested_category_id']))>
                                            Uncategorized
                                        </option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" data-color="{{ $category->color }}"
                                            @selected(
                                                (int)($row['suggested_category_id'] ?? 0)
                                                === (int)$category->id
                                            )>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @if(!empty($row['suggested_category_id']))
                                        <span class="remembered-label">
                                            ◆ Remembered
                                        </span>
                                    @endif

                                    @php
                                        $suggestedName =
                                            $row['merchant_name']
                                            ?? \App\Support\QuickMerchantNames::
                                                suggest($row['payee']);
                                    @endphp

                                    <div class="merchant-import-options">
                                        <label class="remember-label">
                                            <input type="checkbox"
                                                name="remember_merchants[{{ $loop->index }}]"
                                                value="1"
                                                class="remember-checkbox">
                                            Remember merchant
                                        </label>

                                        <div class="remember-fields" hidden>
                                            <label>Display merchant as</label>
                                            <input
                                                name="merchant_names[{{ $loop->index }}]"
                                                value="{{ $suggestedName }}"
                                                maxlength="180"
                                                class="merchant-name-input">

                                            <label>Bank description contains</label>
                                            <input
                                                name="match_texts[{{ $loop->index }}]"
                                                placeholder="e.g. PHOODERY"
                                                maxlength="180"
                                                class="match-text-input">

                                            <button type="button"
                                                class="apply-merchant-matches">
                                                Apply to matching rows
                                            </button>

                                            <div class="match-result"
                                                aria-live="polite"></div>
                                        </div>
                                    </div>
                                    @else
                                    @php
                                        $existingCategoryId =
                                            $existingCategories[$row['key']] ?? null;

                                        $existingCategory = $categories->firstWhere(
                                            'id', $existingCategoryId
                                        );
                                    @endphp

                                    <span class="existing-category">
                                        {{ $existingCategory?->name ?? 'Uncategorized' }}
                                    </span>
                                    <small class="muted">Already imported</small>
                                    @endif
                                </td>
                                <td>@if($row['duplicate'])
        <span class="muted">Skip — imported</span>
    @elseif(!empty($row['possible_duplicate']))
        <strong style="color:#f3ae61">Possible duplicate</strong>
    @else
        <span style="color:#65dac8">New</span>
    @endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="quick-review-summary">
                <span>
                    {{ count($rows) }} transactions —
                    {{ $new }} new,
                    {{ $duplicates }} previously imported,
                    {{ $possible }} possible duplicates
                </span>
                <span>
                    Previously imported transactions are skipped.
                    Review identical same-day purchases when the bank
                    provides no unique transaction ID.
                </span>
            </div>


                <p class="import-selection-count" aria-live="polite"></p>
                <button type="submit" id="confirm-import-button">
                    Confirm Import (<span id="selected-import-count">{{ $new }}</span>)
                </button>
            </form>

            <form method="POST" action="{{ route('quick.import.cancel') }}">
                @csrf
                <button type="submit" class="secondary">Cancel Import</button>
            </form>
        </section>
    @endif
</main>


<script>
document.querySelectorAll('.remember-checkbox').forEach(checkbox => {
    const wrapper = checkbox.closest('.merchant-import-options');
    const fields = wrapper.querySelector('.remember-fields');
    const name = wrapper.querySelector('.merchant-name-input');
    const phrase = wrapper.querySelector('.match-text-input');

    checkbox.addEventListener('change', () => {
        fields.hidden = !checkbox.checked;
        name.required = checkbox.checked;
        phrase.required = checkbox.checked;

        if (checkbox.checked) {
            phrase.focus();
        }
    });
});
</script>

<script id="quick-live-merchant-matching">
document.querySelectorAll('.apply-merchant-matches').forEach(button => {
    button.addEventListener('click', () => {
        const source = button.closest('tr');
        const options = button.closest('.merchant-import-options');

        const checkbox = options.querySelector('.remember-checkbox');
        const phrase = options.querySelector('.match-text-input')
            .value.trim();

        const merchant = options.querySelector('.merchant-name-input')
            .value.trim();

        const category = source.querySelector('.category-select')?.value ?? '';

        const result = options.querySelector('.match-result');

        if (!checkbox.checked) {
            result.textContent = 'Check Remember merchant first.';
            return;
        }

        if (!phrase || !merchant) {
            result.textContent =
                'Enter a matching phrase and merchant name first.';
            return;
        }

        const normalized = phrase.toLocaleLowerCase();

        const matches = Array.from(
            document.querySelectorAll('tr[data-bank-description]')
        ).filter(row => {
            if (row === source || row.dataset.isDuplicate === '1') {
                return false;
            }

            return row.dataset.bankDescription
                .toLocaleLowerCase()
                .includes(normalized);
        });

        if (matches.length === 0) {
            result.textContent =
                'No other new transactions match this phrase.';
            return;
        }

        const approved = confirm(
            'Found ' + matches.length +
            ' additional new transaction(s) matching "' +
            phrase + '".\n\n' +
            'Apply merchant "' + merchant +
            '" and the selected category to those rows?\n\n' +
            'Existing imports will not be changed.'
        );

        if (!approved) {
            result.textContent = 'No other rows changed.';
            return;
        }

        for (const row of matches) {
            const categorySelect = row.querySelector('.category-select');

            if (categorySelect) {
                categorySelect.value = category;
                categorySelect.dispatchEvent(
                    new Event('change', {bubbles:true})
                );
            }

            // The existing merchant-name field is submitted even
            // when its Remember section is hidden.
            const nameInput = row.querySelector('.merchant-name-input');

            if (nameInput) {
                nameInput.value = merchant;
            }

            const label = row.querySelector('.merchant-name');

            if (label) {
                label.textContent = merchant;
            }
        }

        result.textContent =
            'Applied to ' + matches.length +
            ' additional transactions. You can still edit each category.';
    });
});
</script>

<script id="quick-import-row-selection">
(() => {
    const rows = [...document.querySelectorAll('.import-row-check')]
        .filter(box => !box.disabled);
    const all = document.getElementById('select-all-imports');
    const count = document.getElementById('selected-import-count');
    const summary = document.querySelector('.import-selection-count');
    const confirmButton = document.getElementById('confirm-import-button');
    let lastClicked = null;

    function update() {
        const selected = rows.filter(box => box.checked).length;
        count.textContent = selected;
        summary.textContent =
            selected + ' of ' + rows.length +
            ' new transactions selected for import.';
        confirmButton.disabled = selected === 0;
        all.checked = rows.length > 0 && selected === rows.length;
        all.indeterminate = selected > 0 && selected < rows.length;

        rows.forEach(box => {
            box.closest('tr').classList.toggle(
                'import-excluded', !box.checked
            );
        });
    }

    rows.forEach((box, index) => {
        box.addEventListener('click', event => {
            if (event.shiftKey && lastClicked !== null) {
                const from = Math.min(lastClicked, index);
                const to = Math.max(lastClicked, index);
                const chosen = box.checked;

                for (let i = from; i <= to; i++) {
                    rows[i].checked = chosen;
                }
            }

            lastClicked = index;
            update();
        });
    });

    all?.addEventListener('change', () => {
        rows.forEach(box => box.checked = all.checked);
        lastClicked = null;
        update();
    });

    // Unchecking a row also disables its Remember Merchant setting.
    rows.forEach(box => {
        box.addEventListener('change', () => {
            if (!box.checked) {
                const remember = box.closest('tr')
                    .querySelector('.remember-checkbox');
                if (remember?.checked) {
                    remember.checked = false;
                    remember.dispatchEvent(new Event('change'));
                }
            }
        });
    });

    update();
})();
</script>

<script id="quick-bulk-categories">
(() => {
    const button = document.getElementById('apply-bulk-category');
    const category = document.getElementById('bulk-category-select');
    const feedback = document.getElementById('bulk-category-feedback');

    if (!button || !category) return;

    button.addEventListener('click', () => {
        const checked = Array.from(
            document.querySelectorAll('.import-row-check:checked')
        ).filter(box => !box.disabled);

        if (!checked.length) {
            feedback.textContent = 'Select transactions first.';
            return;
        }

        let applied = 0;

        for (const box of checked) {
            const row = box.closest('tr');
            const select = row.querySelector('.category-select');

            if (!select) continue;

            select.value = category.value;
            select.dispatchEvent(
                new Event('change', {bubbles:true})
            );
            applied++;
        }

        const name = category.selectedOptions[0]?.textContent.trim()
            || 'Uncategorized';

        feedback.textContent =
            'Applied ' + name + ' to ' +
            applied + ' selected transactions.';
    });
})();
</script>


<script id="quick-remembered-highlights">
document.querySelectorAll('.category-select.category-remembered')
    .forEach(select => {
        select.addEventListener('change', () => {
            select.classList.remove('category-remembered');

            const label = select.parentElement
                .querySelector('.remembered-label');

            if (label) label.remove();
        });
    });
</script>




<script id="quick-category-select-colors">
(() => {
    function refresh(select) {
        const color =
            select.selectedOptions[0]?.dataset.color || '';

        if (color) {
            select.dataset.activeColor = color;
            select.style.setProperty(
                '--active-category-color', color
            );
        } else {
            delete select.dataset.activeColor;
            select.style.removeProperty(
                '--active-category-color'
            );
        }
    }

    document.querySelectorAll('.category-select')
        .forEach(refresh);

    document.addEventListener('change', event => {
        if (event.target.matches('.category-select')) {
            refresh(event.target);
        }
    });
})();
</script>


<script id="quick-smart-categorizer">
(() => {
    const form = document.getElementById('confirm-import-form');
    if (!form) return;

    const rows = [...form.querySelectorAll(
        'tr[data-import-index][data-is-duplicate="0"]'
    )];

    const tokenize = text => text.trim().split(/\s+/).filter(Boolean);

    function openCategorizer(row, trigger) {
        const select = row.querySelector('.category-select');
        const rememberInput = row.querySelector('.remember-checkbox');
        const merchantInput = row.querySelector('.merchant-name-input');
        const phraseInput = row.querySelector('.match-text-input');
        if (!select || !rememberInput || !merchantInput || !phraseInput) {
            return;
        }

        const description = row.dataset.bankDescription || '';
        const words = tokenize(description);
        const initialCategory = select.value;

        let category = initialCategory;
        let selectedWords = [];
        let remember = rememberInput.checked;
        let merchant = merchantInput.value;
        let phrase = phraseInput.value;

        if (phrase.startsWith('@all:')) {
            try {
                const terms = JSON.parse(phrase.slice(5));
                if (Array.isArray(terms)) {
                    selectedWords = terms.map(term =>
                        words.indexOf(term)
                    ).filter(index => index >= 0);

                    phrase = terms.join(' AND ');
                }
            } catch (_) {
                // Leave existing value intact if malformed.
            }
        }

        // Restore the saved rule's keywords, even if the hidden
        // match-text field has not been populated by the preview.
        if (!selectedWords.length) {
            let savedTerms = [];

            try {
                const parsed = JSON.parse(
                    row.dataset.matchedRuleTerms || '[]'
                );
                if (Array.isArray(parsed)) {
                    savedTerms = parsed.filter(term =>
                        typeof term === 'string' && term.trim()
                    );
                }
            } catch (_) {
                savedTerms = [];
            }

            if (savedTerms.length) {
                selectedWords = savedTerms.map(term =>
                    words.findIndex(word =>
                        word.toLocaleLowerCase().includes(
                            term.toLocaleLowerCase()
                        )
                    )
                ).filter(index => index >= 0);

                selectedWords = [...new Set(selectedWords)];

                if (!phrase) {
                    phrase = savedTerms.join(' AND ');
                }
            }
        }

        const backdrop = document.createElement('div');
        backdrop.className = 'quick-smart-backdrop';

        const dialog = document.createElement('div');
        dialog.className = 'quick-smart-dialog';
        dialog.setAttribute('role', 'dialog');
        dialog.setAttribute('aria-modal', 'true');
        dialog.setAttribute('aria-label', 'Categorize transaction');

        backdrop.appendChild(dialog);
        document.body.appendChild(backdrop);

        const heading = document.createElement('h2');
        heading.textContent = 'Categorize Transaction';

        const instruction = document.createElement('p');
        instruction.textContent =
            'Choose a category. To remember this merchant, select ' +
            'distinctive words from its bank description.';

        dialog.append(heading, instruction);

        const wordSection = document.createElement('div');
        wordSection.className = 'quick-smart-section';

        const wordTitle = document.createElement('strong');
        wordTitle.textContent = 'Original bank description';

        const wordGrid = document.createElement('div');
        wordGrid.className = 'quick-smart-grid';

        wordSection.append(wordTitle, wordGrid);

        const categorySection = document.createElement('div');
        categorySection.className = 'quick-smart-section';

        const categoryTitle = document.createElement('strong');
        categoryTitle.textContent = 'Category';

        const categoryGrid = document.createElement('div');
        categoryGrid.className = 'quick-smart-grid';

        categorySection.append(categoryTitle, categoryGrid);

        const rememberSection = document.createElement('div');
        rememberSection.className = 'quick-smart-remember';

        const rememberLabel = document.createElement('label');
        const rememberCheck = document.createElement('input');
        rememberCheck.type = 'checkbox';
        rememberCheck.checked = remember;

        rememberLabel.append(
            rememberCheck,
            document.createTextNode(
                ' Remember this merchant for future imports'
            )
        );
        rememberLabel.hidden = true;

        const details = document.createElement('div');

        const merchantLabel = document.createElement('label');
        merchantLabel.textContent = 'Display merchant as';

        const merchantField = document.createElement('input');
        merchantField.type = 'text';
        merchantField.maxLength = 180;
        merchantField.value = merchant;

        const phraseLabel = document.createElement('label');
        phraseLabel.textContent = 'Match bank description containing';

        const phraseField = document.createElement('input');
        phraseField.type = 'text';
        phraseField.maxLength = 180;
        phraseField.value = phrase;

        const matchNote = document.createElement('p');

        const merchantColumn = document.createElement('div');
        merchantColumn.className = 'quick-smart-field';
        merchantColumn.append(merchantLabel, merchantField);

        const phraseColumn = document.createElement('div');
        phraseColumn.className = 'quick-smart-field';
        phraseColumn.append(phraseLabel, phraseField);

        const fieldsRow = document.createElement('div');
        fieldsRow.className = 'quick-smart-fields-row';
        fieldsRow.append(merchantColumn, phraseColumn);

        details.append(fieldsRow, matchNote);

        rememberSection.append(rememberLabel, details);

        const actions = document.createElement('div');
        actions.className = 'quick-smart-actions';

        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.textContent = 'Cancel';
        cancel.className = 'secondary';

        const apply = document.createElement('button');
        apply.type = 'button';
        apply.textContent = 'Apply';

        actions.append(cancel, apply);

        dialog.append(
            wordSection, categorySection,
            rememberSection, actions
        );

        let closed = false;
        function close() {
            if (closed) return;
            closed = true;
            document.removeEventListener('keydown', onKey);
            backdrop.remove();
            trigger.focus();
        }

        function onKey(event) {
            if (event.key === 'Escape') close();
            if (event.key === 'Tab') {
                const focusable = [...dialog.querySelectorAll(
                    'button:not(:disabled), input:not(:disabled)'
                )].filter(el => !el.closest('[hidden]'));
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey &&
                    document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        }

        document.addEventListener('keydown', onKey);

        backdrop.addEventListener('click', event => {
            if (event.target === backdrop) close();
        });

        cancel.addEventListener('click', close);

        function selectedPhrase() {
            return selectedWords
                .slice()
                .sort((a, b) => a - b)
                .map(i => words[i])
                .join(' AND ');
        }


            // quick-auto-merchant-nickname-v1
            let nicknameManuallyEdited = false;

            merchantField.addEventListener('input', () => {
                nicknameManuallyEdited = true;
            });

            function updateSuggestedNickname() {
                if (nicknameManuallyEdited) return;

                const chosen = selectedWords
                    .slice()
                    .sort((a, b) => a - b)
                    .map(index => words[index])
                    .filter(Boolean);

                if (!chosen.length) return;

                const nickname = chosen.join(' ')
                    .toLocaleLowerCase()
                    .replace(/(^|[\s-])\p{L}/gu,
                        match => match.toLocaleUpperCase());

                merchantField.value = nickname;
            }

        function renderWords() {
            wordGrid.replaceChildren();

            words.forEach((word, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = word;
                button.classList.toggle(
                    'chosen', selectedWords.includes(index)
                );

                button.addEventListener('click', () => {
                    if (selectedWords.includes(index)) {
                        selectedWords = selectedWords.filter(
                            i => i !== index
                        );
                    } else {
                        const proposed = [...selectedWords, index]
                            .sort((a, b) => a - b);

                        // Any combination of words is allowed.
                        selectedWords = proposed;
                    }

                    phraseField.value = selectedPhrase();
                    updateSuggestedNickname();
                    updateRememberVisibility();
                    updateMatchNote();
                    renderWords();
                });

                wordGrid.appendChild(button);
            });
        }

        const options = [...select.options]
            .map(option => ({
                value: option.value,
                name: option.textContent.trim(),
                color: option.dataset.color || ''
            }))
            .sort((a, b) => {
                if (!a.value) return 1;
                if (!b.value) return -1;
                return a.name.localeCompare(b.name);
            });

        function renderCategories() {
            categoryGrid.replaceChildren();

            options.forEach(option => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = option.name;
                button.classList.toggle(
                    'chosen', category === option.value
                );

                if (option.color) {
                    button.style.borderLeft =
                        '4px solid ' + option.color;
                }

                button.addEventListener('click', () => {
                    category = option.value;
                    renderCategories();
                    updateRememberVisibility();
                });

                categoryGrid.appendChild(button);
            });
        }

        function updateRememberVisibility() {
            const hasPhrase = phraseField.value.trim() !== '';
            rememberCheck.checked = Boolean(category) && hasPhrase;
            rememberSection.hidden = !category;
            details.hidden = !category;
        }

        function updateMatchNote() {
            const terms = selectedWords.length
                ? selectedWords.map(i => words[i])
                : [phraseField.value.trim()];

            const valid = terms.filter(Boolean);

            if (!valid.length) {
                matchNote.textContent =
                    'Choose distinctive merchant words above.';
                return;
            }

            const matches = rows.filter(other => {
                if (other === row) return false;

                const description =
                    (other.dataset.bankDescription || '')
                    .toLocaleLowerCase();

                return valid.every(term =>
                    description.includes(term.toLocaleLowerCase())
                );
            }).length;

            matchNote.textContent =
                'ALL selected words must match. ' +
                matches + ' other new transaction(s) match.';
        }

        phraseField.addEventListener('input', () => {
            selectedWords = [];
            renderWords();
            updateRememberVisibility();
            updateMatchNote();
        });

        apply.addEventListener('click', async () => {
            const shouldRemember = Boolean(category) &&
                phraseField.value.trim() !== '';

            const chosenTerms = selectedWords
                .slice().sort((a, b) => a - b)
                .map(i => words[i]);

            const match = chosenTerms.length > 1
                ? '@all:' + JSON.stringify(chosenTerms)
                : phraseField.value.trim();

            const name = merchantField.value.trim();

            // Do not silently save keywords without a category.
            if (match && !category) {
                window.quickImportToast?.(
                    'Choose a category before saving these keywords.'
                );
                return;
            }



            if (match.length > 180) {
                alert('Select fewer matching words (180-character limit).');
                return;
            }

            if (shouldRemember && (!match || !name)) {
                alert(
                    'Choose matching words and enter a merchant name ' +
                    'before remembering this transaction.'
                );
                return;
            }

            if (shouldRemember &&
                (match.length < 3 ||
                 /^(card|debit|withdrawal|purchase|payment|or|wa|mo)$/i
                     .test(match))) {
                alert(
                    'Please choose a more distinctive merchant phrase.'
                );
                return;
            }


            // quick-save-rule-on-apply-v1
            // Persist merchant learning before changing the preview.
            if (shouldRemember) {
                const originalLabel = apply.textContent;
                apply.disabled = true;
                cancel.disabled = true;
                apply.textContent = 'Saving...';

                try {
                    const response = await fetch(
                        @json(route('quick.merchant-rules.learn')),
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN':
                                    form.querySelector(
                                        'input[name="_token"]'
                                    )?.value || ''
                            },
                            body: JSON.stringify({
                                match_text: match,
                                merchant_name: name,
                                category_id: category
                            })
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.saved) {
                        const details = result.errors
                            ? Object.values(result.errors)
                                .flat().join(' ')
                            : result.message;

                        throw new Error(
                            details || 'Could not save merchant rule.'
                        );
                    }

                    window.quickImportToast?.(
                        'Saved merchant rule: ' + name
                    );
                } catch (error) {
                    window.quickImportToast?.(
                        'Rule NOT saved: ' + error.message
                    );

                    apply.textContent = originalLabel;
                    apply.disabled = false;
                    cancel.disabled = false;
                    return;
                }

                apply.textContent = originalLabel;
                apply.disabled = false;
                cancel.disabled = false;
            }

            // Apply the selected category to the current row.
            select.value = category;
            select.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            merchantInput.value = name;
            phraseInput.value = match;

            rememberInput.checked = shouldRemember;

            // quick-live-preview-learning-v1
            // Teach the current preview immediately. The database rule
            // has already been persisted by the Apply action.
            if (shouldRemember && match.length <= 180) {
                const terms = chosenTerms.length
                    ? chosenTerms
                    : [phraseField.value.trim()];

                const serialized = terms.length > 1
                    ? '@all:' + JSON.stringify(terms)
                    : terms[0];

                if (serialized.length <= 180) {
                    function matchesTerms(other) {
                        const text = (
                            other.dataset.bankDescription || ''
                        ).toLocaleLowerCase();

                        return terms.every(term =>
                            text.includes(term.toLocaleLowerCase())
                        );
                    }

                    function highlightTerms(other) {
                        other.dataset.matchedRuleTerms =
                            JSON.stringify(terms);

                        const buttons = [
                            ...other.querySelectorAll(
                                '.quick-inline-word'
                            )
                        ];

                        buttons.forEach(button => {
                            const word = button.textContent.trim()
                                .toLocaleLowerCase();

                            const matched = terms.some(term =>
                                word.includes(
                                    term.toLocaleLowerCase()
                                )
                            );

                            button.classList.toggle(
                                'rule-matched-word', matched
                            );

                            button.setAttribute(
                                'aria-pressed', String(matched)
                            );
                        });
                    }

                    // Update this transaction and other matches.
                    rows.forEach(other => {
                        if (!matchesTerms(other)) return;

                        const otherSelect = other.querySelector(
                            '.category-select'
                        );

                        if (!otherSelect) return;

                        // quick-live-rule-update-all-matches-v1
                        // Apply an explicitly saved merchant rule to
                        // every matching NEW row in the current preview.
                        // Skipped/imported rows are not in `rows`.
                        otherSelect.value = category;
                        otherSelect.dispatchEvent(
                            new Event('change', { bubbles: true })
                        );

                        const otherMerchant = other.querySelector(
                            '.merchant-name-input'
                        );
                        if (otherMerchant) {
                            otherMerchant.value = name;
                        }

                        const otherPhrase = other.querySelector(
                            '.match-text-input'
                        );
                        if (otherPhrase) {
                            otherPhrase.value = match;
                        }

                        highlightTerms(other);

                        other.classList.remove(
                            'quick-auto-categorized-row'
                        );

                        other.classList.add(
                            'quick-pending-rule-row'
                        );

                        other.dataset.quickRulePending = '1';
                    });
                }
            }

            rememberInput.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            // Find matching, uncategorized rows in this CSV preview.
            let updated = 0;
            let alreadyCategorized = 0;

            const terms = chosenTerms.length
                ? chosenTerms
                : (match ? [match] : []);

            if (category && terms.length) {
                rows.forEach(other => {
                    if (other === row) return;

                    const description =
                        (other.dataset.bankDescription || '')
                        .toLocaleLowerCase();

                    if (!terms.every(term =>
                        description.includes(term.toLocaleLowerCase())
                    )) return;

                    const otherSelect =
                        other.querySelector('.category-select');

                    if (!otherSelect) return;

                    if (otherSelect.value) {
                        alreadyCategorized++;
                        return;
                    }

                    otherSelect.value = category;
                    otherSelect.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));

                    updateRowButton(other);
                    updated++;
                });
            }

            updateRowButton(row);
            close();

            if (category && terms.length) {

            }

            // Show non-blocking feedback for the current preview.
            if (shouldRemember) {
                const terms = chosenTerms.length
                    ? chosenTerms
                    : [phraseField.value.trim()];

                const matchingRows = rows.filter(other => {
                    if (other === row) return false;

                    const text = (
                        other.dataset.bankDescription || ''
                    ).toLocaleLowerCase();

                    return terms.every(term =>
                        text.includes(term.toLocaleLowerCase())
                    );
                });

                const newlyCategorized = matchingRows.filter(other =>
                    other.classList.contains('quick-pending-rule-row') &&
                    other.querySelector('.category-select')?.value === category
                ).length;

                window.quickImportToast?.(
                    matchingRows.length +
                    ' other matching transaction(s) found. ' +
                    newlyCategorized +
                    ' currently categorized in this preview.'
                );
            }

        });

        updateRememberVisibility();
        updateMatchNote();
        renderWords();
        renderCategories();
        cancel.focus();
    }

    function updateRowButton(row) {
        const select = row.querySelector('.category-select');
        const button = row.querySelector('.quick-categorize-button');
        if (!select || !button) return;

        const name = select.selectedOptions[0]
            ?.textContent.trim() || 'Uncategorized';

        button.textContent = select.value ? name : 'Categorize';
        button.classList.toggle('has-category', Boolean(select.value));
        button.title = 'Categorize this transaction';
    }

    rows.forEach(row => {
        const select = row.querySelector('.category-select');
        if (!select) return;

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'quick-categorize-button';

        select.before(button);

        button.addEventListener('click', () =>
            openCategorizer(row, button)
        );

        select.addEventListener('change', () =>
            updateRowButton(row)
        );

        updateRowButton(row);
    });
})();
</script>


<style id="quick-auto-category-row-colors-v1">
/*
 * Automatically recognized new CSV transactions.
 * Existing duplicate/imported styling takes precedence.
 */
tr.quick-auto-categorized-row {
    background-color:rgba(31, 125, 109, .23) !important;
}

tr.quick-auto-categorized-row:hover {
    background-color:rgba(31, 125, 109, .34) !important;
}

tr.quick-auto-categorized-row td {
    border-bottom-color:rgba(67, 188, 174, .14);
}

tr.quick-auto-categorized-row .quick-auto-category-note {
    display:block;
    margin-top:4px;
    color:#83dfc5;
    font-size:11px;
    font-weight:600;
}
</style>

<script id="quick-auto-category-row-highlighting">
(() => {
    const marker = 'category-remembered';

    document.querySelectorAll('.' + marker).forEach(element => {
        const row = element.closest('tr');
        if (!row) return;

        // Only highlight new transactions, never imported duplicates.
        const cells = [...row.cells];
        const status = cells.at(-1)?.textContent.trim() || '';

        if (status !== 'New') return;

        row.classList.add('quick-auto-categorized-row');

        // Display a small explanation under the selected category.
        const categoryCell = element.closest('td');

        if (categoryCell &&
            !categoryCell.querySelector('.quick-auto-category-note')) {
            const note = document.createElement('span');
            note.className = 'quick-auto-category-note';
            note.textContent = 'Auto-recognized';
            categoryCell.append(note);
        }

        // A manual change must no longer be identified as automatic.
        row.addEventListener('change', event => {
            if (!event.target.matches(
                'select, input[name*="category"]'
            )) return;

            row.classList.remove('quick-auto-categorized-row');
            row.querySelector('.quick-auto-category-note')?.remove();
        });
    });
})();
</script>


<style id="quick-inline-bank-word-buttons-v1">
.quick-inline-word-bank {
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    margin-top:8px;
    margin-bottom:4px;
}

.quick-inline-word {
    padding:5px 9px;
    border:1px solid #3c526b;
    border-radius:6px;
    background:#293c55;
    color:#dce8f6;
    font-size:11px;
    font-weight:650;
    line-height:1.3;
    cursor:pointer;
}

.quick-inline-word:hover,
.quick-inline-word:focus-visible {
    background:#187d74;
    border-color:#43bcae;
    color:white;
}

.quick-inline-word:focus-visible {
    outline:2px solid #80e5d9;
    outline-offset:2px;
}

.quick-inline-word-bank [hidden] {
    display:none !important;
}
</style>

<script id="quick-inline-bank-word-buttons-v1" data-version="quick-matched-rule-words-v1">
(() => {
    const form = document.getElementById('confirm-import-form');
    if (!form) return;

    function termsFor(row) {
        try {
            const terms = JSON.parse(
                row.dataset.matchedRuleTerms || '[]'
            );
            return Array.isArray(terms) ? terms : [];
        } catch {
            return [];
        }
    }

    function selectedWordIndexes(words, terms) {
        const indexes = new Set();

        terms.forEach(term => {
            const needle = String(term).toLowerCase().trim();
            if (!needle) return;

            // A keyword may match a complete word or part of a
            // bank token, such as AMAZON inside AMAZON.MKTPL.
            words.forEach((word, index) => {
                if (word.toLowerCase().includes(needle)) {
                    indexes.add(index);
                }
            });

            // Also support a matching phrase spanning words.
            if (needle.includes(' ')) {
                for (let i = 0; i < words.length; i++) {
                    for (let j = i; j < words.length; j++) {
                        const phrase = words.slice(i, j + 1)
                            .join(' ').toLowerCase();

                        if (phrase === needle) {
                            for (let k = i; k <= j; k++) {
                                indexes.add(k);
                            }
                        }
                    }
                }
            }
        });

        return indexes;
    }

    function categoryTrigger(row) {
        const categoryCell = row.cells[4];
        if (!categoryCell) return null;

        return [...categoryCell.querySelectorAll('button')]
            .find(button =>
                button.textContent.trim() === 'Categorize'
            ) || [...categoryCell.querySelectorAll('button')]
            .find(button =>
                button.getClientRects().length > 0 &&
                !button.disabled
            ) || null;
    }

    function openWithWords(row, clickedIndex, highlighted) {
        const trigger = categoryTrigger(row);
        if (!trigger) return;

        const words = (row.dataset.bankDescription || '')
            .trim().split(/\s+/).filter(Boolean);

        trigger.click();

        // Wait for Quick's existing modal to be constructed.
        let attempts = 0;

        function prepare() {
            const modal = [...document.querySelectorAll(
                '.quick-smart-dialog'
            )].at(-1);

            const grid = modal?.querySelector('.quick-smart-grid');

            if (!grid || grid.children.length !== words.length) {
                if (++attempts < 15) {
                    requestAnimationFrame(prepare);
                }
                return;
            }

            const selection = new Set(highlighted);

            // Preserve previously matched words, and include
            // the word clicked to open the modal.
            selection.add(clickedIndex);

            selection.forEach(index => {
                const button = grid.children[index];
                if (!button) return;

                const active = button.classList.contains('chosen')
                    || button.classList.contains('selected')
                    || button.getAttribute('aria-pressed') === 'true';

                if (!active) button.click();
            });
        }

        requestAnimationFrame(prepare);
    }

    function enhanceRow(row) {
        if (row.dataset.quickInlineWordsInstalled === '1') {
            return;
        }

        if (row.dataset.isDuplicate === '1') return;

        const status = row.cells[row.cells.length - 1]
            ?.textContent.trim();

        if (status !== 'New') return;

        const description = row.dataset.bankDescription || '';
        const words = description.trim().split(/\s+/).filter(Boolean);

        if (!words.length || !categoryTrigger(row)) return;

        const highlighted = selectedWordIndexes(
            words, termsFor(row)
        );

        const merchantCell = row.cells[2];
        if (!merchantCell) return;

        const bank = document.createElement('div');
        bank.className = 'quick-inline-word-bank';

        bank.setAttribute(
            'aria-label',
            'Original bank description matching words'
        );

        words.forEach((word, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'quick-inline-word';
            button.textContent = word;

            const matched = highlighted.has(index);

            button.classList.toggle('rule-matched-word', matched);
            button.setAttribute('aria-pressed', String(matched));

            button.title = matched
                ? 'Matched by saved merchant rule — click to edit'
                : 'Click to categorize using this word';

            button.addEventListener('click', () => {
                openWithWords(
                    row,
                    index,
                    selectedWordIndexes(words, termsFor(row))
                );
            });

            bank.append(button);
        });

        // The original description and short merchant name
        // remain in the DOM for Quick's existing logic.
        merchantCell.append(bank);

        row.dataset.quickInlineWordsInstalled = '1';
    }

    function enhance() {
        form.querySelectorAll(
            'tr[data-import-index][data-is-duplicate="0"]'
        ).forEach(enhanceRow);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhance);
    } else {
        enhance();
    }
})();
</script>


<style id="quick-import-compact-layout-v2">
/* Give the bank-description column the most room. */
table.quick-import-balanced {
    width:100%;
    table-layout:fixed;
}

table.quick-import-balanced th,
table.quick-import-balanced td {
    overflow-wrap:break-word;
}

table.quick-import-balanced th:nth-child(1),
table.quick-import-balanced td:nth-child(1) { width:4%; }

table.quick-import-balanced th:nth-child(2),
table.quick-import-balanced td:nth-child(2) { width:10%; }

table.quick-import-balanced th:nth-child(3),
table.quick-import-balanced td:nth-child(3) { width:52%; }

table.quick-import-balanced th:nth-child(4),
table.quick-import-balanced td:nth-child(4) { width:11%; }

table.quick-import-balanced th:nth-child(5),
table.quick-import-balanced td:nth-child(5) { width:15%; }

table.quick-import-balanced th:nth-child(6),
table.quick-import-balanced td:nth-child(6) { width:8%; }

/* Slightly smaller word buttons. */
.quick-inline-word-bank {
    gap:4px !important;
    margin-top:5px !important;
}

.quick-inline-word {
    padding:4px 7px !important;
    font-size:10.5px !important;
}

/* Override earlier auto-recognition label styling. */
.quick-auto-categorized-row .quick-auto-category-note {
    display:none !important;
    margin:0 !important;
    padding:0 !important;
}

/* Keep status text compact. */
table.quick-import-balanced td:last-child {
    white-space:nowrap;
    font-size:12px;
}
</style>


<style id="quick-import-unified-cleanup-v1">

/* Remove duplicate description presentation. */
tr:has(.quick-inline-word-bank) .merchant-name {
    display:none !important;
}

/* Original description stays in the DOM for functionality. */
table tbody tr .original-description {
    display:none !important;
}

/* Remove labels that unnecessarily increase row height. */
.quick-auto-category-note,
.remembered-label,
.quick-auto-categorized-row .quick-auto-category-note {
    display:none !important;
}

/* Compact clickable words. */
.quick-inline-word-bank {
    display:flex;
    flex-wrap:wrap;
    gap:4px;
    margin:0 !important;
}

.quick-inline-word {
    padding:4px 7px !important;
    font-size:11px !important;
    line-height:1.35;
}

/* Keep the table proportions from the previous improvement. */
table.quick-import-balanced {
    width:100%;
    table-layout:fixed;
}

table.quick-import-balanced th:nth-child(1),
table.quick-import-balanced td:nth-child(1) { width:4%; }

table.quick-import-balanced th:nth-child(2),
table.quick-import-balanced td:nth-child(2) { width:10%; }

table.quick-import-balanced th:nth-child(3),
table.quick-import-balanced td:nth-child(3) { width:52%; }

table.quick-import-balanced th:nth-child(4),
table.quick-import-balanced td:nth-child(4) { width:11%; }

table.quick-import-balanced th:nth-child(5),
table.quick-import-balanced td:nth-child(5) { width:15%; }

table.quick-import-balanced th:nth-child(6),
table.quick-import-balanced td:nth-child(6) { width:8%; }

/* Floating popover, independent of row dimensions. */
.quick-import-floating-popover {
    position:fixed;
    z-index:100000;
    width:max-content;
    max-width:min(460px, calc(100vw - 28px));
    padding:14px 17px;
    background:#243a55;
    border:1px solid #54728e;
    border-radius:11px;
    box-shadow:0 14px 35px rgba(0,0,0,.5);
    color:#edf5ff;
    font-size:13px;
    line-height:1.5;
    overflow-wrap:anywhere;
    pointer-events:none;
}

.quick-import-floating-popover strong {
    display:block;
    margin-bottom:7px;
    color:#7be0d1;
    font-size:13px;
}

.quick-auto-categorized-row .merchant-name {
    cursor:help;
}

</style>

<script id="quick-import-unified-cleanup-v1">
(() => {
    let panel = null;
    let active = null;

    function hide() {
        panel?.remove();
        panel = null;
        active = null;
    }

    function show(anchor, heading, message) {
        if (!message) return;
        if (active === anchor) return;

        hide();

        panel = document.createElement('div');
        panel.className = 'quick-import-floating-popover';

        const title = document.createElement('strong');
        title.textContent = heading;

        const body = document.createElement('div');
        body.textContent = message;

        panel.append(title, body);
        document.body.append(panel);

        const r = anchor.getBoundingClientRect();
        const width = panel.offsetWidth;
        const height = panel.offsetHeight;

        const left = Math.max(
            12,
            Math.min(r.left, innerWidth - width - 12)
        );

        let top = r.bottom + 8;

        if (top + height > innerHeight - 12) {
            top = r.top - height - 8;
        }

        panel.style.left = left + 'px';
        panel.style.top = Math.max(12, top) + 'px';

        active = anchor;
    }

    function install(anchor, heading, message) {
        if (!anchor || !message ||
            anchor.dataset.quickUnifiedPopover === '1') return;

        anchor.dataset.quickUnifiedPopover = '1';
        anchor.removeAttribute('title');

        anchor.addEventListener('mouseenter', () => {
            show(anchor, heading, message);
        });
        anchor.addEventListener('mouseleave', hide);

        anchor.addEventListener('focus', () => {
            show(anchor, heading, message);
        });
        anchor.addEventListener('blur', hide);
    }

    function enhance() {
        document.querySelectorAll('tbody tr').forEach(row => {
            if (row.cells.length !== 6) return;

            const table = row.closest('table');
            table?.classList.add('quick-import-balanced');

            const merchant = row.querySelector('.merchant-name');
            const description = row.dataset.bankDescription || '';

            // Remove native title attributes from prior patches.
            row.cells[2]?.removeAttribute('title');
            merchant?.removeAttribute('title');

            // Only auto-recognized rows need a merchant-name
            // popover. Unrecognized rows have clickable words.
            if (row.classList.contains(
                'quick-auto-categorized-row'
            )) {
                install(
                    merchant,
                    'Original bank description',
                    description
                );

                const categoryCell = row.cells[4];

                const categoryButton = categoryCell
                    ? [...categoryCell.querySelectorAll('button')]
                        .find(button =>
                            button.offsetParent !== null
                        )
                    : null;

                install(
                    categoryButton,
                    'Merchant memory',
                    'Automatically recognized using a saved merchant rule.'
                );
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhance);
    } else {
        enhance();
    }

    window.addEventListener('scroll', hide, true);
    window.addEventListener('resize', hide);
})();
</script>


<style id="quick-matched-rule-words-v1">
/* Show original bank words on all new transactions. */
tr:has(.quick-inline-word-bank) .merchant-name {
    display:none !important;
}

/* Matched terms are visibly highlighted. */
.quick-inline-word.rule-matched-word {
    background:#117d76 !important;
    color:#ffffff !important;
    border-color:#43c7b8 !important;
}

.quick-inline-word.rule-matched-word:hover {
    background:#199b8d !important;
}

/* Keep button rows vertically compact. */
.quick-inline-word-bank {
    margin:0 !important;
    padding:0 !important;
    gap:4px !important;
    align-items:center;
}
</style>


<style id="quick-import-single-line-status-v1">

/* Keep the chopped-up word bank on one horizontal line. */
table.quick-import-balanced tbody td:nth-child(3) {
    min-width:0;
    overflow:hidden;
}

table.quick-import-balanced .quick-inline-word-bank {
    display:flex !important;
    flex-wrap:nowrap !important;
    width:100%;
    max-width:100%;
    min-width:0;
    overflow-x:auto;
    overflow-y:hidden;
    gap:4px !important;
    margin:0 !important;
    padding:2px 0 4px !important;
    scrollbar-width:thin;
    scrollbar-color:#425b75 transparent;
}

table.quick-import-balanced .quick-inline-word {
    flex:0 0 auto;
    white-space:nowrap;
}

/* Compact duplicate status. */
.quick-import-skipped {
    display:inline-block;
    color:#efbf94;
    font-weight:650;
    cursor:help;
    white-space:nowrap;
}

/* Real floating popover, never changes row height. */
.quick-skipped-popover {
    position:fixed;
    z-index:100001;
    max-width:min(340px, calc(100vw - 24px));
    padding:12px 15px;
    background:#243a55;
    color:#edf5ff;
    border:1px solid #54728e;
    border-radius:10px;
    box-shadow:0 12px 32px #0008;
    pointer-events:none;
    font-size:12px;
    line-height:1.5;
}

.quick-skipped-popover strong {
    display:block;
    color:#7be0d1;
    margin-bottom:5px;
}
</style>

<script id="quick-import-single-line-status-v1">
(() => {
    let popover = null;

    function hide() {
        popover?.remove();
        popover = null;
    }

    function show(anchor) {
        hide();

        const panel = document.createElement('div');
        panel.className = 'quick-skipped-popover';

        const heading = document.createElement('strong');
        heading.textContent = 'Already imported';

        const message = document.createElement('div');
        message.textContent =
            'Quick found this transaction in your account ' +
            'using its CSV import key. It will be skipped ' +
            'to prevent importing it twice.';

        panel.append(heading, message);
        document.body.append(panel);

        const rect = anchor.getBoundingClientRect();

        let left = rect.left;
        left = Math.max(
            12,
            Math.min(left, innerWidth - panel.offsetWidth - 12)
        );

        let top = rect.bottom + 8;

        if (top + panel.offsetHeight > innerHeight - 12) {
            top = rect.top - panel.offsetHeight - 8;
        }

        panel.style.left = left + 'px';
        panel.style.top = Math.max(12, top) + 'px';

        popover = panel;
    }

    document.querySelectorAll(
        'tr[data-is-duplicate="1"]'
    ).forEach(row => {
        const status = row.cells[row.cells.length - 1];

        if (!status) return;

        // Only change the presentation of the known
        // duplicate status. Never alter transaction data.
        if (!/skip|imported/i.test(status.textContent)) return;

        const label = document.createElement('span');
        label.className = 'quick-import-skipped';
        label.textContent = 'Skipped';
        label.tabIndex = 0;
        label.setAttribute(
            'aria-label',
            'Skipped — transaction already imported'
        );

        status.replaceChildren(label);

        label.addEventListener('mouseenter', () => show(label));
        label.addEventListener('mouseleave', hide);
        label.addEventListener('focus', () => show(label));
        label.addEventListener('blur', hide);
    });

    window.addEventListener('scroll', hide, true);
    window.addEventListener('resize', hide);
})();
</script>


<style id="quick-live-preview-learning-v1">
/* Rules taught during this preview but not yet imported. */
table.quick-import-balanced tr.quick-pending-rule-row {
    background:rgba(23, 125, 116, .24) !important;
}

table.quick-import-balanced tr.quick-pending-rule-row:hover {
    background:rgba(23, 125, 116, .34) !important;
}

table.quick-import-balanced tr.quick-pending-rule-row
.quick-inline-word.rule-matched-word {
    background:#117d76 !important;
    border-color:#43c7b8 !important;
    color:white !important;
}
</style>


<style id="quick-import-feedback-toast-v1">
.quick-import-toast {
    position:fixed;
    right:22px;
    bottom:22px;
    z-index:200000;
    width:min(370px, calc(100vw - 32px));
    padding:15px 17px;
    display:flex;
    gap:12px;
    align-items:flex-start;
    background:#243a55;
    border:1px solid #43bcae;
    border-radius:11px;
    box-shadow:0 14px 40px #0008;
    color:#e7edf6;
    font-family:system-ui,sans-serif;
    animation:quickToastIn .18s ease-out;
}

.quick-import-toast-icon {
    color:#65dac8;
    font-size:21px;
    line-height:1;
}

.quick-import-toast-content {
    flex:1;
    min-width:0;
}

.quick-import-toast-title {
    font-weight:750;
    margin-bottom:5px;
}

.quick-import-toast-message {
    color:#b9cce0;
    font-size:12px;
    line-height:1.5;
}

.quick-import-toast-close {
    border:0;
    background:transparent;
    color:#aebed1;
    font-size:19px;
    padding:0 2px;
    cursor:pointer;
}

@keyframes quickToastIn {
    from {opacity:0;transform:translateY(12px)}
    to {opacity:1;transform:translateY(0)}
}
</style>

<script id="quick-import-feedback-toast-v1">
(() => {
    let timer;

    window.quickImportToast = function(message, title = 'Categorization applied') {
        document.querySelectorAll('.quick-import-toast')
            .forEach(el => el.remove());

        clearTimeout(timer);

        const toast = document.createElement('div');
        toast.className = 'quick-import-toast';
        toast.setAttribute('role', 'status');

        const icon = document.createElement('span');
        icon.className = 'quick-import-toast-icon';
        icon.textContent = '✓';

        const content = document.createElement('div');
        content.className = 'quick-import-toast-content';

        const heading = document.createElement('div');
        heading.className = 'quick-import-toast-title';
        heading.textContent = title;

        const body = document.createElement('div');
        body.className = 'quick-import-toast-message';
        body.textContent = message;

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'quick-import-toast-close';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Dismiss notification');

        close.addEventListener('click', () => {
            clearTimeout(timer);
            toast.remove();
        });

        content.append(heading, body);
        toast.append(icon, content, close);
        document.body.append(toast);

        timer = setTimeout(() => toast.remove(), 4500);
    };
})();
</script>


<!-- quick-giant-toast-count-v1 -->
<style>
.quick-toast-giant-count {
    display: flex !important;
    align-items: center;
    justify-content: center;
    flex: 0 0 64px;
    width: 64px;
    height: 64px;
    font-size: 58px !important;
    font-weight: 850;
    line-height: 1 !important;
    letter-spacing: -3px;
    color: #5ee0d1 !important;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
    overflow: visible;
}

.quick-toast-giant-count.quick-toast-many {
    font-size: 44px !important;
    letter-spacing: -2px;
}
</style>

<script id="quick-giant-toast-count">
(() => {
    const toastFunction = window.quickImportToast;

    if (typeof toastFunction !== 'function') return;

    window.quickImportToast = function(message, ...args) {
        // Let Quick render its existing toast normally.
        const result = toastFunction.call(this, message, ...args);

        const text = String(message || '');

        // Existing feedback: "26 other matching transaction(s) found."
        const match = text.match(
            /(\d+)\s+other\s+matching\s+transaction/i
        );

        if (!match) return result;

        // quick-total-categorized-toast-v1
        // Include the transaction that initiated categorization.
        const count = String(Number(match[1]) + 1);

        // Find the displayed toast containing this message.
        const candidates = [
            ...document.querySelectorAll('body *')
        ].filter(el =>
            el.children.length <= 4 &&
            el.textContent?.includes(text) &&
            getComputedStyle(el).position === 'fixed'
        );

        const toast = candidates.at(-1);

        if (!toast) return result;

        const icon = [...toast.querySelectorAll('*')]
            .find(el =>
                el.children.length === 0 &&
                ['✓', '✔', '✅'].includes(el.textContent.trim())
            );

        if (!icon) return result;

        icon.textContent = count;
        icon.classList.add('quick-toast-giant-count');

        if (count.length >= 3) {
            icon.classList.add('quick-toast-many');
        }

        return result;
    };
})();
</script>


<!-- quick-preview-live-search-v1 -->
<style>
.quick-preview-search {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    margin: 0 0 12px;
}

.quick-preview-search-field {
    position: relative;
    flex: 1;
    min-width: 180px;
}

.quick-preview-search-field input {
    width: 100%;
    box-sizing: border-box;
    padding: 10px 38px 10px 38px;
    margin: 0;
    border: 1px solid #3b4b60;
    border-radius: 8px;
    background: #101a2a;
    color: #e7edf6;
    font-size: 13px;
}

.quick-preview-search-field input:focus {
    outline: none;
    border-color: #43bcae;
}

.quick-preview-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #8ba3b9;
    pointer-events: none;
    font-size: 17px;
}

.quick-preview-search-clear {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    color: #a9bfd0;
    margin: 0 !important;
    padding: 6px 10px;
    font-size: 17px;
}

.quick-preview-search-clear:hover {
    color: #ffffff;
}

.quick-preview-search-count {
    color: #a9bfd0;
    font-size: 12px;
    white-space: nowrap;
    min-width: 92px;
    text-align: right;
}

.quick-preview-search-empty {
    padding: 20px;
    color: #a9bfd0;
    text-align: center;
    font-size: 13px;
}

@media (max-width: 700px) {
    .quick-preview-search {
        flex-wrap: wrap;
    }

    .quick-preview-search-field {
        flex-basis: 100%;
    }
}
</style>

<script id="quick-preview-live-search">
(() => {
    function initialize() {
        const form = document.getElementById('confirm-import-form');
        const header = document.querySelector('.quick-review-header');

        if (!form || !header) return;
        if (document.getElementById('quick-preview-search-input')) return;

        const table = form.querySelector('.table-wrap table');
        if (!table || !table.tBodies.length) return;

        const rows = [...table.tBodies[0].rows]
            .filter(row => row.hasAttribute('data-import-index'));

        const toolbar = document.createElement('div');
        toolbar.className = 'quick-preview-search';

        const field = document.createElement('div');
        field.className = 'quick-preview-search-field';

        const icon = document.createElement('span');
        icon.className = 'quick-preview-search-icon';
        icon.textContent = '⌕';
        icon.setAttribute('aria-hidden', 'true');

        const input = document.createElement('input');
        input.id = 'quick-preview-search-input';
        input.type = 'search';
        input.placeholder = 'Search transactions, merchants, amounts...';
        input.autocomplete = 'off';
        input.setAttribute('aria-label', 'Search CSV transactions');

        const clear = document.createElement('button');
        clear.type = 'button';
        clear.className = 'quick-preview-search-clear';
        clear.textContent = '×';
        clear.title = 'Clear search';
        clear.setAttribute('aria-label', 'Clear search');

        const count = document.createElement('span');
        count.className = 'quick-preview-search-count';
        count.setAttribute('aria-live', 'polite');

        field.append(icon, input, clear);
        toolbar.append(field, count);

        // Put search between the review header and transaction table.
        header.after(toolbar);

        const tbody = table.tBodies[0];

        const emptyRow = document.createElement('tr');
        const emptyCell = document.createElement('td');
        emptyCell.colSpan = table.tHead?.rows[0]?.cells.length || 6;
        emptyCell.className = 'quick-preview-search-empty';
        emptyCell.textContent = 'No matching transactions.';
        emptyRow.append(emptyCell);
        emptyRow.hidden = true;
        tbody.append(emptyRow);

        function searchableText(row) {
            const bankDescription = row.dataset.bankDescription || '';

            const merchantName =
                row.querySelector('.merchant-name-input')?.value || '';

            const visibleMerchant =
                row.querySelector('.merchant-name')?.textContent || '';

            const category =
                row.querySelector('.category-select')
                    ?.selectedOptions[0]?.textContent || '';

            const text = [
                bankDescription,
                merchantName,
                visibleMerchant,
                category,
                row.cells[1]?.textContent || '',
                row.cells[3]?.textContent || '',
                row.cells[5]?.textContent || '',
                row.dataset.isDuplicate === '1'
                    ? 'skipped duplicate already imported'
                    : 'new'
            ].join(' ');

            return text.toLocaleLowerCase()
                .replace(/\s+/g, ' ')
                .trim();
        }

        function filterRows() {
            const terms = input.value.toLocaleLowerCase()
                .trim()
                .split(/\s+/)
                .filter(Boolean);

            let shown = 0;

            rows.forEach(row => {
                const haystack = searchableText(row);

                const matches = terms.every(term =>
                    haystack.includes(term)
                );

                row.hidden = !matches;

                // Some existing row styles set display explicitly.
                // Restore exactly the original display value.
                if (!row.dataset.quickOriginalDisplaySaved) {
                    row.dataset.quickOriginalDisplay = row.style.display;
                    row.dataset.quickOriginalDisplaySaved = '1';
                }

                row.style.display = matches
                    ? row.dataset.quickOriginalDisplay
                    : 'none';

                if (matches) shown++;
            });

            emptyRow.hidden = shown !== 0;

            count.textContent = terms.length
                ? `${shown} of ${rows.length} shown`
                : `${rows.length} transactions`;

            clear.hidden = !input.value;
        }

        input.addEventListener('input', filterRows);

        input.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                input.value = '';
                filterRows();
            }
        });

        clear.addEventListener('click', () => {
            input.value = '';
            filterRows();
            input.focus();
        });

        // Search never changes import checkboxes or categories.
        filterRows();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
</script>


<script id="quick-json-import-payload-v1">
(() => {
    const form = document.getElementById('confirm-import-form');
    if (!form) return;

    // Possible duplicates require explicit individual selection.
    const all = document.getElementById('select-all-imports');

    if (all) {
        all.addEventListener('change', () => {
            if (!all.checked) return;

            form.querySelectorAll(
                'tr[data-possible-duplicate="1"] .import-row-check'
            ).forEach(box => {
                box.checked = false;
            });
        }, true);

        all.addEventListener('change', () => {
            if (!all.checked) return;

            form.querySelectorAll(
                'tr[data-possible-duplicate="1"] .import-row-check'
            ).forEach(box => {
                box.checked = false;
            });

            const count = form.querySelector('#selected-import-count');
            const selected = form.querySelectorAll(
                '.import-row-check:checked:not(:disabled)'
            ).length;

            if (count) count.textContent = selected;

            const summary = form.querySelector('.import-selection-count');
            if (summary) {
                summary.textContent = selected +
                    ' transactions selected for import.';
            }

            const button = form.querySelector('#confirm-import-button');
            if (button) button.disabled = selected === 0;
        });
    }

    form.addEventListener('submit', event => {
        const payload = {
            categories: {},
            merchant_names: {},
            remember_merchants: {},
            match_texts: {},
            include_rows: {}
        };

        const data = new FormData(form);

        for (const [name, value] of data.entries()) {
            const match = name.match(
                /^(categories|merchant_names|remember_merchants|match_texts|include_rows)\[(\d+)\]$/
            );

            if (match) {
                payload[match[1]][match[2]] = value;
            }
        }

        const selected = Object.keys(payload.include_rows);

        if (!selected.length) {
            event.preventDefault();
            return;
        }

        // Do not send merchant-rule requests for unchecked rows.
        for (const index of Object.keys(payload.remember_merchants)) {
            if (!(index in payload.include_rows)) {
                delete payload.remember_merchants[index];
            }
        }

        const possible = selected.filter(index => {
            const row = form.querySelector(
                'tr[data-import-index="' + index + '"]'
            );
            return row?.dataset.possibleDuplicate === '1';
        });

        if (possible.length && !window.confirm(
            'You selected ' + possible.length +
            ' possible duplicate(s). Import them anyway?'
        )) {
            event.preventDefault();
            return;
        }

        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'import_payload';
        hidden.value = JSON.stringify(payload);

        form.append(hidden);

        // Submit one JSON payload, not thousands of fields.
        form.querySelectorAll('[name]').forEach(element => {
            if (/^(categories|merchant_names|remember_merchants|match_texts|include_rows)\[/.test(
                element.name
            )) {
                element.disabled = true;
            }
        });
    });
})();
</script>

</body>
</html>
