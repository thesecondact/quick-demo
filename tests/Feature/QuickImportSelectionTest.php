<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickImportSelectionTest extends TestCase
{
    use RefreshDatabase;

    private function fixtures(): array
    {
        $user = User::factory()->create();

        $account = Account::create([
            'user_id' => $user->id,
            'name' => 'Checking',
            'type' => 'checking',
            'opening_balance_cents' => 0,
        ]);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Shopping',
        ]);

        $preview = [
            'user_id' => $user->id,
            'account_id' => $account->id,
            'account_name' => $account->name,
            'created_at' => now()->timestamp,
            'rows' => [],
        ];

        foreach ([700, 1200, 2500] as $index => $cents) {
            $preview['rows'][] = [
                'date' => '2026-10-23',
                'payee' => "TEST MERCHANT PURCHASE {$index}",
                'amount_cents' => -$cents,
                'key' => hash('sha256', "test-import-{$index}"),
                'duplicate' => false,
                'merchant_name' => 'Test Merchant',
                'suggested_category_id' => null,
            ];
        }

        return [$user, $account, $category, $preview];
    }

    public function test_only_checked_rows_are_imported(): void
    {
        [$user, $account, $category, $preview] = $this->fixtures();

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'selection_enabled' => '1',
                'include_rows' => [
                    0 => '1',
                    2 => '1',
                ],
                'categories' => [
                    0 => $category->id,
                    2 => $category->id,
                ],
            ])
            ->assertRedirect();

        $this->assertSame(2, Transaction::count());

        $this->assertDatabaseMissing('transactions', [
            'account_id' => $account->id,
            'amount_cents' => -1200,
        ]);

        $this->assertSame(
            2,
            Transaction::where('category_id', $category->id)->count()
        );
    }

    public function test_excluded_rows_cannot_create_merchant_rules(): void
    {
        [$user, $account, $category, $preview] = $this->fixtures();

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'selection_enabled' => '1',
                'include_rows' => [0 => '1'],
                'remember_merchants' => [1 => '1'],
                'merchant_names' => [1 => 'Test Merchant'],
                'match_texts' => [1 => 'TEST MERCHANT'],
            ])
            ->assertSessionHasErrors();

        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, MerchantRule::count());
    }

    public function test_no_selected_rows_imports_nothing(): void
    {
        [$user, $account, $category, $preview] = $this->fixtures();

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'selection_enabled' => '1',
            ])
            ->assertRedirect();

        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, MerchantRule::count());
    }

    public function test_reimport_does_not_duplicate_existing_rows(): void
    {
        [$user, $account, $category, $preview] = $this->fixtures();

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'posted_on' => '2026-10-23',
            'payee' => $preview['rows'][0]['payee'],
            'amount_cents' => -700,
            'import_key' => $preview['rows'][0]['key'],
        ]);

        $preview['rows'][0]['duplicate'] = true;

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'selection_enabled' => '1',
                'include_rows' => [1 => '1'],
            ])
            ->assertRedirect();

        $this->assertSame(2, Transaction::count());

        $this->assertSame(
            1,
            Transaction::where(
                'import_key', $preview['rows'][0]['key']
            )->count()
        );
    }
}
