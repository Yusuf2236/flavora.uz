<?php $orders = $orders ?? []; ?>
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h-title" style="font-size:24px;margin:0">Profil</h1>
        <a href="/flavor.uz/logout" class="btn btn-ghost">Chiqish</a>
    </div>

    <div class="grid" style="grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
        <!-- Profil ma'lumotlari -->
        <div class="card" style="padding:16px">
            <h3 style="margin:0 0 12px 0;font-size:18px">Shaxsiy ma'lumotlar</h3>
            <form method="post" action="/flavor.uz/profile" style="display:grid;gap:12px">
                <input type="hidden" name="_token" value="<?php echo \Core\Csrf::token(); ?>">
                
                <label>
                    <div style="font-weight:600;margin-bottom:6px">To'liq ism</div>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
                </label>
                
                <label>
                    <div style="font-weight:600;margin-bottom:6px">Email</div>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" required>
                </label>
                
                <button class="btn btn-primary" type="submit">Ma'lumotlarni yangilash</button>
            </form>
        </div>

        <!-- Parol o'zgartirish -->
        <div class="card" style="padding:16px">
            <h3 style="margin:0 0 12px 0;font-size:18px">Parol o'zgartirish</h3>
            <form method="post" action="/flavor.uz/profile" style="display:grid;gap:12px">
                <input type="hidden" name="_token" value="<?php echo \Core\Csrf::token(); ?>">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
                
                <label>
                    <div style="font-weight:600;margin-bottom:6px">Joriy parol</div>
                    <input type="password" name="current_password" placeholder="Joriy parolingizni kiriting">
                </label>
                
                <label>
                    <div style="font-weight:600;margin-bottom:6px">Yangi parol</div>
                    <input type="password" name="new_password" placeholder="Yangi parol" minlength="6">
                </label>
                
                <label>
                    <div style="font-weight:600;margin-bottom:6px">Parolni tasdiqlang</div>
                    <input type="password" name="confirm_password" placeholder="Yangi parolni qayta kiriting" minlength="6">
                </label>
                
                <button class="btn btn-secondary" type="submit">Parolni o'zgartirish</button>
            </form>
        </div>
    </div>

    <!-- Buyurtmalar tarixi -->
    <div class="card" style="padding:16px">
        <h3 style="margin:0 0 16px 0;font-size:18px">Buyurtmalar tarixi</h3>
        <?php if (!empty($orders)) { ?>
            <div class="d-grid" style="gap:12px">
                <?php foreach ($orders as $order) { ?>
                    <div class="d-flex justify-content-between align-items-center" style="border:1px solid rgba(0,0,0,0.06);border-radius:8px;padding:12px">
                        <div>
                            <div style="font-weight:600;margin-bottom:4px">Buyurtma #<?php echo (int)$order['id']; ?></div>
                            <div style="color:#5c6474;font-size:14px">
                                <?php echo (int)$order['item_count']; ?> ta mahsulot • 
                                <?php echo number_format((float)$order['total'], 0, ',', ' '); ?> so'm
                            </div>
                            <div style="color:#5c6474;font-size:14px">
                                <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center" style="gap:12px">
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
                            <a href="/flavor.uz/orders/<?php echo (int)$order['id']; ?>" class="btn btn-ghost btn-sm">Batafsil</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="p-2" style="text-align:center;color:#5c6474">Hali buyurtmalar yo'q</div>
        <?php } ?>
    </div>
</section>
