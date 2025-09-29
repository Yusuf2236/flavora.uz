# Flavor.uz

Oddiy PHP + MySQL asosidagi onlayn restoran start loyihasi (frameworksiz).

## Talablar
- PHP 8+
- MySQL/MariaDB
- Apache (mod_rewrite yoqilgan), XAMPP tavsiya etiladi

## Tez start (XAMPP)
1. Loyihani `htdocs` ichida `flavor.uz` papkasiga joylashtiring.
2. MySQLda `flavor` nomli baza yarating.
3. `config/database.example.php` faylini `config/database.php` ga ko'chirib, kirish ma'lumotlarini to'ldiring.
4. `database/migrations/001_initial.sql` ni bazaga import qiling.
5. Brauzerda `http://localhost/flavor.uz/` manziliga boring.

## Tuzilma
- `public/` – web root (`index.php`, `.htaccess`, `assets/`)
- `src/` – PHP manba kodi (Core, Controllers, Views)
- `config/` – konfiguratsiya fayllari
- `database/migrations/` – SQL migratsiyalar

## Qisqa izoh
- Minimal autoloader `public/index.php` da.
- Oddiy marshrutlash `src/Core/Router.php` da.
