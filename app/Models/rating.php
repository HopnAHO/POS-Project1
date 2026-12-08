<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating extends Model
{
    protected $fillable = [
        'users_id',
        'products_id',
        'count',

    ];
}
