<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Balance extends Model
{
    protected $fillable = [
        'user_id',
        'type', // invest, referral, withdraw, recharge
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
