<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickBulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function transactionFor(User $user, int $amount): Transaction
    {
        $account = Account::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Checking'],
            ['type' => 'checking', 'opening_balance_cents' => 0]
        );

        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'posted_on' => '2026-10-23',
            'payee' => 'TEST MERCHANT',
            'amount_cents' => $amount,
        ]);
    }

    public function test_multiple_selected_transactions_are_deleted(): void
    {
        $user = User::factory()->create();

        $first = $this->transactionFor($user, -700);
        $second = $this->transactionFor($user, -750);
        $third = $this->transactionFor($user, -2000);

        $this->actingAs($user)
            ->delete(route('quick.transactions.bulk-delete'), [
                'transaction_ids' => [$first->id, $second->id],
            ])
            ->assertRedirect(route('quick.index'));

        $this->assertDatabaseMissing('transactions', ['id' => $first->id]);
        $this->assertDatabaseMissing('transactions', ['id' => $second->id]);
        $this->assertDatabaseHas('transactions', ['id' => $third->id]);

        $this->assertSame(1, Transaction::count());
    }

    public function test_cannot_delete_another_users_transactions(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $mine = $this->transactionFor($owner, -700);
        $theirs = $this->transactionFor($stranger, -750);

        $this->actingAs($owner)
            ->delete(route('quick.transactions.bulk-delete'), [
                'transaction_ids' => [$mine->id, $theirs->id],
            ])
            ->assertSessionHasErrors('transaction_ids');

        // All-or-nothing: neither transaction was deleted.
        $this->assertDatabaseHas('transactions', ['id' => $mine->id]);
        $this->assertDatabaseHas('transactions', ['id' => $theirs->id]);
    }

    public function test_deleting_transactions_preserves_merchant_rules(): void
    {
        $user = User::factory()->create();
        $transaction = $this->transactionFor($user, -700);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Eating Out',
        ]);

        $rule = MerchantRule::create([
            'user_id' => $user->id,
            'merchant_key' => 'test merchant',
            'merchant_name' => 'Test Merchant',
            'category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->delete(route('quick.transactions.bulk-delete'), [
                'transaction_ids' => [$transaction->id],
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('transactions', [
            'id' => $transaction->id,
        ]);

        $this->assertDatabaseHas('merchant_rules', [
            'id' => $rule->id,
            'category_id' => $category->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_empty_selection_is_rejected(): void
    {
        $user = User::factory()->create();
        $transaction = $this->transactionFor($user, -700);

        $this->actingAs($user)
            ->delete(route('quick.transactions.bulk-delete'), [
                'transaction_ids' => [],
            ])
            ->assertSessionHasErrors('transaction_ids');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
        ]);
    }

    public function test_duplicate_ids_are_rejected(): void
    {
        $user = User::factory()->create();
        $transaction = $this->transactionFor($user, -700);

        $this->actingAs($user)
            ->delete(route('quick.transactions.bulk-delete'), [
                'transaction_ids' => [
                    $transaction->id,
                    $transaction->id,
                ],
            ])
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
        ]);
    }

    public function test_bulk_deletion_requires_login(): void
    {
        $this->delete(route('quick.transactions.bulk-delete'), [
            'transaction_ids' => [1],
        ])->assertRedirect();

        $this->assertGuest();
    }
}
