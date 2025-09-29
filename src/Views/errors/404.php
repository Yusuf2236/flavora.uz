<?php use Core\I18n as T; ?>

<!-- Modern Background -->
<div class="modern-bg">
	<div class="bg-gradient"></div>
	<div class="floating-elements">
		<div class="floating-shape shape-1"></div>
		<div class="floating-shape shape-2"></div>
		<div class="floating-shape shape-3"></div>
		<div class="floating-shape shape-4"></div>
		<div class="floating-shape shape-5"></div>
		<div class="floating-shape shape-6"></div>
		<div class="floating-shape shape-7"></div>
		<div class="floating-shape shape-8"></div>
	</div>
	<div class="bg-pattern"></div>
</div>

<!-- 404 Error Section -->
<section class="error-404-modern">
	<div class="container">
		<div class="error-content">
			<div class="error-visual">
				<div class="error-number">404</div>
				<div class="error-icon">
					<i class="bi bi-exclamation-triangle"></i>
				</div>
			</div>
			
			<div class="error-text">
				<h1>Sahifa topilmadi</h1>
				<p>Kechirasiz, siz qidirgan sahifa mavjud emas yoki o'chirilgan bo'lishi mumkin.</p>
				
				<div class="error-actions">
					<a href="/flavor.uz/" class="btn-primary">
						<i class="bi bi-house"></i>
						<span>Bosh sahifaga qaytish</span>
					</a>
					<a href="/flavor.uz/menu" class="btn-secondary">
						<i class="bi bi-menu-button-wide"></i>
						<span>Menyuni ko'rish</span>
					</a>
				</div>
			</div>
		</div>
		
		<div class="help-section">
			<h3>Yordam kerakmi?</h3>
			<div class="help-links">
				<a href="/flavor.uz/about" class="help-link">
					<i class="bi bi-info-circle"></i>
					<span>Biz haqimizda</span>
				</a>
				<a href="#contact" class="help-link">
					<i class="bi bi-telephone"></i>
					<span>Aloqa</span>
				</a>
				<a href="/flavor.uz/menu" class="help-link">
					<i class="bi bi-search"></i>
					<span>Taomlarni qidirish</span>
				</a>
			</div>
		</div>
	</div>
</section>

<style>
/* Modern Background */
.modern-bg {
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	z-index: -1;
	overflow: hidden;
}

.bg-gradient {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg, 
		#ff6b6b 0%, 
		#feca57 25%, 
		#48dbfb 50%, 
		#ff9ff3 75%, 
		#54a0ff 100%);
	background-size: 400% 400%;
	animation: gradientShift 25s ease infinite;
}

.bg-gradient::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: 
		radial-gradient(circle at 30% 70%, rgba(255, 107, 107, 0.4) 0%, transparent 50%),
		radial-gradient(circle at 70% 30%, rgba(254, 202, 87, 0.4) 0%, transparent 50%),
		radial-gradient(circle at 50% 50%, rgba(72, 219, 251, 0.4) 0%, transparent 50%);
	animation: backgroundPulse 18s ease-in-out infinite;
}

.floating-elements {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	pointer-events: none;
}

.floating-shape {
	position: absolute;
	width: 20px;
	height: 20px;
	background: rgba(255, 255, 255, 0.1);
	border: 1px solid rgba(255, 255, 255, 0.2);
	animation: shapeFloat 12s ease-in-out infinite;
	opacity: 0.6;
}

.shape-1 { top: 10%; left: 10%; border-radius: 50%; animation-delay: 0s; }
.shape-2 { top: 20%; right: 15%; border-radius: 0; animation-delay: 2s; }
.shape-3 { bottom: 30%; left: 20%; border-radius: 50%; animation-delay: 4s; }
.shape-4 { bottom: 20%; right: 10%; border-radius: 0; animation-delay: 6s; }
.shape-5 { top: 50%; left: 5%; border-radius: 50%; animation-delay: 8s; }
.shape-6 { top: 70%; right: 25%; border-radius: 0; animation-delay: 10s; }
.shape-7 { top: 30%; left: 60%; border-radius: 50%; animation-delay: 1s; }
.shape-8 { bottom: 60%; right: 40%; border-radius: 0; animation-delay: 3s; }

