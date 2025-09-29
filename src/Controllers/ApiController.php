<?php

namespace Controllers;

use Core\DB;
use Models\Product;
use Models\Category;

class ApiController
{
    private function jsonResponse(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function errorResponse(string $message, int $status = 400): void
    {
        $this->jsonResponse(['error' => $message], $status);
    }

    private function successResponse(array $data = [], string $message = 'Success'): void
    {
        $this->jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
    }

    public function categories(): void
    {
        try {
            $categories = Category::all();
            $this->successResponse($categories, 'Categories retrieved successfully');
        } catch (\Throwable $e) {
            $this->errorResponse('Failed to retrieve categories: ' . $e->getMessage(), 500);
        }
    }

    public function products(): void
    {
        try {
            $categorySlug = $_GET['category'] ?? '';
            $search = $_GET['search'] ?? '';
            $limit = min((int)($_GET['limit'] ?? 50), 100);
            $page = max((int)($_GET['page'] ?? 1), 1);
            $offset = ($page - 1) * $limit;

            if ($search !== '') {
                $products = Product::search($search, $limit);
            } elseif ($categorySlug !== '') {
                $products = Product::byCategorySlug($categorySlug, $limit);
            } else {
                $products = Product::allActive($limit);
            }

            $this->successResponse([
                'products' => $products,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => count($products)
                ]
            ], 'Products retrieved successfully');
        } catch (\Throwable $e) {
            $this->errorResponse('Failed to retrieve products: ' . $e->getMessage(), 500);
        }
    }

    public function productDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->errorResponse('Invalid product ID');
            return;
        }

        try {
            $product = Product::findDetail($id);
            if (!$product) {
                $this->errorResponse('Product not found', 404);
                return;
            }

            // Get related products
            $related = [];
            if ($product['category_id']) {
                $related = Product::relatedByCategory((int)$product['category_id'], $id, 6);
            }

            $this->successResponse([
                'product' => $product,
                'related' => $related
            ], 'Product details retrieved successfully');
        } catch (\Throwable $e) {
            $this->errorResponse('Failed to retrieve product: ' . $e->getMessage(), 500);
        }
    }

    public function createOrder(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON data');
            return;
        }

        $items = $input['items'] ?? [];
        $customerName = trim($input['customer_name'] ?? '');
        $customerPhone = trim($input['customer_phone'] ?? '');
        $customerAddress = trim($input['customer_address'] ?? '');
        $paymentMethod = $input['payment_method'] ?? 'naqd';

        if (empty($items) || $customerPhone === '' || $customerAddress === '') {
            $this->errorResponse('Missing required fields');
            return;
        }

        if (!in_array($paymentMethod, ['click', 'payme', 'naqd', 'karta'], true)) {
            $this->errorResponse('Invalid payment method');
            return;
        }

        try {
            $pdo = DB::pdo();
            $pdo->beginTransaction();

            // Calculate total
            $productIds = array_column($items, 'product_id');
            $products = Product::findManyByIds($productIds);
            $productsById = [];
            foreach ($products as $p) {
                $productsById[(int)$p['id']] = $p;
            }

            $total = 0;
            $validItems = [];
            foreach ($items as $item) {
                $productId = (int)$item['product_id'];
                $quantity = (int)$item['quantity'];
                
                if (!isset($productsById[$productId]) || $quantity <= 0) {
                    continue;
                }
                
                $product = $productsById[$productId];
                $lineTotal = (float)$product['price'] * $quantity;
                $total += $lineTotal;
                
                $validItems[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => (float)$product['price']
                ];
            }

            if (empty($validItems)) {
                $this->errorResponse('No valid items in order');
                return;
            }

            // Create order
            $stmt = $pdo->prepare('
                INSERT INTO orders (user_id, total, status, customer_name, customer_phone, customer_address, payment_method) 
                VALUES (NULL, :total, :status, :name, :phone, :addr, :payment)
            ');
            $stmt->execute([
                ':total' => $total,
                ':status' => 'pending',
                ':name' => $customerName ?: null,
                ':phone' => $customerPhone,
                ':addr' => $customerAddress,
                ':payment' => $paymentMethod
            ]);
            $orderId = (int)$pdo->lastInsertId();

            // Create order items
            $itemStmt = $pdo->prepare('
                INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (:oid, :pid, :qty, :price)
            ');
            foreach ($validItems as $item) {
                $itemStmt->execute([
                    ':oid' => $orderId,
                    ':pid' => $item['product_id'],
                    ':qty' => $item['quantity'],
                    ':price' => $item['price']
                ]);
            }

            $pdo->commit();

            $this->successResponse([
                'order_id' => $orderId,
                'total' => $total,
                'status' => 'pending'
            ], 'Order created successfully');
        } catch (\Throwable $e) {
            if (isset($pdo)) {
                $pdo->rollBack();
            }
            $this->errorResponse('Failed to create order: ' . $e->getMessage(), 500);
        }
    }

    public function orderStatus(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->errorResponse('Invalid order ID');
            return;
        }

        try {
            $pdo = DB::pdo();
            $stmt = $pdo->prepare('
                SELECT o.*, 
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
                FROM orders o 
                WHERE o.id = :id
            ');
            $stmt->execute([':id' => $id]);
            $order = $stmt->fetch();

            if (!$order) {
                $this->errorResponse('Order not found', 404);
                return;
            }

            // Get order items
            $itemsStmt = $pdo->prepare('
                SELECT oi.*, p.name as product_name, p.image as product_image
                FROM order_items oi
                LEFT JOIN products p ON p.id = oi.product_id
                WHERE oi.order_id = :id
            ');
            $itemsStmt->execute([':id' => $id]);
            $items = $itemsStmt->fetchAll();

            $this->successResponse([
                'order' => $order,
                'items' => $items
            ], 'Order status retrieved successfully');
        } catch (\Throwable $e) {
            $this->errorResponse('Failed to retrieve order: ' . $e->getMessage(), 500);
        }
    }

    public function featured(): void
    {
        try {
            $products = Product::randomActive(8);
            $this->successResponse($products, 'Featured products retrieved successfully');
        } catch (\Throwable $e) {
            $this->errorResponse('Failed to retrieve featured products: ' . $e->getMessage(), 500);
        }
    }
}
