<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickImportMatchingTest extends TestCase
{
    use RefreshDatabase;

    private function setupPreview(User $user, Account $account): array
    {
        return [
            'user_id' => $user->id,
            'account_id' => $account->id,
            'account_name' => $account->name,
            'created_at' => now()->timestamp,
            'rows' => [
                [
                    'date' => '2026-10-23',
                    'payee' => 'TST* PHOODERY SALE A',
                    'amount_cents' => -700,
                    'key' => hash('sha256', 'sale-a'),
                    'duplicate' => false,
                    'merchant_name' => 'Phoodery',
                ],
                [
                    'date' => '2026-10-23',
                    'payee' => 'TST* PHOODERY SALE B',
                    'amount_cents' => -750,
                    'key' => hash('sha256', 'sale-b'),
                    'duplicate' => false,
                    'merchant_name' => 'Phoodery',
                ],
            ],
        ];
    }

    private function setupUser(): array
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
            'name' => 'Eating Out',
        ]);

        return [$user, $account, $category];
    }

    public function test_multiple_rows_keep_their_submitted_categories(): void
    {
        [$user, $account, $category] = $this->setupUser();

        $preview = $this->setupPreview($user, $account);

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'categories' => [
                    0 => $category->id,
                    1 => $category->id,
                ],
                'merchant_names' => [
                    0 => 'Phoodery',
                    1 => 'Phoodery',
                ],
            ])
            ->assertRedirect();

        $this->assertSame(2, Transaction::count());

        $this->assertSame(
            2,
            Transaction::where('category_id', $category->id)->count()
        );

        $this->assertSame(
            0,
            MerchantRule::count(),
            'Unchecking Remember must not create merchant rules.'
        );
    }

    public function test_remember_creates_rule_and_preserves_row_overrides(): void
    {
        [$user, $account, $category] = $this->setupUser();

        $other = Category::create([
            'user_id' => $user->id,
            'name' => 'Entertainment',
        ]);

        $preview = $this->setupPreview($user, $account);

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'categories' => [
                    0 => $category->id,
                    1 => $other->id,
                ],
                'merchant_names' => [
                    0 => 'Phoodery',
                    1 => 'Phoodery',
                ],
                'remember_merchants' => [
                    0 => '1',
                ],
                'match_texts' => [
                    0 => 'PHOODERY',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('merchant_rules', [
            'user_id' => $user->id,
            'match_text' => 'PHOODERY',
            'merchant_name' => 'Phoodery',
            'category_id' => $category->id,
        ]);

        $this->assertDatabaseHas('transactions', [
            'account_id' => $account->id,
            'amount_cents' => -750,
            'category_id' => $other->id,
        ]);

        $this->assertSame(1, MerchantRule::count());
    }

    public function test_existing_import_keys_remain_skipped(): void
    {
        [$user, $account, $category] = $this->setupUser();

        $preview = $this->setupPreview($user, $account);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'posted_on' => '2026-10-23',
            'payee' => 'TST* PHOODERY SALE A',
            'amount_cents' => -700,
            'import_key' => $preview['rows'][0]['key'],
        ]);

        $preview['rows'][0]['duplicate'] = true;

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'categories' => [
                    1 => $category->id,
                ],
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

    public function test_cannot_remember_merchant_on_duplicate_row(): void
    {
        [$user, $account, $category] = $this->setupUser();

        $preview = $this->setupPreview($user, $account);
        $preview['rows'][0]['duplicate'] = true;

        $this->actingAs($user)
            ->withSession(['quick_csv_preview' => $preview])
            ->post(route('quick.import.confirm'), [
                'remember_merchants' => [0 => '1'],
                'merchant_names' => [0 => 'Phoodery'],
                'match_texts' => [0 => 'PHOODERY'],
            ])
            ->assertSessionHasErrors();

        $this->assertSame(0, MerchantRule::count());
        $this->assertSame(0, Transaction::count());
    }
}
