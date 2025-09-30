<?php use Core\I18n as T; ?>

<?php if (isset($_SESSION['flash'])): ?>
<div class="flash-message" style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: <?php echo $_SESSION['flash']['type'] === 'success' ? '#28a745' : '#dc3545'; ?>; color: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);">
    <?php echo htmlspecialchars($_SESSION['flash']['message']); ?>
</div>
<script>
setTimeout(() => {
    document.querySelector('.flash-message').style.opacity = '0';
    setTimeout(() => document.querySelector('.flash-message').remove(), 300);
}, 3000);
</script>
<?php 
unset($_SESSION['flash']);
endif; 
?>

<!-- About Hero Section -->
<section class="about-hero-modern">
	<div class="container">
		<div class="hero-content">
			<div class="hero-badge">
				<span class="badge-text">Eng yaxshi</span>
				<span class="badge-sub">Toshkent #1 Onlayn Restoran</span>
			</div>
			
			<h1 class="hero-title">
				<span class="title-main">Biz haqimizda</span>
				<span class="title-accent">Flavor.uz</span>
			</h1>
			
			<p class="hero-description">
				Flavor.uz - bu Toshkent shahridagi eng yaxshi restoranlar va taomlar bilan tanishing. 
				Bizning maqsadimiz - Toshkent aholisiga eng mazali va sifatli taomlarni tez va qulay tarzda yetkazib berish.
			</p>
			
			<div class="hero-stats">
				<div class="stat-item">
					<div class="stat-number">10,000+</div>
					<div class="stat-label">Mamnun mijoz</div>
				</div>
				<div class="stat-item">
					<div class="stat-number">4.9</div>
					<div class="stat-label">Reyting</div>
				</div>
				<div class="stat-item">
					<div class="stat-number">5+</div>
					<div class="stat-label">Yil tajriba</div>
				</div>
			</div>
			
			<div class="hero-actions">
				<a href="/menu" class="btn-primary">
					<i class="bi bi-menu-button-wide"></i>
					<span>Menyuni ko'rish</span>
				</a>
				<a href="/" class="btn-secondary">
					<i class="bi bi-house"></i>
					<span>Bosh sahifa</span>
				</a>
			</div>
		</div>
		
		<div class="hero-visual">
			<div class="hero-image">
				<img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop" alt="Restoran">
				<div class="image-overlay"></div>
			</div>
			<div class="floating-cards">
				<div class="floating-card card-1">
					<i class="bi bi-award"></i>
					<span>Eng yaxshi xizmat</span>
				</div>
				<div class="floating-card card-2">
					<i class="bi bi-heart"></i>
					<span>Mijozlar sevgisi</span>
				</div>
				<div class="floating-card card-3">
					<i class="bi bi-shield-check"></i>
					<span>Xavfsiz va ishonchli</span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Features Section -->
<section class="features-modern">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Nima uchun bizni tanlashadi?</h2>
			<p class="section-subtitle">Bizning afzalliklarimiz</p>
		</div>
		
		<div class="features-grid">
			<div class="feature-card">
				<div class="feature-icon">
					<i class="bi bi-lightning-charge"></i>
				</div>
				<h3>Tez yetkazib berish</h3>
				<p>30 daqiqada uyingizga yetkazib beramiz</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<i class="bi bi-shield-check"></i>
				</div>
				<h3>Xavfsiz va toza</h3>
				<p>Barcha taomlar yuqori standartlarda tayyorlanadi</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<i class="bi bi-heart"></i>
				</div>
				<h3>Mijozlar sevgisi</h3>
				<p>10,000+ mamnun mijozlar bizga ishonch bildiradi</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<i class="bi bi-credit-card"></i>
				</div>
				<h3>Qulay to'lov</h3>
				<p>Naqd, karta yoki onlayn to'lov usullari</p>
			</div>
		</div>
	</div>
</section>

