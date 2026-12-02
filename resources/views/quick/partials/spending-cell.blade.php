<td>
<?php if ($transaction->amount_cents < 0): ?>
    <form method="POST"
          action="{{ route('quick.spending.update', $transaction) }}">
        @csrf
        @method('PATCH')
        @php
            $spendingClass = \App\Support\QuickSpending::classification(
                $transaction, $spendingDefaults
            );
        @endphp
        <select name="classification"
                aria-label="Spending classification"
                onchange="this.form.requestSubmit()"
                style="width:82px;max-width:100%;background:#142238;
                       color:{{ [
                           'usual'=>'#65dac8',
                           'extra'=>'#f3ae61',
                           'excluded'=>'#adb4e8',
                           'unclassified'=>'#a6b9cc'
                       ][$spendingClass] }};
                       border:1px solid #3b4b60;
                       padding:3px;border-radius:6px;font-size:12px">
            @foreach([
                'inherit'=>'Use default',
                'usual'=>'Usual',
                'extra'=>'Extra',
                'unclassified'=>'Unclass',
                'excluded'=>'Exclud'
            ] as $key=>$label)
                <option value="{{ $key }}"
                    @selected(($transaction->spending_class ?? 'inherit') === $key)>
                    {{ $key === 'inherit'
                        ? (['unclassified'=>'Unclass', 'excluded'=>'Exclud'][$spendingClass] ?? ucfirst($spendingClass))
                        : $label }}
                </option>
            @endforeach
        </select>
    </form>
    <small style="font-size:10px;white-space:nowrap">
        <a href="{{ route('quick.spending.index', [
            'merchant'=>$transaction->display_merchant
        ]) }}" style="color:#91a3ba">
            Remember
        </a>
    </small>
<?php else: ?>
    —
<?php endif; ?>
</td>
