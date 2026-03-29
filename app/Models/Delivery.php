<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'market_name',
        'market_phone_number',
        'product_name',
        'product_type',
        'all_cost',
        'qarz',
        'amount',
        'date',
    ];

    /**
     * Casts orqali ma'lumot turlarini avtomatlashtirish (Laravel 12 uslubi).
     */
    protected function casts(): array
    {
        return [
            'qarz' => 'integer', // 0 yoki 1
            'all_cost' => 'decimal:2',
            'amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
