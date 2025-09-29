<?php $cid = (int)($activeCid ?? 0); ?>
<section>
    <div style="position:sticky;top:8px;z-index:5;margin-bottom:8px">
        <a href="/flavor.uz/admin/products" class="btn btn-ghost">Orqaga qaytish</a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h1 class="h-title" style="font-size:24px;margin:0">Mahsulotlarni tahrirlash (kategoriya bo'yicha)</h1>
        <a href="/flavor.uz/admin/products" class="btn btn-ghost">Orqaga qaytish</a>
    </div>
    <form class="card" method="get" action="/flavor.uz/admin/products/bulk" style="padding:12px">
        <label>
            <div style="font-weight:600;margin-bottom:6px">Kategoriya tanlang</div>
            <select name="category_id">
                <option value="">— Tanlang —</option>
                <?php foreach (($categories ?? []) as $c) { $sel = $cid === (int)$c['id'] ? 'selected' : ''; ?>
                    <option value="<?php echo (int)$c['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                <?php } ?>
            </select>
        </label>
        <div style="margin-top:10px">
            <button class="btn btn-primary" type="submit">Ochish</button>
            <?php if ($cid) { ?><a class="btn btn-ghost" href="/flavor.uz/admin/products/create">Yangi mahsulot</a><?php } ?>
            <a class="btn btn-ghost" href="/flavor.uz/admin/products">Orqaga qaytish</a>
        </div>
    </form>

    <?php if ($cid) { $catName = ''; foreach(($categories??[]) as $c){ if((int)$c['id']===$cid){ $catName = (string)$c['name']; break; } } ?>
    <div class="d-flex justify-content-between align-items-center" style="margin:10px 0 8px">
        <div style="font-weight:700">Kategoriya: <?php echo htmlspecialchars($catName ?: '#'.$cid); ?></div>
        <div style="color:#5c6474">Mahsulotlar soni: <?php echo (int)count($products ?? []); ?></div>
    </div>
    <?php } ?>

    <?php if (!empty($products)) { ?>
    <form class="card" method="post" action="/flavor.uz/admin/products/bulk" enctype="multipart/form-data" style="padding:12px;display:grid;gap:12px">
        <input type="hidden" name="category_id" value="<?php echo $cid; ?>">
        <?php foreach ($products as $i => $p) { $pid=(int)$p['id']; $img=$p['image']??''; if($img!=='' && strpos($img,'http')!==0 && strpos($img,'/flavor.uz/')!==0 && strpos($img,'uploads/')===0){$img='/flavor.uz/'.$img;} if($img===''){ $img='https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=640&auto=format&fit=crop'; } ?>
            <div class="d-grid" style="grid-template-columns:72px 1fr 1fr 120px;gap:10px;align-items:center;border:1px solid rgba(0,0,0,0.06);border-radius:12px;padding:10px">
                <div style="width:72px;height:54px;background:#eef1ff;border-radius:8px;overflow:hidden;border:1px solid rgba(0,0,0,0.06)">
                    <?php if ($img!=='') { ?><img src="<?php echo htmlspecialchars($img); ?>" style="width:100%;height:100%;object-fit:cover"><?php } ?>
                </div>
                <div>
                    <input type="hidden" name="id[]" value="<?php echo $pid; ?>">
                    <label style="display:block;margin-bottom:6px">Nomi
                        <input type="text" name="name[]" value="<?php echo htmlspecialchars($p['name']); ?>">
                    </label>
                    <label style="display:block">Tavsif
                        <textarea name="description[]" rows="2"><?php echo htmlspecialchars($p['description'] ?? ''); ?></textarea>
                    </label>
                </div>
                <div>
                    <label style="display:block;margin-bottom:6px">Rasm yuklash
                        <input type="file" name="image_file[]" accept="image/*">
                    </label>
                    <label style="display:block">URL/yo'l
                        <input type="text" name="image[]" value="<?php echo htmlspecialchars($p['image'] ?? ''); ?>">
                    </label>
                </div>
                <div>
                    <label>Narx
                        <input type="number" step="100" name="price[]" value="<?php echo (float)$p['price']; ?>">
                    </label>
                </div>
            </div>
        <?php } ?>
        <div class="d-flex" style="gap:8px">
            <button class="btn btn-primary" type="submit">Barchasini saqlash</button>
            <a class="btn btn-ghost" href="/flavor.uz/admin/products">Orqaga qaytish</a>
        </div>
    </form>
    <?php } else if ($cid) { ?>
        <div class="card" style="padding:12px">
            <div class="p-2">Bu kategoriyada mahsulotlar yo'q. <a class="btn btn-ghost" href="/flavor.uz/admin/products/create">Yangi mahsulot qo'shish</a></div>
        </div>
    <?php } ?>
</section>


