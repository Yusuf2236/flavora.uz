<?php

namespace Controllers;

use Core\View;
use Core\DB;

class AdminController
{
    public function dashboard(): void
    {
        try {
            $pdo = DB::pdo();
            
            // Get stats
            $stats = [
                'total_orders' => (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
                'total_products' => (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
                'total_revenue' => (float)$pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = "completed"')->fetchColumn(),
                'pending_orders' => (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE status = "pending"')->fetchColumn(),
            ];

            // Recent orders
            $recentOrders = $pdo->query('SELECT id, customer_name, customer_phone, total_amount, status, created_at FROM orders ORDER BY created_at DESC LIMIT 10')->fetchAll();

            View::render('admin/dashboard', [
                'title' => 'Admin Dashboard',
                'stats' => $stats,
                'recent_orders' => $recentOrders,
            ]);

        } catch (\Throwable $e) {
            $_SESSION['flash'] = 'Dashboard yuklanmadi!';
            header('Location: /flavor.uz/');
            exit;
        }
    }

    public function products(): void
    {
        try {
            $pdo = DB::pdo();
            
            $products = $pdo->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC')->fetchAll();
            $categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

            View::render('admin/products', [
                'title' => 'Mahsulotlar boshqaruvi',
                'products' => $products,
                'categories' => $categories,
            ]);

        } catch (\Throwable $e) {
            $_SESSION['flash'] = 'Mahsulotlar yuklanmadi!';
            header('Location: /flavor.uz/admin');
            exit;
        }
    }

    public function orders(): void
    {
        try {
            $pdo = DB::pdo();
            
            $orders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC')->fetchAll();

            View::render('admin/orders', [
                'title' => 'Buyurtmalar boshqaruvi',
                'orders' => $orders,
            ]);

        } catch (\Throwable $e) {
            $_SESSION['flash'] = 'Buyurtmalar yuklanmadi!';
            header('Location: /flavor.uz/admin');
            exit;
        }
    }
}