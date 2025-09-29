<!-- Modern Admin Login Page -->
<section class="admin-login-page">
	<div class="login-container">
		<!-- Background Elements -->
		<div class="bg-elements">
			<div class="bg-circle bg-circle-1"></div>
			<div class="bg-circle bg-circle-2"></div>
			<div class="bg-circle bg-circle-3"></div>
			<div class="bg-particles">
				<div class="particle"></div>
				<div class="particle"></div>
				<div class="particle"></div>
				<div class="particle"></div>
				<div class="particle"></div>
				<div class="particle"></div>
			</div>
		</div>

		<!-- Login Card -->
		<div class="login-card">
			<div class="login-header">
				<div class="login-logo">
					<div class="logo-icon">
						<i class="bi bi-shield-lock"></i>
					</div>
					<h1 class="login-title">Admin Panel</h1>
					<p class="login-subtitle">Flavor.uz boshqaruv paneliga kirish</p>
				</div>
			</div>

			<div class="login-content">
    <?php if (!empty($_SESSION['admin_error'])) { ?>
					<div class="error-message">
						<i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
        </div>
    <?php } ?>

				<form method="post" action="/flavor.uz/admin/login" class="login-form">
					<div class="form-group">
						<label class="form-label">
							<i class="bi bi-envelope me-2"></i>
							Email manzil
						</label>
						<div class="input-group">
							<input type="email" name="email" class="form-input" placeholder="admin@flavor.uz" required>
							<div class="input-icon">
								<i class="bi bi-envelope"></i>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="form-label">
							<i class="bi bi-lock me-2"></i>
							Parol
						</label>
						<div class="input-group">
							<input type="password" name="password" class="form-input" placeholder="Parolingizni kiriting" required>
							<div class="input-icon">
								<i class="bi bi-lock"></i>
							</div>
							<button type="button" class="password-toggle" onclick="togglePassword()">
								<i class="bi bi-eye" id="passwordToggleIcon"></i>
							</button>
						</div>
					</div>

					<div class="form-options">
						<label class="remember-me">
							<input type="checkbox" name="remember" class="remember-checkbox">
							<span class="remember-text">Meni eslab qol</span>
						</label>
						<a href="#" class="forgot-password">Parolni unutdingizmi?</a>
        </div>

					<button type="submit" class="login-btn">
						<span class="btn-text">Kirish</span>
						<div class="btn-loader" style="display: none;">
							<div class="spinner"></div>
        </div>
					</button>
    </form>

				<div class="login-footer">
					<div class="back-to-site">
						<a href="/flavor.uz/" class="back-link">
							<i class="bi bi-arrow-left me-2"></i>
							Asosiy saytga qaytish
						</a>
					</div>
					<div class="login-info">
						<p class="info-text">
							<i class="bi bi-info-circle me-2"></i>
							Admin huquqlari kerak bo'lsa, tizim administratoriga murojaat qiling
						</p>
					</div>
				</div>
			</div>
		</div>

		<!-- Floating Elements -->
		<div class="floating-elements">
			<div class="floating-card" data-delay="0">
				<i class="bi bi-graph-up"></i>
				<span>Statistika</span>
			</div>
			<div class="floating-card" data-delay="200">
				<i class="bi bi-box"></i>
				<span>Mahsulotlar</span>
			</div>
			<div class="floating-card" data-delay="400">
				<i class="bi bi-cart3"></i>
				<span>Buyurtmalar</span>
			</div>
			<div class="floating-card" data-delay="600">
				<i class="bi bi-people"></i>
				<span>Mijozlar</span>
			</div>
		</div>
	</div>
</section>

<style>
/* Admin Login Page Styles */
.admin-login-page {
	min-height: 100vh;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	position: relative;
	overflow: hidden;
	padding: 20px;
}

/* Background Elements */
.bg-elements {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	pointer-events: none;
	z-index: 1;
}

.bg-circle {
	position: absolute;
	border-radius: 50%;
	background: rgba(255, 255, 255, 0.1);
	animation: float 6s ease-in-out infinite;
}

.bg-circle-1 {
	width: 300px;
	height: 300px;
	top: 10%;
	left: 10%;
	animation-delay: 0s;
}

.bg-circle-2 {
	width: 200px;
	height: 200px;
	top: 60%;
	right: 15%;
	animation-delay: 2s;
}

.bg-circle-3 {
	width: 150px;
	height: 150px;
	bottom: 20%;
	left: 20%;
	animation-delay: 4s;
}

.bg-particles {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
}

.particle {
	position: absolute;
	width: 4px;
	height: 4px;
	background: rgba(255, 255, 255, 0.3);
	border-radius: 50%;
	animation: particleFloat 8s linear infinite;
}

