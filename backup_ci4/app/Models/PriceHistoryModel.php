<?php

namespace App\Models;

use CodeIgniter\Model;

class PriceHistoryModel extends Model
{
    protected $table = 'price_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'old_price', 'new_price', 'changed_at'];
}