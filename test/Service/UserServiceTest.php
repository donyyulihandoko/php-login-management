<?php

namespace Tests\Service;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Service\UserServices;
use PHPUnit\Framework\TestCase;
use App\Domain\User;
use App\Model\UserRegisterRequest;
use App\Model\UserRegisterResponse;
use App\Exception\ValidationException;
use App\Model\UserLoginRequest;
use App\Model\UserUpdatePasswordRequest;
use App\Model\UserUpdateProfileRequest;
use App\Repository\SessionRepository;
use App\Service\SessionService;
use Exception;

class UserServiceTest extends TestCase
{
    private UserRepository $userRepository;
    private UserServices $userServices;
    private SessionRepository $sessionRepository;
    private SessionService $sessionService;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepository(Database::getConnection());
        $this->userServices = new UserServices($this->userRepository);
        $this->sessionRepository = new SessionRepository(Database::getConnection());
        $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);

        $this->sessionRepository->deleteAll();
        $this->userRepository->deleteAll();
    }

    public function testRegisterSuccess()
    {
        $request = new UserRegisterRequest();
        $request->id = '5';
        $request->name = 'user_5';
        $request->password = 'password';

        $response = $this->userServices->register($request);

        $this->assertEquals($request->id, $response->user->id);
        $this->assertEquals($request->name, $response->user->name);
        $this->assertNotEquals($request->password, $response->user->password);

        $this->assertTrue(password_verify($request->password, $response->user->password));
    }

    public function testRegisterFailed()
    {
        $this->expectException(ValidationException::class);

        $request = new UserRegisterRequest();
        $request->id = "";
        $request->name = "";
        $request->password = "";

        $this->userServices->register($request);
    }

    public function testRegisterDupicate()
    {
        $user = new User();
        $user->id = '1';
        $user->name = 'user1';
        $user->password = 'password';

        $this->userRepository->save($user);

        $this->expectException(ValidationException::class);

        $request = new UserRegisterRequest();
        $request->id = '1';
        $request->name = 'user_1';
        $request->password = 'password';
        $this->userServices->register($request);
    }

    public function testLoginNotFound()
    {
        $this->expectException(ValidationException::class);
        $request = new UserLoginRequest();
        $request->id = 'notfound';
        $request->password = 'notfound';

        $this->userServices->login($request);
    }

    public function testLoginWrongPassword()
    {
        // set data user
        $user = new User();
        $user->id = 'user_1';
        $user->name = 'user_1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $this->expectException(ValidationException::class);
        $request = new UserLoginRequest();
        $request->id = "user_1";
        $request->password = "salah";;

        $this->userServices->login($request);
    }

    public function testLoginSuccess()
    {
        // set data user
        $user = new User();
        $user->id = 'user_1';
        $user->name = 'user_1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        // $this->expectException(ValidationException::class);
        $request = new UserLoginRequest();
        $request->id = "user_1";
        $request->password = "password";
        $response = $this->userServices->login($request);

        $this->assertEquals($request->id, $response->user->id);
        $this->assertTrue(password_verify($request->password, $response->user->password));
    }

    public function testUpdateSucces()
    {
        $user = new User();
        $user->id = 'user1';
        $user->name = 'user1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $request = new UserUpdateProfileRequest();
        $request->id = 'user1';
        $request->name = 'user1 Update';
        $this->userServices->updateProfile($request);

        $result = $this->userRepository->findById($user->id);

        $this->assertEquals($request->name, $result->name);
    }

    public function testUpdateValidationError()
    {
        $user = new User();
        $user->id = 'user1';
        $user->name = 'user1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $this->expectException(ValidationException::class);
        $request = new UserUpdateProfileRequest();
        $request->id = '';
        $request->name = '';
        $this->userServices->updateProfile($request);
    }

    public function testUpdateNotFound()
    {
        $this->expectException(ValidationException::class);
        $request = new UserUpdateProfileRequest();
        $request->id = 'user1';
        $request->name = 'p';
        $this->userServices->updateProfile($request);
    }

    public function testUpdatePasswordSuccess()
    {
        $user = new User();
        $user->id = 'user1';
        $user->name = 'user1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $request = new UserUpdatePasswordRequest();
        $request->id = 'user1';
        $request->oldPassword = 'password';
        $request->newPassword = 'eko';
        $this->userServices->updatePassword($request);

        $result = $this->userRepository->findById($user->id);

        $this->assertTrue(password_verify($request->newPassword, $result->password));
    }

    public function testUpdatePasswordValidationError()
    {
        $user = new User();
        $user->id = 'user1';
        $user->name = 'user1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $this->expectException(ValidationException::class);
        $request = new UserUpdatePasswordRequest();
        $request->id = 'user1';
        $request->oldPassword = '';
        $request->newPassword = '';
        $this->userServices->updatePassword($request);
    }

    public function testUpdatePasswordWrongOldPassword()
    {
        $user = new User();
        $user->id = 'user1';
        $user->name = 'user1';
        $user->password = password_hash('password', PASSWORD_BCRYPT);
        $this->userRepository->save($user);

        $this->expectException(ValidationException::class);
        $request = new UserUpdatePasswordRequest();
        $request->id = 'user1';
        $request->oldPassword = 'salah';
        $request->newPassword = 'update';
        $this->userServices->updatePassword($request);
    }

    public function testUpdatePasswordNotFound()
    {
        $this->expectException(ValidationException::class);
        $request = new UserUpdatePasswordRequest();
        $request->id = 'notfound';
        $request->oldPassword = 'password';
        $request->newPassword = 'update';
        $this->userServices->updatePassword($request);
    }
}
