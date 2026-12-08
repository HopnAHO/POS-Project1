<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact extends Model
{
    protected $fillable = [
        'users_id',
        'title',
        'message',
        'status'
    ];
}
