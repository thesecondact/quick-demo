<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>quick · Personal Finance</title>
<style>
:root{font-family:ui-sans-serif,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#e7edf6;background:#0c1220;color-scheme:dark}*{box-sizing:border-box}body{margin:0}a{color:inherit;text-decoration:none}button,input,select{font:inherit}button{cursor:pointer}header{height:64px;border-bottom:1px solid #263246;background:#101a2a;display:flex;align-items:center;justify-content:space-between;padding:0 28px;gap:18px}.brand{font-size:25px;font-weight:850;letter-spacing:-1.5px}.brand small{font-size:12px;letter-spacing:0;font-weight:400;color:#90a3be}.header-right{display:flex;align-items:center;gap:16px;color:#adc0d4;font-size:13px}.header-right button{color:#64d6c5;background:transparent;border:0;padding:3px}.shell{display:grid;grid-template-columns:264px minmax(0,1fr);min-height:calc(100vh - 64px)}aside{border-right:1px solid #263246;background:#111b2b;padding:25px 14px}aside h2{font-size:11px;letter-spacing:.12em;color:#8ea4bb;text-transform:uppercase;margin:0 12px 15px}.account-link{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:12px;margin-bottom:5px;border-radius:10px;color:#c9d4e5;font-size:14px}.account-link:hover{background:#243348}.account-link.active{background:#233b50;color:#a7ffef;box-shadow:inset 3px 0 #41c4b0}.account-link span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.account-link strong{font-size:12px;font-variant-numeric:tabular-nums;white-space:nowrap}.side-actions{margin:18px 10px}.content{padding:27px clamp(16px,3vw,40px);min-width:0;max-width:1500px;width:100%;margin:0 auto}.heading{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}.heading h1{font-size:29px;letter-spacing:-.9px;margin:0 0 6px}.muted{color:#91a3ba}.heading p{margin:0;font-size:14px}.totals{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin:24px 0}.metric{background:#172338;border:1px solid #2b3a50;border-radius:13px;padding:19px}.metric .label{font-size:12px;color:#a0b2ca}.metric .number{font-size:27px;font-weight:750;font-variant-numeric:tabular-nums;margin-top:8px}.panel{background:#172338;border:1px solid #2b3a50;border-radius:13px;overflow:hidden}.panel-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;gap:14px;flex-wrap:wrap;border-bottom:1px solid #2b3a50}.panel h2{font-size:18px;margin:0}.tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.search{display:flex;gap:6px}.search input{width:min(240px,42vw)}input,select{background:#101a2a;border:1px solid #3b4b60;border-radius:7px;color:#f0f5fb;padding:9px 10px;min-width:0}.btn{display:inline-block;border:0;border-radius:8px;background:#43bcae;color:#081b1c;font-weight:750;padding:10px 14px}.btn.secondary{background:#273951;color:#dce8f6}.btn.small{font-size:12px;padding:8px 10px}.tablewrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:700px;font-size:14px}th{text-align:left;text-transform:uppercase;letter-spacing:.06em;font-size:11px;color:#9aabc2;background:#152034}td,th{padding:14px 16px;border-bottom:1px solid #29374c}td.money,th.money{text-align:right;font-variant-numeric:tabular-nums}td.actions{text-align:right}.pos{color:#72e4b7}.neg{color:#ffa4b3}.hint{color:#8d9fb5;font-size:12px}.empty{padding:44px 20px;text-align:center;color:#a6b6ca}.delete{background:none;color:#fcb1bb;border:1px solid #6c4b59;border-radius:6px;padding:6px 8px}.pager{padding:10px 18px}.pager nav{font-size:13px}.alert{padding:12px 16px;border-radius:8px;background:#194339;color:#acffe2;margin:0 0 16px}.alert.error{background:#49242c;color:#ffced5}.modal{border:1px solid #38516a;border-radius:16px;background:#172338;color:#edf4fa;max-width:580px;width:calc(100% - 28px);padding:0;box-shadow:0 24px 80px #0009}.modal::backdrop{background:#030810bc}.modal-top{display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #2d4155;padding:19px 22px}.modal-top h2{font-size:20px;margin:0}.modal-body{padding:19px 22px 23px}.modal label{font-size:12px;color:#bacadc;display:block;margin:12px 0 6px}.modal input,.modal select{width:100%}.modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 13px}.modal-close{background:transparent;border:0;color:#bdd0df;font-size:23px}.modal-actions{display:flex;justify-content:flex-end;margin-top:18px;gap:10px}.side-note{font-size:12px;color:#8fa4bd;margin:20px 12px}.no-account{margin-top:22px}.sidebar-balance{color:#96a9c2;font-size:12px;margin:18px 12px 6px}.sidebar-balance strong{color:#e4ebf4;font-size:20px;display:block;margin-top:5px}.quick-actions{display:flex;gap:8px;flex-wrap:wrap}.mobile-label{display:none}@media(max-width:900px){.shell{grid-template-columns:1fr}aside{border-right:0;border-bottom:1px solid #263246;padding:12px 15px}aside h2{display:none}.account-list{display:flex;overflow:auto;gap:7px}.account-link{flex:0 0 auto;margin:0}.side-actions,.sidebar-balance,.side-note{display:none}.content{padding:20px 15px}}@media(max-width:600px){header{padding:0 14px}.header-right .user-name{display:none}.totals{grid-template-columns:1fr}.metric .number{font-size:23px}.modal-grid{grid-template-columns:1fr}.heading h1{font-size:24px}.search input{width:145px}}

.quick-color-toggle {
    background:#273951;
    color:#dce8f6;
    border:1px solid #3b4b60;
    border-radius:7px;
    padding:9px 12px;
    font-size:12px;
    font-weight:650;
    cursor:pointer;
    white-space:nowrap;
}
.quick-color-toggle:hover {
    background:#344a66;
}
.quick-colors-hidden .quick-category-dot {
    display:none !important;
}


/* Full-row category highlighting */
body:not(.quick-colors-hidden) .quick-colored-row > td {
    background-color: color-mix(
        in srgb,
        var(--category-row-color) 35%,
        #172338
    );
}

body.quick-colors-hidden .quick-colored-row > td {
    background-color: transparent;
}

.quick-colored-row > td {
    transition: background-color .15s ease;
}


/* Compact transaction register rows */
.tablewrap table th {
    padding-top: 10px;
    padding-bottom: 10px;
}

.tablewrap table td {
    padding-top: 8px;
    padding-bottom: 8px;
    vertical-align: middle;
}

.quick-colored-row > td {
    padding-top: 8px;
    padding-bottom: 8px;
}

.merchant-line {
    margin-bottom: 2px;
    line-height: 1.1;
}

.merchant-label {
    line-height: 1.1;
}

.bank-description {
    margin-top: 1px;
}

.bank-description summary {
    font-size: 11px;
    line-height: 1.1;
}

.bank-description div {
    margin-top: 2px;
    line-height: 1.15;
}

.tablewrap .hint {
    margin-top: 2px;
    line-height: 1.15;
}
/* End compact transaction register rows */


/* Delete button hover effect */
.tablewrap .delete {
    transition: background-color .15s ease,
                color .15s ease,
                border-color .15s ease;
}

.tablewrap .delete:hover {
    background-color: #c93c50;
    border-color: #c93c50;
    color: #ffffff;
}

.tablewrap .delete:focus-visible {
    outline: 2px solid #ff9daa;
    outline-offset: 2px;
}


/* Bulk transaction selection */
.quick-check-column {
    width:38px;
    min-width:38px;
    text-align:center;
    padding-left:10px !important;
    padding-right:5px !important;
}

.quick-transaction-check,
#quick-select-all {
    width:16px;
    height:16px;
    cursor:pointer;
    accent-color:#43bcae;
}

.quick-delete-selected {
    background:#9d3042;
    border:1px solid #c75062;
    color:#fff;
    border-radius:7px;
    padding:9px 12px;
    font-size:12px;
    font-weight:700;
    white-space:nowrap;
    cursor:pointer;
}

.quick-delete-selected:hover:not(:disabled) {
    background:#db425a;
}

.quick-delete-selected:disabled {
    display:none;
}

.quick-colored-row.quick-selected > td {
    box-shadow:inset 0 1px 0 #65e1cf55,
               inset 0 -1px 0 #65e1cf55;
}

.quick-transaction-check:focus-visible,
#quick-select-all:focus-visible {
    outline:2px solid #9cefe0;
    outline-offset:3px;
}


/* Register row/dropdown color display modes */

/* SHOW COLORS: full colored rows, dark dropdowns */
body:not(.quick-colors-hidden) .quick-colored-row > td {
    background-color: color-mix(
        in srgb,
        var(--category-row-color) 35%,
        #172338
    ) !important;
}

body:not(.quick-colors-hidden) .quick-colored-row .inline-category {
    background-color:#101a2a !important;
    border:1px solid #3b4b60 !important;
    color:#fff !important;
}

/* HIDE COLORS: dark rows, colored dropdowns */
body.quick-colors-hidden .quick-colored-row > td {
    background-color:transparent !important;
}

body.quick-colors-hidden .quick-colored-row .inline-category {
    background-color:color-mix(
        in srgb,
        var(--category-row-color) 40%,
        #101a2a
    ) !important;
    border:1px solid var(--category-row-color) !important;
    color:#fff !important;
}

