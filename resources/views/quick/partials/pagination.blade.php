
<style>
/* QUICK CALENDAR NAVIGATION V1 */

.quick-pagination-wrap {
    padding:14px 8px;
    min-width:0;
}

.quick-pagination-buttons {
    display:flex;
    flex-wrap:nowrap;
    align-items:center;
    gap:7px;
    overflow-x:auto;
    padding:3px 0;
}

.quick-page-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    flex:0 0 auto;
    min-width:38px;
    height:38px;
    padding:0 10px;
    border-radius:8px;
    border:1px solid #3b5068;
    background:#263c53;
    color:#e7edf6;
    font-size:13px;
    font-weight:700;
    text-decoration:none;
    white-space:nowrap;
    transition:background .15s,border-color .15s;
}

.quick-page-button:hover {
    background:#34536c;
    border-color:#65dac8;
    color:#65dac8;
}

.quick-page-button.active {
    background:#43bcae;
    border-color:#43bcae;
    color:#081c25;
}

.quick-page-button.disabled {
    opacity:.35;
    pointer-events:none;
}

.quick-page-button.navigation {
    min-width:70px;
}

.quick-page-ellipsis {
    color:#91a3ba;
    padding:0 3px;
}

.quick-calendar-row {
    display:flex;
    flex-wrap:nowrap;
    align-items:center;
    gap:7px;
    overflow-x:auto;
    margin-top:12px;
    padding:10px 0 3px;
    border-top:1px solid #29374c;
}

.quick-calendar-label {
    flex:0 0 48px;
    font-size:11px;
    font-weight:700;
    color:#91a3ba;
    text-transform:uppercase;
    letter-spacing:.04em;
}

.quick-calendar-row .quick-page-button {
    min-width:45px;
    height:34px;
}

.quick-pagination-count {
    margin-top:12px;
    color:#91a3ba;
    font-size:12px;
}
</style>

<?php
    $last = $transactions->lastPage();
    $currentPage = $transactions->currentPage();

    $windowStart = max(1, min($currentPage - 3, $last - 6));
    $windowEnd = min($last, $windowStart + 6);

    $visiblePages = array_values(array_unique(array_merge(
        [1],
        range($windowStart, $windowEnd),
        [$last]
    )));

    $calendarQuery = request()->only([
        'account', 'q', 'category'
    ]);

    $monthNames = [
        '01'=>'Jan', '02'=>'Feb', '03'=>'Mar',
        '04'=>'Apr', '05'=>'May', '06'=>'Jun',
        '07'=>'Jul', '08'=>'Aug', '09'=>'Sep',
        '10'=>'Oct', '11'=>'Nov', '12'=>'Dec'
    ];
?>

<div class="quick-pagination-wrap">

    @if($transactions->hasPages())
        <nav class="quick-pagination-buttons"
             aria-label="Transaction pages">

            @if($transactions->onFirstPage())
                <span class="quick-page-button navigation disabled">‹ Prev</span>
            @else
                <a class="quick-page-button navigation"
                   href="{{ $transactions->previousPageUrl() }}">‹ Prev</a>
            @endif

            @foreach($visiblePages as $page)
                @if(!$loop->first && $page > $visiblePages[$loop->index - 1] + 1)
                    <span class="quick-page-ellipsis">…</span>
                @endif

                @if($page === $currentPage)
                    <span class="quick-page-button active"
                          aria-current="page">{{ $page }}</span>
                @else
                    <a class="quick-page-button"
                       href="{{ $transactions->url($page) }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($transactions->hasMorePages())
                <a class="quick-page-button navigation"
                   href="{{ $transactions->nextPageUrl() }}">Next ›</a>
            @else
                <span class="quick-page-button navigation disabled">Next ›</span>
            @endif
        </nav>
    @endif

    <nav class="quick-calendar-row" aria-label="Filter by month">
        <span class="quick-calendar-label">Month</span>

        <a class="quick-page-button {{ $registerMonth === '' ? 'active' : '' }}"
           href="{{ route('quick.index', array_merge(
               $calendarQuery, ['year'=>$registerYear]
           )) }}">All</a>

        @foreach($monthNames as $number => $name)
            <?php $number = (string)$number; ?>

            @if(!$calendarMonths->contains($number) && $registerMonth !== $number)
                <span class="quick-page-button disabled"
                      title="No imported transactions">{{ $name }}</span>
            @else
                <a class="quick-page-button {{ $registerMonth === $number ? 'active' : '' }}"
                   href="{{ route('quick.index', array_merge(
                       $calendarQuery, [
                           'year'=>$registerYear,
                           'month'=>$registerMonth === $number ? '' : $number
                       ]
                   )) }}">{{ $name }}</a>
            @endif
        @endforeach
    </nav>

    <nav class="quick-calendar-row" aria-label="Filter by year">
        <span class="quick-calendar-label">Year</span>

        <a class="quick-page-button {{ $registerYear === '' ? 'active' : '' }}"
           href="{{ route('quick.index', array_merge(
               $calendarQuery, ['month'=>$registerMonth]
           )) }}">All</a>

        @foreach($calendarYears as $year)
            <a class="quick-page-button {{ $registerYear === $year ? 'active' : '' }}"
               href="{{ route('quick.index', array_merge(
                   $calendarQuery, [
                       'year'=>$registerYear === $year ? '' : $year,
                       'month'=>$registerMonth
                   ]
               )) }}">{{ $year }}</a>
        @endforeach
    </nav>

    <div class="quick-pagination-count">
        @if($transactions->total() > 0)
            Showing {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }}
            of {{ $transactions->total() }} transactions
        @else
            No matching transactions
        @endif
    </div>
