<?php $p = $product ?? null; if (!$p) { ?><div class="card p-3">Mahsulot topilmadi</div><?php return; } ?>
<section class="card p-3" style="max-width:720px;margin:20px auto">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h1 class="h-title" style="font-size:22px;margin:0">Mahsulotni tahrirlash</h1>
        <a class="btn btn-ghost" href="/flavor.uz/admin/products">Ortga</a>
    </div>
    <?php if (!empty($_SESSION['admin_error'])) { ?>
        <div class="card" style="padding:8px;background:#ffe5e5;color:#a10000;margin-bottom:10px">
            <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
        </div>
    <?php } ?>
    <form method="post" action="/flavor.uz/admin/products/edit" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
        <div class="mb-2">
            <label>Nomi</label>
            <input type="text" name="name" required value="<?php echo htmlspecialchars($p['name']); ?>">
        </div>
        <div class="mb-2">
            <label>Narxi (so'm)</label>
            <input type="number" step="100" name="price" required value="<?php echo (float)$p['price']; ?>">
        </div>
        <div class="mb-2">
            <label>Kategoriya</label>
            <select name="category_id">
                <option value="">—</option>
                <?php foreach (($categories ?? []) as $c) { $sel = ((int)$p['category_id'] === (int)$c['id']) ? 'selected' : ''; ?>
                    <option value="<?php echo (int)$c['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-2">
            <label>Rasm</label>
            <div class="d-flex gap-2 align-items-center">
                <div style="width:96px;height:72px;background:#eee;overflow:hidden;border-radius:8px">
                    <?php if (!empty($p['image'])) { ?>
                        <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="img" style="width:100%;height:100%;object-fit:cover">
                    <?php } ?>
                </div>
                <div style="flex:1">
                    <input type="file" name="image_file" accept="image/*">
                    <div class="text-muted" style="font-size:12px">Yoki URL/yo'l kiriting</div>
                    <input type="text" name="image" value="<?php echo htmlspecialchars($p['image'] ?? ''); ?>">
                </div>
            </div>
        </div>
        <div class="mb-2">
            <label>Tavsif</label>
            <textarea name="description" rows="4"><?php echo htmlspecialchars($p['description'] ?? ''); ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Saqlash</button>
    </form>
</section>