/* Uncategorized stays neutral */
body.quick-colors-hidden
.quick-colored-row[style*="transparent"] .inline-category {
    background-color:#101a2a !important;
    border-color:#3b4b60 !important;
}

/* Category squares only appear in full-row mode */
body.quick-colors-hidden .quick-category-dot {
    display:none !important;
}

/* Smooth transitions */
.quick-colored-row > td,
.quick-colored-row .inline-category {
    transition:background-color .15s ease,
               border-color .15s ease;
}


/* Prevent an empty table from collapsing the register */
.tablewrap {
    min-height: 120px;
}


/* Fix oversized Laravel pagination arrows */
.pager svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    display: inline-block;
    vertical-align: middle;
}

.pager nav {
    font-size: 12px;
}

.pager nav a,
.pager nav span {
    vertical-align: middle;
}


/* quick-categorize-transaction-amount-v1 */
.quick-categorize-transaction-amount {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    padding:5px 14px;
    margin:10px 0 18px;
    background:#101c30;
    border:1px solid #405574;
    border-radius:7px;
}

.quick-categorize-transaction-amount span {
    color:#b6c5d6;
    font-size:13px;
    font-weight:600;
}

.quick-categorize-transaction-amount strong {
    font-size:21px;
    font-weight:800;
    white-space:nowrap;
    font-variant-numeric:tabular-nums;
}

.quick-categorize-transaction-amount .money-out {
    color:#f19b9b;
}

.quick-categorize-transaction-amount .money-in {
    color:#69d6a0;
}

</style>

