<!-- Modern Admin Product Form -->
<section class="admin-page">
	<div class="admin-container">
		<!-- Admin Header -->
		<div class="admin-header">
			<div class="admin-header-content">
				<div class="admin-title-section">
					<h1 class="admin-title">
						<i class="bi bi-plus-circle me-2"></i>
						Yangi mahsulot
					</h1>
					<p class="admin-subtitle">Menyuga yangi taom qo'shish</p>
				</div>
				<div class="admin-actions">
					<a class="admin-btn admin-btn-ghost" href="/flavor.uz/admin/products">
						<i class="bi bi-arrow-left me-1"></i>
						Orqaga
					</a>
				</div>
			</div>
    </div>

		<!-- Form Section -->
		<div class="form-section">
			<div class="form-card">
    <?php if (!empty($_SESSION['admin_error'])) { ?>
					<div class="error-message">
						<i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
        </div>
    <?php } ?>

				<form method="post" action="/flavor.uz/admin/products/create" enctype="multipart/form-data" class="product-form">
					<div class="form-grid">
						<!-- Basic Information -->
						<div class="form-group">
							<label class="form-label">
								<i class="bi bi-tag me-2"></i>
								Mahsulot nomi
							</label>
							<input type="text" name="name" class="form-input" placeholder="Masalan: Osh palov" required>
							<div class="form-hint">Mahsulotning to'liq nomini kiriting</div>
        </div>

						<div class="form-group">
							<label class="form-label">
								<i class="bi bi-currency-dollar me-2"></i>
								Narxi (so'm)
							</label>
							<input type="number" step="100" name="price" class="form-input" placeholder="25000" required>
							<div class="form-hint">Mahsulot narxini so'mda kiriting</div>
        </div>

						<div class="form-group">
							<label class="form-label">
								<i class="bi bi-tags me-2"></i>
								Kategoriya
							</label>
							<select name="category_id" class="form-select">
								<option value="">Kategoriya tanlang</option>
                <?php foreach (($categories ?? []) as $c) { ?>
                    <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                <?php } ?>
            </select>
							<div class="form-hint">Mahsulot kategoriyasini tanlang</div>
						</div>

						<!-- Image Upload -->
						<div class="form-group form-group-full">
							<label class="form-label">
								<i class="bi bi-image me-2"></i>
								Mahsulot rasmi
							</label>
							<div class="image-upload-section">
								<div class="upload-methods">
									<div class="upload-method">
										<div class="upload-area" id="uploadArea">
											<div class="upload-content">
												<i class="bi bi-cloud-upload"></i>
												<h4>Rasm yuklash</h4>
												<p>Faylni bu yerga sudrab tashlang yoki tanlang</p>
												<input type="file" name="image_file" accept="image/*" id="imageFile" class="file-input">
												<button type="button" class="upload-btn" onclick="document.getElementById('imageFile').click()">
													Fayl tanlash
												</button>
											</div>
										</div>
									</div>
									
									<div class="upload-divider">
										<span>yoki</span>
									</div>
									
									<div class="upload-method">
										<div class="url-input-group">
											<input type="text" name="image" class="form-input" placeholder="uploads/products/osh-palov.jpg yoki https://...">
											<div class="form-hint">Rasm URL manzilini yoki fayl yo'lini kiriting</div>
										</div>
									</div>
								</div>
								
								<div class="image-preview" id="imagePreview" style="display: none;">
									<div class="preview-content">
										<img id="previewImg" src="" alt="Preview">
										<button type="button" class="remove-image" onclick="removeImage()">
											<i class="bi bi-x"></i>
										</button>
									</div>
								</div>
							</div>
						</div>

						<!-- Description -->
						<div class="form-group form-group-full">
							<label class="form-label">
								<i class="bi bi-file-text me-2"></i>
								Tavsif
							</label>
							<textarea name="description" class="form-textarea" rows="4" placeholder="Mahsulot haqida batafsil ma'lumot..."></textarea>
							<div class="form-hint">Mahsulotning tarkibi va xususiyatlari haqida yozing</div>
						</div>

						<!-- Additional Options -->
						<div class="form-group form-group-full">
							<div class="form-options">
								<div class="option-item">
									<label class="option-label">
										<input type="checkbox" name="is_active" value="1" checked class="option-checkbox">
										<span class="option-text">
											<i class="bi bi-check-circle me-2"></i>
											Mahsulotni faol qilish
										</span>
									</label>
									<div class="option-hint">Mahsulot menyuda ko'rinadi</div>
								</div>
							</div>
        </div>
        </div>

					<!-- Form Actions -->
					<div class="form-actions">
						<button type="button" class="admin-btn admin-btn-secondary" onclick="resetForm()">
							<i class="bi bi-arrow-clockwise me-1"></i>
							Tozalash
						</button>
						<button type="submit" class="admin-btn admin-btn-primary">
							<i class="bi bi-check-lg me-1"></i>
							Mahsulot yaratish
						</button>
        </div>
    </form>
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
	max-width: 800px;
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

.admin-btn-ghost {
	background: rgba(255, 255, 255, 0.6);
	border: 1px solid rgba(0, 0, 0, 0.1);
	color: var(--muted);
}

.admin-btn-ghost:hover {
	background: rgba(255, 255, 255, 0.8);
	color: var(--text);
}

/* Form Section */
.form-section {
	animation: fadeInUp 0.6s ease-out;
}

.form-card {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	border-radius: 20px;
	padding: 32px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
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
}

/* Form Styles */
.product-form {
	display: flex;
	flex-direction: column;
	gap: 24px;
}

.form-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 24px;
}

