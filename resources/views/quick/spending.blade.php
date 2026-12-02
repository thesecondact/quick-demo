<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quick — Usual vs. Unusual</title>
<style>
:root{color-scheme:dark;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#0d1626;color:#e7edf6}
*{box-sizing:border-box}
body{margin:0}
main{max-width:1450px;margin:auto;padding:24px}
a{color:#65dac8;text-decoration:none}
nav{display:flex;gap:20px;flex-wrap:wrap}
h1{margin-bottom:5px}
h2{margin-top:0;font-size:19px}
.muted{color:#a6b9cc;font-size:13px}
.panel{background:#162338;border:1px solid #293b53;border-radius:12px;padding:20px;margin:18px 0}
.filters,.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;align-items:end}
label{display:block;color:#b4c6d6;font-size:12px;margin-bottom:6px}
input,select,button{font:inherit;background:#101a2a;color:#e7edf6;border:1px solid #3b4b60;border-radius:7px;padding:9px;max-width:100%}
button{cursor:pointer;background:#43bcae;color:#0d1626;font-weight:700}
.metric{background:#1b2c42;border-radius:10px;padding:18px}
.value{font-size:28px;font-weight:750;margin-top:8px}
.graph-row{display:grid;grid-template-columns:85px minmax(0,1fr) 100px;gap:12px;align-items:center;margin:14px 0}
.track{display:flex;height:26px;background:#101a2a;border-radius:6px;overflow:hidden}
.segment{height:100%}
table{width:100%;border-collapse:collapse}
td,th{padding:10px;border-bottom:1px solid #293b53;text-align:left}
.right{text-align:right;font-variant-numeric:tabular-nums}
.scroll{overflow-x:auto}
.status{color:#65dac8}
</style>
</head>
<body>
<main>
<nav>
<a href="{{ route('quick.index') }}">← Transactions</a>
<a href="{{ route('quick.reports.index') }}">Reports</a>
<a href="{{ route('quick.budget.index') }}">Budget</a>
</nav>

<h1>Usual vs. Unusual Spending</h1>
<p class="muted">Separate your normal cost of living from additional spending.</p>

@if(session('status'))
<p class="status">{{ session('status') }}</p>
@endif

@foreach($errors->all() as $error)
<p style="color:#ff9b9b">{{ $error }}</p>
@endforeach

@php
$money = fn($cents) => '$'.number_format($cents/100,2);
$spendingLabel = fn($class) => match($class) {
    'extra' => 'Unusual',
    'unclassified' => 'Not set',
    default => ucfirst($class),
};

@endphp

<section class="panel">
<form method="GET" class="filters">
<div>
<label>Ending month</label>
<input type="month" name="month" value="{{ $month->format('Y-m') }}">
</div>
<div>
<label>Months to compare</label>
<input type="number" name="months" min="1" max="60" value="{{ $count }}">
</div>
<div>
<label>Account</label>
<select name="account">
<option value="">All accounts</option>
@foreach($accounts as $account)
<option value="{{ $account->id }}" @selected($accountId === (string)$account->id)>
{{ $account->name }}
</option>
@endforeach
</select>
</div>
<button>Update Report</button>
</form>
</section>

<h2>{{ $month->format('F Y') }}</h2>
<div class="cards">
@foreach(['usual','extra','unclassified','excluded','total'] as $class)
<div class="metric">
<div class="muted">{{ $class === 'total' ? 'Total spending' : $spendingLabel($class) }}</div>
<div class="value" style="color:{{ $colors[$class] ?? '#e7edf6' }}">
{{ $money($selected[$class]) }}
</div>
</div>
@endforeach
</div>

<section class="panel">
<h2>Monthly spending comparison</h2>

@foreach(['usual','extra','unclassified'] as $class)
<span style="color:{{ $colors[$class] }};margin-right:18px">
● {{ $spendingLabel($class) }}
</span>
@endforeach

<?php
    $spendingPeak = max(100, $maximum);
    $rawStep = $spendingPeak / 5;
    $magnitude = pow(10, floor(log10($rawStep)));
    $normalizedStep = $rawStep / $magnitude;

    $spendingStep = (
        $normalizedStep <= 1 ? 1 :
        ($normalizedStep <= 2 ? 2 :
        ($normalizedStep <= 2.5 ? 2.5 :
        ($normalizedStep <= 5 ? 5 : 10)))
    ) * $magnitude;

    $spendingStep = max(1, $spendingStep);
    $spendingCeiling = ceil(
        $spendingPeak / $spendingStep
    ) * $spendingStep;
?>

<div class="graph-row">
    <div></div>
    <div style="position:relative;height:24px">
        @for($tick=0; $tick <= $spendingCeiling; $tick += $spendingStep)
            <span style="position:absolute;
                left:{{ 100*$tick/$spendingCeiling }}%;
                transform:translateX(-50%);
                font-size:11px;color:#a6b9cc;
                white-space:nowrap">
                ${{ number_format($tick/100, $spendingStep < 100 ? 2 : 0) }}
            </span>
        @endfor
    </div>
    <div></div>
</div>

@foreach($rows as $row)
<div class="graph-row">
<a href="{{ route('quick.spending.index', [
'month'=>$row['key'],'months'=>$count,'account'=>$accountId
]) }}">{{ $row['label'] }}</a>
<div class="track">
@foreach(['usual','extra','unclassified'] as $class)
<div class="segment"
style="width:{{ 100*$row[$class]/$spendingCeiling }}%;background:{{ $colors[$class] }}"
title="{{ $spendingLabel($class) }}: {{ $money($row[$class]) }}">
</div>
@endforeach
</div>
<div class="right">{{ $money($row['total']) }}</div>
</div>
@endforeach

<div class="scroll">
<table>
<thead><tr>
<th>Month</th>
@foreach(['usual','extra','unclassified','excluded','total'] as $class)
<th class="right">{{ $spendingLabel($class) }}</th>
@endforeach
</tr></thead>
<tbody>
@foreach($rows as $row)
<tr>
<td>{{ $row['label'] }}</td>
@foreach(['usual','extra','unclassified','excluded','total'] as $class)
<td class="right" style="color:{{ $colors[$class] ?? '#e7edf6' }}">
{{ $money($row[$class]) }}
</td>
@endforeach
</tr>
@endforeach
</tbody>
</table>
</div>
<p class="muted">
Based on imported withdrawals. Excluded transactions do not count
toward spending. Refunds are not automatically netted against expenses.
Months with no imported transactions may have incomplete history.
</p>
</section>

<section class="panel" id="merchant-defaults">
<h2>Remember a merchant</h2>
<p class="muted">
Set a default for past and future transactions sharing this merchant
nickname. Individual classifications always take priority.
</p>
<form method="POST" action="{{ route('quick.spending.default') }}" class="filters">
@csrf
<div>
<label>Merchant nickname</label>
<input name="merchant_name" list="merchants"
value="{{ $merchant }}" maxlength="180" required>
<datalist id="merchants">
@foreach($merchants as $name)
<option value="{{ $name }}">
@endforeach
</datalist>
</div>
<div>
<label>Default classification</label>
<select name="classification">
@foreach(['usual','extra','unclassified','excluded','inherit'] as $class)
<option value="{{ $class }}"
@selected($defaults->get(\App\Support\QuickSpending::key($merchant)) === $class)>
{{ $class === 'inherit' ? 'Remove default' : $spendingLabel($class) }}
</option>
@endforeach
</select>
</div>
<button>Remember Merchant</button>
</form>

<div class="scroll">
<table>
@foreach($savedDefaults as $rule)
<tr>
<td>{{ $rule->merchant_name }}</td>
<td style="color:{{ $colors[$rule->classification] ?? '#e7edf6' }}">
{{ $spendingLabel($rule->classification) }}
</td>
<td>
<form method="POST" action="{{ route('quick.spending.default') }}">
@csrf
<input type="hidden" name="merchant_name" value="{{ $rule->merchant_name }}">
<input type="hidden" name="classification" value="inherit">
<button type="submit">Remove</button>
</form>
</td>
</tr>
@endforeach
</table>
</div>
</section>

<section class="panel">
<h2>{{ $month->format('F Y') }} — Expense Details</h2>
<div class="scroll">
<table>
<thead><tr>
<th>Date</th><th>Merchant</th><th>Category</th>
<th>Classification</th><th class="right">Amount</th>
</tr></thead>
<tbody>
@forelse($details as $transaction)
@php
$class = \App\Support\QuickSpending::classification($transaction,$defaults);
@endphp
<tr>
<td>{{ $transaction->posted_on->format('M j') }}</td>
<td>
<a href="{{ route('quick.spending.index',[
'month'=>$month->format('Y-m'),
'months'=>$count,
'account'=>$accountId,
'merchant'=>$transaction->display_merchant
]) }}#merchant-defaults">
{{ $transaction->display_merchant }}
</a>
</td>
<td>{{ $transaction->category?->name ?? 'Uncategorized' }}</td>
<td>
<form method="POST" action="{{ route('quick.spending.update',$transaction) }}">
@csrf
@method('PATCH')
<select name="classification" onchange="this.form.requestSubmit()"
style="color:{{ $colors[$class] }}">
<option value="inherit" @selected($transaction->spending_class === null)>
{{ $spendingLabel($class) }} (default)
</option>
@foreach(['usual','extra','unclassified','excluded'] as $option)
<option value="{{ $option }}" @selected($transaction->spending_class === $option)>
{{ $spendingLabel($option) }}
</option>
@endforeach
</select>
</form>
</td>
<td class="right">{{ $money(abs($transaction->amount_cents)) }}</td>
</tr>
@empty
<tr><td colspan="5">No recorded expenses for this month.</td></tr>
@endforelse
</tbody>
</table>
</div>
</section>
</main>
</body>
</html>