<style>
.inline-category {
    background:#101a2a;
    color:#e7edf6;
    border:1px solid #3b4b60;
    border-radius:7px;
    padding:7px 9px;
    min-width:135px;
    max-width:210px;
    font-size:12px;
}
.inline-category:focus {
    outline:2px solid #43bcae;
    outline-offset:2px;
}
.inline-category:disabled { opacity:.6; }
.category-feedback {
    display:block;
    font-size:11px;
    min-height:14px;
    margin-top:3px;
}
.category-feedback.error { color:#ff9dad; }
.category-feedback.saved { color:#72e4b7; }
</style>


<style>
.merchant-line{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}
.merchant-line strong{
    font-size:13px;
}
.merchant-edit{
    background:transparent;
    color:#64d6c5;
    border:0;
    padding:3px 6px;
    font-size:11px;
}
.merchant-editor{
    display:flex;
    gap:6px;
    align-items:center;
    margin:8px 0;
}
.merchant-editor[hidden]{
    display:none;
}
.merchant-input{
    width:min(240px,100%);
    font-size:12px;
}
.merchant-save,.merchant-cancel{
    border:0;
    border-radius:6px;
    padding:8px 10px;
    font-size:11px;
    cursor:pointer;
}
.merchant-save{
    background:#43bcae;
    color:#081b1c;
}
.merchant-cancel{
    background:#273951;
    color:#dce8f6;
}
.bank-description{
    margin-top:5px;
    color:#91a3ba;
    font-size:11px;
}
.bank-description summary{
    cursor:pointer;
}
.bank-description div{
    max-width:520px;
    overflow-wrap:anywhere;
    line-height:1.5;
    padding:7px 0;
}
</style>

<style>
.quick-category-dot {
    display:inline-block;
    width:10px;
    height:10px;
    border-radius:3px;
    vertical-align:middle;
    margin-right:5px;
}
</style>

<style id="quick-remove-category-dots">
.quick-category-dot,
.category-color-dot,
.category-color-indicator {
    display: none !important;
}
</style>


<style id="quick-register-compact-columns">
/* Keep the payee/salad column flexible while amounts stay compact. */
.tablewrap table {
    width: 100%;
}

.tablewrap th.money,
.tablewrap td.money {
    width: 1%;
    min-width: 82px;
    padding-left: 7px;
    padding-right: 7px;
    white-space: nowrap;
}

.tablewrap th:last-child,
.tablewrap td.actions {
    width: 1%;
    padding-left: 5px;
    padding-right: 9px;
    white-space: nowrap;
}

.tablewrap td.actions form {
    margin: 0;
}

.tablewrap .quick-trash-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 5px;
}

.tablewrap th:nth-child(3),
.tablewrap td:nth-child(3) {
    width: auto;
    min-width: 260px;
    padding-left: 10px;
    padding-right: 8px;
}

.tablewrap .quick-register-salad {
    max-width: none;
}
</style>




<style id="quick-register-category-centering">
/* Center the category control in the actual table cell. */
.tablewrap tbody td:has(> .inline-category) {
    vertical-align: middle !important;
}

/* Remove invisible or decorative elements from layout. */
.tablewrap tbody td > .quick-category-dot {
    display: none !important;
}

.tablewrap tbody td > .category-feedback:empty {
    display: none !important;
}

/* Align the button consistently with row text. */
.tablewrap tbody td > .quick-register-category-button {
    display: inline-flex;
    align-items: center;
    vertical-align: middle;
    margin: 0;
    line-height: 1.2;
}
</style>


<style id="quick-register-compact-category-width">
.tablewrap .quick-register-category-button {
    width: 68px;
    min-width: 0;
    max-width: 68px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    padding: 7px 8px;
}
.tablewrap th:nth-last-child(4) {
    width: 86px;
}
</style>


<style id="quick-register-category-auto-width">
/* Category buttons hug their text instead of filling a fixed box. */
.tablewrap .quick-register-category-button {
    box-sizing: border-box !important;
    width: 70px !important;
    min-width: 70px !important;
    max-width: 70px !important;
    padding: 6px 7px !important;
    flex: none !important;
    justify-content: flex-start !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: clip !important;
}

/* Reclaim the wasted category-column space for Salad. */
.tablewrap th:nth-last-child(4) {
    width: 76px !important;
}
</style>


<style id="quick-register-space-allocation">
/* Use the full register width without distributing excess
   space to Account, Category, Out, or In. */
.tablewrap table {
    width: 100%;
    table-layout: fixed;
}

/* Checkbox */
.tablewrap th:nth-child(1) {
    width: 44px;
}

/* Date */
.tablewrap th:nth-child(2) {
    width: 138px;
}

/* Account */
.tablewrap th:nth-last-child(5) {
    width: 85px;
}

/* Category */
.tablewrap th:nth-last-child(4) {
    width: 85px;
}

/* Out and In */
.tablewrap th:nth-last-child(3),
.tablewrap th:nth-last-child(2) {
    width: 82px;
}

/* Trash */
.tablewrap th:last-child {
    width: 42px;
}

/* Salad gets all remaining horizontal space. */
.tablewrap th:nth-child(3),
.tablewrap td:nth-child(3) {
    width: auto;
    min-width: 0;
}

.tablewrap .quick-register-salad {
    width: 100%;
    max-width: none;
    flex-wrap: wrap;
}
</style>

<style id="quick-register-display-mode">
.quick-register-mode-toggle {
    display: inline-flex;
    gap: 2px;
    padding: 3px;
    background: #101a2a;
    border: 1px solid #3b4b60;
    border-radius: 8px;
}
.quick-register-mode-toggle button {
    border: 0;
    border-radius: 5px;
    padding: 6px 11px;
    background: transparent;
    color: #aebed1;
    font-size: 12px;
    font-weight: 700;
}
.quick-register-mode-toggle button[aria-pressed="true"] {
    background: #43bcae;
    color: #081b1c;
}
body.quick-register-nickname-mode .quick-register-salad {
    display: none !important;
}
body.quick-register-salad-mode .merchant-line {
    display: none !important;
}
</style>
<style id="quick-register-salad-style">
.quick-register-salad {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 7px;
    max-width: 560px;
}
.quick-register-salad button {
    border: 1px solid #40506a;
    background: #24354d;
    color: #edf3fa;
    border-radius: 6px;
    padding: 4px 7px;
    font-size: 11px;
    line-height: 1.25;
    cursor: pointer;
}
.quick-register-salad button:hover {
    border-color: #69a9ed;
}
.quick-register-salad button.chosen {
    background: #23635e;
    border-color: #43bcae;
    color: #ffffff;
}
</style>


<style id="quick-register-no-trash-column">
/* The checkbox column handles deletion now. */
.tablewrap th:last-child,
.tablewrap td:last-child {
    padding-right: 12px;
}

/* Give the description/salad column the available space. */
body.quick-register-salad-mode .tablewrap th:nth-child(3),
body.quick-register-salad-mode .tablewrap td:nth-child(3) {
    width: auto;
}
</style>
</head>
<body>
<header><div class="brand">quick <small>personal finance</small></div><div class="header-right"><span class="user-name">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Sign out</button></form></div></header>
<div class="shell">
<aside>
<h2>Accounts</h2>
<div class="account-list">
<a class="account-link {{ $selectedAccount ? '' : 'active' }}" href="{{ route('quick.index') }}"><span>All accounts</span><strong>{{ $accounts->count() }}</strong></a>
@foreach($accounts as $account)
@php($balance = $account->opening_balance_cents + (int)($account->transactions_sum_amount_cents ?? 0))
<a class="account-link {{ $selectedAccount?->id === $account->id ? 'active' : '' }}" href="{{ route('quick.index', ['account' => $account->id]) }}"><span>{{ $account->name }}</span><strong class="{{ $balance < 0 ? 'neg' : '' }}">{{ $balance < 0 ? '−' : '' }}${{ number_format(abs($balance)/100,2) }}</strong></a>
@endforeach
</div>
<div class="side-actions"><button class="btn secondary small" type="button" data-open="accountModal">+ Add account</button></div>
@php($totalBalance = $accounts->sum(fn ($account) => $account->opening_balance_cents + (int)($account->transactions_sum_amount_cents ?? 0)))
<div class="sidebar-balance">Total across accounts<strong>{{ $totalBalance < 0 ? '−' : '' }}${{ number_format(abs($totalBalance)/100, 2) }}</strong></div>
<p class="side-note">Balances reflect opening balances plus recorded transactions. They aren't connected to your bank.</p>
</aside>
<main class="content">
@if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert error"><b>Check the form:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="heading"><div><h1>{{ $selectedAccount?->name ?? 'All accounts' }}</h1>@if($selectedAccount)
<button type="button" class="btn secondary small" data-open="editAccountModal">Edit Account</button>
@endif<p class="muted">{{ $selectedAccount ? ucfirst(str_replace('_',' ', $selectedAccount->type)).' transaction register' : 'Your money, in one place.' }}</p></div><div class="quick-actions"><a class="btn secondary" href="{{ route('quick.import.index') }}">Import CSV</a><a class="btn secondary" href="{{ route('quick.merchant-rules.index') }}">Merchant Rules</a><a class="btn secondary" href="{{ route('quick.budget.index') }}">Budget</a>
<a class="btn secondary" href="{{ route('quick.reports.index') }}">Reports</a>
<a class="btn secondary" href="{{ route('quick.water-level', $selectedAccount ? ['trend_account'=>$selectedAccount->id] : []) }}">Water Level</a>
<a class="btn secondary" href="{{ route('quick.spending.index') }}">Spending</a><button type="button" class="btn secondary" data-open="accountModal">+ Account</button><a class="btn secondary" href="{{ route('quick.categories.index') }}">Categories</a><button type="button" class="btn secondary" data-open="categoryModal">+ Category</button><button type="button" class="btn" data-open="transactionModal" @disabled($accounts->isEmpty())>+ Transaction</button></div></div>
<div class="totals">
@php($currentBalance = $selectedAccount ? ($selectedAccount->opening_balance_cents + (int)($selectedAccount->transactions_sum_amount_cents ?? 0)) : $totalBalance)
<section class="metric"><div class="label">{{ $selectedAccount ? 'Account balance' : 'Combined balance' }}</div><div class="number {{ $currentBalance < 0 ? 'neg' : '' }}">{{ $currentBalance < 0 ? '−' : '' }}${{ number_format(abs($currentBalance)/100,2) }}</div></section>
<section class="metric"><div class="label">Accounts</div><div class="number">{{ $accounts->count() }}</div></section>
<section class="metric"><div class="label">Transactions matching view</div><div class="number">{{ number_format($transactions->total()) }}</div></section>
</div>
<section class="panel"><div class="panel-head"><h2>Transaction register</h2><div class="tools">
<form id="quick-bulk-delete-form"
      method="POST"
      action="{{ route('quick.transactions.bulk-delete') }}">
    @csrf
    @method('DELETE')
    <button type="submit"
            id="quick-delete-selected"
            class="quick-delete-selected"
            disabled>
        Delete Selected (0)
    </button>
</form>
<form class="search" method="GET" action="{{ route('quick.index') }}">
@if($registerYear !== '')
    <input type="hidden" name="year" value="{{ $registerYear }}">
@endif
@if($registerMonth !== '')
    <input type="hidden" name="month" value="{{ $registerMonth }}">
@endif

<div class="quick-register-mode-toggle"
     role="group" aria-label="Transaction display mode">
    <button type="button" data-register-mode="nickname">Nicknames</button>
    <button type="button" data-register-mode="salad">Salad</button>
</div>
<button type="button"
    id="toggle-category-colors"
    class="quick-color-toggle"
    aria-pressed="true">
    Hide Colors
</button>
@if($selectedAccount)<input type="hidden" name="account" value="{{ $selectedAccount->id }}">@endif<input name="q" value="{{ $search }}" placeholder="Search payee or memo" aria-label="Search transactions"><button class="btn secondary small" type="submit">Search</button></form>@if($search !== '')<a class="hint" href="{{ route('quick.index', $selectedAccount ? ['account'=>$selectedAccount->id] : []) }}">Clear</a>@endif</div></div>
@if($accounts->isEmpty())<div class="empty">Start by adding an account. Then you can record transactions.<p><button class="btn" data-open="accountModal">Add your first account</button></p></div>
@else<div class="tablewrap"><table class="quick-register-table"><thead><tr>
<th class="quick-check-column">
    <input type="checkbox"
           id="quick-select-all"
           aria-label="Select all visible transactions">
</th>
<th class="quick-col-date">Date</th><th class="quick-col-payee">Payee / memo</th>@unless($selectedAccount)<th class="quick-col-account">Account</th>@endunless<th class="quick-col-category">Category</th><th class="money quick-col-out">Out</th><th class="money quick-col-in">In</th></tr></thead><tbody>
@forelse($transactions as $transaction)
<tr class="quick-colored-row"
    style="--category-row-color: {{ $transaction->category?->color ?? 'transparent' }};">
<td class="quick-check-column">
    <input type="checkbox"
           class="quick-transaction-check"
           name="transaction_ids[]"
           value="{{ $transaction->id }}"
           form="quick-bulk-delete-form"
           aria-label="Select transaction {{ $transaction->id }}">
</td>
<td style="white-space:nowrap">{{ $transaction->posted_on->format('M j, Y') }}</td><td>
<div class="merchant-line">
    <strong class="merchant-label">{{ $transaction->display_merchant }}</strong>
    <button type="button" class="merchant-edit"
        aria-label="Edit merchant name"
        data-edit-merchant>Edit</button>
</div>

<div class="merchant-editor" hidden
     data-url="{{ route('quick.transactions.merchant', $transaction) }}">
    <input class="merchant-input" maxlength="180"
           value="{{ $transaction->display_merchant }}"
           aria-label="Merchant name">
    <button type="button" class="merchant-save">Save</button>
    <button type="button" class="merchant-cancel">Cancel</button>
</div>

<span class="bank-description" hidden>{{ $transaction->payee }}</span>
<div class="quick-register-salad"
     aria-label="Bank description keywords"></div>

@if($transaction->memo)<div class="hint">{{ $transaction->memo }}</div>@endif</td>@unless($selectedAccount)<td>{{ $transaction->account->name }}</td>@endunless<td>
<span class="quick-category-dot"
     style="background:{{ $transaction->category?->color ?? 'transparent' }}"
     aria-hidden="true"></span>
<select class="inline-category"
        aria-label="Category for {{ $transaction->payee }}"
        data-url="{{ route('quick.transactions.category', $transaction) }}"
        data-original="{{ $transaction->category_id ?? '' }}">
    <option value="">Uncategorized</option>
    @foreach($categories as $category)
    <option value="{{ $category->id }}" data-color="{{ $category->color }}"
        @selected($transaction->category_id === $category->id)>
        {{ $category->name }}
    </option>
    @endforeach
</select>
<span class="category-feedback" aria-live="polite"></span>
</td>

<td class="money neg" data-transaction-amount-cents="{{ $transaction->amount_cents }}"
    data-spending-class="{{ \App\Support\QuickSpending::classification($transaction, $spendingDefaults) }}">{{ $transaction->amount_cents < 0 ? '$'.number_format(abs($transaction->amount_cents)/100,2) : '—' }}</td><td class="money pos">{{ $transaction->amount_cents > 0 ? '$'.number_format($transaction->amount_cents/100,2) : '—' }}</td></tr>
@empty<tr><td colspan="{{ $selectedAccount ? 6 : 7 }}" class="empty">No transactions match this view.</td></tr>@endforelse
</tbody></table></div><div class="pager">@include('quick.partials.pagination')</div>@endif
</section>
</main></div>

@if($selectedAccount)
<dialog class="modal" id="editAccountModal">
    <div class="modal-top">
        <h2>Edit Account</h2>
        <button class="modal-close" type="button" data-close aria-label="Close">×</button>
    </div>

    <form class="modal-body" method="POST"
          action="{{ route('quick.accounts.update', $selectedAccount) }}">
        @csrf
        @method('PATCH')

        <label for="edit_account_name">Account name</label>
        <input id="edit_account_name" name="name"
               maxlength="100" required
               value="{{ $selectedAccount->name }}">

        <label for="edit_account_type">Account type</label>
        <select id="edit_account_type" name="type">
            @foreach([
                'checking' => 'Checking',
                'savings' => 'Savings',
                'credit_card' => 'Credit card',
                'cash' => 'Cash',
                'other' => 'Other'
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected($selectedAccount->type === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <label for="edit_opening_balance">Beginning balance ($)</label>
        <input id="edit_opening_balance"
               name="opening_balance"
               inputmode="decimal"
               required
               value="{{ number_format($selectedAccount->opening_balance_cents / 100, 2, '.', '') }}">

        <p class="hint" id="quick-opening-balance-hint">
            This is the balance before your earliest recorded transaction.
        </p>

        <hr>

        <h3>Reconcile to Date</h3>

        <label for="checkpoint_date">Checkpoint date</label>
        <input id="checkpoint_date"
               name="checkpoint_date"
               type="date"
               max="{{ now()->toDateString() }}">

        <label for="checkpoint_balance">Bank balance at end of that day ($)</label>
        <input id="checkpoint_balance"
               name="checkpoint_balance"
               inputmode="decimal"
               placeholder="0.00">

        <p class="hint">
            Optional. Enter your bank's posted closing balance for
            the selected date. Quick will calculate the beginning
            balance using only transactions dated on or before that day.
            Later transactions will remain unchanged.
        </p>

        <div class="modal-actions">
            <button class="btn secondary" type="button" data-close>
                Cancel
            </button>
            <button class="btn" type="submit">
                Save Changes
            </button>
        </div>
    </form>
</dialog>
@endif

<dialog class="modal" id="accountModal"><div class="modal-top"><h2>Add account</h2><button class="modal-close" type="button" data-close aria-label="Close">×</button></div><form class="modal-body" method="POST" action="{{ route('quick.accounts.store') }}">@csrf<label for="account_name">Account name</label><input id="account_name" name="name" maxlength="100" required placeholder="Checking" value="{{ old('name') }}"><label for="account_type">Type</label><select id="account_type" name="type"><option value="checking">Checking</option><option value="savings">Savings</option><option value="credit_card">Credit card</option><option value="cash">Cash</option><option value="other">Other</option></select><label for="opening_balance">Current starting balance ($)</label><input id="opening_balance" name="opening_balance" inputmode="decimal" value="0.00" required><p class="hint">Use a negative balance for an outstanding credit-card balance.</p><div class="modal-actions"><button class="btn secondary" type="button" data-close>Cancel</button><button class="btn" type="submit">Add account</button></div></form></dialog>
<dialog class="modal" id="categoryModal"><div class="modal-top"><h2>Add category</h2><button class="modal-close" type="button" data-close aria-label="Close">×</button></div><form class="modal-body" method="POST" action="{{ route('quick.categories.store') }}">@csrf<label for="category_name">Category name</label><input id="category_name" name="name" maxlength="100" required placeholder="Groceries"><div class="modal-actions"><button class="btn secondary" type="button" data-close>Cancel</button><button class="btn" type="submit">Add category</button></div></form></dialog>
<dialog class="modal" id="transactionModal"><div class="modal-top"><h2>New transaction</h2><button class="modal-close" type="button" data-close aria-label="Close">×</button></div><form class="modal-body" method="POST" action="{{ route('quick.transactions.store') }}">@csrf<label for="account_id">Account</label><select id="account_id" name="account_id" required><option value="">Choose account</option>@foreach($accounts as $account)<option value="{{ $account->id }}" @selected((string)old('account_id', $selectedAccount?->id) === (string)$account->id)>{{ $account->name }}</option>@endforeach</select><div class="modal-grid"><div><label for="posted_on">Date</label><input id="posted_on" type="date" name="posted_on" value="{{ old('posted_on', now()->toDateString()) }}" required></div><div><label for="direction">Money movement</label><select id="direction" name="direction"><option value="out">Money out</option><option value="in" @selected(old('direction') === 'in')>Money in</option></select></div></div><label for="payee">Payee / description</label><input id="payee" name="payee" maxlength="180" placeholder="Grocery store" value="{{ old('payee') }}" required><div class="modal-grid"><div><label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">Uncategorized</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select></div><div><label for="amount">Amount ($)</label><input id="amount" name="amount" placeholder="25.99" inputmode="decimal" value="{{ old('amount') }}" required></div></div><label for="memo">Memo (optional)</label><input id="memo" name="memo" maxlength="2000" value="{{ old('memo') }}" placeholder="Optional note"><div class="modal-actions"><button type="button" class="btn secondary" data-close>Cancel</button><button class="btn" type="submit">Save transaction</button></div></form></dialog>
<script>
document.querySelectorAll('[data-open]').forEach(button=>button.addEventListener('click',()=>document.getElementById(button.dataset.open)?.showModal()));
document.querySelectorAll('[data-close]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog')?.close()));
document.querySelectorAll('dialog').forEach(dialog=>dialog.addEventListener('click',event=>{if(event.target===dialog)dialog.close()}));
</script>

<script>
document.querySelectorAll('.inline-category').forEach(select => {
    select.addEventListener('change', async () => {
        const previous = select.dataset.original;
        const selected = select.value;
        const feedback = select.nextElementSibling;

        select.disabled = true;
        feedback.textContent = 'Saving...';
        feedback.className = 'category-feedback';

        try {
            const response = await fetch(select.dataset.url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                },
                body: JSON.stringify({
                    category_id: selected || null
                })
            });

            if (!response.ok) {
                throw new Error('Could not save category');
            }

            select.dataset.original = selected;

            const result = await response.json();

            if (result.match_count > 0 && result.match_phrase) {
                const categoryName =
                    select.selectedOptions[0]?.textContent.trim() || 'this category';

                const count = result.match_count;
                const confirmed = confirm(
                    `Found ${count} other uncategorized transaction` +
                    `${count === 1 ? '' : 's'} matching "${result.match_phrase}".\n\n` +
                    `Apply "${categoryName}" to those transactions and ` +
                    `remember this merchant for future imports?\n\n` +
                    `Cancel keeps the change on this transaction only.`
                );

                if (confirmed) {
                    const applyUrl =
                        @json(url('/quick/transactions')) +
                        '/' + result.transaction_id + '/apply-matches';

                    const applyResponse = await fetch(applyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        body: JSON.stringify({
                            category_id: selected,
                            match_phrase: result.match_phrase
                        })
                    });

                    if (!applyResponse.ok) {
                        throw new Error('Could not apply matching categories');
                    }

                    location.reload();
                    return;
                }
            }

            feedback.textContent = 'Saved';
            feedback.className = 'category-feedback saved';

        } catch (error) {
            select.value = previous;
            feedback.textContent = 'Save failed';
            feedback.className = 'category-feedback error';
        } finally {
            select.disabled = false;
        }
    });
});
</script>


