<?php

// Minimal autoloader for classes under src/
spl_autoload_register(function ($class) {
	$baseDir = __DIR__ . '/../src/';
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
$app = require __DIR__ . '/../config/app.php';
if (!empty($app['timezone'])) {
	date_default_timezone_set($app['timezone']);
}

use Core\Router;

$router = new Router($app['base_url'] ?? '');

// Routes
$router->get('/', [\Controllers\HomeController::class, 'home']);
$router->get('/menu', [\Controllers\HomeController::class, 'menu']);
$router->get('/cart', [\Controllers\CartController::class, 'index']);
$router->post('/cart/add', [\Controllers\CartController::class, 'add']);
$router->post('/cart/remove', [\Controllers\CartController::class, 'remove']);
$router->post('/cart/clear', [\Controllers\CartController::class, 'clear']);
$router->post('/cart/update', [\Controllers\CartController::class, 'update']);
$router->get('/cart/count', [\Controllers\CartController::class, 'count']);

// Checkout
$router->get('/checkout', [\Controllers\CheckoutController::class, 'form']);
$router->post('/checkout', [\Controllers\CheckoutController::class, 'submit']);
$router->get('/checkout/success', [\Controllers\CheckoutController::class, 'success']);

// Admin routes
$router->get('/admin', [\Controllers\AdminController::class, 'dashboard']);
$router->get('/admin/products', [\Controllers\AdminController::class, 'products']);
$router->get('/admin/orders', [\Controllers\AdminController::class, 'orders']);

// Local seed route
$router->get('/seed', [\Controllers\SeedController::class, 'run']);

// Locale route
$router->get('/lang', [\Controllers\LocaleController::class, 'set']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
