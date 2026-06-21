<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = 'orders';
    
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'item',
        'quantity',
        'payment',
        'subtotal',
        'tax',
        'total',
        'status',
        // created_at is automatic
    ];
}
