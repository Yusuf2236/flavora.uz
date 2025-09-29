<?php

namespace Controllers;

use Core\View;
use Core\DB;
use Core\Csrf;

class UserController
{
    public function registerForm(): void
    {
        if ($this->isLoggedIn()) {
            header('Location: /flavor.uz/');
            return;
        }
        View::render('user_register', ['title' => 'Ro\'yxatdan o\'tish']);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/register');
            return;
        }

        if (!Csrf::check($_POST['_token'] ?? null)) {
            $_SESSION['error'] = 'Xavfsizlik xatosi';
            header('Location: /flavor.uz/register');
            return;
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        // Validation
        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['error'] = 'Barcha maydonlar to\'ldirilishi shart';
            header('Location: /flavor.uz/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Noto\'g\'ri email manzil';
            header('Location: /flavor.uz/register');
            return;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Parol kamida 6 ta belgi bo\'lishi kerak';
            header('Location: /flavor.uz/register');
            return;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'Parollar mos kelmaydi';
            header('Location: /flavor.uz/register');
            return;
        }

        $pdo = DB::pdo();
        try {
            // Check if email already exists
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'Bu email allaqachon ro\'yxatdan o\'tgan';
                header('Location: /flavor.uz/register');
                return;
            }

            // Create user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':role' => 'customer'
            ]);

            $_SESSION['success'] = 'Muvaffaqiyatli ro\'yxatdan o\'tdingiz. Endi tizimga kiring.';
            header('Location: /flavor.uz/login');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Xatolik: ' . $e->getMessage();
            header('Location: /flavor.uz/register');
        }
    }

    public function loginForm(): void
    {
        if ($this->isLoggedIn()) {
            header('Location: /flavor.uz/');
            return;
        }
        View::render('user_login', ['title' => 'Tizimga kirish']);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/login');
            return;
        }

        if (!Csrf::check($_POST['_token'] ?? null)) {
            $_SESSION['error'] = 'Xavfsizlik xatosi';
            header('Location: /flavor.uz/login');
            return;
        }

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Email va parol kiritilishi shart';
            header('Location: /flavor.uz/login');
            return;
        }

        $pdo = DB::pdo();
        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            $_SESSION['success'] = 'Xush kelibsiz, ' . $user['name'] . '!';
            header('Location: /flavor.uz/');
        } else {
            $_SESSION['error'] = 'Noto\'g\'ri email yoki parol';
            header('Location: /flavor.uz/login');
        }
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
        $_SESSION['success'] = 'Tizimdan chiqdingiz';
        header('Location: /flavor.uz/');
    }

    public function profile(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: /flavor.uz/login');
            return;
        }

        $pdo = DB::pdo();
        $userId = (int)$_SESSION['user_id'];
        
        // Get user orders
        $stmt = $pdo->prepare('
            SELECT o.*, 
                   (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
            FROM orders o 
            WHERE o.user_id = :user_id 
            ORDER BY o.id DESC 
            LIMIT 20
        ');
        $stmt->execute([':user_id' => $userId]);
        $orders = $stmt->fetchAll();

        View::render('user_profile', [
            'title' => 'Profil',
            'orders' => $orders
        ]);
    }

    public function updateProfile(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: /flavor.uz/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /flavor.uz/profile');
            return;
        }

        if (!Csrf::check($_POST['_token'] ?? null)) {
            $_SESSION['error'] = 'Xavfsizlik xatosi';
            header('Location: /flavor.uz/profile');
            return;
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if ($name === '' || $email === '') {
            $_SESSION['error'] = 'Ism va email kiritilishi shart';
            header('Location: /flavor.uz/profile');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Noto\'g\'ri email manzil';
            header('Location: /flavor.uz/profile');
            return;
        }

        $pdo = DB::pdo();
        $userId = (int)$_SESSION['user_id'];

        try {
            // Check if email is already used by another user
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
            $stmt->execute([':email' => $email, ':id' => $userId]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'Bu email allaqachon ishlatilgan';
                header('Location: /flavor.uz/profile');
                return;
            }

            // Update basic info
            $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
            $stmt->execute([':name' => $name, ':email' => $email, ':id' => $userId]);

            // Update password if provided
            if ($newPassword !== '') {
                if (strlen($newPassword) < 6) {
                    $_SESSION['error'] = 'Yangi parol kamida 6 ta belgi bo\'lishi kerak';
                    header('Location: /flavor.uz/profile');
                    return;
                }

                if ($newPassword !== $confirmPassword) {
                    $_SESSION['error'] = 'Yangi parollar mos kelmaydi';
                    header('Location: /flavor.uz/profile');
                    return;
                }

                // Verify current password
                $stmt = $pdo->prepare('SELECT password FROM users WHERE id = :id');
                $stmt->execute([':id' => $userId]);
                $user = $stmt->fetch();

                if (!$user || !password_verify($currentPassword, $user['password'])) {
                    $_SESSION['error'] = 'Joriy parol noto\'g\'ri';
                    header('Location: /flavor.uz/profile');
                    return;
                }

                // Update password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
                $stmt->execute([':password' => $hashedPassword, ':id' => $userId]);
            }

            // Update session
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            $_SESSION['success'] = 'Profil muvaffaqiyatli yangilandi';
            header('Location: /flavor.uz/profile');
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Xatolik: ' . $e->getMessage();
            header('Location: /flavor.uz/profile');
        }
    }

    private function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
    }
}
