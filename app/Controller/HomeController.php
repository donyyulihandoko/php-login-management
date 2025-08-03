<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;
use App\Service\SessionService;

class HomeController
{
    private SessionService $sessionService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
    }
    public function index()
    {
        $user = $this->sessionService->current();
        if ($user == null) {
            View::render('Home/index', [
                'title' => 'Login Management'
            ]);
        } else {
            View::render('Home/dashboard', [
                'title' => 'Dashboard',
                'user' => [
                    'name' => $user->name
                ]
            ]);
        }
    }
}