<script id="merchant-save-handler">
document.querySelectorAll('[data-edit-merchant]').forEach(button => {
    const cell = button.closest('td');
    const editor = cell.querySelector('.merchant-editor');
    const input = editor.querySelector('.merchant-input');
    const label = cell.querySelector('.merchant-label');
    const save = editor.querySelector('.merchant-save');
    const cancel = editor.querySelector('.merchant-cancel');

    button.addEventListener('click', () => {
        editor.hidden = false;
        input.focus();
        input.select();
    });

    cancel.addEventListener('click', () => {
        input.value = label.textContent.trim();
        editor.hidden = true;
    });

    save.addEventListener('click', async () => {
        save.disabled = true;
        const oldLabel = label.textContent.trim();
        save.textContent = 'Saving...';

        try {
            const response = await fetch(editor.dataset.url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                },
                body: JSON.stringify({
                    merchant_name: input.value.trim()
                })
            });

            if (!response.ok) {
                throw new Error('Merchant save failed');
            }

            const data = await response.json();

            label.textContent = data.merchant_name;
            input.value = data.merchant_name;
            editor.hidden = true;
        } catch (error) {
            label.textContent = oldLabel;
            alert('Could not save merchant name.');
        } finally {
            save.disabled = false;
            save.textContent = 'Save';
        }
    });
});
</script>

<script>
document.querySelectorAll('.inline-category').forEach(select => {
    const dot = select.parentElement.querySelector('.quick-category-dot');
    if (!dot) return;
    select.addEventListener('change', () => {
        dot.style.background =
            select.selectedOptions[0]?.dataset.color || 'transparent';
    });
});
</script>

<script id="quick-color-toggle-script">
(() => {
    const button = document.getElementById('toggle-category-colors');
    if (!button) return;

    const storageKey = 'quick-show-category-colors';

    let visible = true;

    try {
        visible = localStorage.getItem(storageKey) !== 'false';
    } catch (error) {
        // Browser storage might be unavailable.
    }

    function render() {
        document.body.classList.toggle(
            'quick-colors-hidden', !visible
        );

        button.textContent = visible ? 'Hide Colors' : 'Show Colors';
        button.setAttribute('aria-pressed', String(visible));
    }

    button.addEventListener('click', () => {
        visible = !visible;

        try {
            localStorage.setItem(storageKey, String(visible));
        } catch (error) {}

        render();
    });

    render();
})();
</script>


<script id="quick-category-row-highlighting">
document.querySelectorAll('.inline-category').forEach(select => {
    select.addEventListener('change', () => {
        const row = select.closest('.quick-colored-row');
        if (!row) return;

        const color = select.selectedOptions[0]?.dataset.color
            || 'transparent';

        row.style.setProperty('--category-row-color', color);
    });
});
</script>