.form-group {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.form-group-full {
	grid-column: 1 / -1;
}

.form-label {
	font-size: 14px;
	font-weight: 600;
	color: var(--text);
	display: flex;
	align-items: center;
}

.form-input,
.form-select,
.form-textarea {
	background: rgba(255, 255, 255, 0.8);
	border: 2px solid rgba(0, 0, 0, 0.1);
	border-radius: 12px;
	padding: 16px 20px;
	font-size: 16px;
	transition: all 0.3s ease;
	outline: none;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
	border-color: #667eea;
	box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
	background: rgba(255, 255, 255, 1);
}

.form-hint {
	font-size: 12px;
	color: var(--muted);
	line-height: 1.4;
}

/* Image Upload Section */
.image-upload-section {
	display: flex;
	flex-direction: column;
	gap: 24px;
}

.upload-methods {
	display: grid;
	grid-template-columns: 1fr auto 1fr;
	gap: 24px;
	align-items: center;
}

.upload-method {
	display: flex;
	flex-direction: column;
}

.upload-area {
	border: 2px dashed rgba(102, 126, 234, 0.3);
	border-radius: 16px;
	padding: 32px;
	text-align: center;
	transition: all 0.3s ease;
	cursor: pointer;
	background: rgba(102, 126, 234, 0.05);
}

.upload-area:hover {
	border-color: #667eea;
	background: rgba(102, 126, 234, 0.1);
}

.upload-area.dragover {
	border-color: #667eea;
	background: rgba(102, 126, 234, 0.15);
	transform: scale(1.02);
}

.upload-content {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 12px;
}

.upload-content i {
	font-size: 48px;
	color: #667eea;
}

.upload-content h4 {
	font-size: 18px;
	font-weight: 700;
	margin: 0;
	color: var(--text);
}

.upload-content p {
	font-size: 14px;
	color: var(--muted);
	margin: 0;
}

.file-input {
	display: none;
}

.upload-btn {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	border: none;
	border-radius: 8px;
	padding: 12px 24px;
	color: white;
	font-weight: 600;
	cursor: pointer;
	transition: all 0.3s ease;
}

.upload-btn:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.upload-divider {
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--muted);
	font-size: 14px;
	font-weight: 500;
}

.upload-divider::before,
.upload-divider::after {
	content: '';
	flex: 1;
	height: 1px;
	background: rgba(0, 0, 0, 0.1);
	margin: 0 16px;
}

