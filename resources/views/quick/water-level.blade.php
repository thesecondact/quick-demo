<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quick — Water Level</title>
<style>
:root {
    color-scheme: dark;
    font-family: -apple-system, BlinkMacSystemFont,
        "Segoe UI", sans-serif;
}
* { box-sizing: border-box; }
body {
    margin: 0;
    background: #0d1626;
    color: #e7edf6;
    font-size: 14px;
}
main {
    max-width: 1450px;
    margin: auto;
    padding: 24px;
}
a { color: #65dac8; text-decoration: none; }
a:hover { text-decoration: underline; }
h1 { margin: 0; font-size: 29px; }
h2 { margin: 0 0 16px; font-size: 19px; }
.muted { color: #a6b9cc; }
.top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.nav { display: flex; gap: 16px; }
.panel {
    background: #162338;
    border: 1px solid #293b53;
    border-radius: 12px;
    padding: 19px;
    margin-bottom: 18px;
}
.filters {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    align-items: end;
}
label {
    display: block;
    font-size: 12px;
    font-weight: 650;
    color: #b4c6d6;
    margin-bottom: 6px;
}
input, select {
    width: 100%;
    min-width: 0;
    background: #101a2a;
    color: #e7edf6;
    border: 1px solid #3b4b60;
    padding: 10px;
    border-radius: 8px;
    font: inherit;
}
input:focus, select:focus {
    outline: 1px solid #43bcae;
}
.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin: 18px 0;
}
.metric {
    background: #1b2c42;
    border: 1px solid #2c4159;
    border-radius: 11px;
    padding: 19px;
}
.metric .value {
    font-size: clamp(23px, 3vw, 36px);
    font-weight: 750;
    margin-top: 8px;
    font-variant-numeric: tabular-nums;
}
.teal { color: #5ee0d1; }
.columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
.breakdown {
    display: block;
    color: inherit;
    padding: 9px 2px;
    border-bottom: 1px solid #26374e;
}
.breakdown:hover {
    background: #21344b;
    text-decoration: none;
}
.line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 7px;
}
.amount { font-variant-numeric: tabular-nums; }
.bar-track {
    height: 10px;
    background: #26374e;
    border-radius: 20px;
    overflow: hidden;
}
.bar {
    height: 100%;
    border-radius: 20px;
    background: #43bcae;
}
.sub {
    margin-top: 5px;
    font-size: 11px;
    color: #9eb3c8;
}
.trend {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    align-items: end;
    gap: 8px;
    min-height: 245px;
}
.trend-column {
    height: 225px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    gap: 7px;
    min-width: 0;
}
.trend-bar-box {
    height: 180px;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    border-bottom: 1px solid #53647a;
}
.trend-bar {
    width: 68%;
    max-width: 44px;
    min-height: 0;
    background: #43bcae;
    border-radius: 5px 5px 0 0;
}
.trend-label {
    font-size: 11px;
    color: #a6b9cc;
    white-space: nowrap;
}
.selected .trend-bar { background: #79e4d4; }
.monthly {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.monthly th, .monthly td {
    border-bottom: 1px solid #293b53;
    padding: 10px;
    text-align: right;
}
.monthly th:first-child, .monthly td:first-child {
    text-align: left;
}
.current { background: #203b4a; }
.table-scroll { overflow-x: auto; }
.details {
    width: 100%;
    border-collapse: collapse;
}
.details th, .details td {
    padding: 10px;
    border-bottom: 1px solid #293b53;
    text-align: left;
}
.details th { color: #abc3d3; font-size: 12px; }
.details .right { text-align: right; }
.empty { padding: 22px; color: #a6b9cc; }
@media(max-width:850px) {
    .filters { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .columns { grid-template-columns: 1fr; }
}
@media(max-width:550px) {
    main { padding: 12px; }
    .cards { grid-template-columns: 1fr; }
    .filters { grid-template-columns: 1fr; }
    .trend { gap: 3px; }
    .trend-label { font-size: 9px; }
}
</style>

<style>
/* QUICK DEDICATED WATER PAGE V2 */

.water-page .quick-financial-chart {
    margin:0 0 20px;
}

.water-page .quick-financial-chart .quick-chart-frame {
    height:420px;
}

.water-page #historical-trends > h2,
.water-page #historical-trends > p:first-of-type,
.water-page #historical-trends > form {
    display:none;
}

.water-page .water-summary {
    margin:18px 0 25px;
}

.water-page .water-summary .metric {
    padding:15px 19px;
}

.water-page .water-summary .value {
    font-size:28px;
}

.water-page .water-submit {
    width:100%;
    padding:11px;
    border:0;
    border-radius:8px;
    background:#43bcae;
    color:#081c25;
    font:inherit;
    font-weight:750;
    cursor:pointer;
}

/* Align dollar labels with the SVG gridlines. */
.water-page .quick-chart-y-labels {
    position:relative;
    padding:0 !important;
    display:block !important;
}

.water-page .quick-chart-y-labels span {
    position:absolute;
    right:10px;
    transform:translateY(-50%);
}

.water-page .quick-chart-y-labels span:nth-child(1) {top:15%}
.water-page .quick-chart-y-labels span:nth-child(2) {top:32.5%}
.water-page .quick-chart-y-labels span:nth-child(3) {top:50%}
.water-page .quick-chart-y-labels span:nth-child(4) {top:67.5%}
.water-page .quick-chart-y-labels span:nth-child(5) {top:85%}

.water-page .water-reconcile {
    display:inline-block;
    border:1px solid #405574;
    border-radius:8px;
    padding:8px 12px;
    background:#21354d;
    font-size:12px;
    font-weight:650;
}
</style>


<style>
/* QUICK AVAILABLE SURPLUS V1 */

.water-page .filters {
    grid-template-columns:repeat(7,minmax(0,1fr));
}

.water-surplus-green { color:#8bdc85; }
.water-surplus-orange { color:#e9a354; }

.water-surplus-legend {
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:10px 22px;
    margin:12px 0;
    font-size:12px;
}

.water-surplus-legend span {
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.water-surplus-legend i {
    width:22px;
    height:3px;
    display:inline-block;
    border-radius:2px;
}

.water-surplus-details summary {
    cursor:pointer;
    color:#65dac8;
    font-weight:700;
    padding:12px 0;
}

@media(max-width:1100px) {
    .water-page .filters {
        grid-template-columns:repeat(3,minmax(0,1fr));
    }
}

@media(max-width:650px) {
    .water-page .filters {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}
</style>
</head>
<body>
<main class="water-page">

<div class="top">
    <!-- QUICK WATER CENTERED DATE V1 -->
    <div class="quick-water-centered-date-v1"
         aria-label="Selected Water Level date">
        {{ \Carbon\Carbon::parse(
            request('water_date', now()->toDateString())
        )->format('F j, Y') }}
    </div>

    <div>
        <h1 style="color:#65dac8">≈ Water Level</h1>
        <div class="muted">
            Your bank balance on the same day of each month.
        </div>
    </div>
    <nav class="nav">
        <a href="{{ route('quick.index') }}">Transactions</a>
        <a href="{{ route('quick.reports.index') }}">Reports</a>
        <a href="{{ route('quick.spending.index') }}">Spending</a>
    </nav>
</div>

<section class="panel">
    <form method="GET"
          action="{{ route('quick.water-level') }}"
          class="filters">

        <div>
            <label for="water-date">Reference date</label>
            <input type="date"
                   name="water_date"
                   id="water-date"
                   max="{{ now()->toDateString() }}"
                   value="{{ $waterDate->toDateString() }}"
                   required>
        </div>

        <div>
            <label for="water-months">Months back</label>
            <input type="number"
                   name="water_months"
                   id="water-months"
                   min="1" max="119"
                   value="{{ $waterMonths }}"
                   required>
        </div>

        <div>
            <label for="water-account">Account</label>
            <select name="trend_account" id="water-account">
                <option value="">All accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}"
                        @selected($trendAccount === (string)$account->id)>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>


        <div>
            <label for="water-surplus">Available surplus</label>
            <select name="surplus" id="water-surplus">
                <option value="1" @selected($surplusEnabled)>
                    Show obligations and surplus
                </option>
                <option value="0" @selected(!$surplusEnabled)>
                    Balance only
                </option>
            </select>
        </div>


        <div>
            <label for="surplus-mode">Reserve method</label>
            <select name="surplus_mode" id="surplus-mode">
                <option value="full"
                    @selected($surplusMode === 'full')>
                    Full monthly reserve
                </option>
                <option value="remaining"
                    @selected($surplusMode === 'remaining')>
                    Remaining this month
                </option>
            </select>
        </div>

        <div>
            <label for="surplus-months"
        class="quick-water-average-label">
        Usual expense average

        <details class="quick-water-help">
            <summary
                title="Explain usual expense average"
                aria-label="Explain usual expense average"
            >ⓘ</summary>

            <div class="quick-water-help-popup">
                <strong>Usual expense average</strong>

                <p>
                    Quick uses the selected number of
                    previous completed months to estimate
                    your typical monthly expenses.
                </p>

                <p>
                    This does not control how many months
                    appear on the graph.
                </p>

                <p>
                    Longer averaging periods require
                    more transaction history. That's
                    why earlier months may not have
                    a surplus estimate.
                </p>
            </div>
        </details>
    </label>
            <select name="surplus_months" id="surplus-months">
                @foreach([1,2,3,6,12] as $n)
                    <option value="{{ $n }}"
                        @selected($surplusLookback === $n)>
                        Previous {{ $n }} completed {{ $n === 1 ? 'month' : 'months' }}
                    </option>
                @endforeach
            </select>

        </div>

        <button class="water-submit">
            Check Water Level
        </button>

    </form>

<!-- QUICK WATER HISTORY WARNING V1 -->
@if(
    $waterLatestTransactionDate === null ||
    $waterDate->toDateString() > $waterLatestTransactionDate
)
    <div id="quick-water-history-warning-v1"
         role="status"
         style="
            margin:12px 0;
            padding:12px 15px;
            border:1px solid #9d7740;
            border-radius:9px;
            background:rgba(157,119,64,.09);
            color:#f1d6a5;
            line-height:1.5;
            font-size:13px;
         ">
        <strong>Incomplete transaction history</strong>

        <div style="margin-top:4px;color:#c9d2dc">
            @if($waterLatestTransactionDate !== null)
                The latest recorded transaction is
                {{ \Carbon\Carbon::parse(
                    $waterLatestTransactionDate
                )->format('M j, Y') }}.
                Later balances cannot be reconstructed
                reliably until newer transactions
                are imported.
            @else
                No transactions are recorded for this
                account selection.
            @endif

            Missing checkpoints are omitted from the
            graph rather than displaying the last
            recorded balance as a known value.
        </div>
    </div>
@endif

<!-- QUICK WATER LEVEL SERVER MONTH NAV V2 -->
@php
    $quickNavSelected = \Carbon\Carbon::parse(
        request('water_date', now()->toDateString())
    );

    $quickNavYear = (int) $quickNavSelected->year;
    $quickNavMonth = (int) $quickNavSelected->month;
    $quickNavDay = (int) $quickNavSelected->day;

    $quickNavDateFor = function ($year, $month) use ($quickNavDay) {
        $first = sprintf('%04d-%02d-01', $year, $month);
        $lastDay = (int) date('t', strtotime($first));

        return sprintf(
            '%04d-%02d-%02d',
            $year,
            $month,
            min($quickNavDay, $lastDay)
        );
    };

    $quickNavUrlFor = function ($year, $month)
        use ($quickNavDateFor) {

        return url()->current() . '?' . http_build_query(
            array_merge(
                request()->query(),
                ['water_date' => $quickNavDateFor($year, $month)]
            )
        );
    };
@endphp

<section class="quick-water-month-nav-v2"
         aria-label="Water Level month navigation">

    <div class="quick-water-month-grid-v2">
        @foreach(range(1, 12) as $quickMonth)
            <a
                href="{{ $quickNavUrlFor($quickNavYear, $quickMonth) }}"
                class="{{ $quickMonth === $quickNavMonth ? 'active' : '' }}"
                @if($quickMonth === $quickNavMonth)
                    aria-current="date"
                @endif
            >
                {{ date('M', mktime(0, 0, 0, $quickMonth, 1, $quickNavYear)) }}
            </a>
        @endforeach
    </div>

<!-- QUICK WATER DAY NAVIGATION V1 -->
@php
    $quickDaysInMonth = (int) date(
        't',
        strtotime(sprintf(
            '%04d-%02d-01',
            $quickNavYear,
            $quickNavMonth
        ))
    );

    $quickDayUrlFor = function ($day) use (
        $quickNavYear,
        $quickNavMonth
    ) {
        $date = sprintf(
            '%04d-%02d-%02d',
            $quickNavYear,
            $quickNavMonth,
            $day
        );

        return url()->current() . '?' . http_build_query(
            array_merge(
                request()->query(),
                ['water_date' => $date]
            )
        );
    };
@endphp

<div class="quick-water-day-section">
    <div class="quick-water-day-scroll">
        <div class="quick-water-day-grid">
            @for($quickDay = 1; $quickDay <= 31; $quickDay++)
                @php
                    $quickDayDate = sprintf(
                        '%04d-%02d-%02d',
                        $quickNavYear,
                        $quickNavMonth,
                        $quickDay
                    );

                    $quickDayValid =
                        $quickDay <= $quickDaysInMonth &&
                        $quickDayDate <= now()->toDateString();

                    $quickDayActive =
                        $quickDay === $quickNavDay;
                @endphp

                @if($quickDayValid)
                    <a
                        href="{{ $quickDayUrlFor($quickDay) }}"
                        class="{{ $quickDayActive ? 'active' : '' }}"
                        @if($quickDayActive)
                            aria-current="date"
                        @endif
                        title="{{ $quickDayDate }}"
                    >
                        {{ $quickDay }}
                    </a>
                @else
                    <span
                        class="quick-water-day-disabled"
                        title="Date unavailable"
                        aria-disabled="true"
                    >
                        {{ $quickDay }}
                    </span>
                @endif
            @endfor
        </div>
    </div>
</div>
<!-- END QUICK WATER DAY NAVIGATION V1 -->

</section>

<style id="quick-water-month-nav-v2-style">
.quick-water-month-nav-v2 {
    margin: 12px 0 18px;
    padding: 12px 14px;
    background: #162338;
    border: 1px solid #293b53;
    border-radius: 10px;
}

.quick-water-month-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
    color: #a6b9cc;
    font-size: 12px;
    font-weight: 700;
}

.quick-water-year-nav {
    display: flex;
    align-items: center;
    gap: 12px;
}

.quick-water-year-nav strong {
    color: #e7edf6;
    font-size: 13px;
}

.quick-water-year-nav a {
    color: #65dac8;
    font-size: 23px;
    text-decoration: none;
    padding: 0 8px;
}

.quick-water-month-grid-v2 {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 6px;
}

.quick-water-month-grid-v2 a {
    display: block;
    text-align: center;
    padding: 9px 3px;
    background: #243951;
    color: #b4c6d6;
    border: 1px solid #304660;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.quick-water-month-grid-v2 a:hover {
    background: #34536d;
    color: white;
}

.quick-water-month-grid-v2 a.active {
    background: #45bdb5;
    border-color: #45bdb5;
    color: #071d24;
}

@media (max-width: 750px) {
    .quick-water-month-grid-v2 {
        grid-template-columns: repeat(6, minmax(0, 1fr));
    }
}

@media (max-width: 420px) {
    .quick-water-month-grid-v2 {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
</style>
<!-- END QUICK WATER LEVEL SERVER MONTH NAV V2 -->

</section>


@if($waterUnavailableCount > 0)
    <div style="color:#a6b9cc;font-size:13px;
                margin:12px 0 18px">
        <span style="color:#f0d34a">ⓘ</span>
        {{ $waterUnavailableCount }}
        requested monthly checkpoints precede your
        imported transaction history and are not shown.
        Only available balance history is displayed.
    </div>
@endif

@include('quick.partials.historical-trends')

@if($trendAccount !== '')
    <div style="text-align:right;margin-bottom:20px">
        <a class="water-reconcile"
           href="{{ route('quick.index', ['account'=>$trendAccount]) }}">
            Account Settings / Reconcile Balance
        </a>
    </div>
@endif


<!-- QUICK USUAL EXPENSE AUDIT V1 -->
@php
    // Use the exact same effective spending-classification
    // logic as Water Level and the transaction register.
    // This is an all-history audit, independent of the
    // month currently selected in the chart.
    $quickAuditDefaults =
        \App\Support\QuickSpending::defaults(
            (int) auth()->id()
        );

    $quickAuditTransactions =
        \App\Models\Transaction::query()
            ->where('user_id', auth()->id())
            ->where('amount_cents', '<', 0)
            ->orderByDesc('posted_on')
            ->get();

    $quickAuditClassify = fn ($transaction) =>
        \App\Support\QuickSpending::classification(
            $transaction,
            $quickAuditDefaults
        );

    $quickAuditUsual =
        $quickAuditTransactions->filter(
            fn ($transaction) =>
                $quickAuditClassify($transaction) === 'usual'
        );

    $quickAuditUnclassified =
        $quickAuditTransactions->filter(
            fn ($transaction) =>
                $quickAuditClassify($transaction) ===
                    'unclassified'
        );

    $quickAuditGroup = function ($transactions) {
        return $transactions
            ->groupBy(fn ($transaction) =>
                \App\Support\QuickSpending::key(
                    $transaction->display_merchant
                )
            )
            ->sortBy(fn ($items) =>
                mb_strtolower(
                    $items->first()->display_merchant
                )
            );
    };

    $quickAuditUsualGroups =
        $quickAuditGroup($quickAuditUsual);

    $quickAuditMissingGroups =
        $quickAuditGroup($quickAuditUnclassified);

    $quickAuditSavedUsual =
        \Illuminate\Support\Facades\DB::table(
            'quick_spending_defaults'
        )
        ->where('user_id', auth()->id())
        ->where('classification', 'usual')
        ->orderBy('merchant_name')
        ->get();

    $quickAuditSeenKeys =
        $quickAuditUsualGroups->keys()->all();

    $quickAuditUnusedDefaults =
        $quickAuditSavedUsual->filter(fn ($rule) =>
            !in_array(
                $rule->merchant_key,
                $quickAuditSeenKeys,
                true
            )
        );

    $quickAuditMoney = fn ($cents) =>
        '$' . number_format(abs((int) $cents) / 100, 2);
@endphp

<section id="quick-usual-expense-audit"
         class="quick-audit-panel">

    <details open>
        <summary class="quick-audit-heading">
            Review My Usual Expenses
            <span>
                {{ $quickAuditUsualGroups->count() }}
                merchants ·
                {{ $quickAuditUsual->count() }}
                transactions
            </span>
        </summary>

        <p class="quick-audit-description">
            All recorded withdrawal history, across all
            accounts. Uses merchant defaults and individual
            overrides. Independent of the selected Water Level
            month.
        </p>

        <div class="quick-audit-table-wrap">
            <table class="quick-audit-table">
                <thead>
                    <tr>
                        <th>Usual merchant</th>
                        <th>Transactions</th>
                        <th>Last recorded</th>
                        <th>Total recorded</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quickAuditUsualGroups as $items)
                        @php
                            $first = $items->first();
                            $merchant = $first->display_merchant;
                            $total = $items->sum(fn ($t) =>
                                abs((int) $t->amount_cents)
                            );

                            $explicit = $items->filter(
                                fn ($t) =>
                                    $t->spending_class === 'usual'
                            )->count();
                        @endphp

                        <tr>
                            <td>
                                <details class="quick-audit-merchant">
                                    <summary>
                                        {{ $merchant }}
                                    </summary>

                                    <div class="quick-audit-history">
                                        <div class="quick-audit-source">
                                            {{ $explicit }} individual
                                            classification(s);
                                            {{ $items->count() - $explicit }}
                                            inherited from merchant default.
                                        </div>

                                        @foreach($items as $transaction)
                                            <div class="quick-audit-entry">
                                                <span>
                                                    {{ $transaction->posted_on->format('M j, Y') }}
                                                </span>
                                                <span>
                                                    {{ $quickAuditMoney($transaction->amount_cents) }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            </td>
                            <td>{{ $items->count() }}</td>
                            <td>
                                {{ $first->posted_on->format('M j, Y') }}
                            </td>
                            <td>{{ $quickAuditMoney($total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                No Usual expenses have been recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </details>

    <details class="quick-audit-extra-section">
        <summary class="quick-audit-heading">
            <span>
                <span class="quick-audit-warning">Review Unclassified</span>
            </span>
            <span>
                {{ $quickAuditMissingGroups->count() }}
                merchants ·
                {{ $quickAuditUnclassified->count() }}
                transactions
            </span>
        </summary>

        <p class="quick-audit-description">
            These withdrawals aren't classified as Usual,
            Unusual, or Excluded. Review them for regular bills
            that might be missing from your surplus estimate.
        </p>

        <div class="quick-audit-table-wrap">
            <table class="quick-audit-table">
                <thead>
                    <tr>
                        <th>Merchant to review</th>
                        <th>Transactions</th>
                        <th>Last recorded</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quickAuditMissingGroups as $items)
                        @php
                            $first = $items->first();
                            $merchant = $first->display_merchant;
                        @endphp

                        <tr>
                            <td>
                                <details class="quick-audit-merchant">
                                    <summary>{{ $merchant }}</summary>
                                    <div class="quick-audit-history">
                                        @foreach($items as $transaction)
                                            <div class="quick-audit-entry">
                                                <span>
                                                    {{ $transaction->posted_on->format('M j, Y') }}
                                                </span>
                                                <span>
                                                    {{ $quickAuditMoney($transaction->amount_cents) }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            </td>
                            <td>{{ $items->count() }}</td>
                            <td>
                                {{ $first->posted_on->format('M j, Y') }}
                            </td>
                            <td>
                                <a href="{{ route('quick.index', [
                                    'q' => $merchant
                                ]) }}">
                                    Open transactions
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                No unclassified withdrawals found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </details>

    @if($quickAuditUnusedDefaults->isNotEmpty())
        <details class="quick-audit-extra-section">
            <summary class="quick-audit-heading">
                Saved Usual Defaults Without Matching Usual Expenses
                <span>
                    {{ $quickAuditUnusedDefaults->count() }}
                </span>
            </summary>

            <p class="quick-audit-description">
                These saved merchant defaults are marked
                Usual, but none of their recorded withdrawals
                currently has an effective Usual classification.
            </p>

            @foreach($quickAuditUnusedDefaults as $rule)
                <div class="quick-audit-unused">
                    {{ $rule->merchant_name }}
                </div>
            @endforeach
        </details>
    @endif
</section>

<style id="quick-usual-expense-audit-style">
.quick-audit-panel {
    margin: 20px 0;
    padding: 17px;
    border: 1px solid #30455d;
    border-radius: 12px;
    background: #162338;
    color: #e7edf6;
}
.quick-audit-panel details > summary {
    cursor: pointer;
}
.quick-audit-heading {
    font-size: 16px;
    font-weight: 750;
    color: #65dac8;
}
.quick-audit-heading > span {
    color: #a6b9cc;
    font-size: 12px;
    font-weight: 500;
    margin-left: 10px;
}
.quick-audit-description {
    color: #a6b9cc;
    font-size: 12px;
    line-height: 1.6;
    margin: 12px 0;
}
.quick-audit-table-wrap {
    overflow-x: auto;
}
.quick-audit-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.quick-audit-table th,
.quick-audit-table td {
    padding: 10px 9px;
    text-align: left;
    border-bottom: 1px solid #30415a;
}
.quick-audit-table th {
    color: #a6b9cc;
    font-weight: 700;
}
.quick-audit-table th:last-child,
.quick-audit-table td:last-child {
    text-align: right;
}
.quick-audit-merchant summary {
    color: #e7edf6;
    font-weight: 650;
}
.quick-audit-history {
    margin: 8px 0;
    padding: 9px;
    background: #0e1929;
    border-radius: 7px;
    min-width: 200px;
}
.quick-audit-source {
    color: #65dac8;
    font-size: 11px;
    margin-bottom: 8px;
}
.quick-audit-entry {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 0;
    font-size: 11px;
}
.quick-audit-extra-section {
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #30415a;
}
.quick-audit-warning {
    color: #f0c76a;
}
.quick-audit-panel a {
    color: #65dac8;
}
.quick-audit-unused {
    padding: 7px 10px;
    border-bottom: 1px solid #30415a;
    font-size: 12px;
}
</style>
<!-- END QUICK USUAL EXPENSE AUDIT V1 -->

</main>




<!-- QUICK WATER AUTO UPDATE V1 -->
<style>
.quick-water-lookback-explanation {
    max-width: 460px;
    margin-top: 7px;
    color: #a6b9cc;
    font-size: 11px;
    line-height: 1.5;
}
</style>

<script id="quick-water-auto-update-v1">
(() => {
    function initialize() {
        const reference = document.querySelector(
            'input[name="water_date"]'
        );

        if (!reference) return;

        const form = reference.closest('form');
        if (!form) return;

        let submitting = false;

        const names = new Set([
            'water_date',
            'water_months',
            'trend_account',
            'surplus',
            'surplus_mode',
            'surplus_months'
        ]);

        form.addEventListener('change', event => {
            const control = event.target;

            if (!control || !names.has(control.name)) {
                return;
            }

            if (submitting) return;
            submitting = true;

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize,
            {once: true}
        );
    } else {
        initialize();
    }
})();
</script>


<style id="quick-water-info-style-v3">
.quick-water-average-label {
    position: relative;
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}

.quick-water-help {
    display: inline-block;
    position: relative;
    z-index: 1000;
}

.quick-water-help > summary {
    display: inline-block;
    list-style: none;
    color: #65dac8;
    cursor: pointer;
    font-size: 15px;
    line-height: 15px;
    user-select: none;
}

.quick-water-help > summary::-webkit-details-marker {
    display: none;
}

.quick-water-help-popup {
    position: absolute;
    top: 23px;
    right: 0;
    width: 305px;
    max-width: 85vw;
    padding: 15px;
    border: 1px solid #65dac8;
    border-radius: 10px;
    background: #21334a;
    color: #e7edf6;
    font-size: 12px;
    line-height: 1.55;
    font-weight: 400;
    text-align: left;
    box-shadow: 0 10px 30px #0008;
}

.quick-water-help-popup strong {
    color: #65dac8;
}

.quick-water-help-popup p {
    margin: 9px 0 0;
}
</style>


<style id="quick-water-day-navigation-style">
.quick-water-day-section {
    margin-top: 13px;
    padding-top: 12px;
    border-top: 1px solid #304660;
}

.quick-water-day-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 9px;
    font-size: 11px;
    font-weight: 700;
    color: #a6b9cc;
}

.quick-water-day-heading span {
    color: #65dac8;
    font-size: 12px;
}

.quick-water-day-scroll {
    max-width: 100%;
    overflow-x: auto;
    padding-bottom: 3px;
}

.quick-water-day-grid {
    display: grid;
    grid-template-columns: repeat(31, minmax(25px, 1fr));
    gap: 3px;
    min-width: 865px;
}

.quick-water-day-grid a,
.quick-water-day-grid span {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 30px;
    padding: 0 2px;
    border-radius: 5px;
    border: 1px solid #304660;
    background: #243951;
    color: #b4c6d6;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.quick-water-day-grid a:hover {
    color: #ffffff;
    background: #34536d;
}

.quick-water-day-grid a.active {
    background: #45bdb5;
    border-color: #45bdb5;
    color: #071d24;
}

.quick-water-day-grid a:focus-visible {
    outline: 2px solid #65dac8;
    outline-offset: 2px;
}

.quick-water-day-grid .quick-water-day-disabled {
    opacity: .26;
    cursor: not-allowed;
}

@media (max-width: 950px) {
    .quick-water-day-grid {
        grid-template-columns: repeat(31, 28px);
        min-width: max-content;
    }
}
</style>


<style id="quick-water-compact-nav-v3">
/* Compact two-row date navigation. */
.quick-water-month-nav-v2 {
    margin: 7px 0 0 !important;
    padding: 7px 9px 5px !important;
}

.quick-water-month-grid-v2 {
    gap: 5px !important;
}

.quick-water-month-grid-v2 a {
    padding: 7px 3px !important;
}

.quick-water-day-section {
    margin-top: 5px !important;
    padding-top: 6px !important;
}

.quick-water-day-scroll {
    padding-bottom: 0 !important;
}

.quick-water-day-grid {
    gap: 3px !important;
}

.quick-water-day-grid a,
.quick-water-day-grid span {
    height: 25px !important;
}

/* Remove excess bottom padding from the filter
   panel containing the date navigation. */
section:has(> .quick-water-month-nav-v2),
div:has(> .quick-water-month-nav-v2) {
    padding-bottom: 8px !important;
}
</style>


<style id="quick-water-centered-date-style-v1">
/* Center in the entire title row, not merely
   the width of the left-hand heading. */
.top:has(> .quick-water-centered-date-v1) {
    position: relative;
}

.quick-water-centered-date-v1 {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    color: #e7edf6;
    font-size: clamp(19px, 2vw, 27px);
    font-weight: 750;
    letter-spacing: -0.5px;
    line-height: 1.2;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
    pointer-events: none;
}

/* On narrow screens, allow the heading and
   navigation links to retain their own space. */
@media (max-width: 780px) {
    .quick-water-centered-date-v1 {
        position: static;
        transform: none;
        width: 100%;
        text-align: center;
        margin: 8px 0;
        font-size: 20px;
    }

    .top:has(> .quick-water-centered-date-v1) {
        flex-wrap: wrap;
    }
}
</style>


<!-- QUICK WATER SCALE MODAL V1 -->
<dialog id="quick-water-scale-dialog-v1"
        aria-labelledby="quick-water-scale-heading">
    <div class="quick-water-scale-modal-header">
        <strong id="quick-water-scale-heading">
            Graph Scale Settings
        </strong>
        <button type="button" id="quick-water-scale-close-v1"
                aria-label="Close scale settings">×</button>
    </div>

    <p class="quick-water-scale-note">
        Automatic scaling is the default. Apply a custom ruler to use a fixed scale.
        Manual settings stay fixed. Auto Scale adapts to your data.
    </p>

    <div class="quick-water-scale-presets">
        <button type="button" data-fit="tight">Tight Fit</button>
        <button type="button" data-fit="wide">Wide View</button>
        <button type="button" data-fit="zero">Include Zero</button>
    </div>

    <div class="quick-water-scale-fields">
        <label>
            Minimum ($)
            <input type="number"
                   id="quick-water-scale-min-v1"
                   step="1" min="-1000000000" max="1000000000">
        </label>
        <label>
            Maximum ($)
            <input type="number"
                   id="quick-water-scale-max-v1"
                   step="1" min="-1000000000" max="1000000000">
        </label>
    </div>

    <div id="quick-water-scale-error-v1"
         role="alert" hidden></div>

    <p class="quick-water-scale-note">
        Values outside this ruler are clipped visually,
        not removed from your calculations.
    </p>

    <div class="quick-water-scale-actions">
        <button type="button" id="quick-water-scale-reset-v1">
            Auto Scale
        </button>
        <button type="button" id="quick-water-scale-cancel-v1">
            Cancel
        </button>
        <button type="button" id="quick-water-scale-apply-v1">
            Apply Scale
        </button>
    </div>
</dialog>

<style id="quick-water-scale-modal-style-v1">
#quick-water-scale-dialog-v1 {
    width: min(440px, calc(100vw - 30px));
    max-height: 90vh;
    overflow-y: auto;
    margin: auto;
    padding: 22px;
    background: #172538;
    color: #eaf2f8;
    border: 1px solid #42617b;
    border-radius: 13px;
    box-shadow: 0 18px 70px rgba(0,0,0,.6);
}

#quick-water-scale-dialog-v1::backdrop {
    background: rgba(0,0,0,.74);
}

.quick-water-scale-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 19px;
}

#quick-water-scale-close-v1 {
    font-size: 25px;
    border: 0;
    background: transparent;
    color: #b6c9d7;
    cursor: pointer;
}

.quick-water-scale-note {
    color: #aebfce;
    font-size: 12px;
    line-height: 1.6;
    margin: 13px 0;
}

.quick-water-scale-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin: 15px 0;
}

.quick-water-scale-presets button {
    background: #253b51;
    color: #d6e5f0;
    border: 1px solid #3e5b74;
    border-radius: 7px;
    padding: 8px 10px;
    cursor: pointer;
    font-size: 11px;
}

.quick-water-scale-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.quick-water-scale-fields label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    color: #b8cad7;
}

.quick-water-scale-fields input {
    width: 100%;
    box-sizing: border-box;
    color: #e8f5fa;
    background: #101d2d;
    border: 1px solid #466078;
    border-radius: 7px;
    padding: 10px;
    font-size: 15px;
}

.quick-water-scale-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 18px;
}

.quick-water-scale-actions button {
    padding: 10px 13px;
    border: 1px solid #405a70;
    border-radius: 7px;
    color: #e0e9f1;
    background: #273a50;
    cursor: pointer;
}

#quick-water-scale-apply-v1 {
    background: #43bcae;
    border-color: #43bcae;
    color: #09252a;
    font-weight: 800;
}

#quick-water-scale-error-v1 {
    margin-top: 12px;
    color: #ffaaa9;
    font-size: 12px;
}

