<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\User;
use App\Support\QuickMerchantNames;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickMerchantMemoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeTransaction(User $user): Transaction
    {
        $account = Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => 0,
        ]);

        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'posted_on' => '2026-10-22',
            'payee' => 'ROCKYMTN/PACIFIC TYPE: POWER BILL',
            'amount_cents' => -13400,
        ]);
    }

    public function test_category_change_creates_permanent_merchant_rule(): void
    {
        $user = User::factory()->create();
        $transaction = $this->makeTransaction($user);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Utilities',
        ]);

        $this->actingAs($user)
            ->patchJson(
                route('quick.transactions.category', $transaction),
                ['category_id' => $category->id]
            )
            ->assertOk();

        $this->assertDatabaseHas('merchant_rules', [
            'user_id' => $user->id,
            'merchant_key' => 'pacific power',
            'category_id' => $category->id,
        ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_merchant_rule_survives_transaction_deletion(): void
    {
        $user = User::factory()->create();
        $transaction = $this->makeTransaction($user);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Utilities',
        ]);

        $this->actingAs($user)->patchJson(
            route('quick.transactions.category', $transaction),
            ['category_id' => $category->id]
        )->assertOk();

        $transaction->delete();

        $this->assertDatabaseMissing('transactions', [
            'id' => $transaction->id,
        ]);

        $this->assertDatabaseHas('merchant_rules', [
            'user_id' => $user->id,
            'merchant_key' => 'pacific power',
            'category_id' => $category->id,
        ]);
    }

    public function test_users_cannot_change_other_users_transactions(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $transaction = $this->makeTransaction($owner);

        $category = Category::create([
            'user_id' => $stranger->id,
            'name' => 'Private category',
        ]);

        $this->actingAs($stranger)
            ->patchJson(
                route('quick.transactions.category', $transaction),
                ['category_id' => $category->id]
            )
            ->assertNotFound();

        $this->assertSame(0, MerchantRule::count());
    }

    public function test_merchant_name_edit_updates_saved_rule(): void
    {
        $user = User::factory()->create();
        $transaction = $this->makeTransaction($user);

        $this->actingAs($user)
            ->patchJson(
                route('quick.transactions.merchant', $transaction),
                ['merchant_name' => 'My Electric Company']
            )
            ->assertOk();

        $this->assertDatabaseHas('merchant_rules', [
            'user_id' => $user->id,
            'merchant_key' => 'pacific power',
            'merchant_name' => 'My Electric Company',
        ]);
    }

    public function test_bank_description_normalizes_consistently(): void
    {
        $key = QuickMerchantNames::key(
            'ROCKYMTN/PACIFIC TYPE: POWER BILL'
        );

        $this->assertSame('pacific power', $key);
    }


    public function test_smart_category_correction_requires_permission(): void
    {
        $user = User::factory()->create();

        $original = $this->makeTransaction($user);
        $matching = $this->makeTransaction($user);
        $unrelated = $this->makeTransaction($user);
        $alreadyCorrect = $this->makeTransaction($user);

        $old = Category::create([
            'user_id' => $user->id,
            'name' => 'Housing',
        ]);

        $new = Category::create([
            'user_id' => $user->id,
            'name' => 'Utilities',
        ]);

        $matching->update(['category_id' => $old->id]);

        $unrelated->update([
            'payee' => 'HOME DEPOT',
            'category_id' => $old->id,
        ]);

        $alreadyCorrect->update([
            'category_id' => $new->id,
        ]);

        $otherUser = User::factory()->create();
        $private = $this->makeTransaction($otherUser);

        $url = route('quick.transactions.category', $original);

        $payload = [
            'smart_categorize' => true,
            'category_id' => $new->id,
            'merchant_name' => 'Pacific Power',
            'match_words' => ['ROCKYMTN/PACIFIC'],
            'apply_matches' => true,
        ];

        $this->actingAs($user)->patchJson(
            $url,
            array_merge($payload, ['preview_matches' => true])
        )->assertOk()
         ->assertJsonPath('incorrect_category_count', 1)
         ->assertJsonPath('correct_category_count', 1);

        // No overwrite permission: protect existing categories.
        $this->patchJson($url, $payload)
            ->assertOk()
            ->assertJsonPath('recategorized_count', 0);

        $this->assertEquals(
            $old->id, $matching->fresh()->category_id
        );

        // Explicit permission: correct the matching transaction.
        $this->patchJson(
            $url,
            array_merge($payload, ['replace_categories' => true])
        )->assertOk()
         ->assertJsonPath('recategorized_count', 1)
         ->assertJsonPath('updated_count', 1);

        $this->assertEquals(
            $new->id, $matching->fresh()->category_id
        );

        $this->assertEquals(
            $old->id, $unrelated->fresh()->category_id
        );

        $this->assertEquals(
            $new->id, $alreadyCorrect->fresh()->category_id
        );

        $this->assertNull($private->fresh()->category_id);
    }

}
