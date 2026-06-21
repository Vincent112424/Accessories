<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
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
        'created_at'
    ];

    protected $useTimestamps = false; // we already have created_at, no updated_at
}
