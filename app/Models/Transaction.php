<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'account_id', 'category_id', 'posted_on', 'payee', 'merchant_name', 'memo', 'amount_cents', 'import_key'];
    protected function casts(): array { return ['posted_on' => 'date']; }
    public function getDisplayMerchantAttribute(): string
    {
        return $this->merchant_name
            ?: \App\Support\QuickMerchantNames::suggest($this->payee);
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
