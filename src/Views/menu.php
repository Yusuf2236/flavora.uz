<section class="menu-section animate-fadeInUp">
	<div class="menu-header">
		<h1 class="section-title">Menyu</h1>
		<p class="section-subtitle">Mazali taomlar ro'yxati</p>
	</div>

	<?php $activeSlug = $activeSlug ?? ''; $categories = $categories ?? []; ?>
	<div class="category-filter">
		<div class="filter-buttons">
			<a href="/flavor.uz/menu" class="btn <?php echo $activeSlug===''?'btn-primary':'btn-ghost'; ?>">
				<i class="fas fa-th"></i>
				Barchasi
			</a>
			<?php foreach ($categories as $c) { $slug=$c['slug']; ?>
				<a href="/flavor.uz/menu?cat=<?php echo urlencode($slug); ?>" class="btn <?php echo $activeSlug===$slug?'btn-primary':'btn-ghost'; ?>">
					<?php echo htmlspecialchars($c['name']); ?>
				</a>
			<?php } ?>
		</div>
	</div>

	<div class="products-grid">
		<?php if (!empty($products)) { foreach ($products as $p) { ?>
			<div class="product-card card animate-fadeInUp">
				<div class="product-image">
					<?php if (!empty($p['image'])) { ?>
						<img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
					<?php } else { ?>
						<img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=1200&auto=format&fit=crop" alt="Food">
					<?php } ?>
					<div class="product-overlay">
						<button class="btn btn-primary add-to-cart" data-product-id="<?php echo (int)$p['id']; ?>">
							<i class="fas fa-shopping-cart"></i>
							Savatga qo'shish
						</button>
					</div>
				</div>
				<div class="product-info">
					<div class="product-header">
						<h3 class="product-title"><?php echo htmlspecialchars($p['name']); ?></h3>
						<div class="product-price"><?php echo number_format((float)$p['price'], 0, '.', ' '); ?> so'm</div>
					</div>
					<?php if (!empty($p['category_name'])) { ?>
						<div class="product-category"><?php echo htmlspecialchars($p['category_name']); ?></div>
					<?php } ?>
					<?php if (!empty($p['description'])) { ?>
						<p class="product-description"><?php echo htmlspecialchars($p['description']); ?></p>
					<?php } ?>
					<div class="product-actions">
						<button class="btn btn-primary add-to-cart" data-product-id="<?php echo (int)$p['id']; ?>">
							<i class="fas fa-shopping-cart"></i>
							Savatga qo'shish
						</button>
						<button class="btn btn-outline product-details" data-product-id="<?php echo (int)$p['id']; ?>">
							<i class="fas fa-eye"></i>
							Batafsil
						</button>
					</div>
				</div>
			</div>
		<?php } } else { ?>
			<div class="empty-state">
				<div class="card">
					<div class="empty-icon">
						<i class="fas fa-utensils"></i>
					</div>
					<h3>Hozircha mahsulotlar mavjud emas</h3>
					<p>Tez orada yangi taomlar qo'shiladi</p>
				</div>
			</div>
		<?php } ?>
	</div>
</section>
