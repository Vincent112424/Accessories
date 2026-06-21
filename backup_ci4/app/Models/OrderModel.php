<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'phone', 'email', 'address',
        'item', 'quantity', 'payment',
        'subtotal', 'tax', 'total', 'status', 'payment_status',
        'gcash_reference', 'gcash_receipt',
        'created_at'
    ];
}
