<?php

namespace Core;

use PDO;
use PDOException;

class DB
{
	private static ?PDO $pdo = null;

	public static function pdo(): PDO
	{
		if (self::$pdo !== null) {
			return self::$pdo;
		}

		$configFile = file_exists(__DIR__ . '/../../config/database.production.php') ? 'database.production.php' : 'database.php';
		$configPath = __DIR__ . '/../../config/' . $configFile;
		if (!is_file($configPath)) {
			throw new \RuntimeException('config/database.php topilmadi. Iltimos example fayldan ko\'chiring.');
		}
		$db = require $configPath;

		$dsn = sprintf(
			'mysql:host=%s;port=%d;dbname=%s;charset=%s',
			$db['host'], $db['port'], $db['database'], $db['charset']
		);
		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];

		try {
			self::$pdo = new PDO($dsn, $db['username'], $db['password'], $options);
			return self::$pdo;
		} catch (PDOException $e) {
			throw new \RuntimeException('DB ulanish xatosi: ' . $e->getMessage());
		}
	}
}
