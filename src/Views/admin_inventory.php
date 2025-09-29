<?php $products = $products ?? []; $currentFilter = $currentFilter ?? 'all'; $currentSearch = $currentSearch ?? ''; ?>
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h-title" style="font-size:24px;margin:0">Zaxira boshqaruvi</h1>
        <div class="d-flex" style="gap:8px">
            <a href="/flavor.uz/admin/products" class="btn btn-ghost">Mahsulotlar</a>
            <a href="/flavor.uz/admin" class="btn btn-ghost">Dashboard</a>
        </div>
    </div>

    <!-- Filter va qidiruv -->
    <div class="card" style="padding:16px;margin-bottom:20px">
        <form method="get" action="/flavor.uz/admin/inventory" style="display:grid;grid-template-columns:1fr 1fr auto;gap:12px;align-items:end">
            <label>
                <div style="font-weight:600;margin-bottom:6px">Filtr</div>
                <select name="filter">
                    <option value="all" <?php echo $currentFilter === 'all' ? 'selected' : ''; ?>>Barchasi</option>
                    <option value="low_stock" <?php echo $currentFilter === 'low_stock' ? 'selected' : ''; ?>>Kam zaxira</option>
                    <option value="out_of_stock" <?php echo $currentFilter === 'out_of_stock' ? 'selected' : ''; ?>>Zaxira tugagan</option>
                    <option value="in_stock" <?php echo $currentFilter === 'in_stock' ? 'selected' : ''; ?>>Zaxira bor</option>
                </select>
            </label>
            <label>
                <div style="font-weight:600;margin-bottom:6px">Qidiruv</div>
                <input type="text" name="search" value="<?php echo htmlspecialchars($currentSearch); ?>" placeholder="Mahsulot yoki kategoriya nomi">
            </label>
            <button class="btn btn-primary" type="submit">Qidirish</button>
        </form>
    </div>

    <!-- Zaxira statistikasi -->
    <div class="grid" style="grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:20px">
        <?php
        $totalProducts = count($products);
        $lowStock = array_filter($products, fn($p) => $p['stock_quantity'] <= $p['low_stock_threshold'] && $p['stock_quantity'] > 0);
        $outOfStock = array_filter($products, fn($p) => $p['stock_quantity'] == 0);
        $inStock = array_filter($products, fn($p) => $p['stock_quantity'] > $p['low_stock_threshold']);
        ?>
        <div class="card" style="padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:bold;color:#2563eb"><?php echo $totalProducts; ?></div>
            <div style="color:#5c6474">Jami mahsulotlar</div>
        </div>
        <div class="card" style="padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:bold;color:#dc2626"><?php echo count($outOfStock); ?></div>
            <div style="color:#5c6474">Zaxira tugagan</div>
        </div>
        <div class="card" style="padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:bold;color:#ea580c"><?php echo count($lowStock); ?></div>
            <div style="color:#5c6474">Kam zaxira</div>
        </div>
        <div class="card" style="padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:bold;color:#16a34a"><?php echo count($inStock); ?></div>
            <div style="color:#5c6474">Zaxira bor</div>
        </div>
    </div>

    <!-- Mahsulotlar ro'yxati -->
    <?php if (!empty($products)) { ?>
    <form method="post" action="/flavor.uz/admin/inventory/bulk-update" class="card" style="padding:16px">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 style="margin:0;font-size:18px">Mahsulotlar zaxirasi</h3>
            <button class="btn btn-primary" type="submit">Barchasini yangilash</button>
        </div>
        
        <div class="d-grid" style="gap:12px">
            <?php foreach ($products as $product) { ?>
                <div class="d-grid" style="grid-template-columns:1fr 120px 100px 100px 80px;gap:12px;align-items:center;border:1px solid rgba(0,0,0,0.06);border-radius:8px;padding:12px">
                    <div>
                        <div style="font-weight:600;margin-bottom:4px"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div style="color:#5c6474;font-size:14px">
                            <?php echo htmlspecialchars($product['category_name'] ?? 'Kategoriya yo\'q'); ?> • 
                            <?php echo number_format((float)$product['price'], 0, ',', ' '); ?> so'm
                        </div>
                    </div>
                    
                    <div>
                        <input type="hidden" name="id[]" value="<?php echo (int)$product['id']; ?>">
                        <label style="display:block;margin-bottom:4px;font-size:12px;font-weight:600">Zaxira</label>
                        <input type="number" name="stock_quantity[]" value="<?php echo (int)$product['stock_quantity']; ?>" min="0" style="width:100%">
                    </div>
                    
                    <div>
                        <label style="display:block;margin-bottom:4px;font-size:12px;font-weight:600">Kam zaxira</label>
                        <input type="number" name="low_stock_threshold[]" value="<?php echo (int)$product['low_stock_threshold']; ?>" min="0" style="width:100%">
                    </div>
                    
                    <div style="text-align:center">
                        <?php
                        $stock = (int)$product['stock_quantity'];
                        $threshold = (int)$product['low_stock_threshold'];
                        $status = 'success';
                        $statusText = 'Zaxira bor';
                        
                        if ($stock == 0) {
                            $status = 'danger';
                            $statusText = 'Tugagan';
                        } elseif ($stock <= $threshold) {
                            $status = 'warning';
                            $statusText = 'Kam zaxira';
                        }
                        ?>
                        <span class="badge badge-<?php echo $status; ?>"><?php echo $statusText; ?></span>
                    </div>
                    
                    <div>
                        <a href="/flavor.uz/admin/products/edit?id=<?php echo (int)$product['id']; ?>" class="btn btn-ghost btn-sm">Tahrirlash</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </form>
    <?php } else { ?>
        <div class="card" style="padding:24px;text-align:center">
            <div style="color:#5c6474">Mahsulotlar topilmadi</div>
        </div>
    <?php } ?>
</section>