<script id="quick-bulk-delete-selection">
(() => {
    const boxes = [
        ...document.querySelectorAll('.quick-transaction-check')
    ];

    const selectAll = document.getElementById('quick-select-all');
    const button = document.getElementById('quick-delete-selected');
    const form = document.getElementById('quick-bulk-delete-form');

    if (!selectAll || !button || !form) return;

    let lastIndex = null;

    function render() {
        const selected = boxes.filter(box => box.checked).length;

        button.disabled = selected === 0;
        button.textContent = `Delete Selected (${selected})`;

        selectAll.checked =
            boxes.length > 0 && selected === boxes.length;

        selectAll.indeterminate =
            selected > 0 && selected < boxes.length;

        boxes.forEach(box => {
            box.closest('tr').classList.toggle(
                'quick-selected',
                box.checked
            );
        });
    }

    boxes.forEach((box, index) => {
        box.addEventListener('click', event => {
            if (event.shiftKey && lastIndex !== null) {
                const first = Math.min(index, lastIndex);
                const last = Math.max(index, lastIndex);
                const state = box.checked;

                for (let i = first; i <= last; i++) {
                    boxes[i].checked = state;
                }
            }

            lastIndex = index;
            render();
        });
    });

    selectAll.addEventListener('change', () => {
        boxes.forEach(box => box.checked = selectAll.checked);
        lastIndex = null;
        render();
    });

    form.addEventListener('submit', event => {
        const count = boxes.filter(box => box.checked).length;

        if (!count || !confirm(
            `Permanently delete ${count} selected transaction` +
            `${count === 1 ? '' : 's'}?\n\n` +
            `This cannot be undone.\n\n` +
            `Categories, merchant rules, and accounts will be preserved.`
        )) {
            event.preventDefault();
        }
    });

    render();
})();
</script>


<script id="quick-live-register-filter">
(() => {
    const register = document.querySelector('.tablewrap');
    if (!register) return;

    const table = register.querySelector('table');
    if (!table) return;

    const input = document.querySelector(
        '#quick-register-search-input'
    );
    if (!input) return;

    const rows = Array.from(
        table.querySelectorAll('tbody tr.quick-colored-row')
    );

    const counter = document.querySelector(
        '[data-quick-transaction-count]'
    );

    // Make search descriptive and turn off browser autocomplete.
    input.placeholder = 'Filter transactions...';
    input.autocomplete = 'off';

    function filter() {
        const query = input.value.toLocaleLowerCase().trim();
        const terms = query.split(/\s+/).filter(Boolean);

        let visible = 0;

        for (const row of rows) {
            const merchant = row.querySelector('.merchant-label')
                ?.textContent || '';

            const bank = row.querySelector('.bank-description')
                ?.textContent || '';

            const account = row.cells[
                document.querySelector(
                    'th'
                ) ? 0 : 0
            ]?.textContent || '';

            const category = row.querySelector('.inline-category')
                ?.selectedOptions[0]?.textContent || '';

            const text = [
                merchant,
                bank,
                account,
                category,
                row.textContent
            ].join(' ').toLocaleLowerCase();

            const matches = terms.every(term =>
                text.includes(term)
            );

            row.hidden = !matches;
            row.style.display = matches ? '' : 'none';

            if (matches) visible++;
        }

        if (counter) {
            counter.textContent = visible;
        }
    }

    input.addEventListener('input', filter);

    // Escape clears the filter without reloading.
    input.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            input.value = '';
            filter();
        }
    });

    filter();
})();
</script>


<style id="quick-register-smart-style">
.inline-category { display:none !important; }
.quick-register-category-button {
    background:#101a2a;
    color:#e7edf6;
    border:1px solid #3b4b60;
    border-radius:7px;
    padding:7px 10px;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    min-width:105px;
    text-align:left;
}
.quick-register-category-button:hover { border-color:#43bcae; }
body.quick-colors-hidden .quick-colored-row
.quick-register-category-button[data-color]:not([data-color=""]) {
    background:color-mix(in srgb,var(--category-row-color) 40%,#101a2a);
    border-color:var(--category-row-color);
}
.quick-register-smart-backdrop {
    position:fixed;
    inset:0;
    z-index:99999;
    background:rgba(0,0,0,.75);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}
.quick-register-smart-dialog {
    background:#18263e;
    color:#e7edf6;
    width:min(540px,95vw);
    max-height:90vh;
    overflow:auto;
    border:1px solid #405574;
    border-radius:12px;
    padding:17px;
    box-shadow:0 20px 70px #0009;
    font-size:13px;
}
.quick-register-smart-dialog h2 { margin:0 0 9px; font-size:17px; }
.quick-register-smart-dialog p { color:#bac8db; font-size:12px; }
.quick-register-smart-dialog strong { display:block; margin:17px 0 9px; }
.quick-register-smart-grid {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
}
.quick-register-smart-grid button {
    background:#253751;
    color:white;
    border:1px solid #465c7a;
    border-radius:5px;
    padding:6px 9px;
    cursor:pointer;
    font-size:12px;
}
.quick-register-smart-grid button.chosen {
    background:#176b65;
    border-color:#58cbbf;
}
.quick-register-smart-dialog label {
    display:block;
    margin:13px 0 6px;
    font-weight:600;
}
.quick-register-smart-dialog input {
    width:100%;
    box-sizing:border-box;
    background:#101c30;
    color:white;
    border:1px solid #405574;
    border-radius:5px;
    padding:9px;
}
.quick-register-smart-actions {
    display:flex;
    justify-content:flex-end;
    gap:9px;
    margin-top:20px;
}
.quick-register-smart-actions button {
    padding:9px 15px;
    border:0;
    border-radius:6px;
    cursor:pointer;
    background:#43bcae;
    color:#081c24;
    font-weight:700;
}
.quick-register-smart-actions button.secondary {
    background:#2b405e;
    color:white;
}
</style>
@include('quick.partials.smart-categorizer')


<script id="quick-register-display-controller">
(() => {
    const buttons = [...document.querySelectorAll('[data-register-mode]')];
    if (!buttons.length) return;

    const storageKey = 'quick-register-display-mode';
    let savedMode = 'nickname';

    try {
        const stored = localStorage.getItem(storageKey);
        if (stored === 'nickname' || stored === 'salad') {
            savedMode = stored;
        }
    } catch (_) {}

    function setMode(mode) {
        if (mode !== 'nickname' && mode !== 'salad') return;

        document.body.classList.toggle(
            'quick-register-nickname-mode', mode === 'nickname'
        );
        document.body.classList.toggle(
            'quick-register-salad-mode', mode === 'salad'
        );

        buttons.forEach(button => {
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.registerMode === mode)
            );
        });

        try {
            localStorage.setItem(storageKey, mode);
        } catch (_) {}
    }

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            setMode(button.dataset.registerMode);
        });
    });

    setMode(savedMode);
})();
</script>


<script id="quick-merchant-enter-to-save-v1">
document.querySelectorAll('.merchant-editor').forEach(editor => {
    const input = editor.querySelector('.merchant-input');
    const save = editor.querySelector('.merchant-save');
    const cancel = editor.querySelector('.merchant-cancel');

    if (!input || !save || !cancel) return;

    input.addEventListener('keydown', event => {
        if (event.isComposing) return;

        if (event.key === 'Enter') {
            event.preventDefault();
            save.click();
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            cancel.click();
        }
    });
});
</script>


<!-- quick-register-live-apply-v2 -->
<style>
.quick-register-catch-toast {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 99999;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    gap: 12px;
    width: 395px;
    max-width: calc(100vw - 32px);
    min-height: 83px;
    padding: 12px;
    border-radius: 11px;
    background: #213a55;
    border: 1px solid #43bcae;
    box-shadow: 0 12px 30px #0008;
    color: #e7edf6;
}
.quick-register-catch-number {
    flex: 0 0 76px;
    text-align: center;
    font-size: 60px;
    font-weight: 850;
    line-height: 1;
    color: #5ee0d1;
    font-variant-numeric: tabular-nums;
}
.quick-register-catch-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
}
.quick-register-catch-content > strong {
    font-size: 14px;
}
.quick-register-catch-content small {
    color: #aec7db;
}
.quick-register-catch-toast > button {
    margin: 0 !important;
    padding: 4px !important;
    background: transparent !important;
    border: 0;
    color: #b8cddd;
    font-size: 20px;
}
</style>


<!-- quick-register-search-below-header-v1 -->
<style>
.quick-register-search-row {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    box-sizing: border-box;
    padding: 11px 20px;
    border-bottom: 1px solid #29374c;
}

.quick-register-search-row input {
    flex: 1;
    min-width: 0;
    width: 100%;
    margin: 0;
    padding: 10px 14px;
    background: #101a2a;
    color: #e7edf6;
    border: 1px solid #3b4b60;
    border-radius: 8px;
    font-size: 13px;
}

.quick-register-search-row input:focus {
    outline: none;
    border-color: #43bcae;
}

.quick-register-search-clear {
    background: transparent !important;
    color: #abc4d6 !important;
    border: 0 !important;
    padding: 5px 9px !important;
    margin: 0 !important;
    font-size: 20px;
}

.quick-register-search-count {
    color: #abc4d6;
    font-size: 12px;
    white-space: nowrap;
}

.quick-register-search-row .btn {
    margin: 0 !important;
}
</style>

