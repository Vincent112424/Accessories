<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'address',
        'item', 'quantity', 'payment',
        'subtotal', 'tax', 'total', 'status', 'payment_status',
        'gcash_reference', 'gcash_receipt',
        'deliverer_id', 'assigned_at', 'courier',
        'rider_status', 'payment_method', 'total_amount'
    ];
}
