<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickSurplusTest extends TestCase
{
    use RefreshDatabase;

    public function test_surplus_reserves_only_unpaid_usual_spending(): void
    {
        $user = User::factory()->create();

        $account = Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => 1000000,
        ]);

        $add = function ($date, $merchant, $amount, $class)
            use ($user, $account) {

            $t = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $account->id,
                'posted_on' => $date,
                'payee' => $merchant,
                'merchant_name' => $merchant,
                'amount_cents' => $amount,
            ]);

            $t->spending_class = $class;
            $t->save();

            return $t;
        };

        $add('2025-12-31', 'Opening history', 100, 'excluded');

        foreach (['01', '02', '03'] as $month) {
            $add("2026-$month-02", 'Mortgage', -100000, 'usual');
            $add("2026-$month-03", 'Netflix', -1800, 'usual');
        }

        // Overspending at Netflix cannot cancel the mortgage reserve.
        $add('2026-04-03', 'Netflix', -3000, 'usual');

        // Unusual spending affects actual balance, not usual forecast.
        $add('2026-04-04', 'Guitar', -50000, 'extra');

        // A later payment must not influence the April 10 estimate.
        $add('2026-04-20', 'Mortgage', -100000, 'usual');

        $this->actingAs($user)
            ->get(route('quick.water-level', [
                'water_date' => '2026-04-10',
                'water_months' => 1,
                'trend_account' => $account->id,
                'surplus_months' => 3,
            ]))
            ->assertOk()
            ->assertViewHas('surplusLatest', fn ($s) =>
                $s['available'] &&
                $s['expected'] === 101800 &&
                $s['paid'] === 3000 &&
                $s['remaining'] === 100000 &&
                $s['surplus'] === 541700
            );
    }

    public function test_insufficient_history_is_not_zero_obligations(): void
    {
        $result = \App\Support\QuickSurplus::estimate(
            collect(),
            collect(),
            \Carbon\Carbon::parse('2026-04-10'),
            300000,
            3
        );

        $this->assertFalse($result['available']);
        $this->assertNull($result['surplus']);
    }
}
