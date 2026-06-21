<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check() && !Session::has('isLoggedIn')) {
            return redirect()->route('login');
        }

        $role = Session::get('role') ?? Auth::user()->role;

        if ($role === 'admin') {
            $threshold = 5;
            
            // Get low stock items
            $lowStockItems = Product::where('stock', '<', $threshold)->get();
            
            // Get total products count
            $totalProducts = Product::count();
            
            // Get total orders count
            $totalOrders = Order::count();
            
            // Calculate total revenue from orders
            $orders = Order::all();
            $totalRevenue = 0;
            foreach ($orders as $order) {
                // Ensure total_price column exists or use total
                $totalRevenue += (float)($order->total ?? 0);
            }
            
            // Old dashboard expects these aliases and recent orders/customers
            $totalCustomers = User::where('role', 'customer')->count();
            $recentOrders = Order::orderBy('id', 'DESC')->limit(10)->get();
            
            $data = [
                'lowStockCount' => $lowStockItems->count(),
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
            return view('admin.dashboard', $data);
        } elseif ($role === 'staff') {
            // Enforce active staff only
            if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
                Auth::logout();
                Session::flush();
                return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
            }
            return view('staff.dashboard');
        } elseif ($role === 'deliverer') {
            return view('deliverer.dashboard');
        } else {
            return redirect()->route('kesey');
        }
    }

    public function profile()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }

        $email = Session::get('email') ?? Auth::user()->email;
        $user = User::where('email', $email)->first();

        // Determine current avatar if previously uploaded
        $avatarUrl = Session::get('profile_picture_url');
        if (!$avatarUrl) {
            // Try to find existing file in public/uploads/profiles
            $basePath = public_path('uploads/profiles/');
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $filename = md5($email) . '.' . $ext;
                if (file_exists($basePath . $filename)) {
                    $avatarUrl = asset('uploads/profiles/' . $filename);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user->fullname ?? (Session::get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('admin.profile', $data);
    }

    public function updateProfile(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }

        $fullname = trim($request->input('fullname'));
        $email = Session::get('email') ?? Auth::user()->email;

        if ($fullname !== '') {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update(['fullname' => $fullname]);
            }
            Session::put('user_name', $fullname);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            if ($file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension());
                $allowed = ['jpg','jpeg','png','gif','webp'];
                if (in_array($ext, $allowed)) {
                    $safeName = md5($email) . '.' . $ext;
                    $targetDir = public_path('uploads/profiles');
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    // Remove other existing variants
                    foreach ($allowed as $aext) {
                        $old = $targetDir . DIRECTORY_SEPARATOR . md5($email) . '.' . $aext;
                        if (file_exists($old)) { @unlink($old); }
                    }
                    
                    $file->move($targetDir, $safeName);
                    Session::put('profile_picture_url', asset('uploads/profiles/' . $safeName));
                }
            }
        }

        // Optional password change
        $current = $request->input('current_password');
        $new = $request->input('new_password');
        $confirm = $request->input('confirm_password');
        
        if ($current || $new || $confirm) {
            $user = User::where('email', $email)->first();
            if (!$user) {
                return redirect()->route('admin.profile')->with('error', 'Password change is not available for this account.');
            }
            if ($new !== $confirm) {
                return redirect()->route('admin.profile')->with('error', 'New password and confirmation do not match.');
            }
            if (!Hash::check($current, $user->password)) {
                return redirect()->route('admin.profile')->with('error', 'Current password is incorrect.');
            }
            $user->update(['password' => Hash::make($new)]);
            return redirect()->route('admin.profile')->with('success', 'Password updated successfully.');
        }

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    public function admin()
    {
        // Re-use index logic or redirect
        return $this->index();
    }

    public function staff()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }
        return view('staff.dashboard');
    }

    private function normalizeCourierValue($value)
    {
        $raw = strtoupper(trim((string) $value));
        if ($raw === '') {
            return null;
        }

        if ($raw === 'LBC' || str_contains($raw, 'LBC')) {
            return 'LBC';
        }

        if ($raw === 'JNT' || $raw === 'J&T' || str_contains($raw, 'JNT') || str_contains($raw, 'J&T')) {
            return 'JNT';
        }

        return null;
    }

    private function resolveAuthenticatedCourier()
    {
        $user = Auth::check() ? Auth::user() : null;
        $candidates = [
            Session::get('user_name'),
            $user ? ($user->fullname ?? null) : null,
            $user ? ($user->name ?? null) : null,
            $user ? ($user->email ?? null) : null,
            Session::get('email'),
        ];

        foreach ($candidates as $candidate) {
            $courier = $this->normalizeCourierValue($candidate);
            if ($courier !== null) {
                return $courier;
            }
        }

        return null;
    }

    private function getCurrentRole(): ?string
    {
        if (Session::has('role')) {
            return Session::get('role');
        }

        if (Auth::check()) {
            return Auth::user()->role ?? null;
        }

        return null;
    }

    private function deliveryWorkflow(): array
    {
        return [
            'assigned',
            'accepted',
            'arrived_pickup',
            'picked_up',
            'arrived_customer',
            'collect_payment',
            'await_pickup',
            'completed',
        ];
    }

    private function isDeliveryClosedStatus(string $status): bool
    {
        return in_array($status, ['await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation', 'completed'], true);
    }

    private function riderStatusColumn(): string
    {
        return Schema::hasColumn('orders', 'rider_status') ? 'rider_status' : 'status';
    }

    private function paymentMethodColumn(): ?string
    {
        if (Schema::hasColumn('orders', 'payment_method')) {
            return 'payment_method';
        }

        if (Schema::hasColumn('orders', 'payment')) {
            return 'payment';
        }

        return null;
    }

    private function paymentStatusColumn(): ?string
    {
        return Schema::hasColumn('orders', 'payment_status') ? 'payment_status' : null;
    }

    private function riderStatusExpression(): string
    {
        if (Schema::hasColumn('orders', 'rider_status')) {
            return "COALESCE(NULLIF(TRIM(rider_status), ''), TRIM(status))";
        }

        return "TRIM(status)";
    }

    private function normalizeDeliveryStatus(?string $status): string
    {
        $value = strtolower(trim((string) $status));
        $valueNormalized = str_replace(' ', '_', $value);

        if ($value === '' || $value === 'toreceived' || $value === 'assigned') {
            return 'assigned';
        }

        if ($value === 'accepted') {
            return 'accepted';
        }

        if (in_array($value, ['arrivedpickup', 'arrived_pickup'], true)) {
            return 'arrived_pickup';
        }

        if (in_array($value, ['pickedup', 'picked_up'], true)) {
            return 'picked_up';
        }

        if (in_array($value, ['arrivedcustomer', 'arrived_customer'], true)) {
            return 'arrived_customer';
        }

        if (in_array($value, ['collectpayment', 'collect_payment'], true)) {
            return 'collect_payment';
        }

        if (in_array($valueNormalized, ['await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation', 'delivered'], true)) {
            return 'await_pickup';
        }

        if ($valueNormalized === 'completed') {
            return 'completed';
        }

        return 'assigned';
    }

    private function deliveryStatusLabel(string $status): string
    {
        return match ($status) {
            'assigned' => 'Assigned',
            'accepted' => 'Accepted',
            'arrived_pickup' => 'Arrived Pickup',
            'picked_up' => 'Picked Up',
            'arrived_customer' => 'Arrived Customer',
            'collect_payment' => 'Collect Payment',
            'await_pickup' => 'Waiting for Customer Pickup Confirmation',
            'completed' => 'Completed',
            default => 'Assigned',
        };
    }

    private function paymentMethodKey(?string $value): string
    {
        $raw = strtoupper(trim((string) $value));

        if ($raw === '') {
            return 'online';
        }

        if (in_array($raw, ['COD', 'CASH ON DELIVERY', 'CASH'], true)) {
            return 'cod';
        }

        return 'online';
    }

    private function isCodOrder(Order $order): bool
    {
        $column = $this->paymentMethodColumn();
        $paymentMethod = $column ? ($order->{$column} ?? null) : null;

        return $this->paymentMethodKey($paymentMethod) === 'cod';
    }

    private function paymentStatusKey(Order $order): string
    {
        $column = $this->paymentStatusColumn();
        $status = $column ? strtolower(trim((string) ($order->{$column} ?? ''))) : '';

        return $status === 'paid' ? 'paid' : 'pending';
    }

    private function orderTotalAmount(Order $order): float
    {
        $value = $order->total_amount ?? $order->total ?? 0;

        return (float) $value;
    }

    private function orderPaymentMethodLabel(Order $order): string
    {
        $column = $this->paymentMethodColumn();
        $value = $column ? (string) ($order->{$column} ?? '') : '';
        $key = $this->paymentMethodKey($value);

        return $key === 'cod' ? 'Cash on Delivery' : 'Online';
    }

    private function deliveryNextAction(Order $order, string $status): ?array
    {
        $isCod = $this->isCodOrder($order);
        $paymentStatus = $this->paymentStatusKey($order);

        return match ($status) {
            'assigned' => ['action' => 'accept', 'label' => 'Accept Order', 'next_status' => 'accepted'],
            'accepted' => ['action' => 'arrived_pickup', 'label' => 'Arrived at Pickup', 'next_status' => 'arrived_pickup'],
            'arrived_pickup' => ['action' => 'picked_up', 'label' => 'Picked Up', 'next_status' => 'picked_up'],
            'picked_up' => ['action' => 'arrived_customer', 'label' => 'Arrived at Customer', 'next_status' => 'arrived_customer'],
            'arrived_customer' => ($isCod && $paymentStatus !== 'paid')
                ? [
                    'action' => 'collect_payment',
                    'label' => 'Collect ₱' . number_format($this->orderTotalAmount($order), 2),
                    'next_status' => 'collect_payment',
                ]
                : ['action' => 'delivered', 'label' => 'Delivered', 'next_status' => 'await_pickup'],
            'collect_payment' => ['action' => 'delivered', 'label' => 'Delivered', 'next_status' => 'await_pickup'],
            default => null,
        };
    }

    private function deliveryStepIndex(string $status): int
    {
        $steps = $this->deliveryWorkflow();
        $index = array_search($status, $steps, true);

        return $index === false ? 0 : (int) $index;
    }

    private function deliveryActiveOrderQuery(string $courierKey)
    {
        $statusExpression = $this->riderStatusExpression();

        return Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierKey])
            ->whereRaw("LOWER({$statusExpression}) IN ('assigned','accepted','arrived_pickup','picked_up','arrived_customer','collect_payment','toreceived')");
    }

    private function decorateDeliveryOrders($orders, ?int &$activeOrderId = null)
    {
        $activeOrderId = null;

        foreach ($orders as $order) {
            $statusColumn = $this->riderStatusColumn();
            $statusKey = $this->normalizeDeliveryStatus($order->{$statusColumn} ?? $order->status ?? null);
            $order->delivery_status_key = $statusKey;
            $order->delivery_status_label = $this->deliveryStatusLabel($statusKey);
            $order->delivery_status_step = $this->deliveryStepIndex($statusKey);
            $order->delivery_next_action = $this->deliveryNextAction($order, $statusKey);
            $order->delivery_payment_method = $this->orderPaymentMethodLabel($order);
            $order->delivery_payment_status = $this->paymentStatusKey($order);
            $order->delivery_total_amount = $this->orderTotalAmount($order);
            $order->delivery_is_cod = $this->isCodOrder($order);
            $order->delivery_requires_payment = $order->delivery_is_cod && $order->delivery_status_key === 'arrived_customer' && $order->delivery_payment_status !== 'paid';
            $order->delivery_is_completed = $this->isDeliveryClosedStatus($statusKey);
            $order->delivery_is_active = false;

            if ($activeOrderId === null && !$this->isDeliveryClosedStatus($statusKey)) {
                $activeOrderId = (int) $order->id;
            }
        }

        if ($activeOrderId !== null) {
            foreach ($orders as $order) {
                if ((int) $order->id === $activeOrderId) {
                    $order->delivery_is_active = true;
                    break;
                }
            }
        }

        return $orders;
    }

    private function deliveryOrderBelongsToCourier(Order $order, string $courierKey): bool
    {
        return $this->normalizeCourierValue($order->courier) === $courierKey;
    }

    public function deliverer()
    {
        $role = $this->getCurrentRole();
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'deliverer') {
            return redirect()->route('login');
        }
        $courierName = $this->resolveAuthenticatedCourier();

        if (!$courierName || !Schema::hasColumn('orders', 'courier')) {
            return view('deliverer.dashboard', [
                'courierName' => null,
                'pendingCount' => 0,
                'inTransitCount' => 0,
                'deliveredTodayCount' => 0,
                'deliveredWeekCount' => 0,
                'todayDeliveries' => collect(),
            ]);
        }

        $pendingCount = $this->deliveryActiveOrderQuery($courierName)->count();

        $statusExpression = $this->riderStatusExpression();
        $inTransitCount = Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierName])
            ->whereRaw("LOWER({$statusExpression}) IN ('accepted', 'arrived_pickup', 'picked_up', 'arrived_customer', 'collect_payment')")
            ->count();

        $deliveredTodayCount = Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierName])
            ->whereRaw("LOWER({$statusExpression}) IN ('completed', 'delivered', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation', 'waiting for customer pickup confirmation')")
            ->whereDate('updated_at', Carbon::today())
            ->count();

        $deliveredWeekCount = Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierName])
            ->whereRaw("LOWER({$statusExpression}) IN ('completed', 'delivered', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation', 'waiting for customer pickup confirmation')")
            ->where('updated_at', '>=', Carbon::now()->subDays(6))
            ->count();

        $todayDeliveries = $this->deliveryActiveOrderQuery($courierName)
            ->orderBy('id', 'DESC')
            ->take(4)
            ->get();

        $todayDeliveries = $this->decorateDeliveryOrders($todayDeliveries);

        return view('deliverer.dashboard', [
            'courierName' => $courierName,
            'pendingCount' => $pendingCount,
            'inTransitCount' => $inTransitCount,
            'deliveredTodayCount' => $deliveredTodayCount,
            'deliveredWeekCount' => $deliveredWeekCount,
            'todayDeliveries' => $todayDeliveries,
        ]);
    }

    public function delivererDeliveries()
    {
        $role = $this->getCurrentRole();
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'deliverer') {
            return redirect()->route('login');
        }
        $courierName = $this->resolveAuthenticatedCourier();

        $orders = collect();
        $activeOrderId = null;
        if ($courierName && Schema::hasColumn('orders', 'courier')) {
            $orders = Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierName]);

            if (Schema::hasColumn('orders', 'rider_status')) {
                $orders->where(function ($query) {
                    $query->whereNull('rider_status')
                        ->orWhereRaw("LOWER(TRIM(rider_status)) != 'completed'");
                })->whereRaw("LOWER(TRIM(status)) != 'completed'");
            } else {
                $orders->whereRaw("LOWER(TRIM(status)) != 'completed'");
            }

            $orders = $orders->orderByRaw('COALESCE(assigned_at, created_at, updated_at) ASC')
                ->orderBy('id', 'ASC')
                ->get();
            $orders = $this->decorateDeliveryOrders($orders, $activeOrderId);
        }
        return view('deliverer.deliveries', [
            'orders' => $orders,
            'activeOrderId' => $activeOrderId,
        ]);
    }

    public function delivererHistory()
    {
        $role = $this->getCurrentRole();
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'deliverer') {
            return redirect()->route('login');
        }
        $courierName = $this->resolveAuthenticatedCourier();

        $orders = collect();
        if ($courierName && Schema::hasColumn('orders', 'courier')) {
            $orders = Order::whereRaw('UPPER(TRIM(courier)) = ?', [$courierName]);

            if (Schema::hasColumn('orders', 'rider_status')) {
                $orders->where(function ($query) {
                    $query->whereRaw("LOWER(TRIM(rider_status)) = 'completed'")
                        ->orWhereRaw("LOWER(TRIM(status)) = 'completed'");
                });
            } else {
                $orders->whereRaw("LOWER(TRIM(status)) = 'completed'");
            }

            $orders = $orders->orderBy('id', 'DESC')->get();
        }
        return view('deliverer.history', ['orders' => $orders]);
    }

    public function delivererUpdateStatus(Request $request, $id = null)
    {
        $role = $this->getCurrentRole();
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'deliverer') {
            return redirect()->route('login');
        }
        if (!$id) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Invalid order ID');
        }

        $action = strtolower(trim((string) $request->input('action')));
        $allowedActions = ['accept', 'arrived_pickup', 'picked_up', 'arrived_customer', 'collect_payment', 'delivered'];
        if ($action === '' || !in_array($action, $allowedActions, true)) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Invalid action');
        }

        $order = Order::find($id);
        if (!$order) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Order not found');
        }

        $courierName = $this->resolveAuthenticatedCourier();
        $orderCourier = $this->normalizeCourierValue($order->courier);
        if (!$courierName || !$orderCourier || $orderCourier !== $courierName) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Order not assigned to you');
        }

        $statusColumn = $this->riderStatusColumn();
        $paymentStatusColumn = $this->paymentStatusColumn();
        $currentStatus = $this->normalizeDeliveryStatus($order->{$statusColumn} ?? $order->status ?? null);
        $nextAction = $this->deliveryNextAction($order, $currentStatus);
        if (!$nextAction) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Order is already completed');
        }

        $activeOrder = $this->deliveryActiveOrderQuery($courierName)
            ->orderByRaw('COALESCE(assigned_at, created_at, updated_at) ASC')
            ->orderBy('id', 'ASC')
            ->first();

        if (!$activeOrder || (int) $activeOrder->id !== (int) $order->id) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Complete the active order first');
        }

        if ($nextAction['action'] !== $action) {
            return redirect()->route('deliverer.deliveries')->with('error', 'Please follow the next step in sequence');
        }

        $updates = [
            $statusColumn => $nextAction['next_status'],
        ];

        if ($action === 'collect_payment' && $paymentStatusColumn) {
            $paymentMethod = $this->paymentMethodKey($order->{$this->paymentMethodColumn() ?? ''} ?? null);
            if ($paymentMethod !== 'cod') {
                return redirect()->route('deliverer.deliveries')->with('error', 'Collect payment is available for COD orders only');
            }

            $updates[$paymentStatusColumn] = 'paid';
        }

        if ($action === 'delivered') {
            if ($this->isCodOrder($order) && $this->paymentStatusKey($order) !== 'paid') {
                return redirect()->route('deliverer.deliveries')->with('error', 'Collect payment before marking COD orders as delivered');
            }
            $updates[$statusColumn] = 'await_pickup';
            $updates['status'] = 'await_pickup';
        }

        $order->update($updates);

        $message = $action === 'collect_payment'
            ? 'Payment collected. Delivered button unlocked.'
            : ($nextAction['next_status'] === 'await_pickup'
                ? 'Order marked as delivered. Waiting for customer pickup confirmation.'
                : 'Order advanced to ' . $this->deliveryStatusLabel($nextAction['next_status']));

        return redirect()->route('deliverer.deliveries')->with('success', $message);
    }
    
    public function orders()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }
        
        // Hide orders with declined payment_status from Manage Orders
        // Check if column exists first
        // In Laravel we can check Schema or just try-catch
        
        $orders = Order::query();
        try {
             $orders->where(function($query) {
                 $query->where('payment_status', '!=', 'declined')
                       ->orWhereNull('payment_status');
             });
        } catch (\Exception $e) {
            // Ignore if column doesn't exist
        }

        // New staff accounts should only see orders created after their account creation time.
        // This keeps Manage Orders empty for newly added staff until new orders arrive.
        if (Schema::hasColumn('users', 'created_at') && Schema::hasColumn('orders', 'created_at')) {
            $staffUser = Auth::user();
            if (!$staffUser) {
                $staffEmail = (string) Session::get('email');
                if ($staffEmail !== '') {
                    $staffUser = User::where('email', $staffEmail)->first();
                }
            }

            if ($staffUser && !empty($staffUser->created_at)) {
                $orders->where('orders.created_at', '>=', $staffUser->created_at);
            }
        }

        $orders = $orders->get();
        
        return view('staff.orders', [
            'orders' => $orders,
            'orders_456' => $orders, // legacy var support
        ]);
    }

    public function assignDeliverer(Request $request, $id)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }

        // Ensure courier column exists to avoid SQL errors if migration not run
        if (!Schema::hasColumn('orders', 'courier')) {
            return redirect()->route('staff.orders')->with('error', 'Courier column missing. Run courier migration first.');
        }

        $courier = trim((string) $request->input('courier'));
        $allowedCouriers = ['JNT', 'LBC'];
        if ($courier === '' || !in_array($courier, $allowedCouriers, true)) {
            return redirect()->route('staff.orders')->with('error', 'Select a courier first.');
        }

        $order = Order::find($id);
        if (!$order) {
            return redirect()->route('staff.orders')->with('error', 'Order not found.');
        }

        $nextStatus = $order->status;
        if (!in_array($order->status, ['delivered', 'completed'], true)) {
            $nextStatus = 'toReceived';
        }

        $updates = [
            'courier' => $courier,
            'assigned_at' => now(),
            'status' => $nextStatus,
        ];

        // Keep rider workflow in sync when the dedicated column exists.
        if (Schema::hasColumn('orders', 'rider_status')) {
            $updates['rider_status'] = 'assigned';
        }

        $order->update($updates);

        return redirect()->route('staff.orders')->with('success', 'Courier assigned.');
    }
    
    public function payments()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }
        
        $orders = Order::orderBy('id', 'DESC')->get();
        
        return view('staff.payments', ['orders' => $orders]);
    }

    public function adminPayments()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }
        $orders = Order::orderBy('id', 'DESC')->get();
        return view('admin.payments', ['orders' => $orders]);
    }

    public function customerNotifications()
    {
        $email = Session::get('email') ?? (Auth::check() ? Auth::user()->email : '');
        if ($email === '') {
            return response()->json(['items' => []], 401);
        }

        $orders = Order::where('email', trim($email))
                    ->orWhereRaw('LOWER(email) = ?', [strtolower(trim($email))])
                    ->orderBy('id', 'DESC')
                    ->get();

        $items = [];
        foreach ($orders as $o) {
            $oid = $o->id;
            $created = $o->created_at;
            $updated = $o->updated_at;
            $statusRaw = $o->status;
            $statusLower = strtolower(trim($statusRaw));
            $statusLower = preg_replace('/\s+/', ' ', $statusLower);
            $status = $statusRaw;
            
            if (in_array($statusLower, ['to ship', 'toship', 'to shipped'])) { $status = 'toShipped'; }
            elseif (in_array($statusLower, ['to receive', 'toreceived', 'to recieved', 'to recieve', 'received'])) { $status = 'toReceived'; }
            elseif ($statusLower === 'delivered') { $status = 'delivered'; }
            elseif (in_array(str_replace(' ', '_', $statusLower), ['await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation'], true)) { $status = 'await_pickup'; }
            
            $payment = $o->payment;
            $pstat = strtolower($o->payment_status ?? '');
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
            $courier = trim((string) ($o->courier ?? ''));
            $courierUpper = strtoupper($courier);
            $courierNumber = '';
            if ($courierUpper === 'LBC') { $courierNumber = 'LBC Hotline: (02) 8585-9999'; }
            elseif ($courierUpper === 'JNT' || $courierUpper === 'J&T') { $courierNumber = 'JNT Express: (02) 8911-1888'; }

            if (in_array($status, ['toShipped','toReceived','delivered','await_pickup'], true)) {
                $titleMap = [
                    'toShipped' => 'Order To Ship',
                    'toReceived' => 'Order Received',
                    'delivered' => 'Already Delivered',
                    'await_pickup' => 'Waiting for Pickup Confirmation',
                ];
                $msgMap = [
                    'toShipped' => 'Your order is being prepared to ship.',
                    'toReceived' => 'Your order has been received by staff processing.',
                    'delivered' => 'Your order was delivered (2-5 day window reached).',
                    'await_pickup' => 'Your rider marked the order as delivered. Please confirm pickup to complete it.',
                ];
                $items[] = [
                    'type' => 'status-' . $status,
                    'order_id' => $oid,
                    'title' => $titleMap[$status],
                    'message' => $msgMap[$status],
                    'time' => ($updated ?: $created),
                    'status' => $status,
                    'name' => $o->name,
                    'email' => $o->email,
                    'phone' => $o->phone,
                    'address' => $o->address,
                    'item' => $o->item,
                    'quantity' => $o->quantity,
                    'payment' => $o->payment,
                    'total' => $o->total,
                    'courier' => $courier,
                    'courier_number' => $courierNumber,
                ];
            }
        }
        return response()->json(['items' => $items]);
    }

    public function staffProfile()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $email = Session::get('email') ?? Auth::user()->email;
        $user = User::where('email', $email)->first();

        // Determine current avatar if previously uploaded
        $avatarUrl = Session::get('profile_picture_url');
        if (!$avatarUrl) {
            $basePath = public_path('uploads/profiles/');
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $filename = md5($email) . '.' . $ext;
                if (file_exists($basePath . $filename)) {
                    $avatarUrl = asset('uploads/profiles/' . $filename);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user->fullname ?? (Session::get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('staff.profile', $data);
    }

    public function customerProfile()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'user') {
            return redirect()->route('login');
        }

        $email = Session::get('email') ?? Auth::user()->email;
        $user = User::where('email', $email)->first();

        $avatarUrl = Session::get('profile_picture_url');
        if (!$avatarUrl) {
            $basePath = public_path('uploads/profiles/');
            $candidates = ['jpg','jpeg','png','gif','webp'];
            foreach ($candidates as $ext) {
                $filename = md5($email) . '.' . $ext;
                if (file_exists($basePath . $filename)) {
                    $avatarUrl = asset('uploads/profiles/' . $filename);
                    break;
                }
            }
        }

        $data = [
            'fullname' => $user->fullname ?? (Session::get('user_name') ?? ''),
            'email' => $email,
            'avatarUrl' => $avatarUrl,
        ];

        return view('customer.profile', $data);
    }

    public function updateCustomerProfile(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'user') {
            return redirect()->route('login');
        }

        $fullname = trim($request->input('fullname'));
        $email = Session::get('email') ?? Auth::user()->email;

        try {
            $user = User::where('email', $email)->first();
            if ($fullname !== '' && $user) {
                $user->update(['fullname' => $fullname]);
                Session::put('user_name', $fullname);
            }

            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                if ($file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    $allowed = ['jpg','jpeg','png','gif','webp'];
                    if (in_array($ext, $allowed)) {
                        $safeName = md5($email) . '.' . $ext;
                        $targetDir = public_path('uploads/profiles');
                        if (!file_exists($targetDir)) {
                            mkdir($targetDir, 0777, true);
                        }
                        $file->move($targetDir, $safeName);
                        Session::put('profile_picture_url', asset('uploads/profiles/' . $safeName));
                    }
                }
            }

            $current = $request->input('current_password');
            $new = $request->input('new_password');
            $confirm = $request->input('confirm_password');

            if ($current || $new || $confirm) {
                if (!$user) {
                    return redirect()->back()->with('error', 'Password change is not available for this account.');
                }
                if ($new !== $confirm) {
                    return redirect()->back()->with('error', 'New password and confirmation do not match.');
                }
                if (!Hash::check($current, $user->password)) {
                    return redirect()->back()->with('error', 'Current password is incorrect.');
                }
                $user->update(['password' => Hash::make($new)]);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update profile.');
        }

        return redirect()->route('customer.profile')->with('success', 'Profile updated successfully.');
    }

    public function updateStaffProfile(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $fullname = trim($request->input('fullname'));
        $email = Session::get('email') ?? Auth::user()->email;

        if ($fullname !== '') {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update(['fullname' => $fullname]);
            }
            Session::put('user_name', $fullname);
        }

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            if ($file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension());
                $allowed = ['jpg','jpeg','png','gif','webp'];
                if (in_array($ext, $allowed)) {
                    $safeName = md5($email) . '.' . $ext;
                    $targetDir = public_path('uploads/profiles');
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    foreach ($allowed as $aext) {
                        $old = $targetDir . DIRECTORY_SEPARATOR . md5($email) . '.' . $aext;
                        if (file_exists($old)) { @unlink($old); }
                    }
                    $file->move($targetDir, $safeName);
                    Session::put('profile_picture_url', asset('uploads/profiles/' . $safeName));
                }
            }
        }

        $current = $request->input('current_password');
        $new = $request->input('new_password');
        $confirm = $request->input('confirm_password');

        if ($current || $new || $confirm) {
            $user = User::where('email', $email)->first();
            if (!$user) {
                return redirect()->route('staff.profile')->with('error', 'Password change is not available for this account.');
            }
            if ($new !== $confirm) {
                return redirect()->route('staff.profile')->with('error', 'New password and confirmation do not match.');
            }
            if (!Hash::check($current, $user->password)) {
                return redirect()->route('staff.profile')->with('error', 'Current password is incorrect.');
            }
            $user->update(['password' => Hash::make($new)]);
            return redirect()->route('staff.profile')->with('success', 'Password updated successfully.');
        }

        return redirect()->route('staff.profile')->with('success', 'Profile updated.');
    }
    
    public function updateOrderStatus(Request $request, $id = null)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        
        if (!$id) {
            return redirect()->route('staff.orders')->with('error', 'Invalid order ID');
        }
        
        $status = trim((string) $request->input('status'));
        if (!$status) {
            return redirect()->route('staff.orders')->with('error', 'No status provided');
        }

        $allowedStatuses = ['toPay', 'toShipped', 'toReceived', 'delivered', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses, true)) {
            return redirect()->route('staff.orders')->with('error', 'Invalid status value');
        }
        
        $order = Order::find($id);
        if ($order) {
            $order->update(['status' => $status]);
        } else {
            return redirect()->route('staff.orders')->with('error', 'Order not found');
        }
        
        return redirect()->route('staff.orders')->with('success', 'Order status updated successfully');
    }

    public function updatePaymentStatus(Request $request, $id = null)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if (!Auth::check() && !Session::has('isLoggedIn')) {
            return redirect()->route('login');
        }
        if (!in_array($role, ['admin', 'staff'], true)) {
            return redirect()->route('login');
        }
        if ($role === 'staff' && (int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $redirectBase = $role === 'admin' ? 'admin.payments' : 'staff.payments';

        if (!$id) {
            return redirect()->route($redirectBase)->with('error', 'Invalid order ID');
        }

        $paymentStatus = $request->input('payment_status');
        if (!$paymentStatus) {
            return redirect()->route($redirectBase)->with('error', 'No payment status provided');
        }

        $order = Order::find($id);
        if (!$order) {
            return redirect()->route($redirectBase)->with('error', 'Order not found');
        }

        $paymentMethod = '';
        if (Schema::hasColumn('orders', 'payment_method')) {
            $paymentMethod = strtolower(trim((string) ($order->payment_method ?? '')));
        }
        if ($paymentMethod === '') {
            $paymentMethod = strtolower(trim((string) ($order->payment ?? '')));
        }
        if ($paymentMethod !== 'gcash') {
            return redirect()->route($redirectBase)->with('error', 'Payment status updates are allowed for GCash only');
        }

        // Schema check
        try {
            if (!DB::getSchemaBuilder()->hasColumn('orders', 'payment_status')) {
                DB::statement("ALTER TABLE `orders` ADD `payment_status` VARCHAR(32) NULL DEFAULT 'pending'");
            }
        } catch (\Exception $e) {
            return redirect()->route($redirectBase)->with('error', 'Payment status column issue.');
        }

        $allowed = ['pending', 'approved', 'declined'];
        if (!in_array(strtolower($paymentStatus), $allowed, true)) {
            return redirect()->route($redirectBase)->with('error', 'Invalid payment status value');
        }

        $order->update(['payment_status' => strtolower($paymentStatus)]);
        return redirect()->route($redirectBase)->with('success', 'Payment status updated');
    }

    public function transactions(Request $request)
    {
        $role = $this->getCurrentRole();
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }

        $allowed = ['toPay','toShipped','toReceived','delivered','completed'];
        $ongoing = ['toPay','toShipped','toReceived'];
        $riderOngoing = ['assigned', 'accepted', 'arrived_pickup', 'picked_up', 'arrived_customer', 'collect_payment'];

        $status = $request->input('status');
        $status = $status ? trim($status) : 'completed';

        if ($status && in_array($status, $allowed, true)) {
            if ($status === 'toReceived') {
                $orders = Order::query()
                    ->where(function ($q) use ($riderOngoing) {
                        $q->where('status', 'toReceived');
                        if (Schema::hasColumn('orders', 'rider_status')) {
                            $q->orWhereIn('rider_status', $riderOngoing);
                        }
                    })
                    ->orderBy('id', 'DESC')
                    ->get();
            } elseif ($status === 'completed') {
                $orders = Order::query()
                    ->where(function ($q) {
                        $q->where('status', 'completed');
                        if (Schema::hasColumn('orders', 'rider_status')) {
                            $q->orWhere('rider_status', 'completed');
                        }
                    })
                    ->orderBy('id', 'DESC')
                    ->get();
            } else {
                $orders = Order::where('status', $status)
                    ->orderBy('id', 'DESC')
                    ->get();
            }
            $statusFilter = $status;
        } else {
           $orders = Order::query()
                ->where(function ($q) use ($ongoing, $riderOngoing) {
                    $q->whereIn('status', $ongoing);
                    if (Schema::hasColumn('orders', 'rider_status')) {
                        $q->orWhereIn('rider_status', $riderOngoing);
                    }
                })
                ->orderBy('id', 'DESC')
                ->get();
            $statusFilter = 'ongoing';
        }

        return view('admin.transactions', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'ongoingStatuses' => $ongoing,
        ]);
    }

    public function manageStaff()
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }
    
        $staff = User::where('role', 'staff')
                           ->orderBy('id', 'DESC')
                           ->get();

        // Check if is_active column exists
        $hasIsActive = DB::getSchemaBuilder()->hasColumn('users', 'is_active');

        if (!$hasIsActive) {
            foreach ($staff as $s) {
                $s->is_active = 1;
            }
        }
    
        return view('admin.staff', [
            'staff' => $staff,
        ]);
    }

    public function sales(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }

        $period = (string) $request->input('period', 'today');
        $allowedPeriods = ['today', 'week', 'month', 'custom'];
        if (!in_array($period, $allowedPeriods, true)) {
            $period = 'today';
        }

        $today = Carbon::today();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($period === 'today') {
            $startDate = $today->toDateString();
            $endDate = $today->toDateString();
        } elseif ($period === 'week') {
            $startDate = Carbon::now()->startOfWeek()->toDateString();
            $endDate = Carbon::now()->endOfWeek()->toDateString();
        } elseif ($period === 'month') {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
        } else {
            if (!$startDate) {
                $startDate = $today->toDateString();
            }
            if (!$endDate) {
                $endDate = $today->toDateString();
            }
        }

        if ($startDate > $endDate) {
            $tmp = $startDate;
            $startDate = $endDate;
            $endDate = $tmp;
        }

        $allProducts = Product::select('id', 'name', 'price')->get();
        $priceByProduct = [];
        foreach ($allProducts as $p) {
            $priceByProduct[(string) $p->name] = (float) ($p->price ?? 0);
        }

        // Base query for real counted sales: completed orders with paid payment status.
        $completedPaidBase = Order::query()
            ->where('status', 'completed')
            ->where(function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere('payment_status', 'approved');
            })
            ->whereRaw("DATE(updated_at) BETWEEN ? AND ?", [$startDate, $endDate]);

        $orderSales = (clone $completedPaidBase)
            ->orderBy('updated_at', 'DESC')
            ->get();

        $salesByProduct = [];
        foreach ($orderSales as $o) {
            $itemName = (string) ($o->item ?? '');
            if ($itemName === '') {
                continue;
            }

            $qty = (int) ($o->quantity ?? 0);
            if ($qty < 0) {
                $qty = 0;
            }
            $unitPrice = $priceByProduct[$itemName] ?? 0;
            $rowTotal = $unitPrice > 0
                ? ((float) $qty * $unitPrice)
                : (float) ($o->total_amount ?? $o->total ?? 0);

            if (!isset($salesByProduct[$itemName])) {
                $salesByProduct[$itemName] = [
                    'units_sold' => 0,
                    'total_sales' => 0,
                ];
            }

            $salesByProduct[$itemName]['units_sold'] += $qty;
            $salesByProduct[$itemName]['total_sales'] += $rowTotal;
        }

        $sales = [];
        foreach ($allProducts as $product) {
            $sales[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'units_sold' => $salesByProduct[$product->name]['units_sold'] ?? 0,
                'total_sales' => $salesByProduct[$product->name]['total_sales'] ?? 0,
            ];
        }

        usort($sales, function ($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        $grandTotal = 0;
        $grandUnits = 0;
        foreach ($sales as $row) {
            $grandTotal += (float) ($row['total_sales'] ?? 0);
            $grandUnits += (int) ($row['units_sold'] ?? 0);
        }

        $totalSales = 0;
        $totalOrdersCompleted = count($orderSales);
        $totalCodSales = 0;
        $totalOnlineSales = 0;

        foreach ($orderSales as $o) {
            $amount = (float) ($o->total_amount ?? $o->total ?? 0);
            $totalSales += $amount;

            $paymentMethod = strtolower(trim((string) ($o->payment_method ?? $o->payment ?? '')));
            $isCod = in_array($paymentMethod, ['cod', 'cash on delivery', 'cash'], true);
            if ($isCod) {
                $totalCodSales += $amount;
            } else {
                $totalOnlineSales += $amount;
            }
        }

        // Keep transactions tab data source intact (cancelled orders), but date-filtered.
        $deliveredOrders = Order::where('status', 'cancelled')
            ->whereRaw("DATE(created_at) BETWEEN ? AND ?", [$startDate, $endDate])
            ->orderBy('id', 'DESC')
            ->get();

        return view('admin.sales', [
            'sales' => $sales,
            'grandTotal' => $grandTotal,
            'grandUnits' => $grandUnits,
            'orderSales' => $orderSales,
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalSales' => $totalSales,
            'totalOrdersCompleted' => $totalOrdersCompleted,
            'totalCodSales' => $totalCodSales,
            'totalOnlineSales' => $totalOnlineSales,
            'deliveredOrders' => $deliveredOrders,
        ]);
    }

    public function staffSales(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'staff') {
            return redirect()->route('login');
        }
        if ((int)(Session::get('is_active') ?? Auth::user()->is_active) !== 1) {
            Auth::logout();
            Session::flush();
            return redirect()->route('login')->with('error', 'Your account is disabled. Please contact admin.');
        }

        $startDate = $request->input('start_date') ?? date('Y-m-d');
        $endDate = $request->input('end_date') ?? date('Y-m-d');

        $allProducts = Product::select('id', 'name', 'price')->get();
            
        $salesQuery = DB::table('orders')
            ->select('item', DB::raw('SUM(CASE WHEN quantity > 0 THEN MAX(1, quantity) ELSE 0 END) as units_sold'), DB::raw('SUM(quantity * total/quantity) as total_sales'))
            ->whereIn('status', ['toPay','toShipped','toReceived','delivered','completed']);
        
        if ($startDate && $endDate) {
            $salesQuery->whereRaw("DATE(created_at) BETWEEN ? AND ?", [$startDate, $endDate]);
        }
        
        $salesData = $salesQuery->groupBy('item')->get();
        
        $salesByProduct = [];
        foreach ($salesData as $sale) {
            $salesByProduct[$sale->item] = [
                'units_sold' => $sale->units_sold,
                'total_sales' => $sale->total_sales
            ];
        }
        
        $sales = [];
        foreach ($allProducts as $product) {
            $sales[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'units_sold' => $salesByProduct[$product->name]['units_sold'] ?? 0,
                'total_sales' => $salesByProduct[$product->name]['total_sales'] ?? 0
            ];
        }
        
        usort($sales, function($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        $grandTotal = 0;
        $grandUnits = 0;
        foreach ($sales as $row) {
            $grandTotal += (float) ($row['total_sales'] ?? 0);
            $grandUnits += (int) ($row['units_sold'] ?? 0);
        }

        $customStart = $request->input('start_date');
        $customEnd = $request->input('end_date');

        if ($customStart && $customEnd) {
            $cancelledOrders = Order::where('status', 'cancelled')
                ->whereRaw("DATE(created_at) BETWEEN ? AND ?", [$customStart, $customEnd])
                ->orderBy('id', 'DESC')
                ->get();
        } else {
            $today = date('Y-m-d');
            $cancelledOrders = Order::where('status', 'cancelled')
                ->whereRaw("DATE(created_at) = ?", [$today])
                ->orderBy('id', 'DESC')
                ->get();
        }

        return view('staff.reports', [
            'sales' => $sales,
            'grandTotal' => $grandTotal,
            'grandUnits' => $grandUnits,
            'cancelledOrders' => $cancelledOrders,
        ]);
    }

    public function disableStaff(Request $request, $id = null)
    {
        if ($id === null) {
            $id = (int) ($request->input('id'));
        }
        
        if (!DB::getSchemaBuilder()->hasColumn('users', 'is_active')) {
            return redirect()->route('admin.staff')->with('error', 'This feature is disabled as the required database column is missing.');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $user->update(['is_active' => 0]);
        return redirect()->route('admin.staff')->with('success', 'Staff account disabled');
    }

    public function activateStaff(Request $request, $id = null)
    {
        if ($id === null) {
            $id = (int) ($request->input('id'));
        }
        if (!DB::getSchemaBuilder()->hasColumn('users', 'is_active')) {
            return redirect()->route('admin.staff')->with('error', 'This feature is disabled as the required database column is missing.');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Staff not found');
        }
        $user->update(['is_active' => 1]);
        return redirect()->route('admin.staff')->with('success', 'Staff account activated');
    }

    public function addStaff(Request $request)
    {
        $role = Session::get('role') ?? Auth::user()->role;
        if ((!Auth::check() && !Session::has('isLoggedIn')) || $role !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'fullname' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
        ]);

        User::create([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => 'staff',
            'is_active' => 1,
        ]);

        return redirect()->route('admin.staff')->with('success', 'Staff account added successfully.');
    }
}
