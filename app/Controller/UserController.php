<?php

namespace App\Controller;

use App\App\View;
use App\Repository\UserRepository;
use App\Service\UserServices;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Model\UserLoginRequest;
use App\Model\UserRegisterRequest;
use App\Model\UserUpdatePasswordRequest;
use App\Model\UserUpdateProfileRequest;
use App\Repository\SessionRepository;
use App\Service\SessionService;

class UserController
{
    private UserServices $userServices;
    private SessionService $sessionService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $this->userServices = new UserServices($userRepository);
        $sessionRepository = new SessionRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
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
            $response =  $this->userServices->login($request);
            $this->sessionService->create($response->user->id);
            View::redirect('/');
        } catch (ValidationException $exception) {
            View::render('User/login', [
                'title' => 'Halaman Login',
                'error' => $exception->getMessage()
            ]);
        }
    }

    public function logout()
    {
        $this->sessionService->destroy();
        View::redirect('/');
    }

    public function updateProfile()
    {
        $session = $this->sessionService->current();
        View::render('User/profile', [
            'title' => 'Halaman Update Profile',
            'user' => [
                'id' => $session->id,
                'name' => $session->name
            ]
        ]);
    }

    public function postUpdateProfile()
    {
        $session = $this->sessionService->current();
        $request = new UserUpdateProfileRequest();
        $request->id = $session->id;
        $request->name = $_POST['name'];

        try {
            $this->userServices->updateProfile($request);
            View::redirect('/');
        } catch (ValidationException $exception) {
            View::render('User/profile', [
                'title' => 'Halaman Update Profile',
                'user' => [
                    'id' => $session->id,
                    'name' => $_POST['name']
                ],
                'error' => $exception->getMessage()
            ]);
        }
    }

    public function updatePassword()
    {
        $user = $this->sessionService->current();
        View::render('User/password', [
            'title' => "Halaman Update Password",
            'id' => $user->id
        ]);
    }

    public function postUpdatePassword()
    {
        $user = $this->sessionService->current();
        $request = new UserUpdatePasswordRequest();
        $request->id = $user->id;
        $request->oldPassword = $_POST['oldPassword'];
        $request->newPassword = $_POST['newPassword'];

        try {
            $this->userServices->updatePassword($request);
            View::redirect('/');
        } catch (ValidationException $exception) {
            $user = $this->sessionService->current();
            View::render('User/password', [
                'title' => "Halaman Update Password",
                'id' => $user->id,
                'error' => $exception->getMessage()
            ]);
        }
    }
}
