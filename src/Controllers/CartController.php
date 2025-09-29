<?php

namespace Controllers;

use Core\View;
use Models\Product;

class CartController
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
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
                // Skip invalid products
                continue;
            }
        }

        View::render('cart', [
            'title' => 'Savat',
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/menu');
            exit;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity <= 0) {
            $_SESSION['flash'] = 'Noto\'g\'ri ma\'lumot!';
            header('Location: /flavor.uz/menu');
            exit;
        }

        try {
            $product = $this->getProductById($productId);
            if (!$product) {
                $_SESSION['flash'] = 'Mahsulot topilmadi!';
                header('Location: /flavor.uz/menu');
                exit;
            }

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }

            $_SESSION['flash'] = 'Mahsulot savatga qo\'shildi!';
        } catch (\Throwable $e) {
            $_SESSION['flash'] = 'Xatolik yuz berdi!';
        }

        header('Location: /flavor.uz/menu');
        exit;
    }

    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/cart');
            exit;
        }

        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0 && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $_SESSION['flash'] = 'Mahsulot savatdan olib tashlandi!';
        }

        header('Location: /flavor.uz/cart');
        exit;
    }

    public function clear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/cart');
            exit;
        }

        $_SESSION['cart'] = [];
        $_SESSION['flash'] = 'Savat tozalandi!';

        header('Location: /flavor.uz/cart');
        exit;
    }

    public function count(): void
    {
        header('Content-Type: application/json');
        $count = array_sum($_SESSION['cart'] ?? []);
        echo json_encode(['count' => $count]);
        exit;
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/cart');
            exit;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);

        if ($productId <= 0) {
            http_response_code(400);
            exit;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    private function getProductById(int $id): ?array
    {
        try {
            $pdo = \Core\DB::pdo();
            $stmt = $pdo->prepare('SELECT p.id, p.name, p.description, p.price, p.image, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = :id AND p.is_active = 1');
            $stmt->execute([':id' => $id]);
            return $stmt->fetch() ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