.url-input-group {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

/* Image Preview */
.image-preview {
	background: rgba(255, 255, 255, 0.8);
	border: 1px solid rgba(0, 0, 0, 0.1);
	border-radius: 16px;
	padding: 24px;
	text-align: center;
}

.preview-content {
	position: relative;
	display: inline-block;
}

.preview-content img {
	max-width: 200px;
	max-height: 200px;
	border-radius: 12px;
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.remove-image {
	position: absolute;
	top: -8px;
	right: -8px;
	width: 32px;
	height: 32px;
	border-radius: 50%;
	background: #dc3545;
	border: none;
	color: white;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: all 0.3s ease;
}

.remove-image:hover {
	background: #c82333;
	transform: scale(1.1);
}

/* Form Options */
.form-options {
	display: flex;
	flex-direction: column;
	gap: 16px;
}

.option-item {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.option-label {
	display: flex;
	align-items: center;
	gap: 12px;
	cursor: pointer;
	font-weight: 500;
	color: var(--text);
}

.option-checkbox {
	width: 20px;
	height: 20px;
	border-radius: 4px;
	border: 2px solid rgba(0, 0, 0, 0.2);
	accent-color: #667eea;
}

.option-text {
	display: flex;
	align-items: center;
}

.option-hint {
	font-size: 12px;
	color: var(--muted);
	margin-left: 32px;
}

/* Form Actions */
.form-actions {
	display: flex;
	justify-content: flex-end;
	gap: 16px;
	padding-top: 24px;
	border-top: 1px solid rgba(0, 0, 0, 0.1);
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
	
	.form-card {
		padding: 24px;
	}
	
	.form-grid {
		grid-template-columns: 1fr;
		gap: 20px;
	}
	
	.upload-methods {
		grid-template-columns: 1fr;
		gap: 16px;
	}
	
	.upload-divider {
		order: 2;
	}
	
	.form-actions {
		flex-direction: column;
	}
}

/* Animation delays */
.form-group:nth-child(1) { animation-delay: 0ms; }
.form-group:nth-child(2) { animation-delay: 100ms; }
.form-group:nth-child(3) { animation-delay: 200ms; }
.form-group:nth-child(4) { animation-delay: 300ms; }
.form-group:nth-child(5) { animation-delay: 400ms; }
.form-group:nth-child(6) { animation-delay: 500ms; }
</style>

<script>
// Image upload functionality
const uploadArea = document.getElementById('uploadArea');
const imageFile = document.getElementById('imageFile');
const imagePreview = document.getElementById('imagePreview');
const previewImg = document.getElementById('previewImg');

// Drag and drop functionality
uploadArea.addEventListener('dragover', (e) => {
	e.preventDefault();
	uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', () => {
	uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', (e) => {
	e.preventDefault();
	uploadArea.classList.remove('dragover');
	
	const files = e.dataTransfer.files;
	if (files.length > 0) {
		handleFileSelect(files[0]);
	}
});

// File input change
imageFile.addEventListener('change', (e) => {
	if (e.target.files.length > 0) {
		handleFileSelect(e.target.files[0]);
	}
});

// Handle file selection
function handleFileSelect(file) {
	if (file.type.startsWith('image/')) {
		const reader = new FileReader();
		reader.onload = (e) => {
			previewImg.src = e.target.result;
			imagePreview.style.display = 'block';
		};
		reader.readAsDataURL(file);
	} else {
		alert('Iltimos, faqat rasm fayllarini tanlang!');
	}
}

// Remove image
function removeImage() {
	imagePreview.style.display = 'none';
	previewImg.src = '';
	imageFile.value = '';
}

// Reset form
function resetForm() {
	if (confirm('Formani tozalashni xohlaysizmi?')) {
		document.querySelector('.product-form').reset();
		removeImage();
	}
}

// Form validation
document.querySelector('.product-form').addEventListener('submit', function(e) {
	const name = this.querySelector('input[name="name"]').value.trim();
	const price = this.querySelector('input[name="price"]').value;
	
	if (!name) {
		e.preventDefault();
		alert('Mahsulot nomini kiriting!');
		return;
	}
	
	if (!price || price <= 0) {
		e.preventDefault();
		alert('To\'g\'ri narx kiriting!');
		return;
	}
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
document.querySelectorAll('.form-group').forEach(el => {
	el.style.animationPlayState = 'paused';
	observer.observe(el);
});
</script>