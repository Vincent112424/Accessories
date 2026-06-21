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
           $orders_456 = $orderModel->findAll();
            $totalRevenue = 0;
            foreach ($orders_456 as $order21) {
                $totalRevenue += (float)($order21['total_price'] ?? 0);
            }
            
            // Old dashboard expects these aliases and recent orders/customers
            $userModel = new UserModel();
            $totalCustomers = $userModel->where('role', 'customer')->countAllResults();
            $recentOrders = $orderModel->orderBy('id', 'DESC')->limit(10)->find();
            
            $data = [
                'lowStockCount' => count($lowStockItems),
                'lowStockItems' => $lowStockItems,
                'lowStockThreshold' => $threshold,
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'totalRevenue' => $totalRevenue,
                // Old-dashboard variable names for compatibility
                'low_stock_products' => $lowStockItems,
                'total_sales' => $totalRevenue,
                'total_orders' => $totalOrders,
                'total_products' => $totalProducts,
                'total_customers' => $totalCustomers,
                'recent_orders' => $recentOrders,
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

    public function profile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $email = $session->get('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // Determine current avatar if previously uploaded
        $avatarUrl = $session->get('profile_picture_url');
        if (!$avatarUrl) {
            // Try to find existing file in public/uploads/profiles
            $basePath = FCPATH . 'uploads/profiles/';
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $file = $basePath . md5($email) . '.' . $ext;
                if (is_file($file)) {
                    $avatarUrl = base_url('uploads/profiles/' . md5($email) . '.' . $ext);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user['fullname'] ?? ($session->get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('admin/profile', $data);
    }

    public function updateProfile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $fullname = trim((string)$this->request->getPost('fullname'));
        $email = $session->get('email');

        if ($fullname !== '') {
            // Update DB fullname if this admin exists in DB
            try {
                $userModel = new UserModel();
                $user = $userModel->where('email', $email)->first();
                if ($user) {
                    $userModel->update($user['id'], ['fullname' => $fullname]);
                }
            } catch (\Throwable $e) {
                // Fail gracefully; do not break flow
            }
            // Always update session display name
            $session->set('user_name', $fullname);
        }

        // Handle profile picture upload (store by hashed email under public/uploads/profiles)
        $file = $this->request->getFile('profile_picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed, true)) {
                $safeName = md5($email) . '.' . $ext;
                $targetDir = FCPATH . 'uploads/profiles';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                // Remove other existing variants to avoid stale files
                foreach ($allowed as $aext) {
                    $old = $targetDir . DIRECTORY_SEPARATOR . md5($email) . '.' . $aext;
                    if (is_file($old)) { @unlink($old); }
                }
                try {
                    $file->move($targetDir, $safeName, true);
                    $session->set('profile_picture_url', base_url('uploads/profiles/' . $safeName));
                } catch (\Throwable $e) {
                    // Ignore upload failure; keep rest of functionality
                }
            }
        }
        // Optional password change
        $current = (string)$this->request->getPost('current_password');
        $new = (string)$this->request->getPost('new_password');
        $confirm = (string)$this->request->getPost('confirm_password');
        if ($current !== '' || $new !== '' || $confirm !== '') {
            try {
                $userModel = new UserModel();
                $user = $userModel->where('email', $email)->first();
                if (!$user) {
                    return redirect()->to('/admin/profile')->with('error', 'Password change is not available for this account.');
                }
                if ($new !== $confirm) {
                    return redirect()->to('/admin/profile')->with('error', 'New password and confirmation do not match.');
                }
                if (!password_verify($current, (string)($user['password'] ?? ''))) {
                    return redirect()->to('/admin/profile')->with('error', 'Current password is incorrect.');
                }
                $userModel->update($user['id'], ['password' => password_hash($new, PASSWORD_DEFAULT)]);
                return redirect()->to('/admin/profile')->with('success', 'Password updated successfully.');
            } catch (\Throwable $e) {
                return redirect()->to('/admin/profile')->with('error', 'Failed to update password.');
            }
        }

        return redirect()->to('/admin/profile')->with('success', 'Profile updated successfully.');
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
        $orders_456        = $orderModel->findAll();
        $totalRevenue  = 0;
        foreach ($orders_456 as $order) {
            $totalRevenue += (float)($order['total_price'] ?? 0);
        }
        
        // Old dashboard expects these aliases and recent orders/customers
        $userModel = new UserModel();
        $totalCustomers = $userModel->where('role', 'customer')->countAllResults();
        $recentOrders = $orderModel->orderBy('id', 'DESC')->limit(10)->find();

        $data = [
            'lowStockCount'    => count($lowStockItems),
            'lowStockItems'    => $lowStockItems,
            'lowStockThreshold'=> $threshold,
            'totalProducts'    => $totalProducts,
            'totalOrders'      => $totalOrders,
            'totalRevenue'     => $totalRevenue,
            // Old-dashboard variable names for compatibility
            'low_stock_products' => $lowStockItems,
            'total_sales'        => $totalRevenue,
            'total_orders'       => $totalOrders,
            'total_products'     => $totalProducts,
            'total_customers'    => $totalCustomers,
            'recent_orders'      => $recentOrders,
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
        $orders_456 = $ordersBuilder->findAll();
        
        return view('staff/orders', [
            'orders' => $orders_456,
            'orders_456' => $orders_456,
        ]);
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
       $orders_456 = $orderModel->orderBy('id', 'DESC')->findAll();
        
        return view('staff/payments', ['orders' => $orders_456]);
    }

    public function adminPayments()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }
        $orderModel = new OrderModel();
        $orders_456 = $orderModel->orderBy('id', 'DESC')->findAll();
        return view('admin/payments', ['orders' => $orders_456]);
    }

    public function customerNotifications()
    {
        $session = session();
        $email = (string)($session->get('email') ?? '');
        if ($email === '') {
            return $this->response->setStatusCode(401)->setJSON(['items' => []]);
        }
        $orders_456 = [];
        try {
            $db = \Config\Database::connect();
            $builder = $db->table('orders');
            $builder->groupStart()
                    ->where('email', trim($email))
                    ->orWhere('LOWER(email) =', strtolower(trim($email)))
                    ->groupEnd();
            $builder->orderBy('id', 'DESC');
            $orders_456 = $builder->get()->getResultArray();
            if (!$orders_456) {
                $orderModel = new OrderModel();
               $orders_456 = $orderModel->groupStart()
                    ->where('email', trim($email))
                    ->orWhere('LOWER(email) =', strtolower(trim($email)))
                    ->groupEnd()
                    ->orderBy('id', 'DESC')
                    ->findAll();
            }
        } catch (\Throwable $e) {
            $orderModel = new OrderModel();
          $orders_456 = $orderModel->groupStart()
                ->where('email', trim($email))
                ->orWhere('LOWER(email) =', strtolower(trim($email)))
                ->groupEnd()
                ->orderBy('id', 'DESC')
                ->findAll();
        }
        $items = [];
        foreach ($orders_456 as $o) {
            $oid = (int)($o['id'] ?? 0);
            $created = (string)($o['created_at'] ?? '');
            $updated = (string)($o['updated_at'] ?? '');
            $statusRaw = (string)($o['status'] ?? '');
            $statusLower = strtolower(trim($statusRaw));
            $statusLower = preg_replace('/\s+/', ' ', $statusLower);
            $status = $statusRaw;
            if (
                $statusLower === 'to ship' || $statusLower === 'toship' || $statusLower === 'to shipped'
            ) { $status = 'toShipped'; }
            elseif (
                $statusLower === 'to receive' || $statusLower === 'toreceived' ||
                $statusLower === 'to recieved' || $statusLower === 'to recieve' ||
                $statusLower === 'received'
            ) { $status = 'toReceived'; }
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

    public function staffProfile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $email = $session->get('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // Determine current avatar if previously uploaded
        $avatarUrl = $session->get('profile_picture_url');
        if (!$avatarUrl) {
            $basePath = FCPATH . 'uploads/profiles/';
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $file = $basePath . md5($email) . '.' . $ext;
                if (is_file($file)) {
                    $avatarUrl = base_url('uploads/profiles/' . md5($email) . '.' . $ext);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user['fullname'] ?? ($session->get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('staff/profile', $data);
    }

    public function customerProfile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $email = $session->get('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        $avatarUrl = $session->get('profile_picture_url');
        if (!$avatarUrl) {
            $basePath = FCPATH . 'uploads/profiles/';
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $file = $basePath . md5($email) . '.' . $ext;
                if (is_file($file)) {
                    $avatarUrl = base_url('uploads/profiles/' . md5($email) . '.' . $ext);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user['fullname'] ?? ($session->get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('customer/profile', $data);
    }

    public function updateCustomerProfile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'user') {
            return redirect()->to('/');
        }

        $fullname = trim((string)$this->request->getPost('fullname'));
        $email = $session->get('email');

        try {
            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();
            if ($fullname !== '' && $user) {
                $userModel->update($user['id'], ['fullname' => $fullname]);
                $session->set('user_name', $fullname);
            }

            $file = $this->request->getFile('profile_picture');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $ext = strtolower($file->getExtension());
                $allowed = ['jpg','jpeg','png','gif','webp'];
                if (in_array($ext, $allowed, true)) {
                    $safeName = md5($email) . '.' . $ext;
                    $targetDir = FCPATH . 'uploads/profiles';
                    if (!is_dir($targetDir)) {
                        @mkdir($targetDir, 0777, true);
                    }
                    $file->move($targetDir, $safeName, true);
                    $session->set('profile_picture_url', base_url('uploads/profiles/' . $safeName));
                }
            }

            $current = $this->request->getPost('current_password');
            $new = $this->request->getPost('new_password');
            $confirm = $this->request->getPost('confirm_password');

            if ($current || $new || $confirm) {
                if (!$user) {
                    return redirect()->back()->with('error', 'Password change is not available for this account.');
                }
                if ($new !== $confirm) {
                    return redirect()->back()->with('error', 'New password and confirmation do not match.');
                }
                if (!password_verify((string)$current, (string)($user['password'] ?? ''))) {
                    return redirect()->back()->with('error', 'Current password is incorrect.');
                }
                $userModel->update($user['id'], [
                    'password' => password_hash($new, PASSWORD_DEFAULT),
                ]);
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to update profile.');
        }

        return redirect()->to('/customer/profile')->with('success', 'Profile updated successfully.');
    }
    public function updateStaffProfile()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'staff') {
            return redirect()->to('/');
        }
        if ((int)($session->get('is_active')) !== 1) {
            session()->destroy();
            return redirect()->to('/')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $fullname = trim((string)$this->request->getPost('fullname'));
        $email = $session->get('email');

        if ($fullname !== '') {
            try {
                $userModel = new UserModel();
                $user = $userModel->where('email', $email)->first();
                if ($user) {
                    $userModel->update($user['id'], ['fullname' => $fullname]);
                }
            } catch (\Throwable $e) {
                // Fail gracefully; do not break flow
            }
            // Always update session display name
            $session->set('user_name', $fullname);
        }

        // Handle profile picture upload (store by hashed email under public/uploads/profiles)
        $file = $this->request->getFile('profile_picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed, true)) {
                $safeName = md5($email) . '.' . $ext;
                $targetDir = FCPATH . 'uploads/profiles';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                // Remove other existing variants to avoid stale files
                foreach ($allowed as $aext) {
                    $old = $targetDir . DIRECTORY_SEPARATOR . md5($email) . '.' . $aext;
                    if (is_file($old)) { @unlink($old); }
                }
                try {
                    $file->move($targetDir, $safeName, true);
                    $session->set('profile_picture_url', base_url('uploads/profiles/' . $safeName));
                } catch (\Throwable $e) {
                    // Ignore upload failure; keep rest of functionality
                }
            }
        }

        // Optional password change
        $current = (string)$this->request->getPost('current_password');
        $new = (string)$this->request->getPost('new_password');
        $confirm = (string)$this->request->getPost('confirm_password');
        if ($current !== '' || $new !== '' || $confirm !== '') {
            try {
                $userModel = new UserModel();
                $user = $userModel->where('email', $email)->first();
                if (!$user) {
                    return redirect()->to('/staff/profile')->with('error', 'Password change is not available for this account.');
                }
                if ($new !== $confirm) {
                    return redirect()->to('/staff/profile')->with('error', 'New password and confirmation do not match.');
                }
                if (!password_verify($current, (string)($user['password'] ?? ''))) {
                    return redirect()->to('/staff/profile')->with('error', 'Current password is incorrect.');
                }
                $userModel->update($user['id'], ['password' => password_hash($new, PASSWORD_DEFAULT)]);
                return redirect()->to('/staff/profile')->with('success', 'Password updated successfully.');
            } catch (\Throwable $e) {
                return redirect()->to('/staff/profile')->with('error', 'Failed to update password.');
            }
        }

        return redirect()->to('/staff/profile')->with('success', 'Profile updated.');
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

        // Restrict to GCash method only to avoid affecting other flows (case-insensitive)
        $paymentMethod = strtolower(trim((string)($order['payment'] ?? '')));
        if ($paymentMethod !== 'gcash') {
            return redirect()->to($redirectBase)->with('error', 'Payment status updates are allowed for GCash only');
        }

        // Safety guard: ensure the 'payment_status' column exists before update
        // This avoids DatabaseException #1054 (Unknown column) without affecting other tables
        try {
            $db = \Config\Database::connect();
            $fields = $db->getFieldNames('orders');
            if (!in_array('payment_status', $fields)) {
                $db->query("ALTER TABLE `orders` ADD `payment_status` VARCHAR(32) NULL DEFAULT 'pending'");
            }
        } catch (\Throwable $e) {
            return redirect()->to($redirectBase)->with('error', 'Payment status column is missing and could not be created. Please run migrations.');
        }

        // Accept only the expected values
        $allowed = ['pending', 'approved', 'declined'];
        if (!in_array(strtolower($paymentStatus), $allowed, true)) {
            return redirect()->to($redirectBase)->with('error', 'Invalid payment status value');
        }

        $orderModel->update($id, ['payment_status' => strtolower($paymentStatus)]);
        return redirect()->to($redirectBase)->with('success', 'Payment status updated');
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
            $orders_456 = $orderModel->where('status', $status)
                                 ->orderBy('id', 'DESC')
                                 ->findAll();
            $statusFilter = $status;
        } else {
            // Default to ongoing orders
           $orders_456 = $orderModel->whereIn('status', $ongoing)
                                 ->orderBy('id', 'DESC')
                                 ->findAll();
            $statusFilter = 'ongoing';
        }

        return view('admin/transactions', [
            'orders' =>$orders_456,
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

        // Check if is_active column exists
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users');
        $hasIsActive = in_array('is_active', $fields);

        // If is_active column doesn't exist, we'll treat all staff as active.
        if (!$hasIsActive) {
            foreach ($staff as &$s) {
                $s['is_active'] = 1; // Synthetically add is_active status
            }
            unset($s); // Unset reference
        }
    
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
        // Always show only cancelled orders. If a valid custom period is provided,
        // filter cancelled orders by that date range; otherwise show today's cancelled.
        $orderModel = new OrderModel();
        $customStart = $this->request->getGet('start_date') ?? '';
        $customEnd = $this->request->getGet('end_date') ?? '';
        $validCustomStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customStart);
        $validCustomEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customEnd);

        if ($validCustomStart && $validCustomEnd && $customStart && $customEnd) {
            $deliveredOrders = $orderModel
                ->where('status', 'cancelled')
                ->where("DATE(created_at) BETWEEN '{$customStart}' AND '{$customEnd}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        } else {
            $today = date('Y-m-d');
            $deliveredOrders = $orderModel
                ->where('status', 'cancelled')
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

        // Cancel tab logic - cancelled only
        $orderModel = new OrderModel();
        $customStart = $this->request->getGet('start_date') ?? '';
        $customEnd = $this->request->getGet('end_date') ?? '';
        $validCustomStart = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customStart);
        $validCustomEnd = preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $customEnd);

        if ($validCustomStart && $validCustomEnd && $customStart && $customEnd) {
            $cancelledOrders = $orderModel
                ->where('status', 'cancelled')
                ->where("DATE(created_at) BETWEEN '{$customStart}' AND '{$customEnd}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        } else {
            $today = date('Y-m-d');
            $cancelledOrders = $orderModel
                ->where('status', 'cancelled')
                ->where("DATE(created_at) = '{$today}'")
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return view('staff/reports', [
            'sales' => $sales,
            'grandTotal' => $grandTotal,
            'grandUnits' => $grandUnits,
            'cancelledOrders' => $cancelledOrders,
        ]);
    }

    public function disableStaff($id = null)
    {
        // Allow ID from POST when route doesn't include a parameter
        if ($id === null) {
            $id = (int) ($this->request->getPost('id'));
        }
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users');
        if (!in_array('is_active', $fields)) {
            return redirect()->to('/admin/staff')->with('error', 'This feature is disabled as the required database column is missing.');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $userModel->update($id, ['is_active' => 0]);
        return redirect()->to('/admin/staff')->with('success', 'Staff account disabled');
    }

    public function activateStaff($id = null)
    {
        // Allow ID from POST when route doesn't include a parameter
        if ($id === null) {
            $id = (int) ($this->request->getPost('id'));
        }
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users');
        if (!in_array('is_active', $fields)) {
            return redirect()->to('/admin/staff')->with('error', 'This feature is disabled as the required database column is missing.');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $userModel->update($id, ['is_active' => 1]);
        return redirect()->to('/admin/staff')->with('success', 'Staff account activated');
    }

    public function addStaff()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $fullname = $this->request->getPost('fullname');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm = $this->request->getPost('confirm_password');

        // Basic validation: required fields and password match
        if (!$fullname || !$email || !$password || !$confirm) {
            return redirect()->back()->withInput()->with('error', 'All fields are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Invalid email address.');
        }
        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Passwords do not match.');
        }

        $userModel = new UserModel();
        // Prevent duplicate emails
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email already exists.');
        }

        // Create staff account (active by default if column exists)
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users');
        $data = [
            'fullname' => $fullname,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'staff',
            'is_active' => 1,
        ];
        // Only keep keys that exist in the users table to avoid unknown column errors
        $filtered = array_intersect_key($data, array_flip($fields));
        $userModel->save($filtered);

        return redirect()->to('/admin/staff')->with('success', 'Staff account added successfully.');
    }
}
