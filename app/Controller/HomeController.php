<?php

namespace App\Controller;

use App\App\View;

class HomeController
{
    public function index()
    {
        View::render('Home/index', [
            'title' => 'Login Management'
        ]);
    }
}
