<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Active_product extends Model
{
    //
    protected $fillable = [
        'product_id',
        'user_id',
        'name',
        'daily',
        'duration',
        'total',
        'commission',
        'status',
        'image',
        'expires',
        'price',
    ];

    protected $casts = [
        'expires' => 'datetime',
        'daily' => 'decimal:2',
        'price' => 'decimal:2',
    ];
}
