# Flavor.uz - Deployment Guide

## 🚀 Production ga chiqarish uchun qadamlar

### 1. **Hosting va Domain**
- Domain sotib oling (masalan: flavor.uz)
- Hosting xizmatini tanlang (PHP 8+, MySQL, Apache/Nginx)

### 2. **Fayllarni yuklash**
```bash
# Barcha fayllarni serverga yuklash
C:\xampp1\htdocs\flavor.uz\ → server/public_html/
```

### 3. **Ma'lumotlar bazasini sozlash**
```sql
-- Serverda yangi ma'lumotlar bazasi yaratish
CREATE DATABASE flavor_uz;
-- Import qilish
mysql -u username -p flavor_uz < database/migrations/001_initial.sql
```

### 4. **Konfiguratsiya fayllarini sozlash**
```bash
# Production config fayllarini ko'chirish
cp config/database.production.php config/database.php
cp config/app.production.php config/app.php
```

### 5. **Fayl ruxsatlarini sozlash**
```bash
chmod 755 public/
chmod 777 public/uploads/
chmod 644 public/.htaccess
```

### 6. **SSL sertifikatini o'rnatish**
```bash
# Let's Encrypt (bepul)
certbot --apache -d flavor.uz
```

### 7. **DNS sozlamalari**
```
A Record: flavor.uz → server IP
CNAME: www → flavor.uz
```

## 📁 **Kerakli fayllar**

### **Asosiy fayllar:**
- ✅ `public/index.php` - Entry point
- ✅ `public/.htaccess` - URL rewriting
- ✅ `src/` - PHP kodlar
- ✅ `config/` - Konfiguratsiya
- ✅ `resources/` - Til fayllari

### **Assets:**
- ✅ `public/assets/style.css` - CSS stillar
- ✅ `public/assets/logo.svg` - Logo
- ✅ `public/favicon.svg` - Favicon
- ✅ `public/uploads/` - Rasm fayllar

## 🔧 **Production sozlamalari**

### **Database:**
```php
// config/database.php
'host' => 'localhost',
'database' => 'flavor_uz',
'username' => 'your_username',
'password' => 'your_password',
```

### **App:**
```php
// config/app.php
'base_url' => '', // Production da bo'sh
'env' => 'production',
'admin' => [
    'email' => 'admin@flavor.uz',
    'password' => 'secure_password',
],
```

## 🛡️ **Xavfsizlik**

### **Parollar:**
- Admin parolini o'zgartiring
- Database parolini kuchli qiling
- FTP parolini xavfsiz saqlang

### **Fayl ruxsatlari:**
- `config/` papkasini 755 qiling
- `public/uploads/` ni 777 qiling
- `.htaccess` ni 644 qiling

## 📊 **Monitoring**

### **Google Analytics:**
```html
<!-- layout.php ga qo'shing -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
```

### **Search Console:**
- Google Search Console ga saytni qo'shing
- Sitemap yuklang

## 🔄 **Yangilash**

### **Kodlarni yangilash:**
```bash
# FTP orqali
# File Manager orqali
# Git orqali (agar sozlagan bo'lsangiz)
```

### **Backup:**
```bash
# Ma'lumotlar bazasi
mysqldump -u username -p flavor_uz > backup.sql
# Fayllar
tar -czf backup.tar.gz public_html/
```

## 📞 **Qo'llab-quvvatlash**

### **Xatoliklar:**
- Error loglarni tekshiring
- PHP error reporting yoqing
- Database ulanishini tekshiring

### **Performance:**
- Cache sozlamalarini yoqing
- Rasm optimizatsiyasini qiling
- CDN ishlatishni ko'ring

## ✅ **Tekshirish ro'yxati**

- [ ] Barcha sahifalar ishlaydi
- [ ] Ma'lumotlar bazasi ulangan
- [ ] Rasm yuklash ishlaydi
- [ ] Email yuborish ishlaydi
- [ ] Admin panel ishlaydi
- [ ] SSL sertifikati o'rnatilgan
- [ ] Mobile responsive
- [ ] SEO meta taglar
- [ ] Google Analytics
- [ ] Backup tizimi

## 🎯 **Tavsiya etilgan hosting**

### **O'zbekiston:**
- UzHosting.uz
- Hostinger.uz
- TimeWeb

### **Xalqaro:**
- DigitalOcean
- AWS
- Vultr

## 💰 **Taxminiy xarajatlar**

- Domain: $10-15/yil
- Hosting: $3-10/oy
- SSL: Bepul (Let's Encrypt)
- **Jami: $50-150/yil**