</div>


<style>
/* QUICK FULL WIDTH CALENDAR V2 */

.quick-pagination-buttons {
    width:100%;
    flex-wrap:nowrap;
    gap:7px;
}

.quick-pagination-buttons .quick-page-button {
    flex:1 0 38px;
    padding:0 5px;
}

.quick-pagination-buttons .navigation {
    flex:0 0 70px;
}

.quick-calendar-row[aria-label="Filter by month"] {
    width:100%;
}

.quick-calendar-row[aria-label="Filter by month"]
.quick-page-button {
    flex:1 0 38px;
    min-width:38px;
    padding:0 4px;
}

.quick-calendar-row[aria-label="Filter by month"]
.quick-calendar-label {
    display:none;
}

.quick-page-ellipsis {
    flex:0 0 16px;
    text-align:center;
}
</style>

<script>
(() => {
    const nav = document.querySelector(
        '.quick-pagination-buttons'
    );

    if (!nav) return;

    const current = @json($transactions->currentPage());
    const last = @json($transactions->lastPage());
    const base = @json($transactions->url(1));

    const previous = nav.firstElementChild.cloneNode(true);
    const next = nav.lastElementChild.cloneNode(true);

    function renderPagination() {
        const width = nav.clientWidth;
        if (!width) return;

        const capacity = Math.max(
            3, Math.floor((width - 154) / 45)
        );

        function getPages(count) {
            const start = Math.max(
                1,
                Math.min(
                    current - Math.floor(count / 2),
                    last - count + 1
                )
            );

            const end = Math.min(last, start + count - 1);
            const pages = new Set([1, last, current]);

            for (let i = start; i <= end; i++) {
                pages.add(i);
            }

            const sorted = [...pages].sort((a,b) => a-b);
            const result = [];

            sorted.forEach((page, i) => {
                if (i && page > sorted[i-1] + 1) {
                    result.push('...');
                }
                result.push(page);
            });

            return result;
        }

        let count = Math.min(last, capacity);
        let pages = getPages(count);

        while (pages.length > capacity && count > 1) {
            pages = getPages(--count);
        }

        nav.replaceChildren(previous.cloneNode(true));

        pages.forEach(page => {
            if (page === '...') {
                const dots = document.createElement('span');
                dots.className = 'quick-page-ellipsis';
                dots.textContent = '…';
                nav.append(dots);
                return;
            }

            const active = page === current;
            const button = document.createElement(
                active ? 'span' : 'a'
            );

            button.className =
                'quick-page-button' +
                (active ? ' active' : '');

            button.textContent = page;

            if (active) {
                button.setAttribute('aria-current', 'page');
            } else {
                const url = new URL(base, location.origin);
                url.searchParams.set('page', page);
                button.href = url.toString();
            }

            nav.append(button);
        });

        nav.append(next.cloneNode(true));
    }

    renderPagination();

    new ResizeObserver(renderPagination).observe(nav);
})();
</script>
