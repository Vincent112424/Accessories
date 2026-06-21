<?php
namespace App\Controllers;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\Controller;

class OrderController extends Controller
{
    // Save order
    public function save()
    {
        $orderModel = new OrderModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'phone'    => $this->request->getPost('phone'),
            'email'    => $this->request->getPost('email'),
            'address'  => $this->request->getPost('address'),
            'item'     => $this->request->getPost('item'),
            'quantity' => $this->request->getPost('quantity'),
            'payment'  => $this->request->getPost('payment'),
            'subtotal' => $this->request->getPost('subtotal'),
            'tax'      => $this->request->getPost('tax'),
            'total'    => $this->request->getPost('total'),
            'status'   => 'toPay',
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Handle Gcash payment details
        if ($this->request->getPost('payment') === 'Gcash') {
            $data['gcash_reference'] = $this->request->getPost('gcash_reference');
            
            // Handle file upload for Gcash receipt
            $file = $this->request->getFile('gcash_receipt');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Ensure receipts directory exists
                $receiptsPath = ROOTPATH . 'public/uploads/receipts';
                if (!is_dir($receiptsPath)) {
                    mkdir($receiptsPath, 0755, true);
                }
                
                $newName = $file->getRandomName();
                $file->move($receiptsPath, $newName);
                $data['gcash_receipt'] = $newName;
            }
        }

        // Insert order
        $orderId = $orderModel->insert($data);

        // Decrement product stock based on purchased quantity (guard against negative)
        $productModel = new ProductModel();
        $itemName = $data['item'];
        $qty = (int) $data['quantity'];
        $product = $productModel->where('name', $itemName)->first();
        if ($product) {
            $newStock = max(0, ((int) $product['stock']) - $qty);
            $productModel->update($product['id'], ['stock' => $newStock]);
        }

        return redirect()->to(base_url('transaction'));
    }

    // Show all orders
    public function transaction()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->orderBy('id', 'DESC')->findAll();

        return view('transaction', ['orders' => $orders]);
    }

    // Update order status
    public function updateStatus($id)
    {
        $orderModel = new OrderModel();
        $status = $this->request->getPost('status');

        $orderModel->update($id, ['status' => $status]);

        return redirect()->to(base_url('transaction'));
    }
}
