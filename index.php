<?php

// Minimal autoloader for classes under src/
spl_autoload_register(function ($class) {
	$baseDir = __DIR__ . '/src/';
	$class = ltrim($class, '\\');
	$relative = str_replace('\\', '/', $class) . '.php';
	$file = $baseDir . $relative;
	if (is_file($file)) {
		require_once $file;
	}
});

// Sessions
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Load app config
$configFile = file_exists(__DIR__ . '/config/app.production.php') ? 'app.production.php' : 'app.php';
$app = require __DIR__ . '/config/' . $configFile;
if (!empty($app['timezone'])) {
	date_default_timezone_set($app['timezone']);
}

use Core\Router;
use Core\I18n;

// Initialize i18n
I18n::load($_SESSION['lang'] ?? 'uz');

$router = new Router($app['base_url'] ?? '');

// Routes
$router->get('/', [\Controllers\HomeController::class, 'home']);
$router->get('/menu', [\Controllers\HomeController::class, 'menu']);
$router->get('/about', [\Controllers\AboutController::class, 'index']);
$router->get('/cart', [\Controllers\CartController::class, 'index']);
$router->post('/cart/add', [\Controllers\CartController::class, 'add']);
$router->post('/cart/remove', [\Controllers\CartController::class, 'remove']);
$router->post('/cart/clear', [\Controllers\CartController::class, 'clear']);

// Checkout
$router->get('/checkout', [\Controllers\CheckoutController::class, 'form']);
$router->post('/checkout', [\Controllers\CheckoutController::class, 'submit']);
$router->get('/checkout/success', [\Controllers\CheckoutController::class, 'success']);

// Local seed route
$router->get('/seed', [\Controllers\SeedController::class, 'run']);

// Locale route
$router->get('/lang', [\Controllers\LocaleController::class, 'set']);
$router->get('/lang/', [\Controllers\LocaleController::class, 'set']);

// Contact route
$router->post('/contact', [\Controllers\AboutController::class, 'contact']);

// User routes
$router->get('/register', [\Controllers\UserController::class, 'registerForm']);
$router->post('/register', [\Controllers\UserController::class, 'register']);
$router->get('/login', [\Controllers\UserController::class, 'loginForm']);
$router->post('/login', [\Controllers\UserController::class, 'login']);
$router->get('/logout', [\Controllers\UserController::class, 'logout']);
$router->get('/profile', [\Controllers\UserController::class, 'profile']);
$router->post('/profile', [\Controllers\UserController::class, 'updateProfile']);

// Admin routes
$router->get('/admin', [\Controllers\AdminController::class, 'dashboard']);
$router->get('/admin/login', [\Controllers\AdminController::class, 'loginForm']);
$router->post('/admin/login', [\Controllers\AdminController::class, 'login']);
$router->get('/admin/logout', [\Controllers\AdminController::class, 'logout']);
$router->get('/admin/orders', [\Controllers\AdminController::class, 'orders']);
$router->get('/admin/orders/detail', [\Controllers\AdminController::class, 'orderDetail']);
$router->post('/admin/orders/status-update', [\Controllers\AdminController::class, 'orderStatusUpdate']);
$router->post('/admin/orders/assign-courier', [\Controllers\AdminController::class, 'assignCourier']);
$router->get('/admin/products', [\Controllers\AdminController::class, 'products']);
$router->get('/admin/products/create', [\Controllers\AdminController::class, 'productCreateForm']);
$router->post('/admin/products/create', [\Controllers\AdminController::class, 'productCreate']);
$router->get('/admin/products/edit', [\Controllers\AdminController::class, 'productEditForm']);
$router->post('/admin/products/edit', [\Controllers\AdminController::class, 'productEdit']);
$router->post('/admin/products/delete', [\Controllers\AdminController::class, 'productDelete']);
$router->post('/admin/products/toggle', [\Controllers\AdminController::class, 'productToggleActive']);
$router->get('/admin/products/bulk', [\Controllers\AdminController::class, 'productsBulkForm']);
$router->post('/admin/products/bulk', [\Controllers\AdminController::class, 'productsBulkSave']);
$router->get('/admin/categories', [\Controllers\AdminController::class, 'categories']);
$router->post('/admin/categories/create', [\Controllers\AdminController::class, 'categoryCreate']);
$router->post('/admin/categories/edit', [\Controllers\AdminController::class, 'categoryEdit']);
$router->post('/admin/categories/delete', [\Controllers\AdminController::class, 'categoryDelete']);
$router->get('/admin/inventory', [\Controllers\AdminController::class, 'inventory']);
$router->post('/admin/inventory/update', [\Controllers\AdminController::class, 'updateStock']);
$router->post('/admin/inventory/bulk-update', [\Controllers\AdminController::class, 'bulkStockUpdate']);
$router->get('/admin/coupons', [\Controllers\AdminController::class, 'coupons']);
$router->post('/admin/coupons/create', [\Controllers\AdminController::class, 'couponCreate']);
$router->post('/admin/coupons/edit', [\Controllers\AdminController::class, 'couponEdit']);
$router->post('/admin/coupons/toggle', [\Controllers\AdminController::class, 'couponToggle']);
$router->post('/admin/coupons/delete', [\Controllers\AdminController::class, 'couponDelete']);

// API routes
$router->get('/api/categories', [\Controllers\ApiController::class, 'categories']);
$router->get('/api/products', [\Controllers\ApiController::class, 'products']);
$router->get('/api/products/detail', [\Controllers\ApiController::class, 'productDetail']);
$router->get('/api/featured', [\Controllers\ApiController::class, 'featured']);
$router->post('/api/orders', [\Controllers\ApiController::class, 'createOrder']);
$router->get('/api/orders/status', [\Controllers\ApiController::class, 'orderStatus']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
