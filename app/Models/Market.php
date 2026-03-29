<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Market extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
    ];

    /**
     * Do'kon qaysi foydalanuvchiga tegishli ekanligi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
