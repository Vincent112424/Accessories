<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\PriceHistoryModel; // Add this line
use App\Models\StockHistoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    protected $productModel;
    protected $priceHistoryModel; // Add this line
    protected $stockHistoryModel;
    
    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->priceHistoryModel = new PriceHistoryModel(); // Add this line
        $this->stockHistoryModel = new StockHistoryModel();
    }
    
    public function index()
    {
        $session = session();
        $uri = service('uri');
        $path = $uri->getPath();

        $data['products'] = $this->productModel->findAll();
        // Compute sold quantities per product name from delivered orders
        $orderModel = new OrderModel();
        $soldCounts = [];
        $soldRows = $orderModel->select('item, SUM(CASE WHEN quantity > 0 THEN GREATEST(1, quantity) ELSE 0 END) as total')
            ->whereIn('status', ['toPay','toShipped','toReceived','delivered','completed'])
            ->groupBy('item')
            ->findAll();
        foreach ($soldRows as $row) {
            $soldCounts[$row['item']] = (int) $row['total'];
        }
        $data['soldCounts'] = $soldCounts;

        // Flag when viewing via Manage Stocks route
        $data['isManageStock'] = ($path === 'admin/add-stock');
        
        // Check if user is staff and use staff-specific view
        if ($session->get('role') === 'staff') {
            return view('staff/products/index', $data);
        }
        
        // Default to admin view
        return view('admin/products/index', $data);
    }
    
public function addProductForm()
    {
        return view('admin/products/create');
    }
    
    public function create()
    {
        $rules = $this->productModel->getValidationRules();
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Handle image upload
        $image = $this->request->getFile('image');
        $imageName = 'default.jpg';
        
        if ($image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads', $newName);
            $imageName = $newName;
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'category' => $this->request->getPost('category'),
            'image' => $imageName
        ];
        
        $this->productModel->insert($data);
        
        return redirect()->to('/admin/products')->with('message', 'Product added successfully');
    }
    
    public function edit($id = null)
    {
        $data['product'] = $this->productModel->find($id);
        
        if (empty($data['product'])) {
            return redirect()->to('/admin/products')->with('error', 'Product not found');
        }
        
        return view('admin/products/edit', $data);
    }
    
    public function view($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        
        $data['product'] = $this->productModel->find($id);
        
        if (empty($data['product'])) {
            return redirect()->to('/staff/products')->with('error', 'Product not found');
        }
        
        return view('staff/products/view', $data);
    }
    
    public function update($id = null)
    {
        // Only allow price to be updated
        $rules = [
            'price' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $product = $this->productModel->find($id);
        $oldPrice = $product['price'];
        $newPrice = $this->request->getPost('price');

        $this->priceHistoryModel->insert([
            'product_id' => $id,
            'old_price' => $oldPrice,
            'new_price' => $newPrice,
            'changed_at' => date('Y-m-d H:i:s')
        ]);

        $data = [
            'price' => $newPrice
        ];
        
        $this->productModel->update($id, $data);
        
        return redirect()->to('/admin/products')->with('message', 'Product price updated successfully');
    }

    public function priceHistory($productId)
    {
        $product = $this->productModel->find($productId);

        if (empty($product)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Product not found']);
            }
            return redirect()->to('/admin/products')->with('error', 'Product not found');
        }

        $priceHistory = $this->priceHistoryModel
            ->where('product_id', $productId)
            ->orderBy('changed_at', 'DESC')
            ->findAll();

        $data = [
            'product' => $product,
            'priceHistory' => $priceHistory
        ];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($data);
        }

        return view('admin/products/price_history/index', $data);
    }
    
    public function delete($id = null)
    {
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('message', 'Product deleted successfully');
    }
    
    public function manageStock()
    {
        $session = session();
        $data['products'] = $this->productModel->findAll();
        // Compute sold quantities per product name from delivered orders
        $orderModel = new OrderModel();
        $soldCounts = [];
        $soldRows = $orderModel->select('item, SUM(CASE WHEN quantity > 0 THEN GREATEST(1, quantity) ELSE 0 END) as total')
            ->whereIn('status', ['toPay','toShipped','toReceived','delivered','completed'])
            ->groupBy('item')
            ->findAll();
        foreach ($soldRows as $row) {
            $soldCounts[$row['item']] = (int) $row['total'];
        }
        $data['soldCounts'] = $soldCounts;
        $data['isManageStock'] = true;
        // If staff, render staff inventory view; else admin manage stock
        if ($session->get('role') === 'staff') {
            return view('staff/inventory', $data);
        }
        return view('admin/products/index', $data);
    }
    
    public function addStockForm()
    {
        $data['products'] = $this->productModel->findAll();
        return view('admin/products/add_stock', $data);
    }

    public function addStockSubmit()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productId = (int) $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');

        $product = $this->productModel->find($productId);
        if (!$product) {
            return redirect()->back()->withInput()->with('errors', ['product_id' => 'Selected product not found']);
        }

        $newStock = max(0, ((int) ($product['stock'] ?? 0)) + $quantity);
        $this->productModel->update($productId, ['stock' => $newStock]);

        // Ensure stock records table exists then log stock addition
        $this->stockHistoryModel->ensureTable();
        $this->stockHistoryModel->insert([
            'product_id' => $productId,
            'quantity'   => $quantity,
            'added_by'   => session()->get('email') ?? 'admin',
            'note'       => null,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $session = session();
        if ($session->get('role') === 'staff') {
            return redirect()->to('/staff/inventory')->with('message', 'Stock added successfully');
        }
        return redirect()->to('/admin/add-stock')->with('message', 'Stock added successfully');
    }

    public function stockHistory($productId)
    {
        $product = $this->productModel->find($productId);
        if (empty($product)) {
            return redirect()->to('/admin/add-stock')->with('error', 'Product not found');
        }

        // Ensure table exists before fetching
        $this->stockHistoryModel->ensureTable();
        $records = $this->stockHistoryModel
            ->where('product_id', $productId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [
            'product' => $product,
            'records' => $records,
        ];

        return view('admin/products/stock_history/index', $data);
    }
}