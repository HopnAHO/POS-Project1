<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    protected $fillable=[
        'name',
        'phone',
        'address',
        'order_code',
        'payment_type',
        'total_amt',
        'payslip_image'
    ];
}
