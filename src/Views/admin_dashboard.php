<!-- Modern Admin Dashboard -->
<section class="admin-dashboard">
	<div class="admin-container">
		<!-- Admin Header -->
		<div class="admin-header">
			<div class="admin-header-content">
				<div class="admin-title-section">
					<h1 class="admin-title">
						<i class="bi bi-speedometer2 me-2"></i>
						Admin Panel
					</h1>
					<p class="admin-subtitle">Boshqaruv paneli</p>
				</div>
				<div class="admin-actions">
					<a class="admin-btn admin-btn-primary" href="/flavor.uz/admin/inventory">
						<i class="bi bi-boxes me-1"></i>
						Zaxira
					</a>
					<a class="admin-btn admin-btn-secondary" href="/flavor.uz/admin/coupons">
						<i class="bi bi-tags me-1"></i>
						Kuponlar
					</a>
					<a class="admin-btn admin-btn-danger" href="/flavor.uz/admin/logout">
						<i class="bi bi-box-arrow-right me-1"></i>
						Chiqish
					</a>
				</div>
			</div>
		</div>

		<!-- Statistics Cards -->
		<div class="stats-grid">
			<div class="stat-card" data-delay="0">
				<div class="stat-icon stat-icon-primary">
					<i class="bi bi-cart3"></i>
				</div>
				<div class="stat-content">
					<div class="stat-label">Jami buyurtmalar</div>
					<div class="stat-value"><?php echo number_format($stats['total_orders'] ?? 0); ?></div>
					<div class="stat-change positive">
						<i class="bi bi-arrow-up"></i>
						+12% o'tgan oydan
					</div>
				</div>
			</div>

			<div class="stat-card" data-delay="100">
				<div class="stat-icon stat-icon-success">
					<i class="bi bi-currency-dollar"></i>
				</div>
				<div class="stat-content">
					<div class="stat-label">Jami daromad</div>
					<div class="stat-value"><?php echo number_format($stats['total_revenue'] ?? 0, 0, '.', ' '); ?> so'm</div>
					<div class="stat-change positive">
						<i class="bi bi-arrow-up"></i>
						+8% o'tgan oydan
					</div>
				</div>
			</div>

			<div class="stat-card" data-delay="200">
				<div class="stat-icon stat-icon-warning">
					<i class="bi bi-box"></i>
				</div>
				<div class="stat-content">
					<div class="stat-label">Mahsulotlar</div>
					<div class="stat-value"><?php echo number_format($stats['total_products'] ?? 0); ?></div>
					<div class="stat-change neutral">
						<i class="bi bi-dash"></i>
						O'zgarmagan
					</div>
				</div>
			</div>

			<div class="stat-card" data-delay="300">
				<div class="stat-icon stat-icon-info">
					<i class="bi bi-people"></i>
				</div>
				<div class="stat-content">
					<div class="stat-label">Foydalanuvchilar</div>
					<div class="stat-value"><?php echo number_format($stats['total_users'] ?? 0); ?></div>
					<div class="stat-change positive">
						<i class="bi bi-arrow-up"></i>
						+15% o'tgan oydan
					</div>
				</div>
			</div>
		</div>

		<!-- Main Content Grid -->
		<div class="admin-content-grid">
			<!-- Quick Actions -->
			<div class="quick-actions-section">
				<div class="section-card">
					<div class="section-header">
						<h3 class="section-title">
							<i class="bi bi-lightning me-2"></i>
							Tezkor amallar
						</h3>
						<p class="section-subtitle">Eng ko'p ishlatiladigan funksiyalar</p>
					</div>
					<div class="quick-actions-grid">
						<a href="/flavor.uz/admin/orders" class="quick-action-card">
							<div class="quick-action-icon">
								<i class="bi bi-cart3"></i>
							</div>
							<div class="quick-action-content">
								<h4>Buyurtmalar</h4>
								<p>Barcha buyurtmalarni ko'rish va boshqarish</p>
							</div>
							<div class="quick-action-arrow">
								<i class="bi bi-arrow-right"></i>
							</div>
						</a>

						<a href="/flavor.uz/admin/products/create" class="quick-action-card">
							<div class="quick-action-icon">
								<i class="bi bi-plus-circle"></i>
							</div>
							<div class="quick-action-content">
								<h4>Yangi mahsulot</h4>
								<p>Menyuga yangi taom qo'shish</p>
							</div>
							<div class="quick-action-arrow">
								<i class="bi bi-arrow-right"></i>
							</div>
						</a>

						<a href="/flavor.uz/admin/categories" class="quick-action-card">
							<div class="quick-action-icon">
								<i class="bi bi-tags"></i>
							</div>
							<div class="quick-action-content">
								<h4>Kategoriyalar</h4>
								<p>Taom kategoriyalarini boshqarish</p>
							</div>
							<div class="quick-action-arrow">
								<i class="bi bi-arrow-right"></i>
							</div>
						</a>

						<a href="/flavor.uz/admin/inventory" class="quick-action-card">
							<div class="quick-action-icon">
								<i class="bi bi-boxes"></i>
							</div>
							<div class="quick-action-content">
								<h4>Zaxira</h4>
								<p>Mahsulot zaxirasini boshqarish</p>
							</div>
							<div class="quick-action-arrow">
								<i class="bi bi-arrow-right"></i>
							</div>
						</a>
					</div>
				</div>
			</div>

			<!-- Today's Statistics -->
			<div class="today-stats-section">
				<div class="section-card">
					<div class="section-header">
						<h3 class="section-title">
							<i class="bi bi-graph-up me-2"></i>
							Bugungi statistika
						</h3>
						<p class="section-subtitle">Kunlik ko'rsatkichlar</p>
					</div>
					<div class="today-stats-content">
						<div class="today-stat-item">
							<div class="today-stat-icon">
								<i class="bi bi-cart-check"></i>
							</div>
							<div class="today-stat-details">
								<div class="today-stat-label">Bugungi buyurtmalar</div>
								<div class="today-stat-value"><?php echo number_format($stats['today_orders'] ?? 0); ?></div>
							</div>
						</div>

						<div class="today-stat-item">
							<div class="today-stat-icon">
								<i class="bi bi-currency-dollar"></i>
							</div>
							<div class="today-stat-details">
								<div class="today-stat-label">Bugungi daromad</div>
								<div class="today-stat-value"><?php echo number_format($stats['today_revenue'] ?? 0, 0, '.', ' '); ?> so'm</div>
							</div>
						</div>

						<div class="today-stat-item">
							<div class="today-stat-icon">
								<i class="bi bi-clock"></i>
							</div>
							<div class="today-stat-details">
								<div class="today-stat-label">Kutilayotgan buyurtmalar</div>
								<div class="today-stat-value warning"><?php echo number_format($stats['pending_orders'] ?? 0); ?></div>
							</div>
						</div>

						<div class="today-stat-item">
							<div class="today-stat-icon">
								<i class="bi bi-check-circle"></i>
							</div>
							<div class="today-stat-details">
								<div class="today-stat-label">Yakunlangan buyurtmalar</div>
								<div class="today-stat-value success"><?php echo number_format($stats['completed_orders'] ?? 0); ?></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Recent Orders -->
		<?php if (!empty($recent_orders)) { ?>
		<div class="recent-orders-section">
			<div class="section-card">
				<div class="section-header">
					<h3 class="section-title">
						<i class="bi bi-clock-history me-2"></i>
						So'nggi buyurtmalar
					</h3>
					<a href="/flavor.uz/admin/orders" class="view-all-btn">
						Barchasini ko'rish
						<i class="bi bi-arrow-right ms-1"></i>
					</a>
				</div>
				<div class="recent-orders-content">
					<div class="orders-table-wrapper">
						<table class="orders-table">
							<thead>
								<tr>
									<th>ID</th>
									<th>Mijoz</th>
									<th>Telefon</th>
									<th>Summa</th>
									<th>Holat</th>
									<th>Vaqt</th>
									<th>Amallar</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($recent_orders as $index => $order) { ?>
								<tr class="order-row" data-delay="<?php echo $index * 50; ?>">
									<td class="order-id">
										<strong>#<?php echo (int)$order['id']; ?></strong>
									</td>
									<td class="order-customer">
										<?php echo htmlspecialchars($order['customer_name'] ?? '—'); ?>
									</td>
									<td class="order-phone">
										<?php echo htmlspecialchars($order['customer_phone'] ?? '—'); ?>
									</td>
									<td class="order-total">
										<strong><?php echo number_format((float)$order['total'], 0, '.', ' '); ?> so'm</strong>
									</td>
									<td class="order-status">
										<?php
										$status = $order['status'] ?? 'pending';
										$statusConfig = [
											'pending' => ['class' => 'status-pending', 'text' => 'Kutilmoqda'],
											'paid' => ['class' => 'status-paid', 'text' => 'To\'langan'],
											'preparing' => ['class' => 'status-preparing', 'text' => 'Tayyorlanmoqda'],
											'delivering' => ['class' => 'status-delivering', 'text' => 'Yetkazilmoqda'],
											'completed' => ['class' => 'status-completed', 'text' => 'Yakunlangan'],
											'cancelled' => ['class' => 'status-cancelled', 'text' => 'Bekor qilingan']
										];
										$config = $statusConfig[$status] ?? ['class' => 'status-pending', 'text' => $status];
										?>
										<span class="status-badge <?php echo $config['class']; ?>">
											<?php echo $config['text']; ?>
										</span>
									</td>
									<td class="order-time">
										<?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?>
									</td>
									<td class="order-actions">
										<a href="/flavor.uz/admin/orders/detail?id=<?php echo (int)$order['id']; ?>" class="action-btn view-btn">
											<i class="bi bi-eye"></i>
										</a>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<?php } ?>
	</div>
</section>

<style>
/* Admin Dashboard Styles */
.admin-dashboard {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	min-height: 100vh;
	padding: 32px 0;
	position: relative;
	overflow-x: hidden;
}

.admin-dashboard::before {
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

.admin-btn-danger {
	background: rgba(220, 53, 69, 0.1);
	border: 1px solid rgba(220, 53, 69, 0.2);
	color: #dc3545;
}

.admin-btn-danger:hover {
	background: rgba(220, 53, 69, 0.2);
	color: #dc3545;
}

/* Statistics Grid */
.stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 24px;
	margin-bottom: 32px;
}

.stat-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 24px;
	transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
	animation: fadeInUp 0.6s ease-out;
	animation-fill-mode: both;
	position: relative;
	overflow: hidden;
}

