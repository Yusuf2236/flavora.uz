<?php

namespace Controllers;

use Core\View;

class AboutController
{
    public function index(): void
    {
        View::render('about', [
            'title' => 'Biz haqimizda - Flavor.uz'
        ]);
    }

    public function contact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /about');
            exit;
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        // Simple validation
        if (empty($name) || empty($email) || empty($message)) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Barcha maydonlarni to\'ldiring'
            ];
            header('Location: /about');
            exit;
        }

        // Here you can add email sending logic
        // For now, just show success message
        
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Xabaringiz muvaffaqiyatli yuborildi! Tez orada javob beramiz.'
        ];
        
        header('Location: /about');
        exit;
    }
}
