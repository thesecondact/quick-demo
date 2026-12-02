<?php

namespace App\Support;

use App\Models\Category;
use App\Models\User;

class QuickDefaultCategories
{
    public const DEFAULTS = [
        'Groceries'       => '#43BCAE',
        'Eating Out'      => '#E9A34B',
        'Utilities'       => '#69A9ED',
        'Housing'         => '#B39AF5',
        'Transportation'  => '#ED8585',
        'Healthcare'      => '#88C978',
        'Entertainment'   => '#EF8FB5',
        'Shopping'        => '#9AA9BC',
        'Insurance'       => '#69A9ED',
        'Income'          => '#88C978',
        'Coffee'          => '#E9A34B',
        'Music and Band'  => '#B39AF5',
    ];

    public static function install(User $user): int
    {
        $created = 0;

        foreach (self::DEFAULTS as $name => $color) {
            $category = Category::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $name,
                ],
                [
                    'color' => $color,
                    'is_starter' => true,
                ]
            );

            if ($category->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }
}
