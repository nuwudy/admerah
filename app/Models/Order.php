<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_reference',
        'full_name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'payment_method',
        'status',
        'subtotal',
        'shipping',
        'total',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
