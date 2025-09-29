<!-- Modern Admin Products Page -->
<section class="admin-page">
	<div class="admin-container">
		<!-- Admin Header -->
		<div class="admin-header">
			<div class="admin-header-content">
				<div class="admin-title-section">
					<h1 class="admin-title">
						<i class="bi bi-box me-2"></i>
						Mahsulotlar
					</h1>
					<p class="admin-subtitle">Barcha mahsulotlarni boshqarish</p>
				</div>
				<div class="admin-actions">
					<a class="admin-btn admin-btn-primary" href="/flavor.uz/admin/products/create">
						<i class="bi bi-plus-circle me-1"></i>
						Yangi mahsulot
					</a>
					<a class="admin-btn admin-btn-secondary" href="/flavor.uz/admin/products/bulk">
						<i class="bi bi-pencil-square me-1"></i>
						Kategoriya bo'yicha tahrirlash
					</a>
					<a class="admin-btn admin-btn-info" href="/flavor.uz/admin/categories">
						<i class="bi bi-tags me-1"></i>
						Kategoriyalar
					</a>
					<a class="admin-btn admin-btn-ghost" href="/flavor.uz/admin">
						<i class="bi bi-arrow-left me-1"></i>
						Orqaga
					</a>
				</div>
			</div>
		</div>

		<?php $cats = $categories ?? []; $activeCat = (string)($activeCat ?? ''); ?>
		
		<!-- Category Filters -->
		<?php if (!empty($cats)) { ?>
		<div class="filters-section">
			<div class="filters-card">
				<div class="filters-header">
					<h3 class="filters-title">
						<i class="bi bi-funnel me-2"></i>
						Kategoriya filtrlari
					</h3>
				</div>
				<div class="filters-content">
					<div class="category-filters">
						<a class="filter-btn <?php echo $activeCat===''?'active':''; ?>" href="/flavor.uz/admin/products">
							<i class="bi bi-grid me-1"></i>
							Barchasi
						</a>
						<?php foreach ($cats as $c) { $slug = $c['slug'] ?? (string)$c['id']; ?>
							<a class="filter-btn <?php echo ($activeCat===(string)$slug || $activeCat==(string)($c['id']??''))?'active':''; ?>" href="/flavor.uz/admin/products?cat=<?php echo htmlspecialchars($slug); ?>">
								<?php echo htmlspecialchars($c['name'] ?? ''); ?>
							</a>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
		<?php } ?>

		<!-- Products Section -->
		<div class="products-section">
			<div class="section-card">
				<div class="section-header">
					<div class="section-title-group">
						<h3 class="section-title">
							<i class="bi bi-list me-2"></i>
							Mahsulotlar ro'yxati
						</h3>
						<span class="products-count"><?php echo count($products ?? []); ?> ta mahsulot</span>
					</div>
					<div class="section-actions">
						<button class="view-toggle-btn" onclick="toggleView()" id="viewToggle">
							<i class="bi bi-grid-3x3-gap" id="viewIcon"></i>
							<span>Ko'rinish</span>
						</button>
					</div>
				</div>
				
				<div class="products-content">
					<?php if (!empty($products)) { ?>
						<div class="products-container" id="productsContainer">
							<!-- Table View -->
							<div class="table-view" id="tableView">
								<div class="table-wrapper">
									<table class="products-table">
										<thead>
											<tr>
												<th>Rasm</th>
												<th>Mahsulot</th>
												<th>Narxi</th>
												<th>Kategoriya</th>
												<th>Holat</th>
												<th>Amallar</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($products as $index => $p) { 
												$pid = (int)$p['id']; 
												$active = (int)($p['is_active']??0) === 1; 
												$img = $p['image'] ?? ''; 
												if($img !== '' && strpos($img,'http') !== 0 && strpos($img,'/flavor.uz/') !== 0 && strpos($img,'uploads/') === 0) {
													$img = '/flavor.uz/' . $img; 
												} 
												if($img === '') { 
													$img = 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=640&auto=format&fit=crop'; 
												} 
											?>
												<tr class="product-row" data-delay="<?php echo $index * 50; ?>">
													<td class="product-image-cell">
														<div class="product-image">
															<img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
														</div>
													</td>
													<td class="product-info-cell">
														<div class="product-info">
															<h4 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h4>
															<?php if (!empty($p['description'])) { ?>
																<p class="product-description"><?php echo htmlspecialchars(substr($p['description'], 0, 60)) . (strlen($p['description']) > 60 ? '...' : ''); ?></p>
															<?php } ?>
														</div>
													</td>
													<td class="product-price-cell">
														<div class="product-price"><?php echo number_format((float)$p['price'], 0, '.', ' '); ?> so'm</div>
													</td>
													<td class="product-category-cell">
														<?php if (!empty($p['category_name'])) { ?>
															<span class="category-badge"><?php echo htmlspecialchars($p['category_name']); ?></span>
														<?php } else { ?>
															<span class="no-category">—</span>
														<?php } ?>
													</td>
													<td class="product-status-cell">
														<span class="status-badge <?php echo $active ? 'status-active' : 'status-inactive'; ?>">
															<i class="bi bi-<?php echo $active ? 'check-circle' : 'pause-circle'; ?> me-1"></i>
															<?php echo $active ? 'Faol' : 'Nofaol'; ?>
														</span>
													</td>
													<td class="product-actions-cell">
														<div class="product-actions">
															<a class="action-btn edit-btn" href="/flavor.uz/admin/products/edit?id=<?php echo $pid; ?>" title="Tahrirlash">
																<i class="bi bi-pencil"></i>
															</a>
															<form method="post" action="/flavor.uz/admin/products/toggle" class="inline-form" onsubmit="return confirm('Aktiv holatini almashtirasizmi?');">
																<input type="hidden" name="id" value="<?php echo $pid; ?>">
																<button class="action-btn <?php echo $active ? 'pause-btn' : 'play-btn'; ?>" type="submit" title="Aktiv/Noaktiv">
																	<i class="bi bi-<?php echo $active ? 'pause' : 'play'; ?>"></i>
																</button>
															</form>
															<form method="post" action="/flavor.uz/admin/products/delete" class="inline-form" onsubmit="return confirm('Rostdan o\'chirasizmi?');">
																<input type="hidden" name="id" value="<?php echo $pid; ?>">
																<button class="action-btn delete-btn" type="submit" title="O'chirish">
																	<i class="bi bi-trash"></i>
																</button>
															</form>
														</div>
													</td>
												</tr>
											<?php } ?>
										</tbody>
									</table>
								</div>
							</div>

							<!-- Card View -->
							<div class="card-view" id="cardView" style="display: none;">
								<div class="products-grid">
									<?php foreach ($products as $index => $p) { 
										$pid = (int)$p['id']; 
										$active = (int)($p['is_active']??0) === 1; 
										$img = $p['image'] ?? ''; 
										if($img !== '' && strpos($img,'http') !== 0 && strpos($img,'/flavor.uz/') !== 0 && strpos($img,'uploads/') === 0) {
											$img = '/flavor.uz/' . $img; 
										} 
										if($img === '') { 
											$img = 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=640&auto=format&fit=crop'; 
										} 
									?>
										<div class="product-card" data-delay="<?php echo $index * 50; ?>">
											<div class="product-card-image">
												<img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
												<div class="product-card-overlay">
													<span class="status-badge <?php echo $active ? 'status-active' : 'status-inactive'; ?>">
														<i class="bi bi-<?php echo $active ? 'check-circle' : 'pause-circle'; ?> me-1"></i>
														<?php echo $active ? 'Faol' : 'Nofaol'; ?>
													</span>
												</div>
											</div>
											<div class="product-card-content">
												<div class="product-card-header">
													<h4 class="product-card-name"><?php echo htmlspecialchars($p['name']); ?></h4>
													<div class="product-card-price"><?php echo number_format((float)$p['price'], 0, '.', ' '); ?> so'm</div>
												</div>
												<?php if (!empty($p['description'])) { ?>
													<p class="product-card-description"><?php echo htmlspecialchars(substr($p['description'], 0, 80)) . (strlen($p['description']) > 80 ? '...' : ''); ?></p>
												<?php } ?>
												<?php if (!empty($p['category_name'])) { ?>
													<div class="product-card-category">
														<span class="category-badge"><?php echo htmlspecialchars($p['category_name']); ?></span>
													</div>
												<?php } ?>
												<div class="product-card-actions">
													<a class="action-btn edit-btn" href="/flavor.uz/admin/products/edit?id=<?php echo $pid; ?>" title="Tahrirlash">
														<i class="bi bi-pencil"></i>
													</a>
													<form method="post" action="/flavor.uz/admin/products/toggle" class="inline-form" onsubmit="return confirm('Aktiv holatini almashtirasizmi?');">
														<input type="hidden" name="id" value="<?php echo $pid; ?>">
														<button class="action-btn <?php echo $active ? 'pause-btn' : 'play-btn'; ?>" type="submit" title="Aktiv/Noaktiv">
															<i class="bi bi-<?php echo $active ? 'pause' : 'play'; ?>"></i>
														</button>
													</form>
													<form method="post" action="/flavor.uz/admin/products/delete" class="inline-form" onsubmit="return confirm('Rostdan o\'chirasizmi?');">
														<input type="hidden" name="id" value="<?php echo $pid; ?>">
														<button class="action-btn delete-btn" type="submit" title="O'chirish">
															<i class="bi bi-trash"></i>
														</button>
													</form>
												</div>
											</div>
										</div>
									<?php } ?>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<div class="empty-state">
							<div class="empty-state-content">
								<div class="empty-state-icon">
									<i class="bi bi-box"></i>
								</div>
								<h3>Mahsulotlar yo'q</h3>
								<p>Birinchi mahsulotni yarating</p>
								<a href="/flavor.uz/admin/products/create" class="admin-btn admin-btn-primary">
									<i class="bi bi-plus-circle me-2"></i>
									Mahsulot yaratish
								</a>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</section>

<style>
/* Admin Page Styles */
.admin-page {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	min-height: 100vh;
	padding: 32px 0;
	position: relative;
	overflow-x: hidden;
}

.admin-page::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: 
		radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
		radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
	pointer-events: none;
}

.admin-container {
	max-width: 1400px;
	margin: 0 auto;
	padding: 0 24px;
	position: relative;
	z-index: 1;
}

/* Admin Header */
.admin-header {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	margin-bottom: 32px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
	animation: fadeInDown 0.6s ease-out;
}

.admin-header-content {
	display: flex;
	justify-content: space-between;
	align-items: center;
	gap: 24px;
}

.admin-title {
	font-size: 36px;
	font-weight: 800;
	margin: 0 0 8px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	-webkit-background-clip: text;
	background-clip: text;
	color: transparent;
}

.admin-subtitle {
	font-size: 18px;
	color: var(--muted);
	margin: 0;
}

.admin-actions {
	display: flex;
	gap: 12px;
	flex-wrap: wrap;
}

.admin-btn {
	padding: 12px 20px;
	border-radius: 12px;
	text-decoration: none;
	font-weight: 600;
	font-size: 14px;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
	border: none;
	cursor: pointer;
}

.admin-btn-primary {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.admin-btn-primary:hover {
	transform: translateY(-2px);
	box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
	color: white;
}

.admin-btn-secondary {
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(0, 0, 0, 0.1);
	color: var(--text);
}

.admin-btn-secondary:hover {
	background: rgba(255, 255, 255, 1);
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
	color: var(--text);
}

.admin-btn-info {
	background: rgba(23, 162, 184, 0.1);
	border: 1px solid rgba(23, 162, 184, 0.2);
	color: #17a2b8;
}

.admin-btn-info:hover {
	background: rgba(23, 162, 184, 0.2);
	color: #17a2b8;
}

.admin-btn-ghost {
	background: rgba(255, 255, 255, 0.6);
	border: 1px solid rgba(0, 0, 0, 0.1);
	color: var(--muted);
}

.admin-btn-ghost:hover {
	background: rgba(255, 255, 255, 0.8);
	color: var(--text);
}

/* Filters Section */
.filters-section {
	margin-bottom: 32px;
	animation: fadeInUp 0.6s ease-out;
}

.filters-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 24px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.filters-header {
	margin-bottom: 20px;
}

.filters-title {
	font-size: 20px;
	font-weight: 700;
	margin: 0;
	color: var(--text);
	display: flex;
	align-items: center;
}

.category-filters {
	display: flex;
	flex-wrap: wrap;
	gap: 12px;
}

.filter-btn {
	background: rgba(255, 255, 255, 0.6);
	border: 1px solid rgba(0, 0, 0, 0.1);
	border-radius: 12px;
	padding: 12px 20px;
	text-decoration: none;
	color: var(--muted);
	font-weight: 500;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
}

.filter-btn:hover {
	background: rgba(102, 126, 234, 0.1);
	color: #667eea;
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
}

.filter-btn.active {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

/* Products Section */
.products-section {
	animation: fadeInUp 0.6s ease-out;
}

.section-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.section-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 24px;
}

.section-title-group {
	display: flex;
	align-items: center;
	gap: 16px;
}

.section-title {
	font-size: 24px;
	font-weight: 700;
	margin: 0;
	color: var(--text);
	display: flex;
	align-items: center;
}

.products-count {
	background: rgba(102, 126, 234, 0.1);
	color: #667eea;
	padding: 6px 12px;
	border-radius: 20px;
	font-size: 14px;
	font-weight: 600;
}

.view-toggle-btn {
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(0, 0, 0, 0.1);
	border-radius: 12px;
	padding: 12px 20px;
	display: flex;
	align-items: center;
	gap: 8px;
	cursor: pointer;
	transition: all 0.3s ease;
	color: var(--text);
	font-weight: 500;
}

.view-toggle-btn:hover {
	background: rgba(255, 255, 255, 1);
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
	transform: translateY(-2px);
}

/* Table View */
.table-wrapper {
	overflow-x: auto;
	border-radius: 12px;
	background: rgba(255, 255, 255, 0.5);
}

.products-table {
	width: 100%;
	border-collapse: collapse;
}

.products-table thead {
	background: rgba(102, 126, 234, 0.1);
}

.products-table th {
	padding: 16px;
	text-align: left;
	font-weight: 600;
	color: var(--text);
	font-size: 14px;
	border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.products-table td {
	padding: 16px;
	border-bottom: 1px solid rgba(0, 0, 0, 0.05);
	color: var(--text);
	font-size: 14px;
}

.product-row {
	transition: all 0.3s ease;
	animation: fadeInUp 0.6s ease-out;
	animation-fill-mode: both;
}

.product-row:hover {
	background: rgba(102, 126, 234, 0.05);
}

.product-image {
	width: 60px;
	height: 60px;
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.product-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.product-info h4 {
	font-size: 16px;
	font-weight: 700;
	margin: 0 0 4px;
	color: var(--text);
}

.product-description {
	font-size: 12px;
	color: var(--muted);
	margin: 0;
	line-height: 1.4;
}

.product-price {
	font-size: 16px;
	font-weight: 700;
	color: #667eea;
}

.category-badge {
	background: rgba(102, 126, 234, 0.1);
	color: #667eea;
	padding: 6px 12px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 600;
}

.no-category {
	color: var(--muted);
	font-style: italic;
}

.status-badge {
	padding: 6px 12px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 600;
	display: flex;
	align-items: center;
}

.status-active {
	background: rgba(40, 167, 69, 0.2);
	color: #28a745;
}

.status-inactive {
	background: rgba(108, 117, 125, 0.2);
	color: #6c757d;
}

.product-actions {
	display: flex;
	gap: 8px;
}

.action-btn {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	display: flex;
	align-items: center;
	justify-content: center;
	text-decoration: none;
	transition: all 0.3s ease;
	border: none;
	cursor: pointer;
}

.edit-btn {
	background: rgba(23, 162, 184, 0.1);
	color: #17a2b8;
}

.edit-btn:hover {
	background: rgba(23, 162, 184, 0.2);
	transform: scale(1.1);
}

.play-btn {
	background: rgba(40, 167, 69, 0.1);
	color: #28a745;
}

.play-btn:hover {
	background: rgba(40, 167, 69, 0.2);
	transform: scale(1.1);
}

.pause-btn {
	background: rgba(255, 193, 7, 0.1);
	color: #ffc107;
}

.pause-btn:hover {
	background: rgba(255, 193, 7, 0.2);
	transform: scale(1.1);
}

.delete-btn {
	background: rgba(220, 53, 69, 0.1);
	color: #dc3545;
}

.delete-btn:hover {
	background: rgba(220, 53, 69, 0.2);
	transform: scale(1.1);
}

.inline-form {
	display: inline;
}

/* Card View */
.products-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
	gap: 24px;
}

.product-card {
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(0, 0, 0, 0.05);
	border-radius: 16px;
	overflow: hidden;
	transition: all 0.3s ease;
	animation: fadeInUp 0.6s ease-out;
	animation-fill-mode: both;
}

.product-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.product-card-image {
	position: relative;
	height: 200px;
	overflow: hidden;
}

.product-card-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.3s ease;
}

.product-card:hover .product-card-image img {
	transform: scale(1.1);
}

.product-card-overlay {
	position: absolute;
	top: 12px;
	right: 12px;
}

.product-card-content {
	padding: 20px;
}

.product-card-header {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	margin-bottom: 12px;
}

.product-card-name {
	font-size: 18px;
	font-weight: 700;
	margin: 0;
	color: var(--text);
	flex: 1;
}

.product-card-price {
	font-size: 18px;
	font-weight: 700;
	color: #667eea;
	margin-left: 12px;
}

.product-card-description {
	font-size: 14px;
	color: var(--muted);
	margin: 0 0 12px;
	line-height: 1.5;
}

.product-card-category {
	margin-bottom: 16px;
}

.product-card-actions {
	display: flex;
	gap: 8px;
	justify-content: flex-end;
}

/* Empty State */
.empty-state {
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 80px 20px;
}

.empty-state-content {
	text-align: center;
	max-width: 400px;
}

.empty-state-icon {
	width: 80px;
	height: 80px;
	margin: 0 auto 24px;
	background: rgba(102, 126, 234, 0.1);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 32px;
	color: #667eea;
}

.empty-state-content h3 {
	font-size: 24px;
	font-weight: 700;
	margin: 0 0 12px;
	color: var(--text);
}

.empty-state-content p {
	color: var(--muted);
	margin: 0 0 24px;
	line-height: 1.6;
}

/* Responsive Design */
@media (max-width: 768px) {
	.admin-page {
		padding: 16px 0;
	}
	
	.admin-container {
		padding: 0 16px;
	}
	
	.admin-header {
		padding: 24px;
		margin-bottom: 24px;
	}
	
	.admin-header-content {
		flex-direction: column;
		text-align: center;
		gap: 16px;
	}
	
	.admin-title {
		font-size: 28px;
	}
	
	.admin-actions {
		justify-content: center;
	}
	
	.section-header {
		flex-direction: column;
		align-items: flex-start;
		gap: 16px;
	}
	
	.products-grid {
		grid-template-columns: 1fr;
	}
	
	.table-wrapper {
		font-size: 12px;
	}
	
	.products-table th,
	.products-table td {
		padding: 12px 8px;
	}
}

/* Animation delays */
.product-row[data-delay="0"] { animation-delay: 0ms; }
.product-row[data-delay="50"] { animation-delay: 50ms; }
.product-row[data-delay="100"] { animation-delay: 100ms; }
.product-row[data-delay="150"] { animation-delay: 150ms; }
.product-row[data-delay="200"] { animation-delay: 200ms; }
.product-row[data-delay="250"] { animation-delay: 250ms; }

.product-card[data-delay="0"] { animation-delay: 0ms; }
.product-card[data-delay="50"] { animation-delay: 50ms; }
.product-card[data-delay="100"] { animation-delay: 100ms; }
.product-card[data-delay="150"] { animation-delay: 150ms; }
.product-card[data-delay="200"] { animation-delay: 200ms; }
.product-card[data-delay="250"] { animation-delay: 250ms; }
</style>

<script>
// View toggle functionality
function toggleView() {
	const tableView = document.getElementById('tableView');
	const cardView = document.getElementById('cardView');
	const icon = document.getElementById('viewIcon');
	
	if (tableView.style.display === 'none') {
		tableView.style.display = 'block';
		cardView.style.display = 'none';
		icon.className = 'bi bi-grid-3x3-gap';
	} else {
		tableView.style.display = 'none';
		cardView.style.display = 'block';
		icon.className = 'bi bi-list';
	}
}

// Intersection Observer for animations
const observerOptions = {
	threshold: 0.1,
	rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
	entries.forEach(entry => {
		if (entry.isIntersecting) {
			entry.target.style.animationPlayState = 'running';
		}
	});
}, observerOptions);

// Observe all animated elements
document.querySelectorAll('.product-row, .product-card').forEach(el => {
	el.style.animationPlayState = 'paused';
	observer.observe(el);
});

// Add click effects to action buttons
document.querySelectorAll('.action-btn').forEach(btn => {
	btn.addEventListener('click', function(e) {
		// Add ripple effect
		const ripple = document.createElement('span');
		const rect = this.getBoundingClientRect();
		const size = Math.max(rect.width, rect.height);
		const x = e.clientX - rect.left - size / 2;
		const y = e.clientY - rect.top - size / 2;
		
		ripple.style.width = ripple.style.height = size + 'px';
		ripple.style.left = x + 'px';
		ripple.style.top = y + 'px';
		ripple.classList.add('ripple');
		
		this.appendChild(ripple);
		
		setTimeout(() => {
			ripple.remove();
		}, 600);
	});
});

// Add ripple effect styles
const style = document.createElement('style');
style.textContent = `
	.action-btn {
		position: relative;
		overflow: hidden;
	}
	
	.ripple {
		position: absolute;
		border-radius: 50%;
		background: rgba(255, 255, 255, 0.3);
		transform: scale(0);
		animation: ripple-animation 0.6s linear;
		pointer-events: none;
	}
	
	@keyframes ripple-animation {
		to {
			transform: scale(4);
			opacity: 0;
		}
	}
`;
document.head.appendChild(style);
</script>