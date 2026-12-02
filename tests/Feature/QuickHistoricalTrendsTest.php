<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickHistoricalTrendsTest extends TestCase
{
    use RefreshDatabase;

    private function account(User $user, int $opening = 100000): Account
    {
        return Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => $opening,
        ]);
    }

    private function transaction(
        User $user,
        Account $account,
        string $date,
        int $amount,
        string $merchant = 'Test Merchant'
    ): Transaction {
        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'posted_on' => $date,
            'payee' => $merchant,
            'merchant_name' => $merchant,
            'amount_cents' => $amount,
        ]);
    }

    private function trends(User $user, array $params = [])
    {
        return $this->actingAs($user)->get(
            route('quick.reports.index', array_merge([
                'month' => '2026-10',
                'trend_start' => '2026-01',
                'trend_end' => '2026-03',
                'trend_mode' => 'balance',
                'trend_day' => 30,
            ], $params))
        );
    }

    public function test_balance_history_uses_monthly_checkpoints(): void
    {
        $user = User::factory()->create();
        $account = $this->account($user);

        $this->transaction($user, $account, '2026-01-10', 20000);
        $this->transaction($user, $account, '2026-01-31', -5000);
        $this->transaction($user, $account, '2026-02-15', -10000);
        $this->transaction($user, $account, '2026-03-20', 30000);

        $this->trends($user)
            ->assertOk()
            ->assertViewHas('trendRows', function ($rows) {
                return $rows->pluck('value')->all() === [
                    120000, 105000, 135000,
                ];
            });
    }

    public function test_february_checkpoint_clamps_to_last_day(): void
    {
        $user = User::factory()->create();
        $account = $this->account($user);

        $this->transaction($user, $account, '2026-02-28', -2500);

        $this->trends($user)
            ->assertOk()
            ->assertViewHas('trendRows', function ($rows) {
                return $rows[1]['date'] === 'Feb 28, 2026'
                    && $rows[1]['value'] === 97500;
            });
    }

    public function test_merchant_history_preserves_individual_charges(): void
    {
        $user = User::factory()->create();
        $account = $this->account($user);

        $this->transaction($user, $account, '2026-01-10', -1599, 'Netflix');
        $this->transaction($user, $account, '2026-02-10', -1799, 'Netflix');
        $this->transaction($user, $account, '2026-02-12', -2500, 'Other');

        $this->trends($user, [
            'trend_mode' => 'merchant',
            'trend_merchant' => 'Netflix',
        ])
            ->assertOk()
            ->assertViewHas('trendCharges', function ($charges) {
                return $charges->pluck('amount')->all() === [-1599, -1799];
            })
            ->assertViewHas('trendChargeGraphRows', function ($rows) {
                return $rows->count() === 2;
            });
    }

    public function test_balance_history_excludes_other_users_accounts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $mine = $this->account($user, 100000);
        $theirs = $this->account($other, 900000);

        $this->transaction($user, $mine, '2026-01-10', 10000);
        $this->transaction($other, $theirs, '2026-01-10', 500000);

        $this->trends($user)
            ->assertOk()
            ->assertViewHas('trendRows', function ($rows) {
                return $rows[0]['value'] === 110000;
            });
    }

    public function test_invalid_account_filter_does_not_expose_other_user_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $mine = $this->account($user, 100000);
        $theirs = $this->account($other, 900000);

        $this->transaction($user, $mine, '2026-01-10', 10000);
        $this->transaction($other, $theirs, '2026-01-10', 500000);

        $this->trends($user, [
            'trend_account' => (string) $theirs->id,
        ])
            ->assertOk()
            ->assertViewHas('trendAccount', '')
            ->assertViewHas('trendRows', function ($rows) {
                return $rows[0]['value'] === 110000;
            });
    }

    public function test_future_checkpoint_is_marked_partial(): void
    {
        Carbon::setTestNow('2026-10-30 12:00:00');

        try {
            $user = User::factory()->create();
            $this->account($user);

            $this->trends($user, [
                'trend_start' => '2026-10',
                'trend_end' => '2026-10',
                'trend_day' => 31,
            ])
                ->assertOk()
                ->assertViewHas('trendRows', function ($rows) {
                    return $rows->count() === 1
                        && $rows[0]['date'] === 'Oct 30, 2026'
                        && $rows[0]['partial'] === true;
                });
        } finally {
            Carbon::setTestNow();
        }
    }
}
