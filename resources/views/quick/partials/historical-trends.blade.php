
<section class="panel" id="historical-trends">
    <h2>Historical Trends</h2>
    <p class="muted">Explore balances, individual merchant charges, spending, and income over time.</p>

    <form method="GET" action="{{ route('quick.reports.index') }}#historical-trends"
          class="filters" style="margin:18px 0">
        <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
        <div>
            <label>Report type</label>
            <select name="trend_mode">
                @foreach(['balance'=>'Balance History','merchant'=>'Merchant Charges','category'=>'Category Spending','income'=>'Income History'] as $key => $label)
                    <option value="{{ $key }}" @selected($trendMode === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>From month</label>
            <input type="month" name="trend_start" value="{{ $trendStart->format('Y-m') }}">
        </div>
        <div>
            <label>Through month</label>
            <input type="month" name="trend_end" value="{{ $trendEnd->format('Y-m') }}">
        </div>
        <div>
            <label>Account</label>
            <select name="trend_account">
                <option value="">All accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" @selected($trendAccount === (string)$account->id)>{{ $account->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Day of month (Balance History)</label>
            <select name="trend_day">
                @for($d = 1; $d <= 31; $d++)
                    <option value="{{ $d }}" @selected($trendDay === $d)>{{ $d === 31 ? '31 / last available day' : $d }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label>Merchant (Merchant Charges)</label>
            <select name="trend_merchant">
                <option value="">Choose merchant</option>
                @foreach($trendMerchants as $merchant)
                    <option value="{{ $merchant }}" @selected($trendMerchant === $merchant)>{{ $merchant }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Category (Category Spending)</label>
            <select name="trend_category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($trendCategory === (string)$category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" style="width:100%;padding:10px;background:#43bcae;border:0;border-radius:8px;font-weight:700;cursor:pointer">Show Trends</button>
        </div>
    </form>

    @if($trendMode === 'merchant' && $trendMerchant === '')
        <p class="muted">Choose a merchant to see its charge history.</p>
    @else


    <!-- quick-trends-chart-v4 -->
    @php
        $chartIsMerchant = $trendMode === 'merchant';

        $chartRecords = $chartIsMerchant
            ? $trendChargeGraphRows->map(fn ($r) => [
                'date' => \Carbon\Carbon::parse($r['date'])->format('Y-m-d'),
                'value' => abs($r['amount']),
            ])->values()
            : $trendRows->map(fn ($r) => [
                'date' => \Carbon\Carbon::parse($r['date'])->format('Y-m-d'),
                'value' => $r['value'],
            ])->values();


        $showSurplus = request()->attributes->get('quick_water_page')
            && $surplusEnabled;

        $surplusRecords = $showSurplus
            ? $trendRows->filter(fn ($r) =>
                $r['surplus_estimate']['available'] ?? false
            )->values()
            : collect();

        $chartValues = $chartRecords->pluck('value');

        foreach ($surplusRecords as $row) {
            $chartValues->push($row['surplus_estimate']['reserve']);
            $chartValues->push($row['surplus_estimate']['available_surplus']);
        }

        $chartMin = $chartValues->min() ?? 0;
        $chartMax = $chartValues->max() ?? 0;

        $chartLow = min(0, $chartMin);
        $chartHigh = max(0, $chartMax);

        // QUICK WATER SCALE MODAL V1
        // Graph values are cents; preferences are dollars.
        // Custom scale never alters financial calculations.
        $quickWaterScaleClipped = false;

        if (
            request()->attributes->get('quick_water_page') &&
            $trendMode === 'balance'
        ) {
            $scaleMinInput = request()->query('water_scale_min');
            $scaleMaxInput = request()->query('water_scale_max');

            $scaleMin = filter_var(
                $scaleMinInput, FILTER_VALIDATE_INT
            );
            $scaleMax = filter_var(
                $scaleMaxInput, FILTER_VALIDATE_INT
            );

            $manualScale =
                $scaleMin !== false && $scaleMin !== null &&
                $scaleMax !== false && $scaleMax !== null &&
                $scaleMin >= -1000000000 && $scaleMin <= 1000000000 &&
                $scaleMax >= -1000000000 && $scaleMax <= 1000000000 &&
                $scaleMax > $scaleMin;

            if ($manualScale) {
                $chartLow = $scaleMin * 100;
                $chartHigh = $scaleMax * 100;
            } else {
                // QUICK WATER AUTOMATIC SCALE V2
                $low = min(0, $chartMin);
                $high = max(0, $chartMax);

                $span = max(400, ($high - $low) * 1.10);
                $rawStep = $span / 4;
                $power = pow(10, floor(log10($rawStep)));

                foreach ([1, 2, 2.5, 5, 10] as $factor) {
                    $step = max(100, $factor * $power);
                    if ($step >= $rawStep) break;
                }

                $chartLow = floor($low / $step) * $step;
                $chartHigh = $chartLow + 4 * $step;

                while ($chartHigh < $high) {
                    $step *= 2;
                    $chartLow = floor($low / $step) * $step;
                    $chartHigh = $chartLow + 4 * $step;
                }
            }

            $quickWaterScaleClipped =
                $chartMin < $chartLow ||
                $chartMax > $chartHigh;
        }

        if ($chartHigh === $chartLow) {
            $chartHigh = $chartLow + 100;
        }

        $chartRange = $chartHigh - $chartLow;

        // QUICK NATIVE WATER AVERAGE V2
        // Match the Water Level summary and exclude
        // checkpoints preceding imported history.
        $chartAverage = $trendMode === 'balance'
            ? $trendRows->filter(
                fn ($r) => !$r['before_history']
            )->avg('value')
            : null;

        $chartAverageY = ($chartAverage === null ||
            $chartAverage < $chartLow ||
            $chartAverage > $chartHigh)
            ? null
            : 85 - 70 * (
                ($chartAverage - $chartLow) / $chartRange
            );

        $chartAverageLabel = $chartAverage === null
            ? ''
            : 'Avg ' .
                ($chartAverage < 0 ? '−' : '') .
                '$' . number_format(
                    abs($chartAverage) / 100, 2
                );


        $chartStart = $trendStart->copy()->startOfMonth()->timestamp;
        $chartEnd = min(
            $trendEnd->copy()->endOfMonth()->timestamp,
            now()->timestamp
        );

        $chartDateRange = max(1, $chartEnd - $chartStart);

        $chartPoints = $chartRecords->map(function ($r) use (
            $chartStart, $chartDateRange, $chartLow, $chartRange, $chartHigh) {
            $timestamp = \Carbon\Carbon::parse($r['date'])->timestamp;

            return [
                'x' => 12 + 83 * ($timestamp - $chartStart) / $chartDateRange,
                'y' => 85 - 70 * (max($chartLow, min($chartHigh, $r['value'])) - $chartLow) / $chartRange,
                'date' => $r['date'],
                'value' => $r['value'],
            ];
        });


        // QUICK AVAILABLE SURPLUS V1
        $surplusPoints = $surplusRecords->map(function ($r) use (
            $chartStart, $chartDateRange, $chartLow, $chartRange, $chartHigh) {
            $timestamp = \Carbon\Carbon::parse($r['date'])->timestamp;
            $estimate = $r['surplus_estimate'];

            return [
                'x' => 12 + 83 * ($timestamp - $chartStart)
                    / $chartDateRange,

                'remainingY' => 85 - 70 *
                    (max($chartLow, min($chartHigh, $estimate['reserve'])) - $chartLow) / $chartRange,

                'surplusY' => 85 - 70 *
                    (max($chartLow, min($chartHigh, $estimate['available_surplus'])) - $chartLow) / $chartRange,

                'date' => $r['date'],
                'remaining' => $estimate['reserve'],
                'surplus' => $estimate['available_surplus'],
            ];
        });

        // quick-chart-monthly-axis-v5
        $chartMonthCount = $trendStart->diffInMonths($trendEnd) + 1;

        $chartMonthStep = match (true) {
            $chartMonthCount <= 12 => 1,
            $chartMonthCount <= 24 => 2,
            $chartMonthCount <= 48 => 3,
            $chartMonthCount <= 72 => 6,
            default => 12,
        };

        $chartMonths = collect();

        for (
            $m = $trendStart->copy()->startOfMonth(), $i = 0;
            $m->lte($trendEnd) && $m->lte(now());
            $m->addMonth(), $i++
        ) {
            if ($i % $chartMonthStep !== 0) {
                continue;
            }

            $chartMonths->push([
                'x' => 12 + 83 * (
                    ($m->timestamp - $chartStart) / $chartDateRange
                ),
                'label' => $m->format('M'),
                'year' => $m->format('Y'),
            ]);
        }

        $chartTicks = collect(range(0, 4))->map(fn ($i) => [
            'y' => 85 - $i * 17.5,
            'value' => $chartLow + $chartRange * $i / 4,
        ]);

        $chartTitle = match ($trendMode) {
            'balance' => 'Account balance over time',
            'merchant' => 'Individual charges — ' . $trendMerchant,
            'category' => 'Monthly category spending',
            default => 'Monthly income',
        };
    @endphp

    @if(!$chartIsMerchant || $trendMerchant !== '')
        <div class="quick-financial-chart">
            <div class="muted" style="margin-bottom:12px">
                {{ $chartTitle }}
            </div>

            @if($chartPoints->isEmpty())
                <p class="muted">No chart data for this period.</p>
            @else
                <div class="quick-chart-frame">
                    <div class="quick-chart-y-labels">
                        @foreach($chartTicks->reverse() as $tick)
                            <span>
                                ${{ number_format($tick['value'] / 100, 2) }}
                            </span>
                        @endforeach
                    </div>

                    <div class="quick-chart-plot">
                        <svg viewBox="0 0 100 100"
                             preserveAspectRatio="none"
                             role="img"
                             aria-label="{{ $chartTitle }}">
                            @foreach($chartMonths as $monthTick)
                                <line
                                    x1="{{ $monthTick['x'] }}"
                                    y1="15"
                                    x2="{{ $monthTick['x'] }}"
                                    y2="85"
                                    stroke="#30445a"
                                    stroke-width=".25"
                                    stroke-dasharray="1.2 1.2"
                                />
                            @endforeach

                            @foreach($chartTicks as $tick)
                                <line x1="12" y1="{{ $tick['y'] }}"
                                      x2="95" y2="{{ $tick['y'] }}"
                                      stroke="#30445a"
                                      stroke-width=".3"/>
                            @endforeach

                            @if($chartPoints->count() > 1)
                                <polyline
                                    fill="none"
                                    stroke="#5ee0d1"
                                    stroke-width="2"
                                    vector-effect="non-scaling-stroke"
                                    points="{{ $chartPoints->map(fn ($p) => $p['x'].','.$p['y'])->implode(' ') }}"/>
                            @endif

                            @if($chartAverageY !== null)
                                <line
                                    x1="12"
                                    x2="95"
                                    y1="{{ $chartAverageY }}"
                                    y2="{{ $chartAverageY }}"
                                    stroke="#f0d34a"
                                    stroke-width="2"
                                    vector-effect="non-scaling-stroke"
                                    pointer-events="none"
                                />
                            @endif


                            @if($showSurplus &&
                                $surplusMode === 'full' &&
                                $surplusPoints->count() > 1)

                                @php
                                    $zeroY = 85 - 70 *
                                        (max($chartLow, min($chartHigh, 0)) - $chartLow) / $chartRange;

                                    $reservePolygon = $surplusPoints
                                        ->map(fn ($p) =>
                                            $p['x'].','.$p['remainingY'])
                                        ->concat(
                                            $surplusPoints->reverse()
                                                ->map(fn ($p) =>
                                                    $p['x'].','.$zeroY)
                                        )->implode(' ');
                                @endphp

                                <polygon
                                    points="{{ $reservePolygon }}"
                                    fill="#e9a354"
                                    opacity=".10"
                                    pointer-events="none"
                                />
                            @endif

                            @if($surplusPoints->count() > 1)
                                <polyline
                                    fill="none"
                                    stroke="#e9a354"
                                    stroke-width="2"
                                    stroke-dasharray="6 4"
                                    vector-effect="non-scaling-stroke"
                                    points="{{ $surplusPoints->map(fn ($p) => $p['x'].','.$p['remainingY'])->implode(' ') }}"
                                />

                                <polyline
                                    fill="none"
                                    stroke="#8bdc85"
                                    stroke-width="3"
                                    vector-effect="non-scaling-stroke"
                                    points="{{ $surplusPoints->map(fn ($p) => $p['x'].','.$p['surplusY'])->implode(' ') }}"
                                />
                            @endif
                        </svg>

                        @foreach($surplusPoints as $point)
                            @foreach([
                                ['remainingY','remaining','#e9a354',
                                    $surplusMode === 'full'
                                        ? 'Monthly reserve'
                                        : 'Remaining obligations'],
                                ['surplusY','surplus','#8bdc85','Available surplus']
                            ] as $series)
                                <div class="quick-chart-point"
                                     tabindex="0"
                                     style="left:{{ $point['x'] }}%;
                                            top:{{ $point[$series[0]] }}%;
                                            background:{{ $series[2] }};">
                                    <span class="quick-chart-tooltip">
                                        {{ $point['date'] }}
                                        <strong>
                                            {{ $series[3] }}:
                                            {{ $point[$series[1]] < 0 ? '−' : '' }}{{ $money($point[$series[1]]) }}
                                        </strong>
                                    </span>
                                </div>
                            @endforeach
                        @endforeach



                        @if($chartAverageY !== null)
                            <span class="quick-native-water-average"
                                  style="top:{{ $chartAverageY }}%">
                                {{ $chartAverageLabel }}
                            </span>
                        @endif

                        {{-- QUICK WATER MISSING CHECKPOINT MARKER V1 --}}
                        @if(
                            request()->attributes->get('quick_water_page') &&
                            ($waterFutureUnavailableCount ?? 0) > 0 &&
                            (
                                $waterLatestTransactionDate === null ||
                                $waterDate->toDateString() >
                                    $waterLatestTransactionDate
                            )
                        )
                            @php
                                // Use the same horizontal date scale
                                // as the actual graph points.
                                // No vertical balance value is invented.
                                $quickMissingTimestamp =
                                    $waterDate->copy()->startOfDay()->timestamp;

                                $quickMissingX = max(12, min(95,
                                    12 + 83 * (
                                        $quickMissingTimestamp - $chartStart
                                    ) / max(1, $chartDateRange)
                                ));
                            @endphp

                            <div class="quick-water-missing-checkpoint"
                                 style="left:{{ $quickMissingX }}%"
                                 role="img"
                                 aria-label="Balance unavailable for {{ $waterDate->format('F j, Y') }}">
                                <span class="quick-water-missing-caption">
                                    Balance unavailable
                                </span>
                                <span class="quick-water-missing-bottom">
                                    ?
                                </span>
                            </div>
                        @endif

                        @foreach($chartPoints as $point)
                            <div class="quick-chart-point quick-water-balance-point"
                                 style="left:{{ $point['x'] }}%;top:{{ $point['y'] }}%"
                                 tabindex="0">
                                <span class="quick-chart-tooltip">
                                    {{ \Carbon\Carbon::parse($point['date'])->format('M j, Y') }}
                                    <strong>
                                        {{ $point['value'] < 0 ? '−' : '' }}{{ $money($point['value']) }}
                                    </strong>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="quick-chart-x-axis quick-chart-month-axis">
                    @foreach($chartMonths as $monthTick)
                        <span
                            class="quick-chart-month-label"
                            style="left:{{ $monthTick['x'] }}%"
                            title="{{ $monthTick['label'] }} {{ $monthTick['year'] }}"
                        >
                            {{ $monthTick['label'] }}
                            @if($loop->first || $monthTick['label'] === 'Jan')
                                <small>{{ $monthTick['year'] }}</small>
                            @endif
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    @endif


        @if(request()->attributes->get('quick_water_page'))
            <div class="cards water-summary">
                @foreach([
                    'Last available balance' => 'latest',
                    'Average balance' => 'average',
                    'Overall change' => 'change',
                ] as $label => $key)
                    <div class="metric">
                        <div class="muted">{{ $label }}</div>
                        <div class="value"
                             style="color:{{ $key === 'average'
                                 ? '#f0d34a'
                                 : (($waterSummary[$key] ?? 0) < 0
                                     ? '#ff9b9b' : '#65dac8') }}">
                            @if($waterSummary[$key] === null)
                                —
                            @else
                                {{ $waterSummary[$key] < 0 ? '−' :
                                    ($key === 'change' && $waterSummary[$key] > 0 ? '+' : '') }}
                                {{ $money($waterSummary[$key]) }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif


        @if($showSurplus)
            <div class="water-surplus-legend">
                <span><i style="background:#65dac8"></i>Actual balance</span>
                <span><i style="background:#f0d34a"></i>Historical average</span>
                <span><i style="background:#e9a354"></i>{{ $surplusMode === 'full' ? 'Monthly reserve' : 'Remaining obligations' }}</span>
                <span><i style="background:#8bdc85"></i>Available surplus</span>
            </div>

            @if($surplusLatest['available'] ?? false)

                <div class="cards water-summary">
                    <div class="metric">
                        <div class="muted">Expected usual expenses</div>
                        <div class="value">
                            {{ $money($surplusLatest['expected']) }}
                        </div>
                        <div class="sub">
                            {{ $surplusLookback }}-month average
                        </div>
                    </div>

                    <div class="metric">
                        <div class="muted">{{ $surplusMode === 'full' ? 'Monthly reserve' : 'Remaining obligations' }}</div>
                        <div class="value water-surplus-orange">
                            {{ $money($surplusLatest['reserve']) }}
                        </div>
                        <div class="sub">
                            {{ $money($surplusLatest['paid']) }}
                            in usual spending already recorded this month
                        </div>
                    </div>

                    <div class="metric">
                        <div class="muted">Available surplus (estimated)</div>
                        <div class="value"
                             style="color:{{ $surplusLatest['available_surplus'] < 0 ? '#ff9b9b' : '#8bdc85' }}">
                            {{ $surplusLatest['available_surplus'] < 0 ? '−' : '' }}{{ $money($surplusLatest['available_surplus']) }}
                        </div>
                        <div class="sub">
                            {{ $surplusMode === 'full'
                                ? 'Balance beyond one full month of usual spending'
                                : 'Balance after remaining usual expenses' }}
                        </div>
                    </div>
                </div>

                <details class="water-surplus-details" open>
                    <summary>Usual monthly expenses — merchant breakdown</summary>

                    <div class="table-scroll">
                        <table class="monthly">
                            <thead>
                                <tr>
                                    <th>Merchant</th>
                                    <th>Expected</th>
                                    <th>Paid</th>
                                    <th>Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($surplusLatest['merchants'] as $bill)
                                    <tr>
                                        <td>{{ $bill['merchant'] }}</td>
                                        <td>{{ $money($bill['expected']) }}</td>
                                        <td>{{ $money($bill['paid']) }}</td>
                                        <td style="color:{{ $bill['remaining'] > 0 ? '#e9a354' : '#8bdc85' }}">
                                            {{ $money($bill['remaining']) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            No usual spending found in the averaging period.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </details>

                <p class="muted" style="font-size:12px;line-height:1.6">
                    Estimates use transactions classified as Usual
                    and the previous {{ $surplusLookback }} completed
                    months. Payments reduce the estimated reserve
                    for their own merchant only.
                    Unclassified expenses, future income and
                    unusual purchases are not forecast.

                    @if($surplusMode === 'full')
                        Full monthly reserve sets aside an entire
                        month of estimated usual spending, regardless
                        of which bills have already been paid.
                    @else
                        Remaining mode reserves only estimated
                        spending not yet covered this month.
                    @endif
                    These are spending estimates, not confirmed bills.

                </p>

            @else
                <p class="muted">
                    Not enough earlier transaction history to estimate
                    surplus using {{ $surplusLookback }} completed months.
                    Try a shorter averaging period.
                </p>
            @endif
        @endif

        <div class="table-scroll">
            <table class="monthly">
                <thead>
                    <tr>
                        <th>{{ $trendMode === 'balance' ? 'Checkpoint' : 'Month' }}</th>
                        <th>{{ $trendMode === 'balance' ? 'Balance' : 'Amount' }}</th>
                        <th>Change</th>
                        @if($showSurplus)
                            <th>{{ $surplusMode === 'full' ? 'Monthly reserve' : 'Obligations' }}</th>
                            <th>Est. surplus</th>
                        @endif
                        <th style="width:35%">Relative magnitude</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trendRows as $item)
                        @php
                            $delta = $trendPrevious === null ? null : $item['value'] - $trendPrevious;
                            $trendPrevious = $item['value'];
                        @endphp
                        <tr>
                            <td>
                                {{ $trendMode === 'balance' ? $item['date'] : $item['month'] }}
                                @if($item['partial'])
                                    <span style="color:#f0c987">(Partial)</span>
                                @endif
                                @if($trendMode === 'balance' && $item['before_history'])
                                    <span style="color:#f0c987" title="No imported transactions through this date">(Unverified)</span>
                                @endif
                            </td>
                            <td>{{ $item['value'] < 0 ? '−' : '' }}{{ $money($item['value']) }}</td>
                            <td>
                                @if($delta !== null)
                                    {{ $delta < 0 ? '−' : '+' }}{{ $money($delta) }}
                                @else
                                    —
                                @endif
                            </td>

                            @if($showSurplus)
                                @php
                                    $estimate = $item['surplus_estimate'] ?? [];
                                @endphp

                                <td style="color:#e9a354">
                                    @if($estimate['available'] ?? false)
                                        {{ $money($estimate['reserve']) }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td style="color:{{ ($estimate['available_surplus'] ?? 0) < 0 ? '#ff9b9b' : '#8bdc85' }}">
                                    @if($estimate['available'] ?? false)
                                        {{ $estimate['available_surplus'] < 0 ? '−' : '' }}{{ $money($estimate['available_surplus']) }}
                                    @else
                                        —
                                    @endif
                                </td>
                            @endif

                            <td>
                                <div class="bar-track">
                                    <div class="bar" style="width:{{ round(abs($item['value']) / $trendMax * 100, 2) }}%;background:{{ $item['value'] < 0 ? '#e99a9a' : '#43bcae' }}"></div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($trendMode === 'merchant')
            <h2 style="margin-top:22px">Individual charges — {{ $trendMerchant }}</h2>
            <div class="table-scroll">
                <table class="monthly">
                    <thead><tr><th>Date</th><th>Merchant</th><th>Charge / credit</th></tr></thead>
                    <tbody>
                        @forelse($trendCharges as $charge)
                            <tr>
                                <td>{{ $charge['date'] }}</td>
                                <td>{{ $charge['merchant'] }}</td>
                                <td>{{ $charge['amount'] < 0 ? 'Charge ' : 'Credit ' }}{{ $money($charge['amount']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No matching charges.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    @endif
    <p class="muted" style="margin-top:14px;font-size:12px">
        Balance history depends on complete imported transactions and correct opening balances.
        Unverified means the checkpoint precedes the earliest recorded transaction (or no transactions exist).
        It does not prove that the balance was unchanged.
        Category spending and income use signed transaction amounts; transfers are not yet identified separately.
        Charts show relative magnitude, not a zero-centered scale.
    </p>
    <div style="text-align:right;margin-top:15px">
        <button type="button" onclick="window.print()"
                style="padding:9px 14px;background:#21354d;color:#e7edf6;border:1px solid #3b4b60;border-radius:7px;cursor:pointer">
            Print Trends
        </button>
    </div>
</section>

<!-- quick-round-svg-markers-v3 -->
<script>
(function () {
    function correctMarkers() {
        document.querySelectorAll('#historical-trends svg').forEach(svg => {
            const bounds = svg.getBoundingClientRect();
            if (!bounds.width || !bounds.height) return;

            const correction = bounds.height / bounds.width;
            svg.style.setProperty('--quick-dot-correction', correction);
        });
    }

    window.addEventListener('resize', correctMarkers);
    correctMarkers();
})();
</script>



<!-- quick-financial-chart-v4-styles -->
<style>
.quick-financial-chart {
    margin: 18px 0 25px;
}
.quick-chart-frame {
    display: flex;
    align-items: stretch;
    background: #101a2a;
    border: 1px solid #293b53;
    border-radius: 9px;
    padding: 12px 14px 8px 8px;
    height: 310px;
}
.quick-chart-y-labels {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: right;
    width: 95px;
    flex-shrink: 0;
    color: #abc3d3;
    font-size: 11px;
    padding: 31px 7px 36px 0;
    font-variant-numeric: tabular-nums;
}
.quick-chart-plot {
    position: relative;
    flex: 1;
    min-width: 0;
}
.quick-chart-plot svg {
    display: block;
    width: 100%;
    height: 100%;
}
.quick-chart-point {
    position: absolute;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #a7fff0;
    border: 1px solid #101a2a;
    transform: translate(-50%, -50%);
    cursor: crosshair;
    z-index: 2;
}
.quick-chart-point:hover,
.quick-chart-point:focus {
    background: white;
    outline: 2px solid #43bcae;
    z-index: 5;
}
.quick-chart-tooltip {
    display: none;
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    background: #263b50;
    color: #fff;
    border: 1px solid #5ee0d1;
    border-radius: 7px;
    padding: 8px 12px;
    font-size: 12px;
    white-space: nowrap;
    text-align: center;
    pointer-events: none;
}
.quick-chart-tooltip strong {
    display: block;
    margin-top: 4px;
}
.quick-chart-point:hover .quick-chart-tooltip,
.quick-chart-point:focus .quick-chart-tooltip {
    display: block;
}
.quick-chart-x-axis {
    display: flex;
    justify-content: space-between;
    margin: 7px 5px 0 100px;
    font-size: 12px;
    color: #abc3d3;
}
@media(max-width:600px) {
    .quick-chart-y-labels {
        width: 68px;
        font-size: 10px;
    }
    .quick-chart-x-axis {
        margin-left: 73px;
    }
}
</style>


<style id="quick-chart-month-axis-v5-styles">
.quick-chart-month-axis {
    position: relative;
    height: 35px;
    margin: 0 14px 0 103px;
    display: block;
    font-variant-numeric: tabular-nums;
}
.quick-chart-month-label {
    position: absolute;
    top: 7px;
    transform: translateX(-50%);
    color: #abc3d3;
    font-size: 11px;
    white-space: nowrap;
    text-align: center;
}
.quick-chart-month-label small {
    display: block;
    font-size: 9px;
    color: #7f99ad;
}
@media (max-width: 700px) {
    .quick-chart-month-axis {
        margin-left: 76px;
    }
    .quick-chart-month-label {
        font-size: 9px;
    }
}
</style>


<style>
/* QUICK NATIVE WATER AVERAGE V2 */
.quick-native-water-average {
    position:absolute;
    right:5%;
    transform:translateY(-50%);
    background:#f0d34a;
    color:#162338;
    font-size:12px;
    font-weight:800;
    padding:5px 9px;
    border-radius:20px;
    white-space:nowrap;
    line-height:1;
    pointer-events:none;
    z-index:4;
}
</style>


<style id="quick-water-missing-checkpoint-style-v1">
.quick-water-missing-checkpoint {
    position: absolute;
    top: 14%;
    bottom: 15%;
    width: 0;
    border-left: 2px dashed rgba(241, 189, 106, .65);
    pointer-events: none;
    z-index: 3;
}

.quick-water-missing-caption {
    position: absolute;
    top: -24px;
    left: 50%;
    transform: translateX(-50%);
    padding: 5px 8px;
    border: 1px solid #a17c48;
    border-radius: 6px;
    background: #243144;
    color: #f1d6a5;
    font-size: 10px;
    font-weight: 650;
    line-height: 1.2;
    white-space: nowrap;
}

.quick-water-missing-bottom {
    position: absolute;
    bottom: -11px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border: 2px dashed #d6a66d;
    border-radius: 50%;
    background: #172437;
    color: #f1d6a5;
    font-size: 13px;
    font-weight: 700;
}
</style>


{{-- QUICK WATER ALL BALANCES HOVER V1 --}}
<style id="quick-water-all-balances-hover-style-v1">
/* QUICK WATER ALL SERIES HOVER V2 */
.quick-water-hover-title {
    position: absolute;
    top: 1%;
    left: 50%;
    transform: translateX(-50%);
    z-index: 50;
    padding: 5px 13px;
    border: 1px solid currentColor;
    border-radius: 7px;
    background: #18283c;
    font-size: 13px;
    font-weight: 800;
    text-align: center;
    white-space: nowrap;
    pointer-events: none;
    box-shadow: 0 3px 12px rgba(0,0,0,.35);
    display: none;
}

.quick-water-hover-label {
    display: none;
    position: absolute;
    left: 50%;
    bottom: 15px;
    transform: translateX(-50%);
    z-index: 35;
    padding: 4px 6px;
    background: #172b3c;
    border: 1px solid currentColor;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 750;
    line-height: 1.2;
    white-space: nowrap;
    pointer-events: none;
    box-shadow: 0 2px 7px rgba(0,0,0,.35);
}

.quick-water-hover-label[data-series="balance"],
.quick-water-hover-title[data-series="balance"] {
    color: #65dac8;
}

.quick-water-hover-label[data-series="reserve"],
.quick-water-hover-title[data-series="reserve"] {
    color: #e9a354;
}

.quick-water-hover-label[data-series="surplus"],
.quick-water-hover-title[data-series="surplus"] {
    color: #8bdc85;
}

.quick-water-hover-title[data-series="average"] {
    color: #f0d34a;
}

.quick-water-hover-title[data-visible="yes"] {
    display: block;
}

.quick-water-hover-label[data-visible="yes"] {
    display: block;
}

/* Keep original single-dot tooltips available. */
.quick-water-series-hover-active .quick-chart-tooltip {
    display: none !important;
}

@media (max-width: 700px) {
    .quick-water-hover-label {
        font-size: 9px;
        padding: 3px;
    }
    .quick-water-hover-title {
        font-size: 11px;
    }
}
</style>

<script id="quick-water-all-balances-hover-v1">
(() => {
    // QUICK WATER ALL SERIES HOVER V2
    if (!document.querySelector('.water-page')) return;

    const balances = Array.from(
        document.querySelectorAll('.quick-water-balance-point')
    );

    if (!balances.length) return;

    const plot = balances[0].parentElement;
    if (!plot) return;

    const colors = {
        balance: '#65dac8',
        reserve: '#e9a354',
        surplus: '#8bdc85',
        average: '#f0d34a'
    };

    const titles = {
        balance: 'Actual Balance',
        reserve: document.querySelector('#surplus-mode')?.value === 'full'
            ? 'Monthly Reserve'
            : 'Remaining Obligations',
        surplus: 'Available Surplus',
        average: 'Historical Average'
    };

    const series = {
        balance: [],
        reserve: [],
        surplus: []
    };

    const allPoints = Array.from(
        plot.querySelectorAll('.quick-chart-point')
    );

    // Classify points from their existing Laravel
    // tooltip descriptions, not their colors or order.
    for (const point of allPoints) {
        const strong = point.querySelector(
            '.quick-chart-tooltip strong'
        );
        if (!strong) continue;

        const full = strong.textContent.trim();
        let type = null;

        if (point.classList.contains(
            'quick-water-balance-point'
        )) {
            type = 'balance';
        } else if (/monthly reserve|remaining obligations/i.test(full)) {
            type = 'reserve';
        } else if (/available surplus/i.test(full)) {
            type = 'surplus';
        }

        if (!type) continue;

        // The amount is always the final dollar value,
        // as provided by the existing tooltip.
        const amountMatch = full.match(
            /[−-]?\s*\$[\d,]+(?:\.\d{2})?/
        );

        if (!amountMatch) continue;

        // Remove labels from the previous hover
        // implementation, avoiding duplicates.
        point.querySelectorAll(
            '.quick-water-all-value, .quick-water-hover-label'
        ).forEach(el => el.remove());

        const label = document.createElement('span');
        label.className = 'quick-water-hover-label';
        label.dataset.series = type;
        label.dataset.visible = 'no';
        label.textContent = amountMatch[0].trim();

        point.appendChild(label);
        series[type].push({point, label});
    }

    if (!series.balance.length) return;

    const title = document.createElement('div');
    title.className = 'quick-water-hover-title';
    title.dataset.visible = 'no';
    title.setAttribute('aria-live', 'off');
    plot.appendChild(title);

    const average = plot.querySelector(
        '.quick-native-water-average'
    );

    let active = null;

    function center(point) {
        const rect = point.getBoundingClientRect();
        return {
            x: rect.left + rect.width / 2,
            y: rect.top + rect.height / 2
        };
    }

    function segmentDistance(px, py, a, b) {
        const dx = b.x - a.x;
        const dy = b.y - a.y;
        const denominator = dx * dx + dy * dy;

        if (!denominator) {
            return Math.hypot(px - a.x, py - a.y);
        }

        const t = Math.max(0, Math.min(1,
            ((px - a.x) * dx + (py - a.y) * dy)
            / denominator
        ));

        return Math.hypot(
            px - (a.x + dx * t),
            py - (a.y + dy * t)
        );
    }

    function nearestDistance(items, x, y) {
        if (items.length < 2) return Infinity;

        const centers = items
            .map(item => center(item.point))
            .sort((a, b) => a.x - b.x);

        let distance = Infinity;

        for (let i = 1; i < centers.length; i++) {
            distance = Math.min(
                distance,
                segmentDistance(
                    x, y, centers[i - 1], centers[i]
                )
            );
        }

        return distance;
    }

    function setActive(type) {
        if (active === type) return;
        active = type;

        plot.classList.toggle(
            'quick-water-series-hover-active',
            !!type
        );

        for (const [name, items] of Object.entries(series)) {
            const visible = type === name ? 'yes' : 'no';

            for (const item of items) {
                item.label.dataset.visible = visible;
            }
        }

        title.dataset.visible = type ? 'yes' : 'no';

        if (!type) {
            title.textContent = '';
            title.removeAttribute('data-series');
            return;
        }

        title.dataset.series = type;
        title.style.color = colors[type];

        if (type === 'average' && average) {
            title.textContent =
                titles[type] + ' — ' +
                average.textContent.trim();
        } else {
            title.textContent = titles[type];
        }
    }

    function update(event) {
        // An individual dot retains its normal tooltip.
        if (event.target.closest('.quick-chart-point')) {
            setActive(null);
            return;
        }

        const x = event.clientX;
        const y = event.clientY;

        let selected = null;
        let best = 15;

        for (const name of [
            'balance', 'reserve', 'surplus'
        ]) {
            const distance = nearestDistance(
                series[name], x, y
            );

            if (distance < best) {
                best = distance;
                selected = name;
            }
        }

        // The yellow average is horizontal, with
        // its existing label giving its vertical level.
        if (average) {
            const rect = average.getBoundingClientRect();
            const plotRect = plot.getBoundingClientRect();

            const range = series.balance.map(
                item => center(item.point).x
            );

            const left = Math.min(...range);
            const right = Math.max(...range);

            if (
                x >= left &&
                x <= Math.min(right, plotRect.right) &&
                y >= plotRect.top &&
                y <= plotRect.bottom
            ) {
                const distance = Math.abs(
                    y - (rect.top + rect.height / 2)
                );

                if (distance < best) {
                    best = distance;
                    selected = 'average';
                }
            }
        }

        setActive(selected);
    }

    plot.addEventListener('mousemove', update);

    plot.addEventListener('mouseleave', () => {
        setActive(null);
    });

    window.addEventListener('blur', () => {
        setActive(null);
    });

    // Labels remain synchronized with the existing
    // rendered chart after resizing.
    window.addEventListener('resize', () => {
        setActive(null);
    });
})();
</script>


@if(request()->attributes->get('quick_water_page'))
    <span id="quick-water-scale-clip-state-v1"
          hidden
          data-clipped="{{ $quickWaterScaleClipped ? 'yes' : 'no' }}"
          data-data-low="{{ $chartMin / 100 }}"
          data-data-high="{{ $chartMax / 100 }}"
          data-min="{{ floor($chartLow / 100) }}"
          data-max="{{ ceil($chartHigh / 100) }}">
    </span>
@endif
