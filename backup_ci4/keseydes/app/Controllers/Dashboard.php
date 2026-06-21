<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $role = $session->get('role');

        if ($role === 'admin') {
            // Compute low stock items
            $productModel = new ProductModel();
            $orderModel = new OrderModel();
            $threshold = 5;
            
            // Get low stock items
            $lowStockItems = $productModel->where('stock <', $threshold)->findAll();
            
            // Get total products count
            $totalProducts = count($productModel->findAll());
            
            // Get total orders count
            $totalOrders = count($orderModel->findAll());
            
            // Calculate total revenue from orders
            $orders = $orderModel->findAll();
            $totalRevenue = 0;
            foreach ($orders as $order) {
                $totalRevenue += (float)($order['total_price'] ?? 0);
            }
            
            $data = [
                'lowStockCount' => count($lowStockItems),
                'lowStockItems' => $lowStockItems,
                'lowStockThreshold' => $threshold,
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'totalRevenue' => $totalRevenue,
            ];
            return view('admin/dashboard', $data); // view: app/Views/admin/dashboard.php
        } elseif ($role === 'staff') {
            // Enforce active staff only
            if ((int)($session->get('is_active')) !== 1) {
                session()->destroy();
                return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
            }
            return view('staff/dashboard'); // view: app/Views/staff/dashboard.php
        } else {
            return redirect()->to('/kesey');
        }
    }

    public function admin()
    {
        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $threshold = 5;

        // Low stock items
        $lowStockItems = $productModel->where('stock <', $threshold)->findAll();

        // Totals for dashboard
        $totalProducts = count($productModel->findAll());
        $totalOrders   = count($orderModel->findAll());
        $orders        = $orderModel->findAll();
        $totalRevenue  = 0;
        foreach ($orders as $order) {
            $totalRevenue += (float)($order['total_price'] ?? 0);
        }

        $data = [
            'lowStockCount'    => count($lowStockItems),
            'lowStockItems'    => $lowStockItems,
            'lowStockThreshold'=> $threshold,
            'totalProducts'    => $totalProducts,
            'totalOrders'      => $totalOrders,
            'totalRevenue'     => $totalRevenue,
        ];
        return view('admin/dashboard', $data);
    }

    public function staff()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }
        return view('staff/dashboard');
    }
    
    public function orders()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }
        
        $orderModel = new OrderModel();
        // Hide orders with declined payment_status from Manage Orders, without breaking if column is missing
        $db = \Config\Database::connect();
        $ordersBuilder = $orderModel;
        try {
            $fields = $db->getFieldNames('orders');
            if (in_array('payment_status', $fields)) {
                // Include orders where payment_status is not 'declined' or is NULL
                $ordersBuilder = $ordersBuilder->groupStart()
                    ->where('payment_status !=', 'declined')
                    ->orWhere('payment_status', null)
                    ->groupEnd();
            }
        } catch (\Throwable $e) {
            // If schema inspection fails, fall back to showing all orders
        }
        $orders = $ordersBuilder->findAll();
        
        return view('staff/orders', ['orders' => $orders]);
    }
    
    public function payments()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }
        
        $orderModel = new OrderModel();
        // Get all orders, ordered by most recent first
        $orders = $orderModel->orderBy('id', 'DESC')->findAll();
        
        return view('staff/payments', ['orders' => $orders]);
    }

    public function updatePaymentStatus($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/staff/payments')->with('error', 'Only admin can update payment status');
        }

        $redirectBase = '/admin/payments';

        if (!$id) {
            return redirect()->to($redirectBase)->with('error', 'Invalid order ID');
        }

        $paymentStatus = $this->request->getPost('payment_status');
        if (!$paymentStatus) {
            return redirect()->to($redirectBase)->with('error', 'No payment status provided');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (!$order) {
            return redirect()->to($redirectBase)->with('error', 'Order not found');
        }

        $paymentMethod = strtolower(trim((string)($order['payment'] ?? '')));
        if ($paymentMethod !== 'gcash') {
            return redirect()->to($redirectBase)->with('error', 'Payment status updates are allowed for GCash only');
        }

        try {
            $db = \Config\Database::connect();
            $fields = $db->getFieldNames('orders');
            if (!in_array('payment_status', $fields)) {
                $db->query("ALTER TABLE `orders` ADD `payment_status` VARCHAR(32) NULL DEFAULT 'pending'");
            }
        } catch (\Throwable $e) {
            return redirect()->to($redirectBase)->with('error', 'Payment status column is missing and could not be created. Please run migrations.');
        }

        $allowed = ['pending', 'approved', 'declined'];
        if (!in_array(strtolower($paymentStatus), $allowed, true)) {
            return redirect()->to($redirectBase)->with('error', 'Invalid payment status value');
        }

        $orderModel->update($id, ['payment_status' => strtolower($paymentStatus)]);
        return redirect()->to($redirectBase)->with('success', 'Payment status updated');
    }
    
    public function updateOrderStatus($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        
        if (!$id) {
            return redirect()->to('/staff/orders')->with('error', 'Invalid order ID');
        }
        
        $status = $this->request->getPost('status');
        if (!$status) {
            return redirect()->to('/staff/orders')->with('error', 'No status provided');
        }
        
        $orderModel = new OrderModel();
        $orderModel->update($id, ['status' => $status]);
        
        return redirect()->to('/staff/orders')->with('success', 'Order status updated successfully');
    }

    // Low stock alert page removed as requested - alerts now only appear in Manage Stock column

    public function transactions()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $orderModel = new OrderModel();

        // Allowed statuses in the system
        $allowed = ['toPay','toShipped','toReceived','delivered','completed'];
        // Ongoing statuses exclude delivered/completed
        $ongoing = ['toPay','toShipped','toReceived'];

        // Optional status filter from query string
        $status = $this->request->getGet('status');
        $status = $status ? trim($status) : '';

        if ($status && in_array($status, $allowed, true)) {
            // Filter by a specific allowed status
            $orders = $orderModel->where('status', $status)
                                 ->orderBy('id', 'DESC')
                                 ->findAll();
            $statusFilter = $status;
        } else {
            // Default to ongoing orders
            $orders = $orderModel->whereIn('status', $ongoing)
                                 ->orderBy('id', 'DESC')
                                 ->findAll();
            $statusFilter = 'ongoing';
        }

        return view('admin/transactions', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'ongoingStatuses' => $ongoing,
        ]);
    }

    public function manageStaff()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }
    
        $userModel = new UserModel();
        $staff = $userModel->where('role', 'staff')
                           ->orderBy('id', 'DESC')
                           ->findAll();
    
        return view('admin/staff', [
            'staff' => $staff,
        ]);
    }

    public function sales()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        // Get optional start/end dates; default to today's date if missing
        $startDate = $this->request->getGet('start_date') ?? '';
        $endDate = $this->request->getGet('end_date') ?? '';
        if (!$startDate || !$endDate) {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        }

        // Build per-product sales aggregations, including products with zero sales
        $db = \Config\Database::connect();
        $builder = $db->table('products');
        
        // First, get all products regardless of sales
        $allProducts = $db->table('products')
            ->select('id, name, price')
            ->get()
            ->getResultArray();
            
        // Then get filtered sales data - ensure at least 1 sold for any purchase
        $salesQuery = $db->table('orders');
        $salesQuery->select('item, SUM(CASE WHEN quantity > 0 THEN GREATEST(1, quantity) ELSE 0 END) as units_sold, SUM(quantity * total/quantity) as total_sales');
        $salesQuery->where("status IN ('toPay','toShipped','toReceived','delivered','completed')");
        
        // Apply date filter to sales data
        if ($startDate && $endDate) {
            // Validate date formats to avoid invalid SQL injection
            $validStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $startDate);
            $validEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $endDate);
            if (!$validStart || !$validEnd) {
                $startDate = date('Y-m-d');
                $endDate = date('Y-m-d');
            }
            $salesQuery->where("DATE(created_at) BETWEEN '{$startDate}' AND '{$endDate}'");
        }
        
        $salesQuery->groupBy('item');
        $salesData = $salesQuery->get()->getResultArray();
        
        // Convert sales data to associative array for easy lookup
        $salesByProduct = [];
        foreach ($salesData as $sale) {
            $salesByProduct[$sale['item']] = [
                'units_sold' => $sale['units_sold'],
                'total_sales' => $sale['total_sales']
            ];
        }
        
        // Combine all products with their sales data (or zeros if no sales)
        $sales = [];
        foreach ($allProducts as $product) {
            $sales[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'units_sold' => $salesByProduct[$product['name']]['units_sold'] ?? 0,
                'total_sales' => $salesByProduct[$product['name']]['total_sales'] ?? 0
            ];
        }
        
        // Sort by total sales descending
        usort($sales, function($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        // Grand totals
        $grandTotal = 0;
        $grandUnits = 0;
        foreach ($sales as $row) {
            $grandTotal += (float) ($row['total_sales'] ?? 0);
            $grandUnits += (int) ($row['units_sold'] ?? 0);
        }

        // Transactions tab logic:
        // Always show only delivered orders. If a valid custom period is provided,
        // filter delivered orders by that date range; otherwise show today's delivered.
        $orderModel = new OrderModel();
        $customStart = $this->request->getGet('start_date') ?? '';
        $customEnd = $this->request->getGet('end_date') ?? '';
        $validCustomStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customStart);
        $validCustomEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customEnd);

        if ($validCustomStart && $validCustomEnd && $customStart && $customEnd) {
            $deliveredOrders = $orderModel
                ->where('status', 'delivered')
                ->where("DATE(created_at) BETWEEN '{$customStart}' AND '{$customEnd}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        } else {
            $today = date('Y-m-d');
            $deliveredOrders = $orderModel
                ->where('status', 'delivered')
                ->where("DATE(created_at) = '{$today}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return view('admin/sales', [
            'sales' => $sales,
            'grandTotal' => $grandTotal,
            'grandUnits' => $grandUnits,
            'deliveredOrders' => $deliveredOrders,
        ]);
    }

    public function staffSales()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }

        // Get optional start/end dates; default to today's date if missing
        $startDate = $this->request->getGet('start_date') ?? '';
        $endDate = $this->request->getGet('end_date') ?? '';
        if (!$startDate || !$endDate) {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        }

        // Build per-product sales aggregations, including products with zero sales
        $db = \Config\Database::connect();
        
        // First, get all products regardless of sales
        $allProducts = $db->table('products')
            ->select('id, name, price')
            ->get()
            ->getResultArray();
            
        // Then get filtered sales data - ensure at least 1 sold for any purchase
        $salesQuery = $db->table('orders');
        $salesQuery->select('item, SUM(CASE WHEN quantity > 0 THEN GREATEST(1, quantity) ELSE 0 END) as units_sold, SUM(quantity * total/quantity) as total_sales');
        $salesQuery->where("status IN ('toPay','toShipped','toReceived','delivered','completed')");
        
        // Apply date filter to sales data
        if ($startDate && $endDate) {
            // Validate date formats
            $validStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $startDate);
            $validEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $endDate);
            if (!$validStart || !$validEnd) {
                $startDate = date('Y-m-d');
                $endDate = date('Y-m-d');
            }
            $salesQuery->where("DATE(created_at) BETWEEN '{$startDate}' AND '{$endDate}'");
        }
        
        $salesQuery->groupBy('item');
        $salesData = $salesQuery->get()->getResultArray();
        
        // Convert sales data to associative array for easy lookup
        $salesByProduct = [];
        foreach ($salesData as $sale) {
            $salesByProduct[$sale['item']] = [
                'units_sold' => $sale['units_sold'],
                'total_sales' => $sale['total_sales']
            ];
        }
        
        // Combine all products with their sales data (or zeros if no sales)
        $sales = [];
        foreach ($allProducts as $product) {
            $sales[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'units_sold' => $salesByProduct[$product['name']]['units_sold'] ?? 0,
                'total_sales' => $salesByProduct[$product['name']]['total_sales'] ?? 0
            ];
        }
        
        // Sort by total sales descending
        usort($sales, function($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        // Grand totals
        $grandTotal = 0;
        $grandUnits = 0;
        foreach ($sales as $row) {
            $grandTotal += (float) ($row['total_sales'] ?? 0);
            $grandUnits += (int) ($row['units_sold'] ?? 0);
        }

        // Transactions tab logic - delivered only
        $orderModel = new OrderModel();
        $customStart = $this->request->getGet('start_date') ?? '';
        $customEnd = $this->request->getGet('end_date') ?? '';
        $validCustomStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customStart);
        $validCustomEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customEnd);

        if ($validCustomStart && $validCustomEnd && $customStart && $customEnd) {
            $deliveredOrders = $orderModel
                ->where('status', 'delivered')
                ->where("DATE(created_at) BETWEEN '{$customStart}' AND '{$customEnd}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        } else {
            $today = date('Y-m-d');
            $deliveredOrders = $orderModel
                ->where('status', 'delivered')
                ->where("DATE(created_at) = '{$today}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return view('staff/reports', [
            'sales' => $sales,
            'grandTotal' => $grandTotal,
            'grandUnits' => $grandUnits,
            'deliveredOrders' => $deliveredOrders,
        ]);
    }

    public function customerNotifications()
    {
        $session = session();
        $email = (string)($session->get('email') ?? '');
        if ($email === '') {
            return $this->response->setStatusCode(401)->setJSON(['items' => []]);
        }
        $orders = [];
        try {
            $db = \Config\Database::connect();
            $builder = $db->table('orders');
            $builder->groupStart()
                    ->where('email', trim($email))
                    ->orWhere('LOWER(email) =', strtolower(trim($email)))
                    ->groupEnd();
            $builder->orderBy('id', 'DESC');
            $orders = $builder->get()->getResultArray();
            if (!$orders) {
                $orderModel = new OrderModel();
                $orders = $orderModel->groupStart()
                    ->where('email', trim($email))
                    ->orWhere('LOWER(email) =', strtolower(trim($email)))
                    ->groupEnd()
                    ->orderBy('id', 'DESC')
                    ->findAll();
            }
        } catch (\Throwable $e) {
            $orderModel = new OrderModel();
            $orders = $orderModel->groupStart()
                ->where('email', trim($email))
                ->orWhere('LOWER(email) =', strtolower(trim($email)))
                ->groupEnd()
                ->orderBy('id', 'DESC')
                ->findAll();
        }
        $items = [];
        foreach ($orders as $o) {
            $oid = (int)($o['id'] ?? 0);
            $created = (string)($o['created_at'] ?? '');
            $updated = (string)($o['updated_at'] ?? '');
            $statusRaw = (string)($o['status'] ?? '');
            $statusLower = strtolower(trim($statusRaw));
            $statusLower = preg_replace('/\s+/', ' ', $statusLower);
            $status = $statusRaw;
            if ($statusLower === 'to ship' || $statusLower === 'toship' || $statusLower === 'to shipped') { $status = 'toShipped'; }
            elseif ($statusLower === 'to receive' || $statusLower === 'toreceived' || $statusLower === 'to recieved' || $statusLower === 'to recieve' || $statusLower === 'received') { $status = 'toReceived'; }
            elseif ($statusLower === 'delivered') { $status = 'delivered'; }
            $payment = (string)($o['payment'] ?? '');
            $pstat = strtolower((string)($o['payment_status'] ?? ''));
            $paymentLower = strtolower(trim($payment));
            if ($paymentLower === 'gcash') {
                if ($pstat === 'approved') {
                    $items[] = [
                        'type' => 'payment-approved',
                        'order_id' => $oid,
                        'title' => 'Payment Approved',
                        'message' => 'Your GCash payment has been approved.',
                        'time' => ($updated ?: $created),
                    ];
                } elseif ($pstat === 'declined') {
                    $items[] = [
                        'type' => 'payment-declined',
                        'order_id' => $oid,
                        'title' => 'Payment Declined',
                        'message' => 'Your GCash payment has been declined.',
                        'time' => ($updated ?: $created),
                    ];
                }
            }
            if (in_array($status, ['toShipped','toReceived','delivered'], true)) {
                $titleMap = [
                    'toShipped' => 'Order To Ship',
                    'toReceived' => 'Order Received',
                    'delivered' => 'Order Delivered',
                ];
                $msgMap = [
                    'toShipped' => 'Your order is being prepared to ship.',
                    'toReceived' => 'Your order has been received by staff processing.',
                    'delivered' => 'Your order has been delivered.',
                ];
                $items[] = [
                    'type' => 'status-' . $status,
                    'order_id' => $oid,
                    'title' => $titleMap[$status],
                    'message' => $msgMap[$status],
                    'time' => ($updated ?: $created),
                ];
            }
        }
        return $this->response->setJSON(['items' => $items]);
    }

    public function disableStaff($id)
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $userModel->update($id, ['is_active' => 0]);
        return redirect()->to('/admin/staff')->with('success', 'Staff account disabled');
    }

    public function activateStaff($id)
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $userModel->update($id, ['is_active' => 1]);
        return redirect()->to('/admin/staff')->with('success', 'Staff account activated');
    }
}