<script id="quick-register-search-layout">
(() => {
    function initialize() {
        const register = document.querySelector('.tablewrap');
        const form = document.querySelector('form.search');
        if (!register || !form) return;

        if (document.getElementById(
            'quick-register-search-row'
        )) return;

        const input = form.querySelector('input[name="q"]');
        const button = form.querySelector(
            'button[type="submit"]'
        );

        if (!input || !button) return;

        // Preserve the original form for server-side searching,
        // including any selected account filter.
        form.id = 'quick-register-search-form';

        const row = document.createElement('div');
        row.id = 'quick-register-search-row';
        row.className = 'quick-register-search-row';

        input.id = 'quick-register-search-input';
        input.placeholder = 'Search transactions...';
        input.autocomplete = 'off';
        input.setAttribute(
            'form', 'quick-register-search-form'
        );

        button.setAttribute(
            'form', 'quick-register-search-form'
        );

        const clear = document.createElement('button');
        clear.type = 'button';
        clear.className = 'quick-register-search-clear';
        clear.textContent = '×';
        clear.title = 'Clear search';
        clear.setAttribute('aria-label', 'Clear search');

        const count = document.createElement('span');
        count.className = 'quick-register-search-count';

        row.append(input, clear, button, count);

        // Immediately above the transaction table.
        register.before(row);

        const rows = [
            ...register.querySelectorAll(
                'tbody tr.quick-colored-row'
            )
        ];

        function updateSearch() {
            const terms = input.value.toLocaleLowerCase()
                .trim().split(/\s+/).filter(Boolean);

            let visible = 0;

            rows.forEach(transaction => {
                const merchant = transaction.querySelector(
                    '.merchant-label'
                )?.textContent || '';

                const original = transaction.querySelector(
                    '.bank-description'
                )?.textContent || '';

                const category = transaction.querySelector(
                    '.inline-category'
                )?.selectedOptions[0]?.textContent || '';

                const haystack = [
                    merchant,
                    original,
                    category,
                    transaction.textContent
                ].join(' ').toLocaleLowerCase();

                const matches = terms.every(term =>
                    haystack.includes(term)
                );

                transaction.hidden = !matches;
                transaction.style.display =
                    matches ? '' : 'none';

                if (matches) visible++;
            });

            count.textContent = terms.length
                ? `${visible} of ${rows.length} shown`
                : `${rows.length} shown`;

            clear.hidden = !input.value;

            const dashboardCount = document.querySelector(
                '[data-quick-transaction-count]'
            );
            if (dashboardCount) {
                dashboardCount.textContent = visible;
            }
        }

        // Replace only the previous live-filter listeners
        // by replacing the input with a clean clone.
        const fresh = input.cloneNode(true);
        input.replaceWith(fresh);

        fresh.addEventListener('input', () => {
            const terms = fresh.value.toLocaleLowerCase()
                .trim().split(/\s+/).filter(Boolean);

            let visible = 0;

            rows.forEach(transaction => {
                const text = [
                    transaction.querySelector(
                        '.merchant-label'
                    )?.textContent || '',
                    transaction.querySelector(
                        '.bank-description'
                    )?.textContent || '',
                    transaction.querySelector(
                        '.inline-category'
                    )?.selectedOptions[0]?.textContent || '',
                    transaction.textContent
                ].join(' ').toLocaleLowerCase();

                const matches = terms.every(term =>
                    text.includes(term)
                );

                transaction.hidden = !matches;
                transaction.style.display =
                    matches ? '' : 'none';

                if (matches) visible++;
            });

            count.textContent = terms.length
                ? `${visible} of ${rows.length} shown`
                : `${rows.length} shown`;

            clear.hidden = !fresh.value;

            const dashboardCount = document.querySelector(
                '[data-quick-transaction-count]'
            );
            if (dashboardCount) {
                dashboardCount.textContent = visible;
            }
        });

        clear.addEventListener('click', () => {
            fresh.value = '';
            fresh.dispatchEvent(new Event('input'));
            fresh.focus();
        });

        fresh.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                fresh.value = '';
                fresh.dispatchEvent(new Event('input'));
            }
        });

        fresh.dispatchEvent(new Event('input'));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
</script>


<!-- quick-global-live-search-v1 -->
<style>
.quick-register-search-count.quick-search-loading {
    color: #5ee0d1;
}
</style>

<script id="quick-global-live-search">
(() => {
    function initialize() {
        const form = document.querySelector('form.search');
        const field = document.getElementById(
            'quick-register-search-input'
        );
        const counter = document.querySelector(
            '.quick-register-search-count'
        );

        if (!form || !field || !counter) return;


        // quick-register-category-filter-v1
        const searchRow = document.getElementById(
            'quick-register-search-row'
        );

        const categoryFilter = document.createElement('select');
        categoryFilter.id = 'quick-register-category-filter';
        categoryFilter.setAttribute(
            'aria-label', 'Filter transactions by category'
        );

        const availableCategories = @json(
            $categories->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values()
        );

        const choices = [
            { value: '', label: 'All Categories' },
            { value: 'uncategorized', label: 'Uncategorized' },
            ...availableCategories
                .sort((a, b) => a.name.localeCompare(b.name))
                .map(item => ({
                    value: String(item.id),
                    label: item.name
                }))
        ];

        choices.forEach(choice => {
            const option = document.createElement('option');
            option.value = choice.value;
            option.textContent = choice.label;
            categoryFilter.appendChild(option);
        });

        const currentUrl = new URL(window.location.href);
        categoryFilter.value =
            currentUrl.searchParams.get('category') || '';

        if (searchRow) {
            const searchButton = searchRow.querySelector(
                'button[type="submit"]'
            );

            if (searchButton) {
                searchButton.before(categoryFilter);
            } else {
                searchRow.appendChild(categoryFilter);
            }
        }

        // Include this filter in regular Search submissions too.
        categoryFilter.setAttribute(
            'form', 'quick-register-search-form'
        );
        categoryFilter.name = 'category';

        // Replace the old local-only search listeners.
        const input = field.cloneNode(true);
        field.replaceWith(input);

        const clear = document.querySelector(
            '.quick-register-search-clear'
        );

        const oldLocalSearch = document.getElementById(
            'quick-live-register-filter'
        );

        // Reinitialize interactions on rows received from Laravel.
        // These scripts already exist in Quick and are reused here.
        function initializeRegisterRows() {
            const scripts = [
                'merchant-save-handler',
                'quick-register-smart-categorizer',
                'quick-category-row-highlighting',
                'quick-merchant-enter-to-save-v1'
            ];

            scripts.forEach(id => {
                const source = document.getElementById(id);
                if (!source) return;

                try {
                    (new Function(source.textContent))();
                } catch (error) {
                    console.error(
                        'Could not initialize ' + id, error
                    );
                }
            });

            // Restore the selected Nicknames / Salad view.
            let mode = 'nickname';

            try {
                mode = localStorage.getItem(
                    'quick-register-display-mode'
                ) || 'nickname';
            } catch (_) {}

            const modeButton = document.querySelector(
                `[data-register-mode="${mode}"]`
            );

            modeButton?.click();

            // New rows need their checkbox selection handlers.
            const selectionScript = document.getElementById(
                'quick-bulk-delete-selection'
            );

            if (selectionScript) {
                try {
                    (new Function(
                        selectionScript.textContent
                    ))();
                } catch (error) {
                    console.error(
                        'Could not initialize selections',
                        error
                    );
                }
            }
        }

        let timer = null;
        let controller = null;
        let sequence = 0;

        const delay = 350;

        function buildUrl() {
            const url = new URL(
                form.action, window.location.origin
            );

            const value = input.value.trim();

            if (value) {
                url.searchParams.set('q', value);
            } else {
                url.searchParams.delete('q');
            }

            const account = form.querySelector(
                'input[name="account"]'
            );

            if (account?.value) {
                url.searchParams.set(
                    'account', account.value
                );
            }

            // Apply category filtering across the entire database.
            if (categoryFilter.value) {
                url.searchParams.set(
                    'category', categoryFilter.value
                );
            } else {
                url.searchParams.delete('category');
            }

            // A fresh search starts at the first page.
            url.searchParams.delete('page');

            return url;
        }

        function setStatus(text, loading = false) {
            counter.textContent = text;
            counter.classList.toggle(
                'quick-search-loading', loading
            );
        }

        async function searchAll() {
            const current = ++sequence;

            if (controller) controller.abort();

            controller = new AbortController();

            const url = buildUrl();

            setStatus('Searching...', true);

            try {
                const response = await fetch(url.toString(), {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'text/html',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(
                        'Search returned HTTP ' + response.status
                    );
                }

                const html = await response.text();

                if (current !== sequence) return;

                const parsed = new DOMParser()
                    .parseFromString(html, 'text/html');

                const freshRegister = parsed.querySelector(
                    '.tablewrap'
                );

                const register = document.querySelector(
                    '.tablewrap'
                );

                if (!freshRegister || !register) {
                    throw new Error(
                        'Could not find transaction results.'
                    );
                }

                // Replace only the results, not the dashboard
                // toolbar or search field.
                register.innerHTML = freshRegister.innerHTML;

                const currentPager = document.querySelector(
                    '.pager'
                );

                const freshPager = parsed.querySelector(
                    '.pager'
                );

                if (currentPager && freshPager) {
                    currentPager.innerHTML =
                        freshPager.innerHTML;
                }

                initializeRegisterRows();

                const rows = register.querySelectorAll(
                    'tbody tr.quick-colored-row'
                );

                const matches = parsed.querySelector(
                    '[data-quick-transaction-count]'
                );

                const total = matches
                    ? matches.textContent.trim()
                    : String(rows.length);

                setStatus(
                    `${rows.length} displayed · ${total} matching`
                );

                // Keep the URL consistent with the displayed search.
                window.history.replaceState(
                    null, '', url.pathname + url.search
                );

                const dashboardCount = document.querySelector(
                    '[data-quick-transaction-count]'
                );

                if (dashboardCount) {
                    dashboardCount.textContent = total;
                }

            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Live search failed:', error);
                setStatus('Search failed — press Search');
            }
        }

        function scheduleSearch() {
            clearTimeout(timer);

            // Stop any obsolete request as soon as the query changes.
            sequence++;
            if (controller) controller.abort();

            setStatus('Typing...', true);

            timer = setTimeout(searchAll, delay);
        }

        input.addEventListener('input', scheduleSearch);

        categoryFilter.addEventListener('change', () => {
            scheduleSearch();
        });

        input.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                input.value = '';
                scheduleSearch();
            }
        });

        if (clear) {
            // Replace the existing clear-button listeners.
            const cleanClear = clear.cloneNode(true);
            clear.replaceWith(cleanClear);

            cleanClear.addEventListener('click', () => {
                input.value = '';
                scheduleSearch();
                input.focus();
            });
        }

        // Keep the existing Search button usable.
        // Typing alone now searches the whole database.
        const currentRows = document.querySelectorAll(
            '.tablewrap tbody tr.quick-colored-row'
        ).length;

        setStatus(`${currentRows} displayed`);

        // This is a diagnostic marker, useful in Chrome Console.
        window.quickGlobalSearchReady = true;
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded', initialize
        );
    } else {
        initialize();
    }
})();
</script>


