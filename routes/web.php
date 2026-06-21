<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StaffWalkInController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProductController as PublicProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Landing
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'signup'])->name('signup');
Route::get('/register', fn () => redirect()->route('signup'));
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/change-password', [AuthController::class, 'changePassword'])->name('auth.change_password');
Route::post('/auth/change-password', [AuthController::class, 'updatePassword'])->name('auth.update_password');
Route::post('/auth/update-password', [AuthController::class, 'updatePassword']);

// Home / Shop
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/pc/parts', [HomeController::class, 'pcParts'])->name('pc.parts');
Route::post('/shop/buy-now/{id}', [PublicProductController::class, 'decrementStock'])->name('shop.buy_now');
Route::get('/accessories', [HomeController::class, 'accessories'])->name('accessories');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
Route::get('/order', [HomeController::class, 'order'])->name('order');
Route::get('/kesey', [HomeController::class, 'kesey'])->name('kesey');
Route::get('/home/delete/{id}', [HomeController::class, 'delete'])->name('home.delete');

// Transaction / Orders
Route::post('/checkout/confirm', [OrderController::class, 'confirmPayment'])->name('checkout.confirm');
Route::get('/checkout/payment', [OrderController::class, 'paymentPage'])->name('checkout.payment');
Route::get('/checkout/gcash', [OrderController::class, 'gcashPage'])->name('checkout.gcash');
Route::post('/save-order', [OrderController::class, 'save'])->name('save_order');
Route::post('/order/update-status/{id}', [OrderController::class, 'updateStatus'])->name('order.update_status');

// History
Route::get('/history', [HistoryController::class, 'index'])->name('history');
Route::get('/history/delete/{id}', [HistoryController::class, 'delete'])->name('history.delete');

// Dashboard
Route::get('/admin-dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin', [DashboardController::class, 'admin'])->name('admin');
Route::get('/staff', [DashboardController::class, 'staff'])->name('staff');

// Admin Dashboard specific
Route::get('/admin/low-stock', [DashboardController::class, 'lowStock'])->name('admin.low_stock');
Route::get('/admin/transactions', [DashboardController::class, 'transactions'])->name('admin.transactions');
Route::get('/admin/sales', [DashboardController::class, 'sales'])->name('admin.sales');
Route::get('/admin/staff', [DashboardController::class, 'manageStaff'])->name('admin.staff');
Route::post('/admin/staff/add', [DashboardController::class, 'addStaff'])->name('admin.staff.add');
Route::post('/admin/staff/disable/{id}', [DashboardController::class, 'disableStaff'])->name('admin.staff.disable');
Route::post('/admin/staff/activate/{id}', [DashboardController::class, 'activateStaff'])->name('admin.staff.activate');
Route::post('/admin/staff/disable', [DashboardController::class, 'disableStaff']);
Route::post('/admin/staff/activate', [DashboardController::class, 'activateStaff']);

// Admin Profile
Route::get('/admin/profile', [DashboardController::class, 'profile'])->name('admin.profile');
Route::post('/admin/profile', [DashboardController::class, 'updateProfile'])->name('admin.profile.update');

// Admin Payments
Route::get('/admin/payments', [DashboardController::class, 'adminPayments'])->name('admin.payments');
Route::post('/admin/payments/update-payment-status/{id}', [DashboardController::class, 'updatePaymentStatus'])->name('admin.payments.update');

// Admin Products (ProductController)
Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products');
Route::get('/admin/add-product', [ProductController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products/create', [ProductController::class, 'store'])->name('admin.products.store');
Route::get('/admin/products/edit/{id}', [ProductController::class, 'edit'])->name('admin.products.edit');
Route::post('/admin/products/update/{id}', [ProductController::class, 'update'])->name('admin.products.update');
Route::get('/admin/products/delete/{id}', [ProductController::class, 'destroy'])->name('admin.products.delete');
Route::get('/admin/products/price-history/{id}', [ProductController::class, 'priceHistory'])->name('admin.products.price_history');
Route::get('/admin/stock-history/{id}', [ProductController::class, 'stockHistory'])->name('admin.products.stock_history');

// Admin Stock Management
Route::get('/admin/add-stock', [ProductController::class, 'manageStock'])->name('admin.products.manage_stock');
Route::get('/admin/add-stock/new', [ProductController::class, 'addStockForm'])->name('admin.stock.add');
Route::post('/admin/add-stock', [ProductController::class, 'addStockSubmit'])->name('admin.stock.submit');

// Staff Routes
Route::get('/staff/products', [ProductController::class, 'index'])->name('staff.products');
Route::get('/staff/products/view/{id}', [ProductController::class, 'view'])->name('staff.products.view');
Route::get('/staff/orders', [DashboardController::class, 'orders'])->name('staff.orders');
Route::post('/staff/orders/update-status/{id}', [DashboardController::class, 'updateOrderStatus'])->name('staff.orders.update');
Route::post('/staff/orders/assign-deliverer/{id}', [DashboardController::class, 'assignDeliverer'])->name('staff.orders.assign');
Route::get('/staff/payments', [DashboardController::class, 'payments'])->name('staff.payments');
Route::post('/staff/payments/update-payment-status/{id}', [DashboardController::class, 'updatePaymentStatus'])->name('staff.payments.update');

// Staff Inventory / Stock
Route::get('/staff/inventory', [ProductController::class, 'manageStock'])->name('staff.inventory');
Route::get('/staff/stock-history/{id}', [ProductController::class, 'stockHistory'])->name('staff.stock_history');
Route::get('/staff/add-stock', [ProductController::class, 'addStockForm'])->name('staff.stock.add');
Route::post('/staff/add-stock', [ProductController::class, 'addStockSubmit'])->name('staff.stock.submit');

// Staff Reports / Profile
Route::get('/staff/reports', [DashboardController::class, 'staffSales'])->name('staff.reports');
Route::get('/staff/profile', [DashboardController::class, 'staffProfile'])->name('staff.profile');
Route::post('/staff/profile', [DashboardController::class, 'updateStaffProfile'])->name('staff.profile.update');

// Staff Walk-in Sales
Route::get('/staff/walk-in', [StaffWalkInController::class, 'index'])->name('staff.walkin');
Route::post('/staff/walk-in/checkout', [StaffWalkInController::class, 'checkout'])->name('staff.walkin.checkout');

// Deliverer Routes
Route::get('/deliverer', [DashboardController::class, 'deliverer'])->name('deliverer.dashboard');
Route::get('/deliverer/deliveries', [DashboardController::class, 'delivererDeliveries'])->name('deliverer.deliveries');
Route::get('/deliverer/history', [DashboardController::class, 'delivererHistory'])->name('deliverer.history');
Route::post('/deliverer/deliveries/update-status/{id}', [DashboardController::class, 'delivererUpdateStatus'])->name('deliverer.deliveries.update');

// Customer Profile
Route::get('/customer/profile', [DashboardController::class, 'customerProfile'])->name('customer.profile');
Route::post('/customer/profile', [DashboardController::class, 'updateCustomerProfile'])->name('customer.profile.update');
Route::get('/customer/notifications', [DashboardController::class, 'customerNotifications'])->name('customer.notifications');

// Fallback for missing methods/routes can be added as needed.
