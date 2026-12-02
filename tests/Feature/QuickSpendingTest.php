<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickSpendingTest extends TestCase
{
    use RefreshDatabase;

    private function expense(User $user): Transaction
    {
        $account = Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => 100000,
        ]);

        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'posted_on' => now()->toDateString(),
            'payee' => 'Spectrum',
            'merchant_name' => 'Spectrum',
            'amount_cents' => -7000,
        ]);
    }

    public function test_default_and_override(): void
    {
        $user = User::factory()->create();
        $transaction = $this->expense($user);

        $this->actingAs($user)->post(
            route('quick.spending.default'), [
                'merchant_name' => 'Spectrum',
                'classification' => 'usual',
            ]
        )->assertRedirect();

        $this->get(route('quick.spending.index'))
            ->assertOk()
            ->assertViewHas('selected', fn ($row) =>
                $row['usual'] === 7000 &&
                $row['extra'] === 0
            );

        $this->patch(
            route('quick.spending.update', $transaction), [
                'classification' => 'extra',
            ]
        )->assertRedirect();

        $this->get(route('quick.spending.index'))
            ->assertOk()
            ->assertViewHas('selected', fn ($row) =>
                $row['usual'] === 0 &&
                $row['extra'] === 7000
            );

        $this->patch(
            route('quick.spending.update', $transaction), [
                'classification' => 'excluded',
            ]
        )->assertRedirect();

        $this->get(route('quick.spending.index'))
            ->assertViewHas('selected', fn ($row) =>
                $row['excluded'] === 7000 &&
                $row['total'] === 0
            );
    }

    public function test_user_isolation(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $transaction = $this->expense($other);

        $this->actingAs($user)->patch(
            route('quick.spending.update', $transaction), [
                'classification' => 'usual',
            ]
        )->assertNotFound();

        $this->get(route('quick.spending.index'))
            ->assertOk()
            ->assertViewHas('selected', fn ($row) =>
                $row['total'] === 0
            );
    }

    public function test_smart_categorizer_saves_spending(): void
    {
        $user = User::factory()->create();
        $transaction = $this->expense($user);

        $url = route(
            'quick.transactions.category', $transaction
        );

        $this->actingAs($user)->patchJson($url, [
            'smart_categorize' => true,
            'category_id' => null,
            'merchant_name' => 'Spectrum',
            'match_words' => ['Spectrum'],
            'spending_class' => 'usual',
            'remember_spending' => true,
        ])->assertOk()
          ->assertJsonPath('spending_class', 'usual');

        $this->get(route('quick.index'))
            ->assertOk()
            ->assertSee('data-spending-class="usual"', false);

        $this->get(route('quick.spending.index'))
            ->assertOk()
            ->assertViewHas('selected', fn ($row) =>
                $row['usual'] === 7000
            );

        $this->patchJson($url, [
            'smart_categorize' => true,
            'category_id' => null,
            'merchant_name' => 'Spectrum',
            'match_words' => ['Spectrum'],
            'spending_class' => 'extra',
            'remember_spending' => false,
        ])->assertOk()
          ->assertJsonPath('spending_class', 'extra');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'spending_class' => 'extra',
        ]);

        $this->assertDatabaseHas('quick_spending_defaults', [
            'user_id' => $user->id,
            'classification' => 'usual',
        ]);

        $this->patchJson($url, [
            'smart_categorize' => true,
            'category_id' => null,
            'merchant_name' => 'Spectrum',
            'match_words' => ['Spectrum'],
            'spending_class' => 'inherit',
        ])->assertOk()
          ->assertJsonPath('spending_class', 'usual');
    }
}
