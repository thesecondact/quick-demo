<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quick {{ ucfirst($detail) }} Report — {{ $rangeLabel }}</title>
<style>
* { box-sizing: border-box; }
body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
    background: #f1f4f7;
    color: #172435;
    margin: 0;
    font-size: 12px;
    line-height: 1.4;
}
.toolbar {
    position: sticky;
    top: 0;
    background: #15243a;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    padding: 12px;
    z-index: 5;
}
.toolbar a, .toolbar button {
    background: #243d56;
    color: white;
    border: 0;
    border-radius: 7px;
    padding: 9px 14px;
    font: inherit;
    font-weight: 650;
    cursor: pointer;
    text-decoration: none;
}
.toolbar button { background: #43bcae; color: #071d25; }
.sheet {
    background: white;
    width: min(100%, 900px);
    margin: 25px auto;
    padding: 34px 42px;
    box-shadow: 0 4px 22px #0002;
}
.head { display: flex; justify-content: space-between; gap: 15px; }
.logo { font-size: 28px; font-weight: 850; letter-spacing: -2px; }
.subtitle { font-size: 11px; color: #63748a; text-transform: uppercase; }
.heading-right { text-align: right; }
h1 { font-size: 21px; margin: 18px 0 5px; }
h2 {
    font-size: 15px;
    margin: 25px 0 10px;
    border-bottom: 1px solid #ccd5df;
    padding-bottom: 6px;
}
.filters { color: #596b7f; margin-bottom: 19px; }
.metrics {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 12px;
    border-top: 2px solid #192f44;
    border-bottom: 1px solid #ccd5df;
    padding: 14px 0;
}
.metric-label { color: #57697b; font-size: 11px; }
.metric-value { font-size: 22px; font-weight: 750; }
table { width: 100%; border-collapse: collapse; }
th, td {
    padding: 7px 8px;
    text-align: left;
    border-bottom: 1px solid #dce2e9;
    vertical-align: top;
}
th {
    color: #4d6075;
    background: #eef2f5;
    font-size: 11px;
}
.right { text-align: right; white-space: nowrap; }
.summary-columns {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 22px;
}
.muted { color: #64748b; }
.note {
    font-size: 10px;
    color: #64748b;
    border-top: 1px solid #ccd5df;
    padding-top: 9px;
    margin-top: 25px;
}
tr { break-inside: avoid; page-break-inside: avoid; }
h2 { break-after: avoid; page-break-after: avoid; }
@media(max-width:650px) {
    .sheet { padding: 18px; margin: 0; }
    .summary-columns { grid-template-columns: 1fr; }
    .metric-value { font-size: 17px; }
}
@page { size: letter portrait; margin: 0.55in; }
@media print {
    html, body { background: white !important; color: #111; }
    .toolbar { display: none !important; }
    .sheet {
        width: auto;
        max-width: none;
        box-shadow: none;
        padding: 0;
        margin: 0;
    }
    .summary-columns { gap: 16px; }
    thead { display: table-header-group; }
    .note { break-inside: avoid; }
    a { color: inherit; text-decoration: none; }
}
</style>
</head>
<body>
<nav class="toolbar">
    <a href="{{ route('quick.reports.index', request()->only([
        'month', 'account', 'category', 'merchant'
    ])) }}">← Back to Reports</a>
    <button type="button" onclick="window.print()">Print / Save as PDF</button>
</nav>
<main class="sheet">
    <div class="head">
        <div>
            <div class="logo">quick</div>
            <div class="subtitle">Personal Finance · {{ ucfirst($detail) }} Report</div>
        </div>
        <div class="heading-right">
            <strong>{{ $rangeLabel }}</strong>
            <div class="muted">{{ $accountName }}</div>
        </div>
    </div>

    <h1>{{ ucfirst($detail) }} Financial Report</h1>
    <div class="filters">
        Category: {{ $categoryName }}
        · Merchant: {{ $merchantFilter ?: 'All merchants' }}
        · Period: {{ $rangeLabel }}
    </div>

    <div class="metrics">
        <div>
            <div class="metric-label">Money Out</div>
            <div class="metric-value">{{ $money($totalOut) }}</div>
        </div>
        <div>
            <div class="metric-label">Money In</div>
            <div class="metric-value">{{ $money($totalIn) }}</div>
        </div>
        <div>
            <div class="metric-label">Net Cash Flow</div>
            <div class="metric-value">
                {{ $net < 0 ? '−' : '+' }}{{ $money($net) }}
            </div>
        </div>
    </div>

    <div class="summary-columns">
        <section>
            <h2>Spending by Category</h2>
            <table>
                <thead><tr><th>Category</th><th class="right">Amount</th></tr></thead>
                <tbody>
                    @forelse($categories as $item)
                        <tr>
                            <td>{{ $item['name'] }} <span class="muted">({{ $item['count'] }})</span></td>
                            <td class="right">{{ $money($item['cents']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">No spending found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <section>
            <h2>Spending by Merchant</h2>
            <table>
                <thead><tr><th>Merchant</th><th class="right">Amount</th></tr></thead>
                <tbody>
                    @forelse($merchants as $item)
                        <tr>
                            <td>{{ $item['name'] }} <span class="muted">({{ $item['count'] }})</span></td>
                            <td class="right">{{ $money($item['cents']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">No merchants found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section>
        <h2>12-Month Cash Flow Comparison</h2>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th class="right">Money In</th>
                    <th class="right">Money Out</th>
                    <th class="right">Net</th>
                </tr>
            </thead>
            <tbody>
                @foreach($months as $item)
                <tr>
                    <td>{{ $item['label'] }}</td>
                    <td class="right">{{ $money($item['in']) }}</td>
                    <td class="right">{{ $money($item['out']) }}</td>
                    <td class="right">
                        {{ $item['net'] < 0 ? '−' : '+' }}
                        {{ $money($item['net']) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    @if($detail === 'detailed')
        <section>
            <h2>Individual Transactions — {{ $rangeLabel }}
                ({{ $transactions->count() }})</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Merchant</th>
                        <th>Category</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->posted_on->format('M j, Y') }}</td>
                        <td>{{ $transaction->display_merchant }}</td>
                        <td>{{ $transaction->category?->name ?? 'Uncategorized' }}</td>
                        <td class="right">
                            {{ $transaction->amount_cents < 0 ? '−' : '+' }}
                            {{ $money($transaction->amount_cents) }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4">No matching transactions.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endif

    <div class="note">
        Generated {{ now()->format('M j, Y g:i A') }} · Quick Personal Finance
        <br>
        Reporting currently treats negative amounts as money out and positive
        amounts as money in. Internal transfers, refunds, and reimbursements
        are not automatically distinguished from expenses or income.
    </div>
</main>
</body>
</html>
