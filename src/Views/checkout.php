<section class="checkout-section animate-fadeInUp">
	<div class="checkout-header">
		<h1 class="section-title">Buyurtma berish</h1>
		<?php if (isset($_SESSION['flash'])): ?>
			<div class="alert alert-error">
				<?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="checkout-content">
		<div class="checkout-form">
			<div class="card">
				<div class="card-header">
					<h3>Buyurtma ma'lumotlari</h3>
				</div>
				<div class="card-body">
					<form method="post" action="/flavor.uz/checkout" id="checkoutForm">
						<div class="form-group">
							<label for="name" class="form-label">Ism familiya *</label>
							<input type="text" id="name" name="name" class="form-input" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
						</div>

						<div class="form-group">
							<label for="phone" class="form-label">Telefon raqam *</label>
							<input type="tel" id="phone" name="phone" class="form-input" required placeholder="+998 90 123 45 67" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
						</div>

						<div class="form-group">
							<label for="address" class="form-label">Yetkazib berish manzili *</label>
							<textarea id="address" name="address" class="form-input form-textarea" required placeholder="Shahar, tuman, ko'cha, uy raqami..." rows="3"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
						</div>

						<div class="form-group">
							<label class="form-label">To'lov usuli *</label>
							<div class="payment-methods">
								<label class="payment-option">
									<input type="radio" name="payment_method" value="cash" <?php echo ($_POST['payment_method'] ?? '') === 'cash' ? 'checked' : ''; ?> required>
									<div class="payment-card">
										<i class="fas fa-money-bill-wave"></i>
										<span>Naqd pul</span>
									</div>
								</label>
								<label class="payment-option">
									<input type="radio" name="payment_method" value="card" <?php echo ($_POST['payment_method'] ?? '') === 'card' ? 'checked' : ''; ?> required>
									<div class="payment-card">
										<i class="fas fa-credit-card"></i>
										<span>Bank karta</span>
									</div>
								</label>
								<label class="payment-option">
									<input type="radio" name="payment_method" value="online" <?php echo ($_POST['payment_method'] ?? '') === 'online' ? 'checked' : ''; ?> required>
									<div class="payment-card">
										<i class="fas fa-mobile-alt"></i>
										<span>Onlayn to'lov</span>
									</div>
								</label>
							</div>
						</div>

						<div class="form-group">
							<label for="notes" class="form-label">Qo'shimcha izoh</label>
							<textarea id="notes" name="notes" class="form-input form-textarea" placeholder="Buyurtma haqida qo'shimcha ma'lumot..." rows="2"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
						</div>

						<button type="submit" class="btn btn-primary btn-lg w-full">
							<i class="fas fa-check"></i>
							Buyurtmani tasdiqlash
						</button>
					</form>
				</div>
			</div>
		</div>

		<div class="checkout-summary">
			<div class="card">
				<div class="card-header">
					<h3>Buyurtma xulosasi</h3>
				</div>
				<div class="card-body">
					<div class="order-items">
						<?php foreach ($cartItems as $item): ?>
							<div class="order-item">
								<div class="item-info">
									<h4><?php echo htmlspecialchars($item['product']['name']); ?></h4>
									<span class="item-qty"><?php echo $item['quantity']; ?> dona</span>
								</div>
								<div class="item-price">
									<?php echo number_format($item['subtotal'], 0, '.', ' '); ?> so'm
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="order-totals">
						<div class="total-row">
							<span>Mahsulotlar:</span>
							<span><?php echo number_format($total, 0, '.', ' '); ?> so'm</span>
						</div>
						<div class="total-row">
							<span>Yetkazib berish:</span>
							<span>Bepul</span>
						</div>
						<div class="total-row final">
							<span>Jami:</span>
							<span><?php echo number_format($total, 0, '.', ' '); ?> so'm</span>
						</div>
					</div>
				</div>
			</div>

			<div class="delivery-info card">
				<div class="card-header">
					<h4>Yetkazib berish</h4>
				</div>
				<div class="card-body">
					<div class="info-item">
						<i class="fas fa-clock"></i>
						<span>30-45 daqiqa</span>
					</div>
					<div class="info-item">
						<i class="fas fa-truck"></i>
						<span>Shahar bo'ylab bepul</span>
					</div>
					<div class="info-item">
						<i class="fas fa-phone"></i>
						<span>+998 90 123 45 67</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
