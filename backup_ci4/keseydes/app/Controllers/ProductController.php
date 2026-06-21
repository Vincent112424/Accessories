<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Controller;

class ProductController extends Controller
{
    public function decrementStock($id = null)
    {
        $response = service('response');

        if ($id === null) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Product ID is required'
            ])->setStatusCode(400);
        }

        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Product not found'
            ])->setStatusCode(404);
        }

        $currentStock = (int)($product['stock'] ?? 0);

        if ($currentStock <= 0) {
            return $response->setJSON([
                'success' => false,
                'message' => 'Product is out of stock'
            ])->setStatusCode(409);
        }

        $newStock = $currentStock - 1;
        $productModel->update($id, ['stock' => $newStock]);

        return $response->setJSON([
            'success' => true,
            'stock' => $newStock
        ]);
    }
}