<!-- Statistics Section -->
<section class="stats-modern">
	<div class="container">
		<div class="stats-grid">
			<div class="stat-card">
				<div class="stat-icon">
					<i class="bi bi-people"></i>
				</div>
				<div class="stat-content">
					<div class="stat-number">10,000+</div>
					<div class="stat-label">Mamnun mijozlar</div>
					<div class="stat-description">Bizga ishongan mijozlar soni</div>
				</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">
					<i class="bi bi-box"></i>
				</div>
				<div class="stat-content">
					<div class="stat-number">500+</div>
					<div class="stat-label">Turli taomlar</div>
					<div class="stat-description">Har xil turdagi mazali taomlar</div>
				</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">
					<i class="bi bi-geo-alt"></i>
				</div>
				<div class="stat-content">
					<div class="stat-number">12+</div>
					<div class="stat-label">Tumanlar</div>
					<div class="stat-description">Toshkent bo'ylab xizmat ko'rsatamiz</div>
				</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">
					<i class="bi bi-award"></i>
				</div>
				<div class="stat-content">
					<div class="stat-number">5+</div>
					<div class="stat-label">Yil tajriba</div>
					<div class="stat-description">Onlayn restoran sohasida tajriba</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Mission Section -->
<section class="mission-modern">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Bizning missiyamiz va qadriyatlarimiz</h2>
			<p class="section-subtitle">Nima uchun biz buni qilamiz</p>
		</div>
		
		<div class="mission-grid">
			<div class="mission-card">
				<div class="mission-icon">
					<i class="bi bi-heart"></i>
				</div>
				<div class="mission-content">
					<h3>Bizning missiyamiz</h3>
					<p>Har bir mijozimizga eng yaxshi taomlar va xizmatlarni taqdim etish. Bizning maqsadimiz - sizning mazali va qulay ovqatlanish tajribangizni yaratish.</p>
				</div>
			</div>
			<div class="mission-card">
				<div class="mission-icon">
					<i class="bi bi-eye"></i>
				</div>
				<div class="mission-content">
					<h3>Bizning ko'z qarashimiz</h3>
					<p>Toshkent shahrida eng yaxshi onlayn taom buyurtma platformasi bo'lish. Har bir tumanda, har bir uyda bizning xizmatlarimizdan foydalanish imkoniyati.</p>
				</div>
			</div>
			<div class="mission-card">
				<div class="mission-icon">
					<i class="bi bi-gem"></i>
				</div>
				<div class="mission-content">
					<h3>Bizning qadriyatlarimiz</h3>
					<p>Sifat, tezlik, ishonchlilik va mijozlar bilan munosabat. Har bir buyurtma biz uchun muhim va biz uni eng yaxshi tarzda bajarishga harakat qilamiz.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Team Section -->
<section class="team-modern">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Bizning jamoa</h2>
			<p class="section-subtitle">Bizni boshqaradigan odamlar</p>
		</div>
		
		<div class="team-grid">
			<div class="team-card">
				<div class="team-image">
					<img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop" alt="Jamoa a'zosi">
				</div>
				<div class="team-content">
					<h4>Akmal Karimov</h4>
					<p class="team-role">Bosh direktor</p>
					<p class="team-desc">5 yillik tajriba, restoran biznesi sohasida mutaxassis</p>
					<div class="team-social">
						<a href="#"><i class="bi bi-linkedin"></i></a>
						<a href="#"><i class="bi bi-twitter"></i></a>
					</div>
				</div>
			</div>
			<div class="team-card">
				<div class="team-image">
					<img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?q=80&w=400&auto=format&fit=crop" alt="Jamoa a'zosi">
				</div>
				<div class="team-content">
					<h4>Malika Toshmatova</h4>
					<p class="team-role">Marketing menejeri</p>
					<p class="team-desc">Marketing va mijozlar bilan ishlash bo'yicha mutaxassis</p>
					<div class="team-social">
						<a href="#"><i class="bi bi-linkedin"></i></a>
						<a href="#"><i class="bi bi-instagram"></i></a>
					</div>
				</div>
			</div>
			<div class="team-card">
				<div class="team-image">
					<img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop" alt="Jamoa a'zosi">
				</div>
				<div class="team-content">
					<h4>Javlon Rahimov</h4>
					<p class="team-role">Texnik direktor</p>
					<p class="team-desc">IT va texnologiya sohasida 8 yillik tajriba</p>
					<div class="team-social">
						<a href="#"><i class="bi bi-linkedin"></i></a>
						<a href="#"><i class="bi bi-github"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Contact Section -->
