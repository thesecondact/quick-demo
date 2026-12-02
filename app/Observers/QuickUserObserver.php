<?php

namespace App\Observers;

use App\Models\User;
use App\Support\QuickDefaultCategories;

class QuickUserObserver
{
    public function created(User $user): void
    {
        QuickDefaultCategories::install($user);
    }
}