.particle:nth-child(1) { top: 20%; left: 20%; animation-delay: 0s; }
.particle:nth-child(2) { top: 40%; left: 80%; animation-delay: 2s; }
.particle:nth-child(3) { top: 60%; left: 30%; animation-delay: 4s; }
.particle:nth-child(4) { top: 80%; left: 70%; animation-delay: 6s; }
.particle:nth-child(5) { top: 30%; left: 60%; animation-delay: 1s; }
.particle:nth-child(6) { top: 70%; left: 10%; animation-delay: 3s; }

@keyframes float {
	0%, 100% { transform: translateY(0px) rotate(0deg); }
	50% { transform: translateY(-20px) rotate(180deg); }
}

@keyframes particleFloat {
	0% { transform: translateY(0px) translateX(0px); opacity: 0; }
	10% { opacity: 1; }
	90% { opacity: 1; }
	100% { transform: translateY(-100px) translateX(50px); opacity: 0; }
}

/* Login Container */
.login-container {
	position: relative;
	z-index: 2;
	width: 100%;
	max-width: 450px;
}

/* Login Card */
.login-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 24px;
	box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
	overflow: hidden;
	animation: slideInUp 0.8s ease-out;
}

.login-header {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	padding: 40px 32px;
	text-align: center;
	color: white;
}

.login-logo {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 16px;
}

.logo-icon {
	width: 80px;
	height: 80px;
	background: rgba(255, 255, 255, 0.2);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 32px;
	animation: pulse 2s ease-in-out infinite;
}

