<?php

namespace App\Service {
    function setcookie(string $name, string $value)
    {
        echo "$name: $value";
    }
}

namespace Tests\Service {

    use App\Repository\SessionRepository;
    use App\Repository\UserRepository;
    use App\Service\SessionService;
    use PHPUnit\Framework\TestCase;
    use App\Config\Database;
    use App\Domain\Session;
    use App\Domain\User;
    use PHPStan\PhpDocParser\Ast\Type\ThisTypeNode;

    class SessionServiceTest extends TestCase
    {

        private UserRepository $userRepository;
        private SessionRepository $sessionRepository;
        private SessionService $sessionService;

        protected function setUp(): void
        {
            $this->userRepository = new UserRepository(Database::getConnection());
            $this->sessionRepository = new SessionRepository(Database::getConnection());
            $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);

            $this->sessionRepository->deleteAll();
            $this->userRepository->deleteAll();

            $user = new User();
            $user->id = "eko";
            $user->name = "eko";
            $user->password = "rahasia";
            $this->userRepository->save($user);
        }

        public function testCreate()
        {
            $session = $this->sessionService->create('eko');
            $this->expectOutputRegex("[X-PZN-SESSION: $session->id]");

            $result = $this->sessionRepository->findById($session->id);
            $this->assertEquals('eko', $result->userId);
        }

        public function testDestroy()
        {
            $session = new Session();
            $session->id = uniqid();
            $session->userId = 'eko';
            $this->sessionRepository->save($session);
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $this->sessionService->destroy($session);
            $this->expectOutputRegex("[X-PZN-SESSION: ]");

            $result = $this->sessionRepository->findById($session->id);
            $this->assertNull($result);
        }

        public function testCurrent()
        {
            $session = new Session();
            $session->id = uniqid();
            $session->userId = 'eko';
            $this->sessionRepository->save($session);

            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $user = $this->sessionService->current();
            $this->assertEquals($session->userId, $user->id);
        }
    }
}