.bg-pattern {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: 
		url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="error-dots" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12" cy="12" r="1.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23error-dots)"/></svg>');
	opacity: 0.3;
}

@keyframes gradientShift {
	0% { background-position: 0% 50%; }
	50% { background-position: 100% 50%; }
	100% { background-position: 0% 50%; }
}

@keyframes backgroundPulse {
	0%, 100% { opacity: 0.4; }
	50% { opacity: 0.7; }
}

@keyframes shapeFloat {
	0%, 100% { 
		transform: translateY(0px) rotate(0deg) scale(1); 
		opacity: 0.6; 
	}
	50% { 
		transform: translateY(-30px) rotate(180deg) scale(1.2); 
		opacity: 1; 
	}
}

/* 404 Error Section */
.error-404-modern {
	padding: 120px 0;
	position: relative;
	z-index: 1;
	min-height: 80vh;
	display: flex;
	align-items: center;
}

.error-content {
	text-align: center;
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 24px;
	padding: 60px 40px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
	margin-bottom: 40px;
}

.error-visual {
	position: relative;
	margin-bottom: 40px;
}

.error-number {
	font-size: 120px;
	font-weight: 900;
	background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
	-webkit-background-clip: text;
	background-clip: text;
	color: transparent;
	line-height: 1;
	margin-bottom: 20px;
	text-shadow: 0 0 30px rgba(255, 107, 107, 0.3);
}

.error-icon {
	width: 80px;
	height: 80px;
	background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto;
	color: white;
	font-size: 32px;
	box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
	animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
	0%, 100% { transform: scale(1); }
	50% { transform: scale(1.1); }
}

.error-text h1 {
	font-size: 36px;
	font-weight: 800;
	color: #333;
	margin-bottom: 16px;
}

.error-text p {
	font-size: 18px;
	color: #666;
	line-height: 1.6;
	margin-bottom: 40px;
}

.error-actions {
	display: flex;
	gap: 16px;
	justify-content: center;
	flex-wrap: wrap;
}

.btn-primary {
	position: relative;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
	border: none;
	border-radius: 16px;
	padding: 16px 32px;
	color: white;
	font-size: 16px;
	font-weight: 600;
	text-decoration: none;
	overflow: hidden;
	transition: all 0.3s ease;
	box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
}

.btn-primary:hover {
	transform: translateY(-2px);
	box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
	color: white;
}

.btn-secondary {
	position: relative;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	background: rgba(255, 255, 255, 0.1);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 16px;
	padding: 16px 24px;
	color: #666;
	font-size: 16px;
	font-weight: 600;
	text-decoration: none;
	transition: all 0.3s ease;
}

.btn-secondary:hover {
	background: rgba(255, 255, 255, 0.2);
	transform: translateY(-2px);
	color: #333;
}

/* Help Section */
.help-section {
	text-align: center;
	background: rgba(255, 255, 255, 0.7);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 40px;
}

.help-section h3 {
	font-size: 24px;
	font-weight: 700;
	color: #333;
	margin-bottom: 24px;
}

.help-links {
	display: flex;
	gap: 20px;
	justify-content: center;
	flex-wrap: wrap;
}

.help-link {
	display: flex;
	align-items: center;
	gap: 8px;
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(255, 255, 255, 0.3);
	border-radius: 12px;
	padding: 12px 20px;
	color: #666;
	font-size: 14px;
	font-weight: 600;
	text-decoration: none;
	transition: all 0.3s ease;
}

.help-link:hover {
	background: rgba(255, 107, 107, 0.1);
	border-color: #ff6b6b;
	color: #ff6b6b;
	transform: translateY(-2px);
}

.help-link i {
	font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
	.error-404-modern {
		padding: 80px 0;
	}
	
	.error-content {
		padding: 40px 20px;
	}
	
	.error-number {
		font-size: 80px;
	}
	
	.error-text h1 {
		font-size: 28px;
	}
	
	.error-text p {
		font-size: 16px;
	}
	
	.error-actions {
		flex-direction: column;
		align-items: center;
	}
	
	.help-links {
		flex-direction: column;
		align-items: center;
	}
}
</style>
