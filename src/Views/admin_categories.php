<section class="admin-page">
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="admin-title">
                <i class="bi bi-tags me-2"></i>
                Kategoriyalar
            </h1>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="bi bi-plus-circle me-1"></i>
                Yangi kategoriya
            </button>
            <a class="btn btn-ghost" href="/flavor.uz/admin">
                <i class="bi bi-arrow-left me-1"></i>
                Ortga
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['admin_success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if (!empty($_SESSION['admin_error'])) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-list me-2"></i>
                Kategoriyalar ro'yxati (<?php echo count($categories ?? []); ?>)
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($categories)) { ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nomi</th>
                                <th>Slug</th>
                                <th>Mahsulotlar</th>
                                <th>Yaratilgan</th>
                                <th>Amallar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $c) { ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$c['id']; ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-folder me-2 text-primary"></i>
                                            <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="text-muted"><?php echo htmlspecialchars($c['slug']); ?></code>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?php echo (int)($c['product_count'] ?? 0); ?> ta</span>
                                    </td>
                                    <td class="text-muted small">
                                        <?php echo date('d.m.Y H:i', strtotime($c['created_at'] ?? '')); ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-outline-primary" onclick="editCategory(<?php echo htmlspecialchars(json_encode($c)); ?>)" title="Tahrirlash">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="/flavor.uz/admin/products?category=<?php echo urlencode($c['slug']); ?>" class="btn btn-sm btn-outline-info" title="Mahsulotlarni ko'rish">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form method="post" action="/flavor.uz/admin/categories/delete" class="d-inline" onsubmit="return confirm('Kategoriyani o\'chirishni xohlaysizmi? Bu kategoriyadagi barcha mahsulotlar ham o\'chiriladi!')">
                                                <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit" title="O'chirish">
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
            <?php } else { ?>
                <div class="text-center p-5">
                    <i class="bi bi-folder-x display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Kategoriyalar yo'q</h5>
                    <p class="text-muted">Birinchi kategoriyani yarating</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                        <i class="bi bi-plus-circle me-2"></i>
                        Kategoriya yaratish
                    </button>
                </div>
            <?php } ?>
        </div>
    </div>
    </div>
</section>

<style>
/* Admin Page Styles */
.admin-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px 0;
}

.admin-header {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

.admin-title {
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50 !important;
    margin: 0;
    text-shadow: none;
}

.card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

.card-header h5 {
    color: #2c3e50 !important;
    font-weight: 600;
}

.table th {
    color: #495057 !important;
    font-weight: 600;
    border-color: rgba(0,0,0,0.1);
}

.table td {
    color: #495057 !important;
    border-color: rgba(0,0,0,0.05);
}

.btn {
    font-weight: 500;
    border-radius: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    box-shadow: 0 4px 15px rgba(102,126,234,0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8, #6a4190);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(102,126,234,0.4);
}

.btn-outline-primary {
    border-color: #667eea;
    color: #667eea;
}

.btn-outline-primary:hover {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
}

.btn-outline-danger {
    border-color: #dc3545;
    color: #dc3545;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-ghost {
    background: rgba(255,255,255,0.8);
    border: 1px solid rgba(0,0,0,0.1);
    color: #6c757d;
}

.btn-ghost:hover {
    background: rgba(255,255,255,0.95);
    color: #495057;
}

.badge {
    font-weight: 500;
}

.modal-content {
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}

.modal-header h5 {
    color: #2c3e50 !important;
    font-weight: 600;
}

.form-label {
    color: #495057 !important;
    font-weight: 500;
}

.form-control {
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 8px;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
}

.form-control-color {
    width: 60px;
    height: 40px;
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,0.1);
    cursor: pointer;
}

.form-control-color:hover {
    border-color: #667eea;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-page {
        padding: 10px 0;
    }
    
    .admin-header {
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .admin-title {
        font-size: 24px;
    }
}
</style>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalTitle">
                    <i class="bi bi-plus-circle me-2"></i>
                    Yangi kategoriya
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="/flavor.uz/admin/categories/create" id="categoryForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategoriya nomi</label>
                        <input type="text" name="name" class="form-control" placeholder="Masalan: Pizza" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (ixtiyoriy)</label>
                        <input type="text" name="slug" class="form-control" placeholder="pizza">
                        <div class="form-text">Agar bo'sh qoldirilsa, avtomatik yaratiladi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tavsif (ixtiyoriy)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Kategoriya haqida qisqacha ma'lumot..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rang (ixtiyoriy)</label>
                        <input type="color" name="color" class="form-control form-control-color" value="#4b72ff" title="Kategoriya rangi">
                        <div class="form-text">Kategoriya uchun rang tanlang</div>
                    </div>
                </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
                            <button type="submit" class="btn btn-primary" id="saveButton">
                                <i class="bi bi-check-circle me-1"></i>
                                <span id="saveButtonText">Saqlash</span>
                            </button>
                        </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(category) {
    document.getElementById('categoryModalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Kategoriyani tahrirlash';
    document.getElementById('categoryForm').action = '/flavor.uz/admin/categories/edit';
    document.getElementById('categoryForm').innerHTML += '<input type="hidden" name="id" value="' + category.id + '">';
    document.querySelector('input[name="name"]').value = category.name;
    document.querySelector('input[name="slug"]').value = category.slug;
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
}

// Edit category function
window.editCategory = function(category) {
    document.getElementById('categoryModalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Kategoriyani tahrirlash';
    document.getElementById('categoryForm').action = '/flavor.uz/admin/categories/edit';
    document.getElementById('saveButtonText').textContent = 'Yangilash';
    
    // Fill form with category data
    document.querySelector('input[name="name"]').value = category.name;
    document.querySelector('input[name="slug"]').value = category.slug;
    document.querySelector('textarea[name="description"]').value = category.description || '';
    document.querySelector('input[name="color"]').value = category.color || '#4b72ff';
    
    // Add hidden field for ID
    var existingId = document.querySelector('input[name="id"]');
    if (existingId) existingId.remove();
    
    var idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id';
    idInput.value = category.id;
    document.getElementById('categoryForm').appendChild(idInput);
    
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
};

// Reset form when modal is hidden
document.getElementById('categoryModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('categoryModalTitle').innerHTML = '<i class="bi bi-plus-circle me-2"></i>Yangi kategoriya';
    document.getElementById('categoryForm').action = '/flavor.uz/admin/categories/create';
    document.getElementById('saveButtonText').textContent = 'Saqlash';
    document.getElementById('categoryForm').reset();
    const hiddenInput = document.querySelector('input[name="id"]');
    if (hiddenInput) hiddenInput.remove();
});
</script>


