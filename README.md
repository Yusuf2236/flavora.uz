# Flavor.uz

[![Deploy](https://github.com/Yusuf2236/flavora.uz/actions/workflows/deploy.yml/badge.svg)](https://github.com/Yusuf2236/flavora.uz/actions/workflows/deploy.yml)
![PHP](https://img.shields.io/badge/PHP-8+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/DB-MySQL-4479A1?logo=mysql&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)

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
