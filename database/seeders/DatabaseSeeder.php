<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            ]
        );

        // Default checking account for a fresh installation.
        \App\Models\Account::firstOrCreate(
            [
                'user_id' => $user->id,
                'name' => 'Checking',
            ],
            [
                'type' => 'checking',
                'opening_balance_cents' => 0,
            ]
        );

        $categories = [
            'Coffee'         => '#986b48',
            'Eating Out'     => '#b98139',
            'Entertainment'  => '#a16085',
            'Extras'         => '#a48a38',
            'Groceries'      => '#388b72',
            'Healthcare'     => '#b76579',
            'Housing'        => '#6473a0',
            'Income'         => '#508e55',
            'Insurance'      => '#5982a9',
            'Music and Band' => '#9472ab',
            'Shopping'       => '#438c93',
            'Transportation' => '#b36d46',
            'Utilities'      => '#497fa8',
        ];

        foreach ($categories as $name => $color) {
            Category::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $name,
                ],
                [
                    'color' => $color,
                ]
            );
        }
    }
}
