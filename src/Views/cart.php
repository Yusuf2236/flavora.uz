<section class="cart-section animate-fadeInUp">
	<div class="cart-header">
		<h1 class="section-title">Savat</h1>
		<?php if (isset($_SESSION['flash'])): ?>
			<div class="alert alert-success">
				<?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if (empty($cartItems)): ?>
		<div class="empty-cart">
			<div class="card">
				<div class="empty-icon">
					<i class="fas fa-shopping-cart"></i>
				</div>
				<h3>Savat bo'sh</h3>
				<p>Hali hech qanday mahsulot qo'shmadingiz</p>
				<a href="/flavor.uz/menu" class="btn btn-primary">
					<i class="fas fa-book-open"></i>
					Menyuni ko'rish
				</a>
			</div>
		</div>
	<?php else: ?>
		<div class="cart-content">
			<div class="cart-items">
				<?php foreach ($cartItems as $item): ?>
					<div class="cart-item card">
						<div class="item-image">
							<img src="<?php echo htmlspecialchars($item['product']['image'] ?: 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=400&auto=format&fit=crop'); ?>" alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
						</div>
						<div class="item-info">
							<h3 class="item-name"><?php echo htmlspecialchars($item['product']['name']); ?></h3>
							<?php if (!empty($item['product']['category_name'])): ?>
								<div class="item-category"><?php echo htmlspecialchars($item['product']['category_name']); ?></div>
							<?php endif; ?>
							<div class="item-price"><?php echo number_format($item['product']['price'], 0, '.', ' '); ?> so'm</div>
						</div>
						<div class="item-quantity">
							<div class="quantity-controls">
								<button class="qty-btn qty-decrease" data-product-id="<?php echo $item['product']['id']; ?>">
									<i class="fas fa-minus"></i>
								</button>
								<span class="qty-value"><?php echo $item['quantity']; ?></span>
								<button class="qty-btn qty-increase" data-product-id="<?php echo $item['product']['id']; ?>">
									<i class="fas fa-plus"></i>
								</button>
							</div>
						</div>
						<div class="item-subtotal">
							<?php echo number_format($item['subtotal'], 0, '.', ' '); ?> so'm
						</div>
						<div class="item-actions">
							<form method="post" action="/flavor.uz/cart/remove" style="display:inline;">
								<input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
								<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Mahsulotni olib tashlashni xohlaysizmi?')">
									<i class="fas fa-trash"></i>
								</button>
							</form>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="cart-summary">
				<div class="card">
					<div class="card-header">
						<h3>Buyurtma xulosasi</h3>
					</div>
					<div class="card-body">
						<div class="summary-row">
							<span>Mahsulotlar soni:</span>
							<span><?php echo array_sum(array_column($cartItems, 'quantity')); ?> dona</span>
						</div>
						<div class="summary-row">
							<span>Yetkazib berish:</span>
							<span>Bepul</span>
						</div>
						<div class="summary-row total">
							<span>Jami:</span>
							<span><?php echo number_format($total, 0, '.', ' '); ?> so'm</span>
						</div>
					</div>
					<div class="card-footer">
						<div class="checkout-actions">
							<a href="/flavor.uz/checkout" class="btn btn-primary btn-lg w-full">
								<i class="fas fa-credit-card"></i>
								Buyurtma berish
							</a>
							<form method="post" action="/flavor.uz/cart/clear" style="margin-top:1rem;">
								<button type="submit" class="btn btn-outline w-full" onclick="return confirm('Savatni tozalashni xohlaysizmi?')">
									<i class="fas fa-trash"></i>
									Savatni tozalash
								</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