<section class="contact-modern">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Biz bilan bog'laning</h2>
			<p class="section-subtitle">Savollaringiz bormi? Bizga yozing</p>
		</div>
		
		<div class="contact-layout">
			<div class="contact-info">
				<div class="contact-card">
					<div class="contact-icon">
						<i class="bi bi-telephone"></i>
					</div>
					<div class="contact-content">
						<h4>Telefon</h4>
						<p>+998 90 123 45 67</p>
						<span>Har kuni 9:00 - 23:00</span>
					</div>
				</div>
				<div class="contact-card">
					<div class="contact-icon">
						<i class="bi bi-envelope"></i>
					</div>
					<div class="contact-content">
						<h4>Email</h4>
						<p>info@flavor.uz</p>
						<span>Javob 24 soat ichida</span>
					</div>
				</div>
			</div>
			
			<div class="contact-form">
				<form class="form-content" action="/contact" method="POST">
					<div class="form-group">
						<label>Ismingiz</label>
						<input type="text" name="name" placeholder="Ismingizni kiriting" required>
					</div>
					<div class="form-group">
						<label>Email</label>
						<input type="email" name="email" placeholder="Email manzilingizni kiriting" required>
					</div>
					<div class="form-group">
						<label>Xabar</label>
						<textarea name="message" placeholder="Xabaringizni yozing" rows="4" required></textarea>
					</div>
					<button type="submit" class="btn-primary">
						<i class="bi bi-send"></i>
						<span>Xabar yuborish</span>
					</button>
				</form>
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
		#667eea 0%, 
		#764ba2 25%, 
		#f093fb 50%, 
		#f5576c 75%, 
		#4facfe 100%);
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
		radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.4) 0%, transparent 50%),
		radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.4) 0%, transparent 50%),
		radial-gradient(circle at 40% 40%, rgba(240, 147, 251, 0.4) 0%, transparent 50%);
	animation: backgroundPulse 20s ease-in-out infinite;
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
	width: 18px;
	height: 18px;
	background: rgba(255, 255, 255, 0.1);
	border: 1px solid rgba(255, 255, 255, 0.2);
	animation: shapeFloat 20s ease-in-out infinite;
	opacity: 0.4;
}

.shape-1 { top: 10%; left: 8%; border-radius: 50%; animation-delay: 0s; }
.shape-2 { top: 20%; right: 12%; border-radius: 0; animation-delay: 3s; }
.shape-3 { bottom: 30%; left: 15%; border-radius: 50%; animation-delay: 6s; }
.shape-4 { bottom: 20%; right: 8%; border-radius: 0; animation-delay: 9s; }
.shape-5 { top: 50%; left: 3%; border-radius: 50%; animation-delay: 12s; }
.shape-6 { top: 70%; right: 20%; border-radius: 0; animation-delay: 15s; }
.shape-7 { top: 30%; left: 60%; border-radius: 50%; animation-delay: 2s; }
.shape-8 { bottom: 60%; right: 35%; border-radius: 0; animation-delay: 5s; }

.bg-pattern {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: 
		url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="about-dots" x="0" y="0" width="35" height="35" patternUnits="userSpaceOnUse"><circle cx="17" cy="17" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23about-dots)"/></svg>');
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
		opacity: 0.4; 
	}
	50% { 
		transform: translateY(-25px) rotate(180deg) scale(1.1); 
		opacity: 0.7; 
	}
}

/* About Hero */
.about-hero-modern {
	padding: 120px 0;
	position: relative;
	z-index: 1;
}

.hero-content {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 60px;
	align-items: center;
}

.hero-badge {
	display: inline-flex;
	flex-direction: column;
	gap: 4px;
	margin-bottom: 24px;
}

.badge-text {
	display: inline-block;
	background: rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.3);
	border-radius: 50px;
	padding: 8px 16px;
	font-size: 14px;
	font-weight: 600;
	color: white;
	width: fit-content;
}

.badge-sub {
	font-size: 12px;
	color: rgba(255, 255, 255, 0.8);
	font-weight: 500;
}

.hero-title {
	font-size: 48px;
	font-weight: 800;
	line-height: 1.1;
	margin-bottom: 24px;
	color: white;
	text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
}

.title-main {
	display: block;
	background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
	-webkit-background-clip: text;
	background-clip: text;
	color: transparent;
}

