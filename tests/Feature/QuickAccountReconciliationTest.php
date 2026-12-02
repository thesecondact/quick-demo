<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickAccountReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private function makeAccount(User $user): Account
    {
        return Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => 0,
        ]);
    }

    private function accountData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance' => '0.00',
        ], $overrides);
    }

    public function test_historical_checkpoint_ignores_later_transactions(): void
    {
        $user = User::factory()->create();
        $account = $this->makeAccount($user);

        foreach ([
            ['2026-10-10', 10000],
            ['2026-10-15', -2500],
            ['2026-10-20', -4000],
        ] as [$date, $amount]) {
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $account->id,
                'posted_on' => $date,
                'payee' => 'Test transaction',
                'amount_cents' => $amount,
            ]);
        }

        $this->actingAs($user)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'checkpoint_date' => '2026-10-15',
                'checkpoint_balance' => '500.00',
            ]))
            ->assertRedirect();

        $account->refresh();

        // Transactions through October 15 total $75.
        // Beginning balance must therefore be $425.
        $this->assertSame(42500, (int) $account->opening_balance_cents);

        // Later transaction remains untouched.
        $this->assertSame(3, $account->transactions()->count());
        $this->assertSame(46000, (int) (
            $account->opening_balance_cents
            + $account->transactions()->sum('amount_cents')
        ));
    }

    public function test_beginning_balance_can_be_edited_without_checkpoint(): void
    {
        $user = User::factory()->create();
        $account = $this->makeAccount($user);

        $this->actingAs($user)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'opening_balance' => '1234.56',
            ]))
            ->assertRedirect();

        $this->assertSame(123456, (int) $account->fresh()->opening_balance_cents);
    }

    public function test_user_cannot_edit_another_users_account(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $account = $this->makeAccount($owner);

        $this->actingAs($other)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'opening_balance' => '9999.99',
            ]))
            ->assertNotFound();

        $this->assertSame(0, (int) $account->fresh()->opening_balance_cents);
    }

    public function test_checkpoint_requires_date_and_balance_together(): void
    {
        $user = User::factory()->create();
        $account = $this->makeAccount($user);

        $this->actingAs($user)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'checkpoint_date' => '2026-10-15',
            ]))
            ->assertSessionHasErrors('checkpoint_balance');

        $this->actingAs($user)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'checkpoint_balance' => '500.00',
            ]))
            ->assertSessionHasErrors('checkpoint_date');
    }

    public function test_future_checkpoint_is_rejected(): void
    {
        $user = User::factory()->create();
        $account = $this->makeAccount($user);

        $this->actingAs($user)
            ->patch(route('quick.accounts.update', $account), $this->accountData([
                'checkpoint_date' => now()->addDays(5)->toDateString(),
                'checkpoint_balance' => '500.00',
            ]))
            ->assertSessionHasErrors('checkpoint_date');
    }
}
