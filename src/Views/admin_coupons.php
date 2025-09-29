<?php $coupons = $coupons ?? []; ?>
<section class="admin-page">
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="admin-title">
                <i class="bi bi-tags me-2"></i>
                Kuponlar
            </h1>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#couponModal">
                <i class="bi bi-plus-circle me-1"></i>
                Yangi kupon
            </button>
            <a href="/flavor.uz/admin" class="btn btn-ghost">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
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

    <!-- Kuponlar ro'yxati -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list me-2"></i>
                Kuponlar ro'yxati (<span id="couponsCount"><?php echo count($coupons); ?></span>)
            </h5>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="toggleView()">
                    <i class="bi bi-grid-3x3-gap" id="viewIcon"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($coupons)) { ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="couponsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Kupon kodi</th>
                                <th>Tavsif</th>
                                <th>Chegirma</th>
                                <th>Minimal summa</th>
                                <th>Ishlatish</th>
                                <th>Holat</th>
                                <th>Amallar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($coupons as $coupon) { 
                                $isActive = (int)$coupon['is_active'] === 1;
                                $isExpired = $coupon['valid_until'] && strtotime($coupon['valid_until']) < time();
                                $isLimitReached = $coupon['usage_limit'] && (int)$coupon['used_count'] >= (int)$coupon['usage_limit'];
                            ?>
                                <tr class="coupon-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="coupon-icon me-2">
                                                <i class="bi bi-tag"></i>
                                            </div>
                                            <div>
                                                <strong class="text-primary"><?php echo htmlspecialchars($coupon['code']); ?></strong>
                                                <div class="small text-muted">
                                                    Yaratilgan: <?php echo date('d.m.Y', strtotime($coupon['created_at'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <?php if (!empty($coupon['description'])) { ?>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($coupon['description']); ?></div>
                                            <?php } else { ?>
                                                <div class="text-muted">Tavsif yo'q</div>
                                            <?php } ?>
                                            <?php if ($coupon['valid_until']) { ?>
                                                <small class="text-muted">
                                                    Tugaydi: <?php echo date('d.m.Y H:i', strtotime($coupon['valid_until'])); ?>
                                                </small>
                                            <?php } ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <?php if ($coupon['discount_type'] === 'percentage') { ?>
                                                <span class="badge bg-info">
                                                    <i class="bi bi-percent me-1"></i>
                                                    <?php echo (float)$coupon['discount_value']; ?>%
                                                </span>
                                            <?php } else { ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-currency-dollar me-1"></i>
                                                    <?php echo number_format((float)$coupon['discount_value'], 0, '.', ' '); ?> so'm
                                                </span>
                                            <?php } ?>
                                            <?php if ($coupon['max_discount_amount']) { ?>
                                                <div class="small text-muted">
                                                    Max: <?php echo number_format((float)$coupon['max_discount_amount'], 0, '.', ' '); ?> so'm
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ((float)$coupon['min_order_amount'] > 0) { ?>
                                            <strong><?php echo number_format((float)$coupon['min_order_amount'], 0, '.', ' '); ?> so'm</strong>
                                        <?php } else { ?>
                                            <span class="text-muted">—</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">
                                                <?php echo (int)$coupon['used_count']; ?>
                                                <?php if ($coupon['usage_limit']) { ?>
                                                    / <?php echo (int)$coupon['usage_limit']; ?>
                                                <?php } ?>
                                            </div>
                                            <?php if ($coupon['usage_limit']) { ?>
                                                <div class="progress" style="height: 4px;">
                                                    <div class="progress-bar <?php echo $isLimitReached ? 'bg-danger' : 'bg-primary'; ?>" 
                                                         style="width: <?php echo min(100, ((int)$coupon['used_count'] / (int)$coupon['usage_limit']) * 100); ?>%"></div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($isExpired) { ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-clock-history me-1"></i>
                                                Muddati tugagan
                                            </span>
                                        <?php } elseif ($isLimitReached) { ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Limit tugagan
                                            </span>
                                        <?php } elseif ($isActive) { ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Faol
                                            </span>
                                        <?php } else { ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-pause-circle me-1"></i>
                                                Nofaol
                                            </span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="editCoupon(<?php echo htmlspecialchars(json_encode($coupon)); ?>)" 
                                                    title="Tahrirlash">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="post" action="/flavor.uz/admin/coupons/toggle" class="d-inline" onsubmit="return confirm('Holatini almashtirasizmi?');">
                                                <input type="hidden" name="id" value="<?php echo (int)$coupon['id']; ?>">
                                                <button class="btn btn-sm <?php echo $isActive ? 'btn-outline-warning' : 'btn-outline-success'; ?>" 
                                                        type="submit" title="Aktiv/Noaktiv">
                                                    <i class="bi bi-<?php echo $isActive ? 'pause' : 'play'; ?>"></i>
                                                </button>
                                            </form>
                                            <form method="post" action="/flavor.uz/admin/coupons/delete" class="d-inline" onsubmit="return confirm('Rostdan o\'chirasizmi?');">
                                                <input type="hidden" name="id" value="<?php echo (int)$coupon['id']; ?>">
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
                    <i class="bi bi-tags display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Kuponlar yo'q</h5>
                    <p class="text-muted">Birinchi kuponni yarating</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#couponModal">
                        <i class="bi bi-plus-circle me-2"></i>
                        Kupon yaratish
                    </button>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Coupon Modal -->
    <div class="modal fade" id="couponModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="couponModalTitle">
                        <i class="bi bi-plus-circle me-2"></i>
                        Yangi kupon
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="/flavor.uz/admin/coupons/create" id="couponForm">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Kupon kodi *</label>
                                <input type="text" name="code" class="form-control" placeholder="WELCOME10" style="text-transform:uppercase" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Tavsif</label>
                                <input type="text" name="description" class="form-control" placeholder="Xush kelibsiz chegirmasi">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Chegirma turi *</label>
                                <select name="discount_type" class="form-select" required onchange="toggleDiscountType()">
                                    <option value="percentage">Foiz (%)</option>
                                    <option value="fixed">Belgilangan summa</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Chegirma qiymati *</label>
                                <div class="input-group">
                                    <input type="number" name="discount_value" class="form-control" min="0" step="0.01" placeholder="10" required>
                                    <span class="input-group-text" id="discountUnit">%</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Minimal buyurtma summasi</label>
                                <input type="number" name="min_order_amount" class="form-control" min="0" step="100" placeholder="50000">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Maksimal chegirma</label>
                                <input type="number" name="max_discount_amount" class="form-control" min="0" step="100" placeholder="20000">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Ishlatish limiti</label>
                                <input type="number" name="usage_limit" class="form-control" min="1" placeholder="100">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Holat</label>
                                <select name="is_active" class="form-select">
                                    <option value="1">Faol</option>
                                    <option value="0">Nofaol</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Boshlanish sanasi</label>
                                <input type="datetime-local" name="valid_from" class="form-control">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Tugash sanasi</label>
                                <input type="datetime-local" name="valid_until" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>
                            Saqlash
                        </button>
                    </div>
                </form>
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

.btn-outline-warning {
    border-color: #ffc107;
    color: #ffc107;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-outline-success {
    border-color: #198754;
    color: #198754;
}

.btn-outline-success:hover {
    background-color: #198754;
    border-color: #198754;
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

.coupon-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--brand), var(--brand-2));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.coupon-row:hover {
    background-color: rgba(0,0,0,0.02);
}

.progress {
    background-color: rgba(0,0,0,0.1);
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

.form-control, .form-select {
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 8px;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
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

<script>
(function(){
    // Toggle discount type
    window.toggleDiscountType = function() {
        var type = document.querySelector('select[name="discount_type"]').value;
        var unit = document.getElementById('discountUnit');
        var input = document.querySelector('input[name="discount_value"]');
        
        if (type === 'percentage') {
            unit.textContent = '%';
            input.max = 100;
            input.placeholder = '10';
        } else {
            unit.textContent = 'so\'m';
            input.removeAttribute('max');
            input.placeholder = '5000';
        }
    };

    // Edit coupon
    window.editCoupon = function(coupon) {
        document.getElementById('couponModalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Kuponni tahrirlash';
        document.getElementById('couponForm').action = '/flavor.uz/admin/coupons/edit';
        
        // Fill form with coupon data
        document.querySelector('input[name="code"]').value = coupon.code;
        document.querySelector('input[name="description"]').value = coupon.description || '';
        document.querySelector('select[name="discount_type"]').value = coupon.discount_type;
        document.querySelector('input[name="discount_value"]').value = coupon.discount_value;
        document.querySelector('input[name="min_order_amount"]').value = coupon.min_order_amount || '';
        document.querySelector('input[name="max_discount_amount"]').value = coupon.max_discount_amount || '';
        document.querySelector('input[name="usage_limit"]').value = coupon.usage_limit || '';
        document.querySelector('select[name="is_active"]').value = coupon.is_active;
        
        if (coupon.valid_from) {
            document.querySelector('input[name="valid_from"]').value = coupon.valid_from.replace(' ', 'T');
        }
        if (coupon.valid_until) {
            document.querySelector('input[name="valid_until"]').value = coupon.valid_until.replace(' ', 'T');
        }
        
        // Add hidden field for ID
        var existingId = document.querySelector('input[name="id"]');
        if (existingId) existingId.remove();
        
        var idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = coupon.id;
        document.getElementById('couponForm').appendChild(idInput);
        
        toggleDiscountType();
        new bootstrap.Modal(document.getElementById('couponModal')).show();
    };

    // Reset form when modal is hidden
    document.getElementById('couponModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('couponModalTitle').innerHTML = '<i class="bi bi-plus-circle me-2"></i>Yangi kupon';
        document.getElementById('couponForm').action = '/flavor.uz/admin/coupons/create';
        document.getElementById('couponForm').reset();
        
        var existingId = document.querySelector('input[name="id"]');
        if (existingId) existingId.remove();
        
        toggleDiscountType();
    });

    // Toggle view
    window.toggleView = function() {
        var table = document.getElementById('couponsTable');
        var icon = document.getElementById('viewIcon');
        var isCard = table.classList.contains('card-view');
        
        if (isCard) {
            table.classList.remove('card-view');
            icon.className = 'bi bi-grid-3x3-gap';
        } else {
            table.classList.add('card-view');
            icon.className = 'bi bi-list';
        }
    };
})();
</script>

<style>
.coupon-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--brand), var(--brand-2));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.coupon-row:hover {
    background-color: rgba(0,0,0,0.02);
}

.badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
}

.progress {
    background-color: rgba(0,0,0,0.1);
}

/* Card view for mobile */
@media (max-width: 768px) {
    .card-view .table {
        display: block;
    }
    .card-view .table thead {
        display: none;
    }
    .card-view .table tbody {
        display: block;
    }
    .card-view .table tbody tr {
        display: block;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
    }
    .card-view .table tbody td {
        display: block;
        border: none;
        padding: 0.25rem 0;
    }
    .card-view .table tbody td:before {
        content: attr(data-label) ": ";
        font-weight: bold;
        display: inline-block;
        width: 100px;
    }
}
</style>