<!-- quick-register-category-filter-v1 -->
<style>
#quick-register-category-filter {
    flex: 0 0 200px;
    width: 200px;
    max-width: 100%;
    margin: 0;
    padding: 10px 12px;
    border: 1px solid #3b4b60;
    border-radius: 8px;
    background: #101a2a;
    color: #e7edf6;
    font-size: 13px;
    cursor: pointer;
}

#quick-register-category-filter:focus {
    outline: none;
    border-color: #43bcae;
}

@media (max-width: 750px) {
    #quick-register-search-row {
        flex-wrap: wrap;
    }

    #quick-register-category-filter {
        flex: 1 1 180px;
        width: auto;
    }
}
</style>


<style>
/* QUICK REGISTER COLUMN FIX V3 */

.tablewrap table.quick-register-table {
    width:100% !important;
    table-layout:fixed !important;
    min-width:700px !important;
}

.tablewrap .quick-register-table th.quick-check-column {
    width:44px !important;
}

.tablewrap .quick-register-table th.quick-col-date {
    width:130px !important;
}

.tablewrap .quick-register-table th.quick-col-payee {
    width:auto !important;
    min-width:0 !important;
    max-width:none !important;
}

.tablewrap .quick-register-table th.quick-col-account {
    width:85px !important;
}

.tablewrap .quick-register-table th.quick-col-category {
    width:90px !important;
}

.tablewrap .quick-register-table th.quick-col-out,
.tablewrap .quick-register-table th.quick-col-in {
    width:90px !important;
    min-width:0 !important;
    padding-left:7px !important;
    padding-right:12px !important;
}

.tablewrap .quick-register-table td.money {
    width:auto !important;
    min-width:0 !important;
    padding-left:7px !important;
    padding-right:12px !important;
    white-space:nowrap !important;
}

.tablewrap .quick-register-table td:nth-child(3) {
    width:auto !important;
    min-width:0 !important;
    max-width:none !important;
}

.tablewrap .quick-register-table .quick-register-salad {
    width:100% !important;
    max-width:none !important;
    margin-top:0 !important;
    flex-wrap:wrap !important;
    align-items:center;
}
</style>


<style>
/* QUICK RECONCILIATION UI V2 */

#edit_opening_balance[readonly] {
    background:#202c3c !important;
    color:#8295ac !important;
    border-color:#34445a !important;
    cursor:not-allowed;
    opacity:.65;
}

#quick-opening-balance-hint.auto-calculated {
    color:#65dac8;
    font-weight:600;
}

#checkpoint_balance {
    border-color:#43bcae;
}

#checkpoint_balance:focus {
    outline:2px solid #43bcae;
    outline-offset:2px;
}
</style>

<script>
(() => {
    const opening = document.getElementById(
        'edit_opening_balance'
    );

    const date = document.getElementById(
        'checkpoint_date'
    );

    const balance = document.getElementById(
        'checkpoint_balance'
    );

    const hint = document.getElementById(
        'quick-opening-balance-hint'
    );

    if (!opening || !date || !balance || !hint) return;

    const originalOpening = opening.defaultValue;

    function updateReconciliation() {
        const hasDate = date.value.trim() !== '';
        const hasBalance = balance.value.trim() !== '';
        const reconciling = hasDate || hasBalance;

        if (reconciling) {

            // Preserve a valid submitted value for the controller.
            // The reconciliation calculation will override it.
            opening.value = originalOpening;
            opening.readOnly = true;
            opening.required = false;

            date.required = true;
            balance.required = true;

            hint.textContent =
                'Automatically recalculated from your bank balance below.';

            hint.classList.add('auto-calculated');

        } else {

            opening.readOnly = false;
            opening.required = true;

            date.required = false;
            balance.required = false;

            hint.textContent =
                'This is the balance before your earliest recorded transaction.';

            hint.classList.remove('auto-calculated');
        }
    }

    [date, balance].forEach(field => {
        field.addEventListener('input', updateReconciliation);
        field.addEventListener('change', updateReconciliation);
    });

    opening.form.addEventListener(
        'submit', updateReconciliation
    );

    updateReconciliation();
})();
</script>


<!-- QUICK USUAL SALAD BADGE V1 -->
<!-- QUICK EXCLUDE SALAD BADGE V2 -->
<style id="quick-spending-register-badges-v2">
.quick-usual-salad-badge,
.quick-excluded-salad-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    padding: 3px 7px;
    margin: 2px 3px;
    font-size: 11px;
    font-weight: 800;
    line-height: 1.2;
    white-space: nowrap;
    vertical-align: middle;
}

.quick-usual-salad-badge {
    background: #f0d34a !important;
    color: #26200b !important;
    border: 1px solid #f7df78;
}

.quick-excluded-salad-badge {
    background: #a83b45 !important;
    color: #ffffff !important;
    border: 1px solid #e16b73;
}
</style>

<script id="quick-spending-register-badges-v2">
(() => {
    // Keep the original Usual behavior while also
    // showing Exclude for excluded transactions.

    function refreshSpendingBadges() {
        document.querySelectorAll(
            'td[data-spending-class]'
        ).forEach(amountCell => {

            const row = amountCell.closest('tr');
            if (!row) return;

            const cells = row.querySelectorAll('td');

            const payee = row.querySelector(
                '.quick-col-payee'
            ) || cells[2];

            if (!payee) return;

            const classification =
                amountCell.dataset.spendingClass;

            const isExpense = Number(
                amountCell.dataset.transactionAmountCents
            ) < 0;

            const target = !isExpense
                ? null
                : classification === 'usual'
                    ? 'usual'
                    : classification === 'excluded'
                        ? 'excluded'
                        : null;

            const definitions = {
                usual: {
                    className: 'quick-usual-salad-badge',
                    text: 'Usual',
                    title: 'Included in usual spending estimates for Water Level'
                },
                excluded: {
                    className: 'quick-excluded-salad-badge',
                    text: 'Exclude',
                    title: 'Excluded from usual spending estimates'
                }
            };

            // Remove badges that no longer match the
            // transaction's effective classification.
            for (const [type, definition] of
                Object.entries(definitions)) {

                if (type === target) continue;

                payee.querySelectorAll(
                    '.' + definition.className
                ).forEach(badge => badge.remove());
            }

            if (!target) return;

            const definition = definitions[target];

            // Never duplicate a badge.
            if (payee.querySelector(
                '.' + definition.className
            )) return;

            const badge = document.createElement('span');

            badge.className = definition.className;
            badge.textContent = definition.text;
            badge.title = definition.title;

            // Match existing inline Usual badge placement:
            // immediately after the last merchant word chip.
            const wordChips = Array.from(
                payee.querySelectorAll('button')
            ).filter(el =>
                el.getClientRects().length > 0
            );

            const lastChip = wordChips[
                wordChips.length - 1
            ];

            if (lastChip) {
                lastChip.after(badge);
            } else {
                payee.appendChild(badge);
            }
        });
    }

    function initialize() {
        refreshSpendingBadges();

        // The existing live-sync code updates
        // data-spending-class after classification
        // changes. Watch those same attributes.
        const observer = new MutationObserver(
            refreshSpendingBadges
        );

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['data-spending-class']
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded', initialize, {once: true}
        );
    } else {
        initialize();
    }
})();
</script>


