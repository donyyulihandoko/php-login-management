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
    // private UserRepository $userRepository;
    private UserServices $userServices;

    protected function setUp(): void
    {
        $userRepository = new UserRepository(Database::getConnection());
        $this->userServices = new UserServices($userRepository);
    }

    public function testRegisterSuccess()
    {
        $request = new UserRegisterRequest();
        $request->id = '4';
        $request->name = 'user_4';
        $request->password = 'password';

        $response = $this->userServices->register($request);

        $this->assertEquals($request->id, $response->user->id);
        $this->assertEquals($request->name, $response->user->name);
        $this->assertNotEquals($request->password, $response->user->password);

        // $request = new UserRegisterRequest();
        // $user = new User();
        // $request->id = $user->id = '1';
        // $request->id = $user->id = 'user1';
        // $request->id = $user->id = 'password';

        // $this->userServices->register($request);

        // $response = new UserRegisterResponse();

        // $this->assertEquals($response->user->id, $user->id);
        // $this->assertEquals($response->user->name, $user->name);
        // $this->assertEquals($response->user->password, $user->password);
    }

    // public function testRegisterFailed() {}

    // public function testRegisterDupicate() {}
}
