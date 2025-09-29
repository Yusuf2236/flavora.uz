<?php
$title = $title ?? 'Flavor.uz';
$lang = $_SESSION['lang'] ?? 'uz';
$cartCount = count($_SESSION['cart'] ?? []);
?>
<!doctype html>
<html lang="uz">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($title); ?></title>
	<link rel="stylesheet" href="/flavor.uz/assets/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
	<header class="header">
		<div class="container">
			<div class="navbar">
				<a href="/flavor.uz/" class="logo">
					<i class="fas fa-utensils"></i>
					<span>Flavor.uz</span>
				</a>
				<nav class="nav-links">
					<a href="/flavor.uz/" class="nav-link">
						<i class="fas fa-home"></i>
						<span>Bosh sahifa</span>
					</a>
					<a href="/flavor.uz/menu" class="nav-link">
						<i class="fas fa-book-open"></i>
						<span>Menyu</span>
					</a>
					<a href="/flavor.uz/cart" class="nav-link cart-link">
						<i class="fas fa-shopping-cart"></i>
						<span>Savat</span>
						<?php if ($cartCount > 0): ?>
							<span class="cart-badge"><?php echo $cartCount; ?></span>
						<?php endif; ?>
					</a>
					<a href="/flavor.uz/admin" class="nav-link admin-link">
						<i class="fas fa-cog"></i>
						<span>Admin</span>
					</a>
				</nav>
				<div class="header-actions">
					<div class="lang-selector">
						<button class="lang-btn">
							<i class="fas fa-globe"></i>
							<span><?php echo strtoupper($lang); ?></span>
							<i class="fas fa-chevron-down"></i>
						</button>
						<div class="lang-dropdown">
							<a href="/flavor.uz/lang?lang=uz" class="<?php echo $lang==='uz'?'active':''; ?>">🇺🇿 UZ</a>
							<a href="/flavor.uz/lang?lang=ru" class="<?php echo $lang==='ru'?'active':''; ?>">🇷🇺 RU</a>
							<a href="/flavor.uz/lang?lang=en" class="<?php echo $lang==='en'?'active':''; ?>">🇺🇸 EN</a>
						</div>
					</div>
					<div class="contact-info">
						<a href="tel:+998901234567" class="phone-link">
							<i class="fas fa-phone"></i>
							<span>+998 90 123 45 67</span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</header>
	
	<main class="main">
		<div class="container">
			<?php echo $content; ?>
		</div>
	</main>
	
	<footer class="footer">
		<div class="container">
			<div class="footer-content">
				<div class="footer-section">
					<h3>Flavor.uz</h3>
					<p>Mazali taomlar va tez yetkazib berish xizmati</p>
					<div class="social-links">
						<a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
						<a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
						<a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
					</div>
				</div>
				<div class="footer-section">
					<h4>Tez havolalar</h4>
					<ul>
						<li><a href="/flavor.uz/">Bosh sahifa</a></li>
						<li><a href="/flavor.uz/menu">Menyu</a></li>
						<li><a href="/flavor.uz/cart">Savat</a></li>
					</ul>
				</div>
				<div class="footer-section">
					<h4>Bog'lanish</h4>
					<p><i class="fas fa-phone"></i> +998 90 123 45 67</p>
					<p><i class="fas fa-envelope"></i> info@flavor.uz</p>
					<p><i class="fas fa-map-marker-alt"></i> Toshkent shahar</p>
				</div>
			</div>
			<div class="footer-bottom">
				<p>&copy; <?php echo date('Y'); ?> Flavor.uz. Barcha huquqlar himoyalangan.</p>
			</div>
		</div>
	</footer>
	
	<script src="/flavor.uz/assets/script.js"></script>
</body>
</html>