<!-- QUICK USUAL LIVE SYNC V1 -->
<script id="quick-usual-live-sync-v1">
(() => {
    // Merchant-default saves may affect many transactions.
    // Reload their authoritative effective classifications
    // without reloading the page or changing saved data.

    let pending = null;
    let inFlight = false;
    let needsAnotherPass = false;
    const ownChanges = new Set();

    function registerCells(root) {
        return Array.from(
            root.querySelectorAll('td[data-spending-class]')
        );
    }

    function rowIdentity(cell) {
        const row = cell.closest('tr');
        if (!row) return null;

        // Transaction update URLs provide a stable ID
        // when they are present in the register markup.
        const candidate = Array.from(
            row.querySelectorAll('[data-url], [action]')
        ).map(el =>
            el.dataset.url || el.getAttribute('action') || ''
        ).find(url =>
            /\/transactions\/[0-9]+(?:\/|$|\?)/.test(url)
        );

        if (candidate) {
            const match = candidate.match(
                /\/transactions\/([0-9]+)(?:\/|$|\?)/
            );
            if (match) return 'id:' + match[1];
        }

        // Safe fallback for older markup: date and exact
        // amount, but only when unique in BOTH documents.
        const cells = row.querySelectorAll('td');
        const date = cells[1]?.textContent.trim() || '';
        const amount = cell.dataset.transactionAmountCents;

        if (!date || amount === undefined) return null;
        return 'date-amount:' + date + ':' + amount;
    }

    async function synchronize() {
        if (inFlight) {
            needsAnotherPass = true;
            return;
        }

        inFlight = true;

        try {
            const url = new URL(window.location.href);
            const response = await fetch(url.toString(), {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const html = await response.text();
            const fresh = new DOMParser().parseFromString(
                html, 'text/html'
            );

            const liveCells = registerCells(document);
            const freshCells = registerCells(fresh);

            function group(cells) {
                const result = new Map();

                cells.forEach(cell => {
                    const key = rowIdentity(cell);
                    if (!key) return;

                    if (!result.has(key)) result.set(key, []);
                    result.get(key).push(cell);
                });

                return result;
            }

            const liveGroups = group(liveCells);
            const freshGroups = group(freshCells);

            let changed = 0;

            for (const [key, liveMatches] of liveGroups) {
                const freshMatches = freshGroups.get(key);

                // Do not guess when duplicate rows cannot
                // be distinguished safely.
                if (
                    liveMatches.length !== 1 ||
                    !freshMatches ||
                    freshMatches.length !== 1
                ) continue;

                const live = liveMatches[0];
                const next = freshMatches[0].dataset.spendingClass;

                if (!next || live.dataset.spendingClass === next) {
                    continue;
                }

                ownChanges.add(live);
                live.dataset.spendingClass = next;
                changed++;
            }

            if (changed) {
                console.info(
                    'Quick: synchronized ' + changed +
                    ' additional spending classifications.'
                );
            }
        } catch (error) {
            console.warn(
                'Quick: live spending badge sync failed',
                error
            );
        } finally {
            inFlight = false;

            if (needsAnotherPass) {
                needsAnotherPass = false;
                schedule();
            }
        }
    }

    function schedule() {
        if (pending !== null) clearTimeout(pending);

        pending = setTimeout(() => {
            pending = null;
            synchronize();
        }, 180);
    }

    function initialize() {
        const observer = new MutationObserver(records => {
            let externalChange = false;

            for (const record of records) {
                const element = record.target;

                if (ownChanges.has(element)) {
                    ownChanges.delete(element);
                    continue;
                }

                externalChange = true;
            }

            if (externalChange) schedule();
        });

        observer.observe(document.body, {
            subtree: true,
            attributes: true,
            attributeFilter: ['data-spending-class']
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded', initialize, {once: true}
        );
    } else {
        initialize();
    }
})();
</script>


<!-- QUICK SPENDING CLASSIFICATION FEEDBACK V1 -->
<style>
#quick-spending-feedback-toast {
    position: fixed;
    right: 20px;
    bottom: 115px;
    z-index: 99999;
    max-width: 380px;
    min-width: 260px;
    padding: 14px 18px;
    background: #173c40;
    border: 1px solid #52cabb;
    border-radius: 12px;
    color: #eafffb;
    box-shadow: 0 8px 28px #0006;
    font-family: inherit;
}
#quick-spending-feedback-toast strong {
    display: block;
    color: #65dac8;
    font-size: 14px;
    margin-bottom: 5px;
}
#quick-spending-feedback-toast span {
    display: block;
    font-size: 12px;
    line-height: 1.5;
}
</style>

<script id="quick-spending-feedback-v1">
(() => {
    const labels = {
        usual: "Usual",
        extra: "Unusual",
        excluded: "Excluded",
        unclassified: "Not set"
    };

    let timer = null;
    let hideTimer = null;
    const changes = new Map();

    function notify(title, message) {
        let toast = document.getElementById(
            "quick-spending-feedback-toast"
        );

        if (!toast) {
            toast = document.createElement("div");
            toast.id = "quick-spending-feedback-toast";
            toast.setAttribute("role", "status");
            toast.setAttribute("aria-live", "polite");
            document.body.appendChild(toast);
        }

        toast.replaceChildren();

        const heading = document.createElement("strong");
        heading.textContent = "✓ " + title;

        const detail = document.createElement("span");
        detail.textContent = message;

        toast.append(heading, detail);
        toast.hidden = false;

        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            toast.hidden = true;
        }, 6500);
    }

    function report() {
        timer = null;

        const counts = new Map();

        for (const [, change] of changes) {
            if (change.before === change.after) continue;

            counts.set(
                change.after,
                (counts.get(change.after) || 0) + 1
            );
        }

        changes.clear();

        if (!counts.size) return;

        const entries = [...counts.entries()];
        const total = entries.reduce(
            (sum, [, count]) => sum + count, 0
        );

        if (entries.length === 1) {
            const [classification, count] = entries[0];
            const name = labels[classification] ||
                classification;

            notify(
                name + " spending updated",
                count + " visible " +
                (count === 1 ? "transaction" : "transactions") +
                " now marked " + name + "."
            );
        } else {
            notify(
                "Spending classifications updated",
                total + " visible transactions updated."
            );
        }
    }

    function initialize() {
        const observer = new MutationObserver(records => {
            let found = false;

            for (const record of records) {
                const cell = record.target;

                if (!(cell instanceof HTMLElement)) continue;

                if (!cell.matches(
                    "td[data-spending-class]"
                )) continue;

                const before = record.oldValue;
                const after = cell.dataset.spendingClass;

                if (!after || before === after) continue;

                const row = cell.closest("tr");
                if (!row) continue;

                const previous = changes.get(row);

                changes.set(row, {
                    before: previous ? previous.before : before,
                    after: after
                });

                found = true;
            }

            if (!found) return;

            clearTimeout(timer);
            timer = setTimeout(report, 500);
        });

        observer.observe(document.body, {
            subtree: true,
            attributes: true,
            attributeOldValue: true,
            attributeFilter: ["data-spending-class"]
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded", initialize, {once: true}
        );
    } else {
        initialize();
    }
})();
</script>


<!-- QUICK EXCLUDED THIS ONE ONLY V1 -->
<script id="quick-excluded-one-only-v1">
(() => {
    // QUICK EXCLUDED CHECKBOX V2
    // The checkbox is located inside the categorization
    // modal, rather than by a specific label structure.

    function isVisible(element) {
        return !!(
            element &&
            element.getClientRects().length
        );
    }

    function findCheckbox() {
        const inputs = Array.from(
            document.querySelectorAll(
                'input[type="checkbox"]'
            )
        );

        for (const input of inputs) {
            if (!isVisible(input)) continue;

            const labels = Array.from(
                input.labels || []
            ).map(label => label.textContent.trim());

            if (labels.some(text =>
                text.includes('This one only')
            )) {
                return input;
            }

            let ancestor = input.parentElement;

            for (let depth = 0;
                 ancestor && depth < 3;
                 depth++, ancestor = ancestor.parentElement) {

                const text = (
                    ancestor.innerText || ''
                ).trim();

                if (
                    text.includes('This one only') &&
                    text.length < 220
                ) {
                    return input;
                }
            }
        }

        return null;
    }

    function selectOneOnly() {
        const checkbox = findCheckbox();

        if (!checkbox) {
            console.warn(
                '[Quick] This one only checkbox not found.'
            );
            return;
        }

        if (checkbox.disabled || checkbox.checked) {
            return;
        }

        // A real click invokes any existing handlers
        // that maintain the checkbox's application state.
        checkbox.click();

        // Support implementations listening for change.
        if (!checkbox.checked) {
            const setter = Object.getOwnPropertyDescriptor(
                HTMLInputElement.prototype,
                'checked'
            )?.set;

            if (setter) {
                setter.call(checkbox, true);
            } else {
                checkbox.checked = true;
            }

            checkbox.dispatchEvent(
                new Event('change', {bubbles: true})
            );
        }
    }

    document.addEventListener('click', event => {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const control = target.closest(
            'button, [role="button"], label'
        );

        if (!control) return;

        if (
            control.textContent.trim()
                .replace(/\s+/g, ' ')
                !== 'Excluded'
        ) {
            return;
        }

        // Only act when the Categorize Transaction
        // modal is actually open.
        const modalHeading = Array.from(
            document.querySelectorAll(
                'h1, h2, h3, h4, strong'
            )
        ).find(element =>
            isVisible(element) &&
            element.textContent.trim() ===
                'Categorize Transaction'
        );

        if (!modalHeading) return;

        // Let the original Excluded handler finish first.
        setTimeout(selectOneOnly, 0);

        // Catch modals that update their inputs shortly
        // after the classification selection.
        setTimeout(selectOneOnly, 60);

    }, true);
})();
</script>

</body>
</html>
