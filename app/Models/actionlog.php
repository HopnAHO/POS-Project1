<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class actionlog extends Model
{
    protected $fillable = [
        'users_id',
        'products_id',
        'action',
    ];
}
