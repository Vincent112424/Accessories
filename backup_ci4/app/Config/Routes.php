<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'LandingController::index');
$routes->get('/login', 'Auth::index');


$routes->get('/shop', 'HomeController::shop');
$routes->get('/accessories', 'HomeController::accessories'); 
$routes->get('/cart', 'HomeController::cart');
$routes->get('/order', 'HomeController::order');

// Transaction page handled by OrderController
$routes->get('/transaction', 'OrderController::transaction');

// History page
$routes->get('/history', 'HistoryController::index');
$routes->get('/home/delete/(:num)', 'HomeController::delete/$1');

// Order routes
$routes->post('/save-order', 'OrderController::save');                  // save order
$routes->post('/order/update-status/(:num)', 'OrderController::updateStatus/$1');  // update status

// ❌ Remove these if not implemented, to avoid errors
// $routes->post('/order/place', 'OrderController::placeOrder');
// $routes->post('/order/cancel/(:num)', 'OrderController::cancelOrder/$1');
// $routes->get('/order/list', 'OrderController::getOrders');

$routes->get('/', 'Auth::index');
$routes->get('/auth/signup', 'Auth::signup');
$routes->post('/auth/register', 'Auth::register');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/change-password', 'Auth::changePassword');
$routes->post('/auth/change-password', 'Auth::updatePassword');

// Dashboard routes
$routes->get('/admin-dashboard', 'Dashboard::index');
$routes->get('/kesey', 'HomeController::kesey');


$routes->get('/admin', 'Dashboard::admin');
$routes->get('/staff', 'Dashboard::staff');
$routes->get('/admin-dashboard', 'Dashboard::index');
$routes->get('/admin/low-stock', 'Dashboard::lowStock');
$routes->get('/admin/transactions', 'Dashboard::transactions');
$routes->get('/admin/sales', 'Dashboard::sales');
$routes->get('/admin/staff', 'Dashboard::manageStaff');
// Staff creation route
$routes->post('/admin/staff/add', 'Dashboard::addStaff');
// Staff activation routes
$routes->post('/admin/staff/disable/(:num)', 'Dashboard::disableStaff/$1');
$routes->post('/admin/staff/activate/(:num)', 'Dashboard::activateStaff/$1');
// Also support non-parameter endpoints used by the current view forms
$routes->post('/admin/staff/disable', 'Dashboard::disableStaff');
$routes->post('/admin/staff/activate', 'Dashboard::activateStaff');
$routes->post('/logout', 'Auth::logout');

$routes->get('/', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('signup', 'Auth::signup');
$routes->post('register', 'Auth::register');
$routes->post('logout', 'Auth::logout');

$routes->get('/admin/logout', 'Admin::logout');

// Admin profile routes
$routes->get('/admin/profile', 'Dashboard::profile');
$routes->post('/admin/profile', 'Dashboard::updateProfile');

// Admin payments routes
$routes->get('/admin/payments', 'Dashboard::adminPayments');
$routes->post('/admin/payments/update-payment-status/(:num)', 'Dashboard::updatePaymentStatus/$1');

// Product management routes
$routes->get('/admin/products', 'Admin\ProductController::index');
$routes->get('/admin/add-product', 'Admin\ProductController::addProductForm');
$routes->post('/admin/products/create', 'Admin\ProductController::create');
$routes->get('/admin/products/edit/(:num)', 'Admin\ProductController::edit/$1');
$routes->post('/admin/products/update/(:num)', 'Admin\ProductController::update/$1');
$routes->get('/admin/products/delete/(:num)', 'Admin\ProductController::delete/$1');
$routes->get('/admin/products/price-history/(:num)', 'Admin\ProductController::priceHistory/$1'); // Add this line
$routes->get('/admin/stock-history/(:num)', 'Admin\ProductController::stockHistory/$1');

// Manage Stocks route - reuse ProductController index to list all products
$routes->get('/admin/add-stock', 'Admin\ProductController::manageStock');
$routes->get('/admin/add-stock/new', 'Admin\ProductController::addStockForm');
$routes->post('/admin/add-stock', 'Admin\ProductController::addStockSubmit');

// Staff routes
$routes->get('/staff/products', 'Admin\ProductController::index');
$routes->get('/staff/products/view/(:num)', 'Admin\ProductController::view/$1');
$routes->get('/staff/orders', 'Dashboard::orders');
$routes->post('/staff/orders/update-status/(:num)', 'Dashboard::updateOrderStatus/$1');
$routes->get('/staff/payments', 'Dashboard::payments');
// Staff payment status update (GCash only)
$routes->post('/staff/payments/update-payment-status/(:num)', 'Dashboard::updatePaymentStatus/$1');
// Staff inventory page
$routes->get('/staff/inventory', 'Admin\ProductController::manageStock');
// Staff stock records page
$routes->get('/staff/stock-history/(:num)', 'Admin\ProductController::stockHistory/$1');
// Staff add stock routes
$routes->get('/staff/add-stock', 'Admin\ProductController::addStockForm');
$routes->post('/staff/add-stock', 'Admin\ProductController::addStockSubmit');
// Staff sales report
$routes->get('/staff/reports', 'Dashboard::staffSales');

// Staff profile routes
$routes->get('/staff/profile', 'Dashboard::staffProfile');
$routes->post('/staff/profile', 'Dashboard::updateStaffProfile');

// Customer profile routes
$routes->get('/customer/profile', 'Dashboard::customerProfile');
$routes->post('/customer/profile', 'Dashboard::updateCustomerProfile');
// Customer notifications
$routes->get('/customer/notifications', 'Dashboard::customerNotifications');

// Auth change password routes
$routes->get('/auth/change-password', 'Auth::changePassword');
$routes->post('/auth/update-password', 'Auth::updatePassword');

// Shop - Buy Now stock decrement
$routes->post('/shop/buy-now/(:num)', 'ProductController::decrementStock/$1');















