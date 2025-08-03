<?php

namespace App\App {
    function header(string $value)
    {
        echo $value;
    }
}

namespace Test\Middleware {

    use App\Config\Database;
    use App\Domain\Session;
    use App\Domain\User;
    use App\Middleware\MustNotLoginMiddleware;
    use App\Repository\SessionRepository;
    use App\Repository\UserRepository;
    use App\Service\SessionService;
    use App\Service\UserServices;
    use PHPUnit\Framework\TestCase;

    class MustNotLoginMiddlewareTest extends TestCase
    {
        private MustNotLoginMiddleware $middleware;
        private UserRepository $userRepository;
        private SessionRepository $sessionRepository;

        protected function setUp(): void
        {
            $connection = Database::getConnection();
            $this->userRepository = new UserRepository($connection);
            $this->sessionRepository = new SessionRepository($connection);
            $this->sessionRepository->deleteAll();
            $this->userRepository->deleteAll();
            $this->middleware = new MustNotLoginMiddleware();
            putenv('mode=test');
        }

        public function testBeforeGuest()
        {
            $this->middleware->before();
            $this->expectOutputString('');
        }

        public function testBeforeLoginUser()
        {
            // setup user
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // setup session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $this->middleware->before();
            $this->expectOutputRegex('[/]');
        }
    }
}
