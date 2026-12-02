<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\QuickDefaultCategories;
use Illuminate\Console\Command;

class InstallQuickDefaultCategories extends Command
{
    protected $signature = 'quick:install-default-categories';

    protected $description = 'Install missing Quick starter categories for existing users';

    public function handle(): int
    {
        $total = 0;
        $users = 0;

        User::query()->chunkById(100, function ($batch) use (&$total, &$users) {
            foreach ($batch as $user) {
                $total += QuickDefaultCategories::install($user);
                $users++;
            }
        });

        $this->info("Checked {$users} users. Created {$total} missing categories.");

        return self::SUCCESS;
    }
}
