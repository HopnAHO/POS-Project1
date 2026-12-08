<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable = [
        'users_id',
        'products_id',
        'count',
        'status',
        'order_code',

    ];
}