.quick-water-scale-trigger-v1 {
    position: absolute;
    right: 14px;
    top: 11px;
    z-index: 5;
    background: #253c52;
    border: 1px solid #496782;
    border-radius: 7px;
    padding: 6px 9px;
    color: #aee6df;
    font-size: 15px;
    cursor: pointer;
    line-height: 1;
}

.quick-water-scale-clip-note-v1 {
    position: absolute;
    right: 52px;
    top: 14px;
    color: #eac287;
    font-size: 10px;
    z-index: 4;
}
</style>

<script id="quick-water-scale-modal-script-v1">
(() => {
    const dialog = document.getElementById(
        'quick-water-scale-dialog-v1'
    );
    if (!dialog) return;

    const key = 'quick-water-scale-preference-v2';
    const url = new URL(window.location.href);
    const minKey = 'water_scale_min';
    const maxKey = 'water_scale_max';

    const minInput = document.getElementById(
        'quick-water-scale-min-v1'
    );
    const maxInput = document.getElementById(
        'quick-water-scale-max-v1'
    );
    const error = document.getElementById(
        'quick-water-scale-error-v1'
    );

    function valid(a, b) {
        return Number.isInteger(a) &&
            Number.isInteger(b) &&
            a >= -1000000000 && a <= 1000000000 &&
            b >= -1000000000 && b <= 1000000000 &&
            b > a;
    }

    function readStored() {
        try {
            const saved = JSON.parse(localStorage.getItem(key));
            if (saved && valid(saved.min, saved.max)) {
                return saved;
            }
        } catch (_) {}
        return null;
    }

    function remember(min, max) {
        try {
            localStorage.setItem(
                key, JSON.stringify({min, max})
            );
        } catch (_) {}
    }

    const hasUrlScale =
        url.searchParams.has(minKey) &&
        url.searchParams.has(maxKey);

    const urlMin = Number(url.searchParams.get(minKey));
    const urlMax = Number(url.searchParams.get(maxKey));

    const urlScale = hasUrlScale && valid(urlMin, urlMax)
        ? {min: urlMin, max: urlMax}
        : null;

    const saved = readStored();

    // A saved scale must also reach Laravel, because
    // the graph's coordinates are server-rendered.
    if (!urlScale && saved) {
        url.searchParams.set(minKey, saved.min);
        url.searchParams.set(maxKey, saved.max);
        window.location.replace(url.toString());
        return;
    }

    const scaleState = document.getElementById(
        'quick-water-scale-clip-state-v1'
    );

    const current = urlScale || {
        min: Number(scaleState?.dataset.min ?? 0),
        max: Number(scaleState?.dataset.max ?? 1000)
    };

    if (urlScale) {
        remember(current.min, current.max);
    }

    // Keep preferences on ordinary filter submissions.
    const date = document.querySelector(
        'input[name="water_date"]'
    );
    const filterForm = date?.closest('form');

    if (filterForm && urlScale) {
        for (const [name, value] of [
            [minKey, current.min],
            [maxKey, current.max]
        ]) {
            let hidden = filterForm.querySelector(
                'input[name="' + name + '"]'
            );
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = name;
                filterForm.appendChild(hidden);
            }
            hidden.value = value;
        }
    }

    // Find the actual graph panel using its existing
    // caption rather than relying on a fragile class.
    const heading = Array.from(
        document.querySelectorAll(
            '.water-page section, .water-page div, ' +
            '.water-page h2, .water-page h3, .water-page span'
        )
    ).find(element =>
        element.childElementCount === 0 &&
        element.textContent.trim() ===
            'Account balance over time'
    );

    const panel = heading?.closest('section.panel');

    if (panel) {
        panel.style.position = 'relative';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'quick-water-scale-trigger-v1';
        trigger.title = 'Adjust graph measuring stick';
        trigger.setAttribute(
            'aria-label', 'Graph Scale Settings'
        );
        trigger.textContent = '📏';

        panel.appendChild(trigger);

        trigger.addEventListener('click', () => {
            minInput.value = current.min;
            maxInput.value = current.max;
            error.hidden = true;
            dialog.showModal();
        });

        const clipState = document.getElementById(
            'quick-water-scale-clip-state-v1'
        );

        if (clipState?.dataset.clipped === 'yes') {
            const note = document.createElement('span');
            note.className =
                'quick-water-scale-clip-note-v1';
            note.textContent = 'Some values outside scale';
            panel.appendChild(note);
        }
    }

    function apply(min, max) {
        if (!valid(min, max)) {
            error.textContent =
                'Enter a valid minimum and maximum. ' +
                'The maximum must exceed the minimum.';
            error.hidden = false;
            return;
        }

        remember(min, max);

        const destination = new URL(window.location.href);
        destination.searchParams.set(minKey, min);
        destination.searchParams.set(maxKey, max);
        window.location.assign(destination.toString());
    }

    // QUICK DYNAMIC SCALE PRESETS V3
    dialog.querySelectorAll('[data-fit]').forEach(button => {
        button.addEventListener('click', () => {
            const state = document.getElementById(
                'quick-water-scale-clip-state-v1'
            );

            let low = Number(state?.dataset.dataLow);
            let high = Number(state?.dataset.dataHigh);

            if (!Number.isFinite(low) ||
                !Number.isFinite(high)) {
                error.textContent = 'No plotted values available.';
                error.hidden = false;
                return;
            }

            const mode = button.dataset.fit;
            const span = Math.max(100, high - low);
            const pad = span * (mode === 'wide' ? 0.35 : 0.08);

            low -= pad;
            high += pad;

            if (mode === 'zero') {
                low = Math.min(0, low);
                high = Math.max(0, high);
            }

            const rawStep = Math.max(1, (high - low) / 4);
            const power = Math.pow(
                10, Math.floor(Math.log10(rawStep))
            );

            const step = Math.max(1, power / 2);

            minInput.value = Math.floor(low / step) * step;
            maxInput.value = Math.ceil(high / step) * step;
            error.hidden = true;
        });
    });

    document.getElementById(
        'quick-water-scale-apply-v1'
    ).addEventListener('click', () => {
        apply(Number(minInput.value), Number(maxInput.value));
    });

    document.getElementById(
        'quick-water-scale-reset-v1'
    ).addEventListener('click', () => {
        try {
            localStorage.removeItem(key);
        } catch (_) {}

        const destination = new URL(window.location.href);
        destination.searchParams.delete(minKey);
        destination.searchParams.delete(maxKey);
        window.location.assign(destination.toString());
    });

    for (const id of [
        'quick-water-scale-close-v1',
        'quick-water-scale-cancel-v1'
    ]) {
        document.getElementById(id)
            .addEventListener('click', () => dialog.close());
    }

    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
})();
</script>

</body>
</html>
