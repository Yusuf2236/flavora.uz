<?php

namespace Controllers;

use Core\View;
use Core\DB;

class CheckoutController
{
    public function form(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $_SESSION['flash'] = 'Savat bo\'sh!';
            header('Location: /flavor.uz/menu');
            exit;
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            try {
                $product = $this->getProductById((int)$productId);
                if ($product) {
                    $cartItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $product['price'] * $quantity
                    ];
                    $total += $product['price'] * $quantity;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        View::render('checkout', [
            'title' => 'Buyurtma berish',
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/checkout');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $_SESSION['flash'] = 'Savat bo\'sh!';
            header('Location: /flavor.uz/menu');
            exit;
        }

        // Validate form data
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? '';

        if (empty($name) || empty($phone) || empty($address) || empty($paymentMethod)) {
            $_SESSION['flash'] = 'Barcha maydonlarni to\'ldiring!';
            header('Location: /flavor.uz/checkout');
            exit;
        }

        try {
            $pdo = DB::pdo();
            $pdo->beginTransaction();

            // Create order
            $stmt = $pdo->prepare('INSERT INTO orders (customer_name, customer_phone, customer_address, payment_method, total_amount, status, created_at) VALUES (:name, :phone, :address, :payment, :total, :status, NOW())');
            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':address' => $address,
                ':payment' => $paymentMethod,
                ':total' => $this->calculateTotal($cart),
                ':status' => 'pending'
            ]);

            $orderId = $pdo->lastInsertId();

            // Add order items
            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)');
            
            foreach ($cart as $productId => $quantity) {
                $product = $this->getProductById((int)$productId);
                if ($product) {
                    $itemStmt->execute([
                        ':order_id' => $orderId,
                        ':product_id' => $productId,
                        ':quantity' => $quantity,
                        ':price' => $product['price']
                    ]);
                }
            }

            $pdo->commit();

            // Clear cart
            $_SESSION['cart'] = [];
            $_SESSION['order_id'] = $orderId;

            header('Location: /flavor.uz/checkout/success');
            exit;

        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollback();
            }
            $_SESSION['flash'] = 'Buyurtma berishda xatolik!';
            header('Location: /flavor.uz/checkout');
            exit;
        }
    }

    public function success(): void
    {
        $orderId = $_SESSION['order_id'] ?? null;
        
        if (!$orderId) {
            header('Location: /flavor.uz/');
            exit;
        }

        View::render('checkout_success', [
            'title' => 'Buyurtma qabul qilindi',
            'order_id' => $orderId,
        ]);

        // Clear order_id from session
        unset($_SESSION['order_id']);
    }

    private function getProductById(int $id): ?array
    {
        try {
            $pdo = DB::pdo();
            $stmt = $pdo->prepare('SELECT id, name, price FROM products WHERE id = :id AND is_active = 1');
            $stmt->execute([':id' => $id]);
            return $stmt->fetch() ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function calculateTotal(array $cart): float
    {
        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = $this->getProductById((int)$productId);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
        return $total;
    }
}
