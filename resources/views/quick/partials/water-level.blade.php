
<!-- QUICK WATER LEVEL V1 -->
<section class="panel" id="water-level">
    <h2 style="color:#65dac8">≈ Water Level</h2>

    <p class="muted">
        Compare your closing balance on the same day
        of each month. See whether your financial
        water level is rising or falling.
    </p>

    <form method="GET"
          action="{{ route('quick.reports.index') }}#water-level"
          class="filters">

        <input type="hidden" name="water_level" value="1">
        <input type="hidden" name="month"
               value="{{ $month->format('Y-m') }}">
        <input type="hidden" name="account"
               value="{{ $accountId }}">
        <input type="hidden" name="category"
               value="{{ $categoryFilter }}">
        <input type="hidden" name="merchant"
               value="{{ $merchantFilter }}">

        <div>
            <label for="water-date">Reference date</label>
            <input type="date" id="water-date"
                   name="water_date"
                   max="{{ now()->toDateString() }}"
                   value="{{ $waterDate->toDateString() }}"
                   required>
        </div>

        <div>
            <label for="water-months">Months back</label>
            <input type="number" id="water-months"
                   name="water_months" min="1" max="119"
                   value="{{ $waterMonths }}" required>
        </div>

        <div>
            <label for="water-account">Account</label>
            <select name="trend_account" id="water-account">
                <option value="">All accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}"
                        @selected($trendAccount === (string) $account->id)>
                        {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                style="background:#43bcae;color:#081c25;
                       border:0;border-radius:8px;padding:11px;
                       font:inherit;font-weight:750;cursor:pointer">
            Check Water Level
        </button>
    </form>

    @if($waterActive)
        @php
            $waterMoney = fn ($cents) => $cents === null
                ? '—'
                : ($cents < 0 ? '−' : '') .
                  '$' . number_format(abs($cents) / 100, 2);
        @endphp

        <div class="cards">
            @foreach([
                'Latest level' => 'latest',
                'Average level' => 'average',
                'Overall change' => 'change',
                'Highest level' => 'highest',
                'Lowest level' => 'lowest',
            ] as $label => $key)
                <div class="metric">
                    <div class="muted">{{ $label }}</div>
                    <div class="value"
                         style="color:{{ ($waterSummary[$key] ?? 0) < 0
                             ? '#ff9b9b' : '#65dac8' }}">
                        @if($key === 'change' &&
                            ($waterSummary[$key] ?? 0) > 0)
                            +
                        @endif
                        {{ $waterMoney($waterSummary[$key]) }}
                    </div>
                </div>
            @endforeach

            <div class="metric">
                <div class="muted">Recorded checkpoints</div>
                <div class="value">
                    {{ $waterSummary['count'] }}
                </div>
            </div>
        </div>

        <p class="muted">
            Summary excludes checkpoints before the first recorded
            transaction. Missing imports may make later balances
            incomplete.
        </p>

        <a href="#water-level-graph">
            View historical graph ↓
        </a>
    @endif
</section>