.stat-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, #667eea, #764ba2);
	opacity: 0;
	transition: opacity 0.3s ease;
}

.stat-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.stat-card:hover::before {
	opacity: 1;
}

.stat-card {
	display: flex;
	align-items: center;
	gap: 20px;
}

.stat-icon {
	width: 60px;
	height: 60px;
	border-radius: 16px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 24px;
	color: white;
	flex-shrink: 0;
}

.stat-icon-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stat-icon-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
.stat-icon-warning { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
.stat-icon-info { background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%); }

.stat-content {
	flex: 1;
}

.stat-label {
	font-size: 14px;
	color: var(--muted);
	margin-bottom: 8px;
	font-weight: 500;
}

.stat-value {
	font-size: 28px;
	font-weight: 800;
	color: var(--text);
	margin-bottom: 8px;
}

.stat-change {
	font-size: 12px;
	display: flex;
	align-items: center;
	gap: 4px;
	font-weight: 500;
}

.stat-change.positive { color: #28a745; }
.stat-change.negative { color: #dc3545; }
.stat-change.neutral { color: var(--muted); }

/* Content Grid */
.admin-content-grid {
	display: grid;
	grid-template-columns: 2fr 1fr;
	gap: 32px;
	margin-bottom: 32px;
}

/* Section Cards */
.section-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
	animation: fadeInUp 0.6s ease-out;
}

.section-header {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	margin-bottom: 24px;
}

.section-title {
	font-size: 24px;
	font-weight: 700;
	margin: 0 0 8px;
	color: var(--text);
	display: flex;
	align-items: center;
}

.section-subtitle {
	font-size: 14px;
	color: var(--muted);
	margin: 0;
}

.view-all-btn {
	background: rgba(102, 126, 234, 0.1);
	border: 1px solid rgba(102, 126, 234, 0.2);
	border-radius: 8px;
	padding: 8px 16px;
	color: #667eea;
	text-decoration: none;
	font-size: 14px;
	font-weight: 500;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
}

.view-all-btn:hover {
	background: rgba(102, 126, 234, 0.2);
	color: #667eea;
}

/* Quick Actions */
.quick-actions-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 16px;
}

