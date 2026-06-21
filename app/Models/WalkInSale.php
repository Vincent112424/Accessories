<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalkInSale extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'payment_method',
    ];
}
