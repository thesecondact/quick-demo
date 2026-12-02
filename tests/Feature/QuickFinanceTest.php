<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickFinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_finance_pages_require_login(): void
    {
        $this->get('/quick')->assertRedirect();
    }

    public function test_account_and_transaction_store_exact_cents(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/quick/accounts', [
            'name' => 'Checking', 'type' => 'checking', 'opening_balance' => '100.05'
        ])->assertRedirect();
        $account = Account::firstOrFail();
        $this->assertSame(10005, $account->opening_balance_cents);
        $this->actingAs($user)->post('/quick/transactions', [
            'account_id' => $account->id, 'posted_on' => '2026-10-22',
            'payee' => 'Coffee', 'direction' => 'out', 'amount' => '3.09'
        ])->assertRedirect();
        $this->assertDatabaseHas('transactions', ['user_id' => $user->id, 'amount_cents' => -309]);
    }

    public function test_users_cannot_post_to_other_users_accounts(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $account = Account::create(['user_id' => $owner->id, 'name' => 'Private', 'type' => 'checking']);
        $this->actingAs($other)->post('/quick/transactions', [
            'account_id' => $account->id, 'posted_on' => '2026-10-22',
            'payee' => 'Bad charge', 'direction' => 'out', 'amount' => '99.00'
        ])->assertSessionHasErrors('account_id');
        $this->assertDatabaseCount('transactions', 0);
    }
}
