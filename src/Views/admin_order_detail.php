<?php $order = $order ?? []; $items = $items ?? []; ?>
<section>
    <div style="position:sticky;top:8px;z-index:5;margin-bottom:8px">
        <a href="/flavor.uz/admin/orders" class="btn btn-ghost">Orqaga qaytish</a>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h-title" style="font-size:24px;margin:0">Buyurtma #<?php echo (int)$order['id']; ?></h1>
        <div class="d-flex" style="gap:8px">
            <span class="badge badge-<?php 
                $status = $order['status'] ?? 'pending';
                echo match($status) {
                    'pending' => 'warning',
                    'paid' => 'info', 
                    'preparing' => 'primary',
                    'delivering' => 'success',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'secondary'
                };
            ?>"><?php echo htmlspecialchars(ucfirst($order['status'] ?? 'pending')); ?></span>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
        <!-- Buyurtma ma'lumotlari -->
        <div class="card" style="padding:16px">
            <h3 style="margin:0 0 12px 0;font-size:18px">Buyurtma ma'lumotlari</h3>
            <div class="d-grid" style="gap:8px">
                <div><strong>ID:</strong> #<?php echo (int)$order['id']; ?></div>
                <div><strong>Holat:</strong> <?php echo htmlspecialchars(ucfirst($order['status'] ?? 'pending')); ?></div>
                <div><strong>Telefon:</strong> <?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?></div>
                <div><strong>Manzil:</strong> <?php echo htmlspecialchars($order['customer_address'] ?? ''); ?></div>
                <div><strong>Jami summa:</strong> <?php echo number_format((float)($order['total'] ?? 0), 0, ',', ' '); ?> so'm</div>
                <div><strong>Vaqt:</strong> <?php echo date('d.m.Y H:i', strtotime($order['created_at'] ?? 'now')); ?></div>
                <?php if (!empty($order['courier_name'])) { ?>
                <div><strong>Kuryer:</strong> <?php echo htmlspecialchars($order['courier_name']); ?></div>
                <?php } ?>
                <?php if (!empty($order['courier_phone'])) { ?>
                <div><strong>Kuryer telefon:</strong> <?php echo htmlspecialchars($order['courier_phone']); ?></div>
                <?php } ?>
            </div>
        </div>

        <!-- Holat yangilash -->
        <div class="card" style="padding:16px">
            <h3 style="margin:0 0 12px 0;font-size:18px">Holat yangilash</h3>
            <form method="post" action="/flavor.uz/admin/orders/status-update" style="display:grid;gap:12px">
                <input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
                <label>
                    <div style="font-weight:600;margin-bottom:6px">Yangi holat</div>
                    <select name="status" required>
                        <option value="pending" <?php echo ($order['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Kutilmoqda</option>
                        <option value="paid" <?php echo ($order['status'] ?? '') === 'paid' ? 'selected' : ''; ?>>To'langan</option>
                        <option value="preparing" <?php echo ($order['status'] ?? '') === 'preparing' ? 'selected' : ''; ?>>Tayyorlanmoqda</option>
                        <option value="delivering" <?php echo ($order['status'] ?? '') === 'delivering' ? 'selected' : ''; ?>>Yetkazilmoqda</option>
                        <option value="completed" <?php echo ($order['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Yakunlangan</option>
                        <option value="cancelled" <?php echo ($order['status'] ?? '') === 'cancelled' ? 'selected' : ''; ?>>Bekor qilingan</option>
                    </select>
                </label>
                <button class="btn btn-primary" type="submit">Yangilash</button>
            </form>

            <!-- Kuryer tayinlash -->
            <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(0,0,0,0.1)">
                <h4 style="margin:0 0 12px 0;font-size:16px">Kuryer tayinlash</h4>
                <form method="post" action="/flavor.uz/admin/orders/assign-courier" style="display:grid;gap:12px">
                    <input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
                    <label>
                        <div style="font-weight:600;margin-bottom:6px">Kuryer ismi</div>
                        <input type="text" name="courier_name" value="<?php echo htmlspecialchars($order['courier_name'] ?? ''); ?>" placeholder="Kuryer ismi">
                    </label>
                    <label>
                        <div style="font-weight:600;margin-bottom:6px">Kuryer telefon</div>
                        <input type="tel" name="courier_phone" value="<?php echo htmlspecialchars($order['courier_phone'] ?? ''); ?>" placeholder="+998901234567">
                    </label>
                    <button class="btn btn-secondary" type="submit">Kuryer tayinlash</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mahsulotlar ro'yxati -->
    <div class="card" style="padding:16px">
        <h3 style="margin:0 0 16px 0;font-size:18px">Buyurtma mahsulotlari</h3>
        <?php if (!empty($items)) { ?>
            <div class="d-grid" style="gap:12px">
                <?php foreach ($items as $item) { ?>
                    <div class="d-flex align-items-center" style="border:1px solid rgba(0,0,0,0.06);border-radius:8px;padding:12px;gap:12px">
                        <div style="width:60px;height:60px;background:#eef1ff;border-radius:6px;overflow:hidden;border:1px solid rgba(0,0,0,0.06)">
                            <?php if (!empty($item['product_image'])) { 
                                $img = $item['product_image'];
                                if (strpos($img, 'http') !== 0 && strpos($img, '/flavor.uz/') !== 0 && strpos($img, 'uploads/') === 0) {
                                    $img = '/flavor.uz/' . $img;
                                }
                            ?>
                                <img src="<?php echo htmlspecialchars($img); ?>" style="width:100%;height:100%;object-fit:cover">
                            <?php } ?>
                        </div>
                        <div style="flex:1">
                            <div style="font-weight:600;margin-bottom:4px"><?php echo htmlspecialchars($item['product_name'] ?? 'Noma\'lum mahsulot'); ?></div>
                            <div style="color:#5c6474;font-size:14px">Miqdor: <?php echo (int)$item['quantity']; ?> ta</div>
                        </div>
                        <div style="text-align:right">
                            <div style="font-weight:600"><?php echo number_format((float)$item['price'], 0, ',', ' '); ?> so'm</div>
                            <div style="color:#5c6474;font-size:14px">Jami: <?php echo number_format((float)$item['price'] * (int)$item['quantity'], 0, ',', ' '); ?> so'm</div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="p-2" style="text-align:center;color:#5c6474">Mahsulotlar topilmadi</div>
        <?php } ?>
    </div>
</section>
