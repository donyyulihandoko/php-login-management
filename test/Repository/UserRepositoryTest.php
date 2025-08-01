<?php

namespace Tests\Repository;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Domain\User;
use PHPUnit\Framework\TestCase;

class UserRepositoryTest extends TestCase
{
    private UserRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new UserRepository(Database::getConnection());
        $this->repository->deleteAll();
    }

    public function testsaveSuccess()
    {
        $user = new User();
        $user->id = "dony";
        $user->name = "dony";
        $user->password = "rahasia";

        $result = $this->repository->save($user);

        $this->assertSame($user->id, $result->id);
        $this->assertSame($user->name, $result->name);
        $this->assertSame($user->password, $result->password);
    }

    public function testFindByIdNotFound()
    {
        $user = $this->repository->findById('not found');
        $this->assertNull($user);
    }
}
