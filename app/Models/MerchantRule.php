<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantRule extends Model
{
    protected $fillable = [
        'user_id', 'merchant_key', 'merchant_name', 'category_id', 'match_text', 'sort_order',
    ];
}
