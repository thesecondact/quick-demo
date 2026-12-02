<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Budget · Quick</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#0b1422;color:#e8eef7;font-family:system-ui,-apple-system,sans-serif}
header{height:64px;background:#101a2a;border-bottom:1px solid #263246;display:flex;align-items:center;justify-content:space-between;padding:0 28px}
.brand{font-size:25px;font-weight:800;letter-spacing:-1px}
.brand small{font-size:12px;font-weight:400;color:#94a8c0;letter-spacing:0}
a{color:#c4d8f7;text-decoration:none}
main{max-width:1450px;margin:0 auto;padding:27px 32px 60px}
.heading{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px}
h1{margin:0 0 5px;font-size:29px}
.muted{color:#9badc5;font-size:13px;margin:0}
.month-nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.month-title{font-weight:650;min-width:145px;text-align:center}
.btn,button{background:#293b53;color:#eef4fb;border:1px solid #40536b;border-radius:8px;padding:9px 13px;font:inherit;font-size:13px;cursor:pointer}
.btn:hover,button:hover{background:#38536e}
.metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:20px}
.metric,.panel{background:#142136;border:1px solid #2a3a50;border-radius:12px}
.metric{padding:20px}
.metric .label{font-size:12px;color:#a3b6cd;margin-bottom:8px}
.metric .number{font-size:29px;font-weight:750;font-variant-numeric:tabular-nums}
.positive{color:#72d7a5}.negative{color:#ee9292}
.panel{overflow:hidden}
.panel-head{padding:18px 20px;border-bottom:1px solid #2b3a50}
.panel-head h2{font-size:18px;margin:0 0 5px}
.budget-row{display:grid;grid-template-columns:minmax(150px,1fr) minmax(190px,2fr) 120px 180px;gap:18px;align-items:center;padding:16px 20px;border-bottom:1px solid #29384d}
.category{display:flex;align-items:center;gap:9px;font-weight:650;font-size:14px}
.dot{width:11px;height:11px;border-radius:3px;flex-shrink:0}
.small{font-size:12px;color:#9bafc7;margin-top:6px}
.amount{font-size:13px;font-variant-numeric:tabular-nums}
.bar{height:10px;background:#29394f;border-radius:20px;overflow:hidden;margin-top:9px}
.fill{height:100%;border-radius:20px}
.over{background:#ee8585!important}
.budget-form{display:flex;gap:7px;align-items:center}
.budget-form input{width:100px;min-width:0;background:#0e192a;color:#e8eef7;border:1px solid #40536b;border-radius:7px;padding:10px;font-size:13px}
.budget-form button{padding:10px}
.note{padding:15px 20px;color:#96abc4;font-size:12px;line-height:1.6}
.alert{background:#1d4240;border:1px solid #347b72;padding:12px;border-radius:8px;margin-bottom:16px}
@media(max-width:900px){.budget-row{grid-template-columns:1fr 1fr}.metrics{grid-template-columns:1fr}}
@media(max-width:560px){main{padding:18px 12px}.budget-row{grid-template-columns:1fr}}
</style>
</head>
<body>
<header>
    <div class="brand">quick <small>personal finance</small></div>

</header>
<main>
    @if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif

    <div class="heading">
        <div>
            <h1>Monthly Budget</h1>
            <p class="muted">See how much of your monthly budget each category has used.</p>
        </div>
        <div class="month-nav">
            <a class="btn" href="{{ route('quick.index') }}">← Dashboard</a>
            <a class="btn" href="{{ route('quick.budget.index',['month'=>$month->subMonth()->format('Y-m')]) }}">←</a>
            <span class="month-title">{{ $month->format('F Y') }}</span>
            <a class="btn" href="{{ route('quick.budget.index',['month'=>$month->addMonth()->format('Y-m')]) }}">→</a>
            <a class="btn" href="{{ route('quick.budget.index') }}">Current Month</a>
        </div>
    </div>

    <div class="metrics">
        <section class="metric">
            <div class="label">Monthly budget</div>
            <div class="number">{{ $hasBudgets ? '$'.number_format($budgetTotal/100,2) : 'Not set' }}</div>
        </section>
        <section class="metric">
            <div class="label">Spent this month</div>
            <div class="number">${{ number_format($spentTotal/100,2) }}</div>
        </section>
        <section class="metric">
            <div class="label">Budget remaining</div>
            @if($hasBudgets)
                @php($remaining = $budgetTotal - $spentTotal)
                <div class="number {{ $remaining < 0 ? 'negative':'positive' }}">
                    {{ $remaining < 0 ? '−':'' }}${{ number_format(abs($remaining)/100,2) }}
                </div>
            @else
                <div class="number">—</div>
            @endif
        </section>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>Category spending</h2>
            <p class="muted">
                Set recurring monthly targets. Colors match your categories.
                @if($historyMonths)
                    Averages use {{ $historyMonths }} prior month{{ $historyMonths === 1 ? '' : 's' }} with expenses.
                @else
                    Historical averages appear when prior months have spending.
                @endif
            </p>
        </div>

        @forelse($rows as $row)
        <div class="budget-row">
            <div>
                <div class="category">
                    <span class="dot" style="background:{{ $row['color'] }}"></span>
                    {{ $row['name'] }}
                </div>
                <div class="small">
                    @if($row['average'] !== null)
                        Historical avg: ${{ number_format($row['average']/100,2) }}
                    @else
                        No previous history
                    @endif
                </div>
            </div>

            <div>
                <div class="amount">
                    <strong>${{ number_format($row['spent']/100,2) }}</strong>
                    @if($row['budget'] !== null)
                        / ${{ number_format($row['budget']/100,2) }}
                    @else
                        · No budget set
                    @endif
                </div>
                <div class="bar">
                    <div class="fill {{ $row['remaining'] !== null && $row['remaining'] < 0 ? 'over' : '' }}"
                         style="width:{{ min(100,$row['percent'] ?? 0) }}%;background:{{ $row['color'] }}"></div>
                </div>
                <div class="small">
                    @if($row['remaining'] !== null)
                        @if($row['remaining'] >= 0)
                            ${{ number_format($row['remaining']/100,2) }} remaining
                        @else
                            ${{ number_format(abs($row['remaining'])/100,2) }} over budget
                        @endif
                    @else
                        Enter a target to track progress
                    @endif
                </div>
            </div>

            <div class="amount">
                {{ $row['percent'] !== null ? number_format($row['percent']).'% used' : '—' }}
            </div>

            <form class="budget-form" method="POST"
                  action="{{ route('quick.budget.update',$row['id']) }}">
                @csrf
                @method('PATCH')
                <input name="amount" type="number" min="0" step="0.01"
                       aria-label="Budget for {{ $row['name'] }}"
                       placeholder="Monthly $"
                       value="{{ $row['budget'] !== null ? number_format($row['budget']/100,2,'.','') : '' }}">
                <button type="submit">Save</button>
            </form>
        </div>
        @empty
            <p class="note">Create categories in Quick to start budgeting.</p>
        @endforelse

        @if($uncategorizedSpent > 0)
        <div class="budget-row">
            <div class="category">
                <span class="dot" style="background:#9AA9BC"></span>
                Uncategorized
            </div>
            <div class="amount">${{ number_format($uncategorizedSpent/100,2) }} spent</div>
            <div class="small">Assign categories in the register</div>
            <div></div>
        </div>
        @endif

        <div class="note">
            Spending totals use recorded debits less credits within each category.
            Income-only categories contribute zero expense. Transfers aren't automatically identified yet.
            All accounts are included. Targets recur each month; month-specific overrides can come later.
        </div>
    </section>
</main>
</body>
</html>