.title-accent {
	display: block;
	background: linear-gradient(135deg, #feca57 0%, #ff6b6b 100%);
	-webkit-background-clip: text;
	background-clip: text;
	color: transparent;
	font-size: 36px;
}

.hero-description {
	font-size: 18px;
	color: rgba(255, 255, 255, 0.8);
	line-height: 1.6;
	margin-bottom: 32px;
	text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
}

.hero-stats {
	display: flex;
	gap: 32px;
	margin-bottom: 40px;
}

.stat-item {
	text-align: center;
}

.stat-number {
	font-size: 32px;
	font-weight: 800;
	color: white;
	text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
}

.stat-label {
	font-size: 14px;
	color: rgba(255, 255, 255, 0.8);
	font-weight: 500;
}

.hero-actions {
	display: flex;
	gap: 16px;
	align-items: center;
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
	color: white;
	font-size: 16px;
	font-weight: 600;
	text-decoration: none;
	transition: all 0.3s ease;
}

.btn-secondary:hover {
	background: rgba(255, 255, 255, 0.2);
	transform: translateY(-2px);
	color: white;
}

.hero-visual {
	position: relative;
}

.hero-image {
	position: relative;
	border-radius: 24px;
	overflow: hidden;
	box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.hero-image img {
	width: 100%;
	height: 400px;
	object-fit: cover;
	transition: transform 0.3s ease;
}

.hero-image:hover img {
	transform: scale(1.05);
}

.image-overlay {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(45deg, rgba(255, 107, 107, 0.1), rgba(254, 202, 87, 0.1));
	opacity: 0;
	transition: opacity 0.3s ease;
}

.hero-image:hover .image-overlay {
	opacity: 1;
}

.floating-cards {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	pointer-events: none;
}

.floating-card {
	position: absolute;
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 16px;
	padding: 16px 20px;
	display: flex;
	align-items: center;
	gap: 8px;
	color: #333;
	font-size: 14px;
	font-weight: 600;
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
	animation: cardFloat 6s ease-in-out infinite;
}

.floating-card i {
	color: #ff6b6b;
	font-size: 16px;
}

.card-1 {
	top: 20px;
	right: 20px;
	animation-delay: 0s;
}

.card-2 {
	bottom: 80px;
	left: 20px;
	animation-delay: 2s;
}

.card-3 {
	bottom: 20px;
	right: 20px;
	animation-delay: 4s;
}

@keyframes cardFloat {
	0%, 100% { transform: translateY(0px); }
	50% { transform: translateY(-10px); }
}

/* Features Section */
.features-modern {
	padding: 80px 0;
	position: relative;
	z-index: 1;
}

.section-header {
	text-align: center;
	margin-bottom: 48px;
}

.section-title {
	font-size: 36px;
	font-weight: 800;
	color: white;
	text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
	margin-bottom: 12px;
}

.section-subtitle {
	font-size: 18px;
	color: rgba(255, 255, 255, 0.8);
	text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
}

.features-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 32px;
}

.feature-card {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	text-align: center;
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.feature-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
	opacity: 0;
	transition: opacity 0.3s ease;
}

.feature-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.feature-card:hover::before {
	opacity: 1;
}

.feature-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
	border-radius: 16px;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto 20px;
	color: white;
	font-size: 24px;
}

.feature-card h3 {
	font-size: 20px;
	font-weight: 700;
	color: #333;
	margin-bottom: 12px;
}

.feature-card p {
	font-size: 14px;
	color: #666;
	line-height: 1.5;
}

/* Stats Section */
.stats-modern {
	padding: 80px 0;
	position: relative;
	z-index: 1;
}

.stats-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 32px;
}

.stat-card {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	text-align: center;
	transition: all 0.3s ease;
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
	background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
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

.stat-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	border-radius: 16px;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto 20px;
	color: white;
	font-size: 24px;
}

.stat-content .stat-number {
	font-size: 32px;
	font-weight: 800;
	color: #333;
	margin-bottom: 8px;
}

.stat-content .stat-label {
	font-size: 16px;
	font-weight: 600;
	color: #666;
	margin-bottom: 4px;
}

.stat-content .stat-description {
	font-size: 12px;
	color: #999;
	line-height: 1.4;
}

/* Mission Section */
.mission-modern {
	padding: 80px 0;
	position: relative;
	z-index: 1;
}

.mission-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 32px;
}

.mission-card {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.mission-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, #f093fb, #f5576c, #4facfe, #667eea);
	opacity: 0;
	transition: opacity 0.3s ease;
}

.mission-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.mission-card:hover::before {
	opacity: 1;
}

.mission-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
	border-radius: 16px;
	display: flex;
	align-items: center;
	justify-content: center;
	margin-bottom: 20px;
	color: white;
	font-size: 24px;
}

.mission-content h3 {
	font-size: 20px;
	font-weight: 700;
	color: #333;
	margin-bottom: 12px;
}

.mission-content p {
	font-size: 14px;
	color: #666;
	line-height: 1.6;
}

