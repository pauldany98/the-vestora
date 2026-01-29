<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hisotry extends Model
{
    //
    protected $fillable = [
        'user_id',
        'action',
        'amount',
        'type',
        'date',
        'status',
        'balance',
        'transaction_id',
        'account_number',
        'bank_name',
        'account_name',
    ];
}
