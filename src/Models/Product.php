<?php

namespace Models;

use Core\DB;
use PDO;

class Product
{
	public static function allActive(int $limit = 100): array
	{
		$sql = "SELECT p.id, p.name, p.description, p.price, p.image, c.name AS category_name
				FROM products p
				LEFT JOIN categories c ON c.id = p.category_id
				WHERE p.is_active = 1
				ORDER BY p.id DESC
				LIMIT :limit";
		$pdo = DB::pdo();
		$stmt = $pdo->prepare($sql);
		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll();
	}

	public static function byCategorySlug(string $slug, int $limit = 100): array
	{
		$pdo = DB::pdo();
		$sql = "SELECT p.id, p.name, p.description, p.price, p.image, c.name AS category_name
				FROM products p
				INNER JOIN categories c ON c.id = p.category_id
				WHERE p.is_active = 1 AND c.slug = :slug
				ORDER BY p.id DESC
				LIMIT :limit";
		$stmt = $pdo->prepare($sql);
		$stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
		$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll();
	}
}
