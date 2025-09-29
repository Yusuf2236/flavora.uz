<section class="container" style="max-width:400px;margin:40px auto">
    <div class="card" style="padding:24px">
        <h1 class="h-title" style="text-align:center;margin-bottom:24px">Ro'yxatdan o'tish</h1>
        
        <?php if (!empty($_SESSION['error'])) { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php } ?>
        
        <form method="post" action="/flavor.uz/register" style="display:grid;gap:16px">
            <input type="hidden" name="_token" value="<?php echo \Core\Csrf::token(); ?>">
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">To'liq ism</div>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </label>
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">Email</div>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </label>
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">Parol</div>
                <input type="password" name="password" required minlength="6">
            </label>
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">Parolni tasdiqlang</div>
                <input type="password" name="confirm_password" required minlength="6">
            </label>
            
            <button class="btn btn-primary" type="submit">Ro'yxatdan o'tish</button>
        </form>
        
        <div style="text-align:center;margin-top:16px">
            <a href="/flavor.uz/login" style="color:#5c6474">Allaqachon hisobingiz bormi? Tizimga kiring</a>
        </div>
    </div>
</section>
