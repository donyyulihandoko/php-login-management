<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\ValidationException;
use App\Model\UserRegisterRequest;
use App\Model\UserRegisterResponse;
use App\Repository\UserRepository;
use App\Domain\User;
use App\Model\UserLoginRequest;
use App\Model\UserLoginResponse;
use App\Model\UserUpdateProfileRequest;
use App\Model\UserUpdateProfileResponse;
use Exception;
use PDO;

class UserServices
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function register(UserRegisterRequest $request): UserRegisterResponse
    {
        $this->validateUserRegistrationRequest($request);

        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->id);
            if ($user != null) {
                throw new ValidationException("User Already Exist");
            }
            $user = new User();
            $user->id = $request->id;
            $user->name = $request->name;
            $user->password = password_hash($request->password, PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            $response = new UserRegisterResponse();
            $response->user = $user;
            Database::commitTransaction();
            return $response;
        } catch (Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    public function validateUserRegistrationRequest(UserRegisterRequest $request)
    {
        if (
            $request->id === null || $request->name === null || $request->password === null ||
            trim($request->id == "") || trim($request->name == "" || trim($request->password == ""))
        ) {
            throw new ValidationException('id, name, password cannot blank');
        }
    }

    public function login(UserLoginRequest $request): UserLoginResponse
    {
        // validasi id and password is null
        $this->validateLoginRequest($request);

        // validasi id user
        $user = $this->userRepository->findById($request->id);
        if ($user === null) {
            throw new ValidationException("Id or Password is Wrong");
        }

        // validasi password user
        if (password_verify($request->password, $user->password)) {
            $response = new UserLoginResponse();
            $response->user = $user;
            return $response;
        } else {
            throw new ValidationException("Id or Password is Wrong");
        }
    }

    public function validateLoginRequest(UserLoginRequest $request)
    {
        if (
            $request->id === null || $request->password === null  ||
            trim($request->id == "") || trim($request->password == "")
        ) {
            throw new ValidationException('id, Password cannot blank');
        }
    }

    public function updateProfile(UserUpdateProfileRequest $request): UserUpdateProfileResponse
    {
        $user = $this->validateUpdateProfileRequest($request);
        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->id);
            if ($user ==  null) {
                throw new ValidationException("User is not found");
            }


            $user->name = $request->name;
            $this->userRepository->update($user);
            Database::commitTransaction();

            $response = new UserUpdateProfileResponse;
            $response->user = $user;
            return $response;
        } catch (ValidationException $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }



    public function validateUpdateProfileRequest(UserUpdateProfileRequest $request)
    {
        if (
            $request->id === null || $request->name === null  ||
            trim($request->id == "") || trim($request->name == "")
        ) {
            throw new ValidationException('id, Password cannot blank');
        }
    }

    public function updatePassword() {}

    public function validateUpdatePassword() {}
}
