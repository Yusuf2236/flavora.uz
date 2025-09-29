<section class="container" style="max-width:400px;margin:40px auto">
    <div class="card" style="padding:24px">
        <h1 class="h-title" style="text-align:center;margin-bottom:24px">Tizimga kirish</h1>
        
        <?php if (!empty($_SESSION['error'])) { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php } ?>
        
        <?php if (!empty($_SESSION['success'])) { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php } ?>
        
        <form method="post" action="/flavor.uz/login" style="display:grid;gap:16px">
            <input type="hidden" name="_token" value="<?php echo \Core\Csrf::token(); ?>">
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">Email</div>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </label>
            
            <label>
                <div style="font-weight:600;margin-bottom:6px">Parol</div>
                <input type="password" name="password" required>
            </label>
            
            <button class="btn btn-primary" type="submit">Kirish</button>
        </form>
        
        <div style="text-align:center;margin-top:16px">
            <a href="/flavor.uz/register" style="color:#5c6474">Hisobingiz yo'qmi? Ro'yxatdan o'ting</a>
        </div>
    </div>
</section>
