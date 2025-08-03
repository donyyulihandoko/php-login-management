<?php

namespace App\Controller;

use App\App\View;
use App\Repository\UserRepository;
use App\Service\UserServices;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Model\UserLoginRequest;
use App\Model\UserRegisterRequest;

class UserController
{
    private UserServices $userServices;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $this->userServices = new UserServices($userRepository);
    }

    public function register()
    {
        View::render('User/register', [
            'title' => 'Halaman Register',
        ]);
    }

    public function postRegister()
    {
        $request = new UserRegisterRequest;
        $request->id = $_POST['id'];
        $request->name = $_POST['name'];
        $request->password = $_POST['password'];

        try {
            $this->userServices->register($request);
            View::redirect('/users/login');
        } catch (ValidationException $exception) {
            View::render('User/register', [
                'title' => 'Halaman Register',
                'error' => $exception->getMessage()
            ]);
        }
    }

    public function login()
    {
        View::render('User/login', [
            'title' => 'Halaman Login'
        ]);
    }

    public function postLogin()
    {
        $request = new UserLoginRequest();
        $request->id = $_POST['id'];
        $request->password = $_POST['password'];

        try {
            $this->userServices->login($request);
            View::redirect('/');
        } catch (ValidationException $exception) {
            View::render('User/login', [
                'title' => 'Halaman Login',
                'error' => $exception->getMessage()
            ]);
        }
    }
}