.login-title {
	font-size: 28px;
	font-weight: 800;
	margin: 0;
	text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.login-subtitle {
	font-size: 16px;
	margin: 0;
	opacity: 0.9;
}

/* Login Content */
.login-content {
	padding: 40px 32px;
}

/* Error Message */
.error-message {
	background: rgba(220, 53, 69, 0.1);
	border: 1px solid rgba(220, 53, 69, 0.2);
	border-radius: 12px;
	padding: 16px;
	margin-bottom: 24px;
	color: #dc3545;
	display: flex;
	align-items: center;
	font-weight: 500;
	animation: shake 0.5s ease-in-out;
}

/* Form Styles */
.login-form {
	display: flex;
	flex-direction: column;
	gap: 24px;
}

.form-group {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.form-label {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
	display: flex;
	align-items: center;
}

.input-group {
	position: relative;
	display: flex;
	align-items: center;
}

.form-input {
	width: 100%;
	background: rgba(255, 255, 255, 0.8);
	border: 2px solid rgba(0, 0, 0, 0.1);
	border-radius: 12px;
	padding: 16px 20px 16px 50px;
	font-size: 16px;
	transition: all 0.3s ease;
	outline: none;
}

.form-input:focus {
	border-color: #667eea;
	box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
	background: rgba(255, 255, 255, 1);
}

.input-icon {
	position: absolute;
	left: 16px;
	color: var(--muted);
	font-size: 18px;
	pointer-events: none;
}

.password-toggle {
	position: absolute;
	right: 16px;
	background: none;
	border: none;
	color: var(--muted);
	cursor: pointer;
	font-size: 18px;
	transition: color 0.3s ease;
}

.password-toggle:hover {
	color: #667eea;
}

/* Form Options */
.form-options {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin: 8px 0;
}

.remember-me {
	display: flex;
	align-items: center;
	gap: 8px;
	cursor: pointer;
	font-size: 14px;
	color: var(--text);
}

.remember-checkbox {
	width: 18px;
	height: 18px;
	border-radius: 4px;
	border: 2px solid rgba(0, 0, 0, 0.2);
	accent-color: #667eea;
}

.forgot-password {
	color: #667eea;
	text-decoration: none;
	font-size: 14px;
	font-weight: 500;
	transition: color 0.3s ease;
}

.forgot-password:hover {
	color: #764ba2;
	text-decoration: underline;
}

/* Login Button */
.login-btn {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	border: none;
	border-radius: 12px;
	padding: 16px 24px;
	color: white;
	font-size: 16px;
	font-weight: 600;
	cursor: pointer;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 12px;
	position: relative;
	overflow: hidden;
}

.login-btn::before {
	content: '';
	position: absolute;
	top: 0;
	left: -100%;
	width: 100%;
	height: 100%;
	background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
	transition: left 0.5s ease;
}

.login-btn:hover::before {
	left: 100%;
}

.login-btn:hover {
	transform: translateY(-2px);
	box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
}

.login-btn:active {
	transform: translateY(0);
}

.btn-loader {
	display: flex;
	align-items: center;
	justify-content: center;
}

.spinner {
	width: 20px;
	height: 20px;
	border: 2px solid rgba(255, 255, 255, 0.3);
	border-top: 2px solid white;
	border-radius: 50%;
	animation: spin 1s linear infinite;
}

@keyframes spin {
	0% { transform: rotate(0deg); }
	100% { transform: rotate(360deg); }
}

/* Login Footer */
.login-footer {
	margin-top: 32px;
	text-align: center;
}

.back-to-site {
	margin-bottom: 20px;
}

.back-link {
	color: #667eea;
	text-decoration: none;
	font-size: 14px;
	font-weight: 500;
	display: inline-flex;
	align-items: center;
	transition: all 0.3s ease;
}

.back-link:hover {
	color: #764ba2;
	transform: translateX(-4px);
}

.login-info {
	background: rgba(102, 126, 234, 0.05);
	border: 1px solid rgba(102, 126, 234, 0.1);
	border-radius: 12px;
	padding: 16px;
}

.info-text {
	font-size: 12px;
	color: var(--muted);
	margin: 0;
	display: flex;
	align-items: center;
	justify-content: center;
	line-height: 1.4;
}

/* Floating Elements */
.floating-elements {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	pointer-events: none;
	z-index: 1;
}

.floating-card {
	position: absolute;
	background: rgba(255, 255, 255, 0.1);
	backdrop-filter: blur(10px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 16px;
	padding: 16px 20px;
	display: flex;
	align-items: center;
	gap: 12px;
	color: white;
	font-size: 14px;
	font-weight: 500;
	animation: fadeInUp 0.6s ease-out;
	animation-fill-mode: both;
}

.floating-card:nth-child(1) { top: 15%; right: 10%; }
.floating-card:nth-child(2) { top: 35%; left: 5%; }
.floating-card:nth-child(3) { bottom: 35%; right: 15%; }
.floating-card:nth-child(4) { bottom: 15%; left: 10%; }

.floating-card i {
	font-size: 18px;
	opacity: 0.8;
}

/* Animations */
@keyframes slideInUp {
	from {
		opacity: 0;
		transform: translateY(50px);
	}
	to {
		opacity: 1;
		transform: translateY(0);
	}
}

@keyframes shake {
	0%, 100% { transform: translateX(0); }
	25% { transform: translateX(-5px); }
	75% { transform: translateX(5px); }
}

@keyframes pulse {
	0%, 100% { transform: scale(1); }
	50% { transform: scale(1.05); }
}

/* Responsive Design */
@media (max-width: 768px) {
	.admin-login-page {
		padding: 16px;
	}
	
	.login-card {
		border-radius: 20px;
	}
	
	.login-header {
		padding: 32px 24px;
	}
	
	.login-content {
		padding: 32px 24px;
	}
	
	.login-title {
		font-size: 24px;
	}
	
	.logo-icon {
		width: 60px;
		height: 60px;
		font-size: 24px;
	}
	
	.floating-card {
		display: none;
	}
	
	.bg-circle {
		display: none;
	}
}

/* Animation delays */
.floating-card[data-delay="0"] { animation-delay: 0ms; }
.floating-card[data-delay="200"] { animation-delay: 200ms; }
.floating-card[data-delay="400"] { animation-delay: 400ms; }
.floating-card[data-delay="600"] { animation-delay: 600ms; }
</style>

<script>
// Password toggle functionality
function togglePassword() {
	const passwordInput = document.querySelector('input[name="password"]');
	const toggleIcon = document.getElementById('passwordToggleIcon');
	
	if (passwordInput.type === 'password') {
		passwordInput.type = 'text';
		toggleIcon.className = 'bi bi-eye-slash';
	} else {
		passwordInput.type = 'password';
		toggleIcon.className = 'bi bi-eye';
	}
}

// Form submission with loading state
document.querySelector('.login-form').addEventListener('submit', function(e) {
	const submitBtn = document.querySelector('.login-btn');
	const btnText = submitBtn.querySelector('.btn-text');
	const btnLoader = submitBtn.querySelector('.btn-loader');
	
	// Show loading state
	btnText.style.display = 'none';
	btnLoader.style.display = 'flex';
	submitBtn.disabled = true;
	
	// Reset after 3 seconds (in case of error)
	setTimeout(() => {
		btnText.style.display = 'block';
		btnLoader.style.display = 'none';
		submitBtn.disabled = false;
	}, 3000);
});

// Input focus effects
document.querySelectorAll('.form-input').forEach(input => {
	input.addEventListener('focus', function() {
		this.parentElement.classList.add('focused');
	});
	
	input.addEventListener('blur', function() {
		this.parentElement.classList.remove('focused');
	});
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
document.querySelectorAll('.floating-card').forEach(el => {
	el.style.animationPlayState = 'paused';
	observer.observe(el);
});

// Add some interactive effects
document.querySelectorAll('.floating-card').forEach(card => {
	card.addEventListener('mouseenter', function() {
		this.style.transform = 'translateY(-5px) scale(1.05)';
		this.style.background = 'rgba(255, 255, 255, 0.2)';
	});
	
	card.addEventListener('mouseleave', function() {
		this.style.transform = 'translateY(0) scale(1)';
		this.style.background = 'rgba(255, 255, 255, 0.1)';
	});
});
</script>