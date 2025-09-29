<?php

namespace Controllers;

use Core\View;
use Models\Product;
use Models\Category;

class HomeController
{
	public function home(): void
	{
		View::render('home', [
			'title' => 'Bosh sahifa',
		]);
	}

	public function menu(): void
	{
		$categories = [];
		$activeSlug = isset($_GET['cat']) ? (string)$_GET['cat'] : '';
		$products = [];
		try {
			$categories = Category::all();
			$products = $activeSlug ? Product::byCategorySlug($activeSlug, 60) : Product::allActive(60);
		} catch (\Throwable $e) {
			// DB tayyor bo'lmasa, bo'sh massivlar qoldiramiz
		}
		View::render('menu', [
			'title' => 'Menyu',
			'products' => $products,
			'categories' => $categories,
			'activeSlug' => $activeSlug,
		]);
	}

	public function cart(): void
	{
		$cart = $_SESSION['cart'] ?? [];
		View::render('cart', [
			'title' => 'Savat',
			'cart' => $cart,
		]);
	}
}
