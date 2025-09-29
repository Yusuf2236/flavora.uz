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
}
