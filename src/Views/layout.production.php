<?php
$title = $title ?? 'Flavor.uz';
$lang = $_SESSION['lang'] ?? 'uz';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
use Core\I18n as T;
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($title); ?></title>
	<meta name="description" content="Flavor.uz — onlayn restoran: mazali taomlar, tez yetkazib berish.">
	<link rel="icon" href="/favicon.svg" type="image/svg+xml">
	<link rel="icon" href="/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" href="/favicon.svg">
	<meta name="theme-color" content="#4B72FF">
	<meta property="og:title" content="Flavor.uz - Mazali taomlar, tez yetkazib berish">
	<meta property="og:description" content="Flavor.uz — onlayn restoran: mazali taomlar, tez yetkazib berish va qulay servis. Eng yaxshi taomlarni uyingizga yetkazib beramiz.">
	<meta property="og:type" content="website">
	<meta property="og:image" content="/favicon.svg">
	<meta property="og:url" content="https://flavor.uz">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="Flavor.uz - Mazali taomlar, tez yetkazib berish">
	<meta name="twitter:description" content="Eng yaxshi taomlarni uyingizga yetkazib beramiz">
	<meta name="twitter:image" content="/favicon.svg">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="/assets/style.min.css">
	
	<!-- Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'GA_MEASUREMENT_ID');
	</script>
</head>
<body class="<?php echo isset($bodyClass) ? htmlspecialchars($bodyClass) : ''; ?>">
	<header class="mb-2">
		<nav class="navbar navbar-expand-lg" style="background:rgba(255,255,255,0.75);backdrop-filter:saturate(150%) blur(12px);border-bottom:1px solid rgba(0,0,0,0.06)">
			<div class="container">
				<a class="navbar-brand d-flex align-items-center gap-2" href="/">
					<img src="/assets/logo.svg" alt="Flavor.uz" height="36">
					<span><?php echo T::t('app.name'); ?></span>
				</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarNav">
					<ul class="navbar-nav me-auto">
						<li class="nav-item"><a class="nav-link" href="/"><?php echo T::t('nav.home'); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="/menu"><?php echo T::t('nav.menu'); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="/about"><?php echo T::t('nav.about'); ?></a></li>
					</ul>
					<ul class="navbar-nav">
						<?php if (isset($_SESSION['user_id'])) { ?>
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
									<i class="bi bi-person-circle me-1"></i>
									<?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
								</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2"></i>Profil</a></li>
									<li><hr class="dropdown-divider"></li>
									<li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Chiqish</a></li>
								</ul>
							</li>
						<?php } else { ?>
							<li class="nav-item"><a class="nav-link" href="/login">Kirish</a></li>
							<li class="nav-item"><a class="btn btn-primary btn-sm" href="/register">Ro'yxatdan o'tish</a></li>
						<?php } ?>
						<li class="nav-item">
							<a class="nav-link position-relative" href="/cart">
								<i class="bi bi-cart3"></i>
								<?php if (!empty($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
									<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
										<?php echo count($_SESSION['cart']); ?>
									</span>
								<?php } ?>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
								<i class="bi bi-globe"></i>
							</a>
							<ul class="dropdown-menu">
								<li><a class="dropdown-item" href="/lang?lang=uz">🇺🇿 O'zbek</a></li>
								<li><a class="dropdown-item" href="/lang?lang=ru">🇷🇺 Русский</a></li>
								<li><a class="dropdown-item" href="/lang?lang=en">🇺🇸 English</a></li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</header>

	<main class="container">
		<?php if ($flash) { ?>
			<div class="alert alert-<?php echo $flash['type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
				<?php echo htmlspecialchars($flash['message'] ?? ''); ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		<?php } ?>

		<?php echo $content ?? ''; ?>
	</main>

	<footer class="mt-5 py-4" style="background:rgba(255,255,255,0.8);backdrop-filter:blur(10px);border-top:1px solid rgba(0,0,0,0.1)">
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<h5><?php echo T::t('footer.quick'); ?></h5>
					<ul class="list-unstyled">
						<li><a href="/" class="text-muted"><?php echo T::t('nav.home'); ?></a></li>
						<li><a href="/menu" class="text-muted"><?php echo T::t('nav.menu'); ?></a></li>
						<li><a href="/about" class="text-muted"><?php echo T::t('nav.about'); ?></a></li>
					</ul>
				</div>
				<div class="col-md-4">
					<h5><?php echo T::t('footer.contact'); ?></h5>
					<p class="text-muted"><?php echo T::t('header.phone'); ?></p>
					<p class="text-muted">info@flavor.uz</p>
				</div>
				<div class="col-md-4">
					<h5>Flavor.uz</h5>
					<p class="text-muted"><?php echo T::t('footer.desc'); ?></p>
				</div>
			</div>
			<hr>
			<div class="text-center text-muted">
				<p>&copy; <?php echo date('Y'); ?> Flavor.uz. Barcha huquqlar himoyalangan.</p>
			</div>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