.quick-action-card {
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(0, 0, 0, 0.05);
	border-radius: 16px;
	padding: 24px;
	text-decoration: none;
	color: var(--text);
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
	gap: 16px;
	position: relative;
	overflow: hidden;
}

.quick-action-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: -100%;
	width: 100%;
	height: 100%;
	background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
	transition: left 0.5s ease;
}

.quick-action-card:hover::before {
	left: 100%;
}

.quick-action-card:hover {
	background: rgba(255, 255, 255, 1);
	transform: translateY(-4px);
	box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.quick-action-icon {
	width: 48px;
	height: 48px;
	border-radius: 12px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 20px;
	flex-shrink: 0;
}

.quick-action-content {
	flex: 1;
}

.quick-action-content h4 {
	font-size: 16px;
	font-weight: 700;
	margin: 0 0 4px;
	color: var(--text);
}

.quick-action-content p {
	font-size: 12px;
	color: var(--muted);
	margin: 0;
	line-height: 1.4;
}

.quick-action-arrow {
	color: var(--muted);
	font-size: 16px;
	transition: all 0.3s ease;
}

.quick-action-card:hover .quick-action-arrow {
	color: #667eea;
	transform: translateX(4px);
}

/* Today's Statistics */
.today-stats-content {
	display: flex;
	flex-direction: column;
	gap: 16px;
}

.today-stat-item {
	display: flex;
	align-items: center;
	gap: 16px;
	padding: 16px;
	background: rgba(255, 255, 255, 0.5);
	border-radius: 12px;
	transition: all 0.3s ease;
}

.today-stat-item:hover {
	background: rgba(255, 255, 255, 0.8);
	transform: translateX(4px);
}

.today-stat-icon {
	width: 40px;
	height: 40px;
	border-radius: 10px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 16px;
	flex-shrink: 0;
}

.today-stat-details {
	flex: 1;
}

.today-stat-label {
	font-size: 12px;
	color: var(--muted);
	margin-bottom: 4px;
	font-weight: 500;
}

.today-stat-value {
	font-size: 18px;
	font-weight: 700;
	color: var(--text);
}

.today-stat-value.warning { color: #ffc107; }
.today-stat-value.success { color: #28a745; }

/* Recent Orders */
.recent-orders-section {
	animation: fadeInUp 0.6s ease-out;
}

.orders-table-wrapper {
	overflow-x: auto;
	border-radius: 12px;
	background: rgba(255, 255, 255, 0.5);
}

.orders-table {
	width: 100%;
	border-collapse: collapse;
}

.orders-table thead {
	background: rgba(102, 126, 234, 0.1);
}

.orders-table th {
	padding: 16px;
	text-align: left;
	font-weight: 600;
	color: var(--text);
	font-size: 14px;
	border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.orders-table td {
	padding: 16px;
	border-bottom: 1px solid rgba(0, 0, 0, 0.05);
	color: var(--text);
	font-size: 14px;
}

.order-row {
	transition: all 0.3s ease;
	animation: fadeInUp 0.6s ease-out;
	animation-fill-mode: both;
}

.order-row:hover {
	background: rgba(102, 126, 234, 0.05);
}

.order-id {
	font-weight: 700;
	color: #667eea;
}

.order-total {
	font-weight: 700;
	color: var(--text);
}

.status-badge {
	padding: 6px 12px;
	border-radius: 20px;
	font-size: 12px;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
.status-paid { background: rgba(23, 162, 184, 0.2); color: #17a2b8; }
.status-preparing { background: rgba(102, 126, 234, 0.2); color: #667eea; }
.status-delivering { background: rgba(111, 66, 193, 0.2); color: #6f42c1; }
.status-completed { background: rgba(40, 167, 69, 0.2); color: #28a745; }
.status-cancelled { background: rgba(220, 53, 69, 0.2); color: #dc3545; }

.action-btn {
	width: 32px;
	height: 32px;
	border-radius: 8px;
	display: flex;
	align-items: center;
	justify-content: center;
	text-decoration: none;
	transition: all 0.3s ease;
}

.view-btn {
	background: rgba(102, 126, 234, 0.1);
	color: #667eea;
}

.view-btn:hover {
	background: rgba(102, 126, 234, 0.2);
	transform: scale(1.1);
}

/* Responsive Design */
@media (max-width: 1200px) {
	.admin-content-grid {
		grid-template-columns: 1fr;
		gap: 24px;
	}
}

@media (max-width: 768px) {
	.admin-dashboard {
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
		flex-wrap: wrap;
		justify-content: center;
	}
	
	.stats-grid {
		grid-template-columns: 1fr;
		gap: 16px;
		margin-bottom: 24px;
	}
	
	.section-card {
		padding: 24px;
	}
	
	.quick-actions-grid {
		grid-template-columns: 1fr;
	}
	
	.orders-table-wrapper {
		font-size: 12px;
	}
	
	.orders-table th,
	.orders-table td {
		padding: 12px 8px;
	}
}

/* Animation delays */
.stat-card[data-delay="0"] { animation-delay: 0ms; }
.stat-card[data-delay="100"] { animation-delay: 100ms; }
.stat-card[data-delay="200"] { animation-delay: 200ms; }
.stat-card[data-delay="300"] { animation-delay: 300ms; }

.order-row[data-delay="0"] { animation-delay: 0ms; }
.order-row[data-delay="50"] { animation-delay: 50ms; }
.order-row[data-delay="100"] { animation-delay: 100ms; }
.order-row[data-delay="150"] { animation-delay: 150ms; }
.order-row[data-delay="200"] { animation-delay: 200ms; }
.order-row[data-delay="250"] { animation-delay: 250ms; }
</style>

<script>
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
document.querySelectorAll('.stat-card, .section-card, .order-row').forEach(el => {
	el.style.animationPlayState = 'paused';
	observer.observe(el);
});

// Add click effects to quick action cards
document.querySelectorAll('.quick-action-card').forEach(card => {
	card.addEventListener('click', function(e) {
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
	.quick-action-card {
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