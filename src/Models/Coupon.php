<?php

namespace Models;

use Core\DB;
use PDO;

class Coupon
{
    public static function findByCode(string $code): ?array
    {
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('
            SELECT * FROM coupons 
            WHERE code = :code 
            AND is_active = 1 
            AND (valid_from IS NULL OR valid_from <= NOW())
            AND (valid_until IS NULL OR valid_until >= NOW())
            LIMIT 1
        ');
        $stmt->execute([':code' => $code]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public static function validateCoupon(string $code, float $orderTotal): array
    {
        $coupon = self::findByCode($code);
        
        if (!$coupon) {
            return ['valid' => false, 'message' => 'Kupon topilmadi yoki muddati tugagan'];
        }

        // Check minimum order amount
        if ($orderTotal < (float)$coupon['min_order_amount']) {
            return [
                'valid' => false, 
                'message' => 'Minimal buyurtma summasi: ' . number_format((float)$coupon['min_order_amount'], 0, ',', ' ') . ' so\'m'
            ];
        }

        // Check usage limit
        if ($coupon['usage_limit'] && (int)$coupon['used_count'] >= (int)$coupon['usage_limit']) {
            return ['valid' => false, 'message' => 'Kupon ishlatilish limiti tugagan'];
        }

        // Calculate discount
        $discount = 0;
        if ($coupon['discount_type'] === 'percentage') {
            $discount = ($orderTotal * (float)$coupon['discount_value']) / 100;
        } else {
            $discount = (float)$coupon['discount_value'];
        }

        // Apply maximum discount limit
        if ($coupon['max_discount_amount'] && $discount > (float)$coupon['max_discount_amount']) {
            $discount = (float)$coupon['max_discount_amount'];
        }

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $discount,
            'message' => 'Kupon qo\'llanildi'
        ];
    }

    public static function useCoupon(int $couponId): bool
    {
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = :id');
        return $stmt->execute([':id' => $couponId]);
    }

    public static function all(): array
    {
        $pdo = DB::pdo();
        return $pdo->query('
            SELECT * FROM coupons 
            ORDER BY created_at DESC
        ')->fetchAll();
    }

    public static function create(array $data): bool
    {
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('
            INSERT INTO coupons (code, description, discount_type, discount_value, min_order_amount, max_discount_amount, usage_limit, valid_from, valid_until, is_active)
            VALUES (:code, :description, :discount_type, :discount_value, :min_order_amount, :max_discount_amount, :usage_limit, :valid_from, :valid_until, :is_active)
        ');
        
        return $stmt->execute([
            ':code' => $data['code'],
            ':description' => $data['description'] ?? null,
            ':discount_type' => $data['discount_type'],
            ':discount_value' => (float)$data['discount_value'],
            ':min_order_amount' => (float)($data['min_order_amount'] ?? 0),
            ':max_discount_amount' => !empty($data['max_discount_amount']) ? (float)$data['max_discount_amount'] : null,
            ':usage_limit' => !empty($data['usage_limit']) ? (int)$data['usage_limit'] : null,
            ':valid_from' => !empty($data['valid_from']) ? $data['valid_from'] : null,
            ':valid_until' => !empty($data['valid_until']) ? $data['valid_until'] : null,
            ':is_active' => (int)($data['is_active'] ?? 1)
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('
            UPDATE coupons 
            SET code = :code, description = :description, discount_type = :discount_type, 
                discount_value = :discount_value, min_order_amount = :min_order_amount, 
                max_discount_amount = :max_discount_amount, usage_limit = :usage_limit, 
                valid_from = :valid_from, valid_until = :valid_until, is_active = :is_active
            WHERE id = :id
        ');
        
        return $stmt->execute([
            ':id' => $id,
            ':code' => $data['code'],
            ':description' => $data['description'] ?? null,
            ':discount_type' => $data['discount_type'],
            ':discount_value' => (float)$data['discount_value'],
            ':min_order_amount' => (float)($data['min_order_amount'] ?? 0),
            ':max_discount_amount' => !empty($data['max_discount_amount']) ? (float)$data['max_discount_amount'] : null,
            ':usage_limit' => !empty($data['usage_limit']) ? (int)$data['usage_limit'] : null,
            ':valid_from' => !empty($data['valid_from']) ? $data['valid_from'] : null,
            ':valid_until' => !empty($data['valid_until']) ? $data['valid_until'] : null,
            ':is_active' => (int)($data['is_active'] ?? 1)
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('DELETE FROM coupons WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
