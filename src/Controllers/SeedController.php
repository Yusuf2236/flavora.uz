<?php

namespace Controllers;

use Core\DB;

class SeedController
{
	public function run(): void
	{
		// Faqat local muhitda ishga tushirish uchun oddiy tekshiruv
		$app = require __DIR__ . '/../../config/app.php';
		if (($app['env'] ?? 'local') !== 'local') {
			http_response_code(403);
			echo 'Forbidden';
			return;
		}

		$pdo = DB::pdo();

				// Kategoriyalar (kengaytirilgan ro'yxat)
				$allCategories = [
					['name' => 'Milliy taomlar', 'slug' => 'milliy-taomlar'],
					['name' => 'Fast food', 'slug' => 'fast-food'],
					['name' => 'Xitoy taomlari', 'slug' => 'xitoy-taomlari'],
					['name' => 'Yevropa taomlari', 'slug' => 'yevropa-taomlari'],
					['name' => 'Italya oshxonasi', 'slug' => 'italya-oshxonasi'],
					['name' => 'Dengiz taomlari', 'slug' => 'dengiz-taomlari'],
					['name' => 'Ichimliklar', 'slug' => 'ichimliklar'],
					['name' => 'Shirinliklar', 'slug' => 'shirinliklar'],
					['name' => 'Pitsa', 'slug' => 'pitsa'],
					['name' => 'Burger', 'slug' => 'burger'],
					['name' => 'Salatlar', 'slug' => 'salatlar'],
					['name' => 'Sho\'rva', 'slug' => 'shorva'],
					['name' => 'Grill taomlar', 'slug' => 'grill-taomlar'],
					['name' => 'Vegan taomlar', 'slug' => 'vegan-taomlar'],
					['name' => 'Sushi', 'slug' => 'sushi'],
					['name' => 'Tandoori', 'slug' => 'tandoori'],
					['name' => 'Mexican', 'slug' => 'mexican'],
					['name' => 'Kebab', 'slug' => 'kebab'],
					['name' => 'Non va pishiriqlar', 'slug' => 'non-pishiriqlar'],
					['name' => 'Qahva va choy', 'slug' => 'qahva-choy'],
				];

		// Mavjud kategoriyalarni olish
		$existing = $pdo->query('SELECT slug, id FROM categories')->fetchAll(\PDO::FETCH_KEY_PAIR);
		$insertCatStmt = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
		$catIds = [];
		foreach ($allCategories as $c) {
			$slug = $c['slug'];
			if (!isset($existing[$slug])) {
				$insertCatStmt->execute([':name' => $c['name'], ':slug' => $slug]);
				$catIds[$slug] = (int)$pdo->lastInsertId();
			} else {
				$catIds[$slug] = (int)$existing[$slug];
			}
		}

		// Agar produktlar bo'sh bo'lsa, namunaviy ma'lumotlar qo'shamiz
		$count = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
		if ($count === 0) {
			$pdo->beginTransaction();
			try {
				$products = [
					// Milliy taomlar
					['category_slug' => 'milliy-taomlar', 'name' => 'Osh (Palov)', 'description' => 'Guruch, mol go\'shti, sabzi – milliy taom', 'price' => 35000, 'image' => 'https://images.unsplash.com/photo-1633945274405-2f1b1b2f2b7c?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'milliy-taomlar', 'name' => 'Manti', 'description' => 'Qo\'zi go\'shti bilan tayyorlangan manti', 'price' => 28000, 'image' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'milliy-taomlar', 'name' => 'Lag\'mon', 'description' => 'Sabzavot va go\'sht bilan tayyorlangan lag\'mon', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=1200&auto=format&fit=crop'],
					
					// Fast food
					['category_slug' => 'fast-food', 'name' => 'Cheeseburger', 'description' => 'Mol go\'shti, pishloq, bodring, sous', 'price' => 39000, 'image' => 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'fast-food', 'name' => 'Chicken Burger', 'description' => 'Tovuq go\'shti, salat, pomidor, sous', 'price' => 35000, 'image' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?q=80&w=1200&auto=format&fit=crop'],
					
					// Pitsa
					['category_slug' => 'pitsa', 'name' => 'Pitsa Marqarita', 'description' => 'Pomidor sousi, mozarella, reyhan', 'price' => 45000, 'image' => 'https://images.unsplash.com/photo-1604068549290-de188494bbae?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'pitsa', 'name' => 'Pitsa Pepperoni', 'description' => 'Pepperoni, mozarella, sous', 'price' => 59000, 'image' => 'https://images.unsplash.com/photo-1548365328-9f1f5c5f2105?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'pitsa', 'name' => 'Pitsa 4 Pishloq', 'description' => '4 xil pishloq va reyhan', 'price' => 55000, 'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?q=80&w=1200&auto=format&fit=crop'],
					
					// Burger
					['category_slug' => 'burger', 'name' => 'Double Burger', 'description' => 'Ikki qavatli mol go\'shti, pishloq', 'price' => 52000, 'image' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'burger', 'name' => 'Fish Burger', 'description' => 'Baliq file, salat, tartar sous', 'price' => 48000, 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=1200&auto=format&fit=crop'],
					
					// Salatlar
					['category_slug' => 'salatlar', 'name' => 'Caesar Salat', 'description' => 'Salat barglari, parmezan, kruton', 'price' => 28000, 'image' => 'https://images.unsplash.com/photo-1546793665-c74683f339c1?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'salatlar', 'name' => 'Greeks Salat', 'description' => 'Pomidor, bodring, zaytun, fetax pishloq', 'price' => 25000, 'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=1200&auto=format&fit=crop'],
					
					// Sho'rva
					['category_slug' => 'shorva', 'name' => 'Mastava', 'description' => 'Guruch, go\'sht, sabzavot sho\'rvasi', 'price' => 22000, 'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'shorva', 'name' => 'Lag\'mon sho\'rvasi', 'description' => 'Lapsha, go\'sht, sabzavot', 'price' => 26000, 'image' => 'https://images.unsplash.com/photo-1565299585323-38174c4a0b74?q=80&w=1200&auto=format&fit=crop'],
					
					// Grill taomlar
					['category_slug' => 'grill-taomlar', 'name' => 'Steyk', 'description' => 'Yevropa uslubidagi mol go\'shti steyki', 'price' => 99000, 'image' => 'https://images.unsplash.com/photo-1558021211-6d1403321394?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'grill-taomlar', 'name' => 'Tovuq Shashlik', 'description' => 'Grilda pishirilgan tovuq shashlik', 'price' => 45000, 'image' => 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?q=80&w=1200&auto=format&fit=crop'],
					
					// Sushi
					['category_slug' => 'sushi', 'name' => 'California Roll', 'description' => 'Krab, avokado, xiyori, kunzhut', 'price' => 65000, 'image' => 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'sushi', 'name' => 'Salmon Roll', 'description' => 'Somon baliq, avokado, krem pishloq', 'price' => 75000, 'image' => 'https://images.unsplash.com/photo-1563612116625-3012372fccce?q=80&w=1200&auto=format&fit=crop'],
					
					// Ichimliklar
					['category_slug' => 'ichimliklar', 'name' => 'Klassik limonad', 'description' => 'Sovutilgan limonli ichimlik', 'price' => 12000, 'image' => 'https://images.unsplash.com/photo-1551024709-8f23befc6cf7?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'ichimliklar', 'name' => 'Fresh Sharbat', 'description' => 'Tabiiy mevali sharbat', 'price' => 15000, 'image' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'ichimliklar', 'name' => 'Ayron', 'description' => 'Sovutilgan qatiq ichimligi', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?q=80&w=1200&auto=format&fit=crop'],
					
					// Shirinliklar
					['category_slug' => 'shirinliklar', 'name' => 'Tiramisu', 'description' => 'Mashhur italyan deserti', 'price' => 27000, 'image' => 'https://images.unsplash.com/photo-1599785209796-a933fd6d9996?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'shirinliklar', 'name' => 'Cheesecake', 'description' => 'Krem pishloqli tort', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'shirinliklar', 'name' => 'Chocolate Cake', 'description' => 'Shokoladli tort', 'price' => 35000, 'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?q=80&w=1200&auto=format&fit=crop'],
					
					// Qahva va choy
					['category_slug' => 'qahva-choy', 'name' => 'Americano', 'description' => 'Klassik americano qahva', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'qahva-choy', 'name' => 'Cappuccino', 'description' => 'Italyan cappuccino', 'price' => 22000, 'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?q=80&w=1200&auto=format&fit=crop'],
					['category_slug' => 'qahva-choy', 'name' => 'Yashil Choy', 'description' => 'Tabiiy yashil choy', 'price' => 8000, 'image' => 'https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?q=80&w=1200&auto=format&fit=crop'],
				];

				$prodStmt = $pdo->prepare('INSERT INTO products (category_id, name, description, price, image, is_active) VALUES (:category_id, :name, :description, :price, :image, 1)');
				foreach ($products as $pr) {
					$prodStmt->execute([
						':category_id' => $catIds[$pr['category_slug']] ?? null,
						':name' => $pr['name'],
						':description' => $pr['description'],
						':price' => $pr['price'],
						':image' => $pr['image'],
					]);
				}

				$pdo->commit();
			} catch (\Throwable $e) {
				$pdo->rollBack();
				http_response_code(500);
				echo 'Seed xatosi: ' . htmlspecialchars($e->getMessage());
				return;
			}
		}

		header('Location: /flavor.uz/menu');
		exit;
	}
}
