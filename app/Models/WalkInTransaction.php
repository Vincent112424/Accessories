<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalkInTransaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'total_amount',
        'payment_method',
        'payment_amount',
        'change_amount',
        'created_by',
    ];
}
