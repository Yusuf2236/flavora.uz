<?php

namespace Models;

use Core\DB;
use PDO;

class Category
{
	public static function all(): array
	{
		$pdo = DB::pdo();
		return $pdo->query('SELECT id, name, slug FROM categories ORDER BY name ASC')->fetchAll();
	}

	public static function idBySlug(string $slug): ?int
	{
		$pdo = DB::pdo();
		$stmt = $pdo->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
		$stmt->execute([':slug' => $slug]);
		$id = $stmt->fetchColumn();
		return $id !== false ? (int)$id : null;
	}
}
