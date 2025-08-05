<?php

namespace Tests\Repository;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Domain\User;
use App\Repository\SessionRepository;
use PHPUnit\Framework\TestCase;

class UserRepositoryTest extends TestCase
{
    private UserRepository $repository;
    private SessionRepository $sessionRepository;

    protected function setUp(): void
    {
        $this->sessionRepository = new SessionRepository(Database::getConnection());
        $this->repository = new UserRepository(Database::getConnection());
        $this->sessionRepository->deleteAll();
        $this->repository->deleteAll();
    }

    public function testsaveSuccess()
    {
        $user = new User();
        $user->id = "dony";
        $user->name = "dony";
        $user->password = "rahasia";
        $this->repository->save($user);


        $result = $this->repository->findById($user->id);
        $this->assertSame($user->id, $result->id);
        $this->assertSame($user->name, $result->name);
        $this->assertSame($user->password, $result->password);
    }

    public function testFindByIdNotFound()
    {
        $user = $this->repository->findById('not found');
        $this->assertNull($user);
    }

    public function testUpdate()
    {
        $user = new User();
        $user->id = "dony";
        $user->name = "dony";
        $user->password = "rahasia";
        $this->repository->save($user);

        $user->name = "Budi";
        $this->repository->update($user);

        $result = $this->repository->findById($user->id);

        self::assertEquals($user->id, $result->id);
        self::assertEquals($user->name, $result->name);
        self::assertEquals($user->password, $result->password);
    }
}
