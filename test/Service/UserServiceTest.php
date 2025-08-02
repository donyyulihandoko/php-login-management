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

class UserServiceTest extends TestCase
{
    private UserRepository $userRepository;
    private UserServices $userServices;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepository(Database::getConnection());
        $this->userServices = new UserServices($this->userRepository);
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
}
