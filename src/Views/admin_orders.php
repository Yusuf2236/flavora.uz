<section class="admin-page">
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="admin-title">
                <i class="bi bi-cart3 me-2"></i>
                Buyurtmalar
            </h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="exportOrders()">
                <i class="bi bi-download me-1"></i>
                Export
            </button>
            <a class="btn btn-ghost" href="/flavor.uz/admin">
                <i class="bi bi-arrow-left me-1"></i>
                Ortga
            </a>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label">Holat bo'yicha filtrlash</label>
                    <select class="form-select" id="statusFilter" onchange="filterOrders()">
                        <option value="">Barcha holatlar</option>
                        <option value="pending">Kutilmoqda</option>
                        <option value="paid">To'langan</option>
                        <option value="preparing">Tayyorlanmoqda</option>
                        <option value="delivering">Yetkazilmoqda</option>
                        <option value="completed">Yakunlangan</option>
                        <option value="cancelled">Bekor qilingan</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Qidiruv</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Telefon, ism yoki ID bo'yicha qidiring..." onkeyup="filterOrders()">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Sana</label>
                    <input type="date" class="form-control" id="dateFilter" onchange="filterOrders()">
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list me-2"></i>
                Buyurtmalar ro'yxati (<span id="ordersCount"><?php echo count($orders ?? []); ?></span>)
            </h5>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="toggleView()">
                    <i class="bi bi-grid-3x3-gap" id="viewIcon"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($orders)) { ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="ordersTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Mijoz</th>
                                <th>Telefon</th>
                                <th>Holat</th>
                                <th>To'lov</th>
                                <th>Dostavchik</th>
                                <th>Summa</th>
                                <th>Sana</th>
                                <th>Amallar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o) { 
                                $status = (string)($o['status'] ?? 'pending');
                                $statusUz = [
                                    'pending' => "Kutilmoqda",
                                    'paid' => "To'langan",
                                    'preparing' => "Tayyorlanmoqda",
                                    'delivering' => "Yetkazilmoqda",
                                    'completed' => "Yakunlangan",
                                    'cancelled' => "Bekor qilingan",
                                ][$status] ?? $status;
                                $isPaid = in_array($status, ['paid','completed'], true);
                                $payUz = $isPaid ? "To'langan" : "To'lanmagan";
                                $courierName = $o['courier_name'] ?? '—';
                                $courierPhone = $o['courier_phone'] ?? '—';
                            ?>
                                <tr class="order-row" data-status="<?php echo $status; ?>" data-search="<?php echo strtolower(htmlspecialchars($o['customer_name'] . ' ' . $o['customer_phone'] . ' ' . $o['id'])); ?>">
                                    <td>
                                        <strong class="text-primary">#<?php echo (int)$o['id']; ?></strong>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="customer-avatar me-2">
                                                <i class="bi bi-person-circle"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($o['customer_name'] ?? '—'); ?></div>
                                                <?php if (!empty($o['customer_address'])) { ?>
                                                    <small class="text-muted"><?php echo htmlspecialchars(substr($o['customer_address'], 0, 30)) . (strlen($o['customer_address']) > 30 ? '...' : ''); ?></small>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="tel:<?php echo htmlspecialchars($o['customer_phone'] ?? ''); ?>" class="text-decoration-none">
                                            <i class="bi bi-telephone me-1"></i>
                                            <?php echo htmlspecialchars($o['customer_phone'] ?? '—'); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'paid' => 'info',
                                            'preparing' => 'primary',
                                            'delivering' => 'info',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ][$status] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass; ?>">
                                            <i class="bi bi-<?php echo $status === 'pending' ? 'clock' : ($status === 'completed' ? 'check-circle' : 'arrow-right'); ?> me-1"></i>
                                            <?php echo $statusUz; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $isPaid ? 'bg-success' : 'bg-warning'; ?>">
                                            <i class="bi bi-<?php echo $isPaid ? 'check-circle' : 'clock'; ?> me-1"></i>
                                            <?php echo $payUz; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary js-assign" 
                                                data-id="<?php echo (int)$o['id']; ?>" 
                                                data-name="<?php echo htmlspecialchars($courierName); ?>" 
                                                data-phone="<?php echo htmlspecialchars($courierPhone); ?>"
                                                title="Dostavchik biriktirish">
                                            <?php if ($courierName !== '—') { ?>
                                                <i class="bi bi-person-check me-1"></i>
                                                <?php echo htmlspecialchars($courierName); ?>
                                            <?php } else { ?>
                                                <i class="bi bi-person-plus me-1"></i>
                                                Biriktirish
                                            <?php } ?>
                                        </button>
                                    </td>
                                    <td>
                                        <strong class="text-primary"><?php echo number_format((float)$o['total'], 0, '.', ' '); ?> so'm</strong>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><?php echo date('d.m.Y', strtotime($o['created_at'])); ?></div>
                                            <div class="text-muted"><?php echo date('H:i', strtotime($o['created_at'])); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="/flavor.uz/admin/orders/detail?id=<?php echo (int)$o['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Batafsil">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="updateStatus(<?php echo (int)$o['id']; ?>, '<?php echo $status; ?>')" 
                                                    title="Holatni yangilash">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="text-center p-5">
                    <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Buyurtmalar yo'q</h5>
                    <p class="text-muted">Hali hech qanday buyurtma qabul qilinmagan</p>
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

.customer-avatar {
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

.order-row:hover {
    background-color: rgba(0,0,0,0.02);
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

<!-- Assign Courier Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus me-2"></i>
                    Dostavchik biriktirish
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="/flavor.uz/admin/orders/assign-courier" id="assignForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="assign_id" value="">
                    <div class="mb-3">
                        <label class="form-label">Dostavchik F.I.O</label>
                        <input type="text" name="courier_name" id="assign_name" class="form-control" placeholder="To'liq ism kiriting" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefon raqami</label>
                        <input type="tel" name="courier_phone" id="assign_phone" class="form-control" placeholder="+998 90 123 45 67" required>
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

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-clockwise me-2"></i>
                    Buyurtma holatini yangilash
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="/flavor.uz/admin/orders/status-update" id="statusForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="status_id" value="">
                    <div class="mb-3">
                        <label class="form-label">Yangi holat</label>
                        <select name="status" id="status_select" class="form-select" required>
                            <option value="pending">Kutilmoqda</option>
                            <option value="paid">To'langan</option>
                            <option value="preparing">Tayyorlanmoqda</option>
                            <option value="delivering">Yetkazilmoqda</option>
                            <option value="completed">Yakunlangan</option>
                            <option value="cancelled">Bekor qilingan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Yangilash
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
    // Assign courier modal
    document.addEventListener('click', function(e){
        var btn = e.target.closest('.js-assign');
        if (btn) {
            e.preventDefault();
            document.getElementById('assign_id').value = btn.getAttribute('data-id') || '';
            document.getElementById('assign_name').value = btn.getAttribute('data-name') && btn.getAttribute('data-name') !== '—' ? btn.getAttribute('data-name') : '';
            document.getElementById('assign_phone').value = btn.getAttribute('data-phone') && btn.getAttribute('data-phone') !== '—' ? btn.getAttribute('data-phone') : '';
            new bootstrap.Modal(document.getElementById('assignModal')).show();
        }
    });

    // Filter orders
    window.filterOrders = function() {
        var statusFilter = document.getElementById('statusFilter').value;
        var searchInput = document.getElementById('searchInput').value.toLowerCase();
        var dateFilter = document.getElementById('dateFilter').value;
        var rows = document.querySelectorAll('.order-row');
        var visibleCount = 0;

        rows.forEach(function(row) {
            var status = row.getAttribute('data-status');
            var search = row.getAttribute('data-search');
            var rowDate = row.querySelector('td:nth-child(8) div:first-child').textContent;
            var formattedDate = rowDate.split('.').reverse().join('-');

            var statusMatch = !statusFilter || status === statusFilter;
            var searchMatch = !searchInput || search.includes(searchInput);
            var dateMatch = !dateFilter || formattedDate === dateFilter;

            if (statusMatch && searchMatch && dateMatch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('ordersCount').textContent = visibleCount;
    };

    // Update status
    window.updateStatus = function(id, currentStatus) {
        document.getElementById('status_id').value = id;
        document.getElementById('status_select').value = currentStatus;
        new bootstrap.Modal(document.getElementById('statusModal')).show();
    };

    // Toggle view
    window.toggleView = function() {
        var table = document.getElementById('ordersTable');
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

    // Export orders
    window.exportOrders = function() {
        alert('Export funksiyasi tez orada qo\'shiladi!');
    };
})();
</script>

<style>
.customer-avatar {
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

.order-row:hover {
    background-color: rgba(0,0,0,0.02);
}

.badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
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
</section>


