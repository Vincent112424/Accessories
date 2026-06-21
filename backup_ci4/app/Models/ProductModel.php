<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 
        'description', 
        'price', 
        'image', 
        'stock', 
        'category',
        'created_at',
        'updated_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';
    
    protected $validationRules = [
        'name' => 'required|min_length[3]',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'category' => 'required'
    ];
    
    protected $validationMessages = [
        'name' => [
            'required' => 'Product name is required',
            'min_length' => 'Product name must be at least 3 characters long'
        ],
        'description' => [
            'required' => 'Product description is required'
        ],
        'price' => [
            'required' => 'Product price is required',
            'numeric' => 'Price must be a valid number'
        ],
        'stock' => [
            'required' => 'Stock quantity is required',
            'integer' => 'Stock must be a valid integer'
        ],
        'category' => [
            'required' => 'Product category is required'
        ]
    ];
    
    public function getProducts($limit = null, $category = null)
    {
        $builder = $this->builder();
        
        if ($category) {
            $builder->where('category', $category);
        }
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }
    
    public function getLowStockProducts($threshold = 5)
    {
        return $this->where('stock <=', $threshold)->findAll();
    }
}
