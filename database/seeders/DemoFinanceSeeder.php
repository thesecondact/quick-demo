<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DemoFinanceSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new \RuntimeException('Demo seeder is local-only.');
        }

        if (config('database.default') !== 'sqlite' ||
            realpath(config('database.connections.sqlite.database'))
                !== realpath(database_path('database.sqlite'))) {
            throw new \RuntimeException('Unexpected database configuration.');
        }

        $password = Str::random(16);

        $count = DB::transaction(function () use ($password) {
            $user = User::where('email', 'demo@example.com')->firstOrFail();

            $user->password = Hash::make($password);
            $user->save();

            $account = Account::firstOrCreate(
                ['user_id' => $user->id, 'name' => 'Checking'],
                ['type' => 'checking', 'opening_balance_cents' => 450000]
            );

            $account->opening_balance_cents = 450000;
            $account->save();

            $categories = Category::where('user_id', $user->id)
                ->pluck('id', 'name');

            $count = 0;

            mt_srand(42);

            $add = function ($date, $name, $cents, $category, $class)
                use ($user, $account, $categories, &$count) {

                if ($date->gt(today())) {
                    return;
                }

                $key = 'demo-' . $date->format('Y-m-d')
                    . '-' . Str::slug($name);

                $t = Transaction::firstOrNew([
                    'account_id' => $account->id,
                    'import_key' => $key,
                ]);

                $t->user_id = $user->id;
                $t->category_id = $categories[$category] ?? null;
                $t->posted_on = $date;
                $t->payee = $name;
                $t->merchant_name = $name;
                $t->amount_cents = $cents;
                $t->spending_class = $class;
                $t->memo = 'Fictional demonstration data';
                $t->save();

                $count++;
            };

            $start = today()->startOfMonth()->subMonths(6);

            for ($m = 0; $m <= 6; $m++) {
                $month = $start->copy()->addMonths($m);

                $fixed = [
                    [1, 'Example Employer', 260000, 'Income', 'excluded'],
                    [2, 'Apartment Rent', -145000, 'Housing', 'usual'],
                    [5, 'Internet Service', -7500, 'Utilities', 'usual'],
                    [8, 'Auto Insurance', -18500, 'Insurance', 'usual'],
                    [10, 'Electric Company', -12500, 'Utilities', 'usual'],
                    [12, 'Streaming Service', -1899, 'Entertainment', 'usual'],
                    [15, 'Example Employer', 260000, 'Income', 'excluded'],
                    [18, 'Mobile Phone', -6500, 'Utilities', 'usual'],
                    [22, 'Health Insurance', -10000, 'Insurance', 'usual'],
                ];

                foreach ($fixed as [$day, $name, $amount, $cat, $class]) {
                    $add($month->copy()->day($day), $name, $amount, $cat, $class);
                }

                for ($d = 1; $d <= $month->daysInMonth; $d++) {
                    $date = $month->copy()->day($d);

                    if ($d % 2 === 0) {
                        $add($date, 'Corner Coffee', -mt_rand(450,850), 'Coffee', 'extra');
                    }

                    if ($d % 3 === 0) {
                        $add($date, 'Fresh Market', -mt_rand(3500,8500), 'Groceries', 'extra');
                    }

                    if ($d % 4 === 0) {
                        $add($date, 'Local Cafe', -mt_rand(1400,3600), 'Eating Out', 'extra');
                    }

                    if ($d % 5 === 0) {
                        $add($date, 'Highway Fuel', -mt_rand(3500,6500), 'Transportation', 'extra');
                    }

                    if ($d % 6 === 0) {
                        $add($date, 'General Store', -mt_rand(1800,9500), 'Shopping', 'extra');
                    }
                }

                $extras = [
                    ['Weekend Trip', -42000, 'Extras'],
                    ['Computer Equipment', -68000, 'Shopping'],
                    ['Concert Tickets', -13500, 'Entertainment'],
                    ['Vehicle Repair', -89000, 'Transportation'],
                    ['New Furniture', -54000, 'Housing'],
                    ['Music Equipment', -37500, 'Music and Band'],
                    ['Holiday Shopping', -28000, 'Shopping'],
                ];

                [$name, $amount, $cat] = $extras[$m];

                $add($month->copy()->day(19), $name, $amount, $cat, 'extra');
            }

            return $count;
        });

        $this->command->info("Demo transactions generated: {$count}");
        $this->command->info('Login: demo@example.com');
        $this->command->info("Local demo password: {$password}");
    }
}