/* Team Section */
.team-modern {
	padding: 80px 0;
	position: relative;
	z-index: 1;
}

.team-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 32px;
}

.team-card {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	text-align: center;
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.team-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, #4facfe, #667eea, #764ba2, #f093fb);
	opacity: 0;
	transition: opacity 0.3s ease;
}

.team-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.team-card:hover::before {
	opacity: 1;
}

.team-image {
	width: 100px;
	height: 100px;
	border-radius: 50%;
	overflow: hidden;
	margin: 0 auto 20px;
	border: 4px solid rgba(255, 255, 255, 0.3);
}

.team-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.team-content h4 {
	font-size: 18px;
	font-weight: 700;
	color: #333;
	margin-bottom: 4px;
}

.team-role {
	font-size: 14px;
	font-weight: 600;
	color: #ff6b6b;
	margin-bottom: 8px;
}

.team-desc {
	font-size: 12px;
	color: #666;
	line-height: 1.5;
	margin-bottom: 16px;
}

.team-social {
	display: flex;
	justify-content: center;
	gap: 12px;
}

.team-social a {
	width: 32px;
	height: 32px;
	background: rgba(255, 107, 107, 0.1);
	border-radius: 8px;
	display: flex;
	align-items: center;
	justify-content: center;
	color: #ff6b6b;
	text-decoration: none;
	transition: all 0.3s ease;
}

.team-social a:hover {
	background: #ff6b6b;
	color: white;
	transform: translateY(-2px);
}

/* Contact Section */
.contact-modern {
	padding: 80px 0;
	position: relative;
	z-index: 1;
}

.contact-layout {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 60px;
	align-items: start;
}

.contact-info {
	display: flex;
	flex-direction: column;
	gap: 24px;
}

.contact-card {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	display: flex;
	align-items: center;
	gap: 20px;
	transition: all 0.3s ease;
}

.contact-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.contact-icon {
	width: 60px;
	height: 60px;
	background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
	border-radius: 16px;
	display: flex;
	align-items: center;
	justify-content: center;
	color: white;
	font-size: 24px;
	flex-shrink: 0;
}

.contact-content h4 {
	font-size: 18px;
	font-weight: 700;
	color: #333;
	margin-bottom: 4px;
}

.contact-content p {
	font-size: 16px;
	font-weight: 600;
	color: #666;
	margin-bottom: 4px;
}

.contact-content span {
	font-size: 12px;
	color: #999;
}

.contact-form {
	background: rgba(255, 255, 255, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.form-group {
	margin-bottom: 24px;
}

.form-group label {
	display: block;
	font-size: 14px;
	font-weight: 600;
	color: #333;
	margin-bottom: 8px;
}

.form-group input,
.form-group textarea {
	width: 100%;
	background: rgba(255, 255, 255, 0.8);
	border: 2px solid rgba(255, 255, 255, 0.3);
	border-radius: 12px;
	padding: 12px 16px;
	font-size: 14px;
	outline: none;
	transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
	border-color: #ff6b6b;
	box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
}

.form-group textarea {
	resize: vertical;
	min-height: 100px;
}

/* Responsive Design */
@media (max-width: 768px) {
	.hero-content {
		grid-template-columns: 1fr;
		gap: 40px;
		text-align: center;
	}
	
	.hero-title {
		font-size: 32px;
	}
	
	.title-accent {
		font-size: 24px;
	}
	
	.hero-stats {
		justify-content: center;
		gap: 24px;
	}
	
	.hero-actions {
		justify-content: center;
		flex-wrap: wrap;
	}
	
	.features-grid,
	.stats-grid,
	.mission-grid,
	.team-grid {
		grid-template-columns: 1fr;
		gap: 24px;
	}
	
	.contact-layout {
		grid-template-columns: 1fr;
		gap: 40px;
	}
	
	.floating-cards {
		display: none;
	}
}
</style>

<script>
// Contact form
document.querySelector('.form-content').addEventListener('submit', function(e) {
	const btn = this.querySelector('.btn-primary');
	const originalHTML = btn.innerHTML;
	
	// Show loading state
	btn.innerHTML = '<i class="bi bi-hourglass-split"></i><span>Yuborilmoqda...</span>';
	btn.disabled = true;
	
	// Form will submit normally to /contact route
	// Backend will handle the processing
});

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
document.querySelectorAll('.feature-card, .stat-card, .mission-card, .team-card').forEach(el => {
	el.style.animationPlayState = 'paused';
	observer.observe(el);
});
</script>