<?php

namespace App\App {
    function header(string $value)
    {
        echo $value;
    }
}

namespace App\Service {
    function setcookie(string $name, string $value)
    {
        echo "$name: $value";
    }
}

namespace Tests\Controller {

    use App\Repository\UserRepository;
    use App\Service\SessionService;
    use App\Service\UserServices;
    use PHPUnit\Framework\TestCase;
    use App\Config\Database;
    use App\Model\UserRegisterRequest;
    use App\Controller\UserController;
    use App\Domain\Session;
    use App\Domain\User;
    use App\Exception\ValidationException;
    use App\Model\UserUpdateProfileRequest;
    use App\Repository\SessionRepository;

    class UserControllerTest extends TestCase
    {
        private UserController $userController;
        private UserRepository $userRepository;
        private UserServices $userServices;
        private SessionRepository $sessionRepository;

        protected function setUp(): void
        {
            $this->userRepository = new UserRepository(Database::getConnection());
            $this->sessionRepository = new SessionRepository(Database::getConnection());
            $this->userServices = new UserServices($this->userRepository);
            $this->userController = new UserController();

            $this->sessionRepository->deleteAll();
            $this->userRepository->deleteAll();
            putenv('mode=test');
        }

        public function testRegisterSucces()
        {
            $this->userController->register();
            $this->expectOutputRegex('[Register]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[name]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[Halaman Register]');
        }

        public function testPostRegisterSuccess()
        {
            $_POST['id'] = '1';
            $_POST['name'] = 'user_1';
            $_POST['password'] = 'password';
            $this->userController->postRegister();
            $this->expectOutputRegex('[/users/login]');
        }

        public function testValidationPostRegister()
        {
            $_POST['id'] = '';
            $_POST['name'] = 'user_1';
            $_POST['password'] = 'password';
            $this->userController->postRegister();
            $this->expectOutputRegex('[Register]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[name]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[Halaman Register]');
            $this->expectOutputRegex('[id, name, password cannot blank]');
        }

        public function testPostRegisterDuplicate()
        {
            $user = new User();
            $user->id = '1';
            $user->name = 'user_1';
            $user->password = '1';
            $this->userRepository->save($user);

            // $this->expectException(ValidationException::class);
            $_POST['id'] = '1';
            $_POST['name'] = 'user_1';
            $_POST['password'] = 'password';
            $this->userController->postRegister();
            $this->expectOutputRegex('[Register]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[name]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[Halaman Register]');
            $this->expectOutputRegex('[User Already Exist]');
        }
        public function testLoginSuccess()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            $_POST['id'] = 'user1';
            $_POST['password'] = 'password';
            $this->userController->postLogin();
            $this->expectOutputRegex('[/]');
            $this->expectOutputRegex("[X-PZN-SESSION: ]");
        }

        public function testLoginValidationError()
        {
            $_POST['id'] = '';
            $_POST['password'] = '';
            $this->userController->postLogin();
            $this->expectOutputRegex('[Halaman Login]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[id, Password cannot blank]');
        }

        public function testLoginWrongPassword()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            $_POST['id'] = 'user1';
            $_POST['password'] = 'salah';
            $this->userController->postLogin();
            $this->expectOutputRegex('[Halaman Login]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[Id or Password is Wrong]');
        }
        public function testLoginUserNotFound()
        {
            $_POST['id'] = 'notfound';
            $_POST['password'] = 'notfound';
            $this->userController->postLogin();
            $this->expectOutputRegex('[Halaman Login]');
            $this->expectOutputRegex('[id]');
            $this->expectOutputRegex('[password]');
            $this->expectOutputRegex('[Id or Password is Wrong]');
        }

        public function testLogout()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            $this->userController->logout();

            $this->expectOutputRegex('[/]');
            $this->expectOutputRegex("[X-PZN-SESSION: ]");
        }

        public function testUpdateProfileSuccess()
        {
            // set user
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;
            $this->userController->updateProfile();

            $this->expectOutputRegex('[Profile]');
            $this->expectOutputRegex("[Id]");
            $this->expectOutputRegex("[user1]");
            $this->expectOutputRegex("[Name]");
            $this->expectOutputRegex("[user1]");
        }

        public function testPostUpdateProfileSuccess()
        {
            // set user
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;
            $_POST['name'] = "update";
            $this->userController->postUpdateProfile();

            $this->expectOutputRegex('[/]');

            $result = $this->userRepository->findById('user1');
            $this->assertEquals("update", $result->name);
        }

        public function testPostUpdateProfileValidationError()
        {
            // set user
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;
            $_POST['name'] = "";
            $this->userController->postUpdateProfile();

            $this->expectOutputRegex('[/]');
            $this->expectOutputRegex("[Profile]");
            $this->expectOutputRegex("[Id]");
            $this->expectOutputRegex("[eko]");
            $this->expectOutputRegex("[Name]");
            $this->expectOutputRegex("[id, Password cannot blank]");
        }

        public function testUpdatePassword()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            $this->userController->updatePassword();
            $this->expectOutputRegex('[Password]');
            $this->expectOutputRegex("[Id]");
            $this->expectOutputRegex("[user1]");
            $this->expectOutputRegex("[Name]");
            $this->expectOutputRegex("[user1]");
        }

        public function testPostUpdatePasswordSuccess()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            // set UpdatePassword
            $_POST['oldPassword'] = 'password';
            $_POST['newPassword'] = 'budi';
            $this->userController->postUpdatePassword();

            $this->expectOutputRegex('[/]');

            $result = $this->userRepository->findById($user->id);
            // $this->markTestIncomplete("Masih Ada Error");
            self::assertTrue(password_verify("budi", $result->password));
        }

        public function testUpdatePasswordValidationError()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            // $this->expectException(ValidationException::class);

            $_POST['oldPassword'] = '';
            $_POST['newPassword'] = '';
            $this->userController->postUpdatePassword();

            $this->expectOutputRegex("[Password]");
            $this->expectOutputRegex("[Id]");
            $this->expectOutputRegex("[eko]");
            $this->expectOutputRegex("[Password cannot blank]");
        }

        public function testUpdatePasswordWrongOldPassword()
        {
            $user = new User();
            $user->id = 'user1';
            $user->name = 'user1';
            $user->password = password_hash('password', PASSWORD_BCRYPT);
            $this->userRepository->save($user);

            // set session
            $session = new Session();
            $session->id = uniqid();
            $session->userId = $user->id;
            $this->sessionRepository->save($session);

            // set login
            $_COOKIE[SessionService::$COOKIE_NAME] = $session->id;

            // $this->expectException(ValidationException::class);

            $_POST['oldPassword'] = 'salah';
            $_POST['newPassword'] = 'passwordBaru';
            $this->userController->postUpdatePassword();

            $this->expectOutputRegex("[Password]");
            $this->expectOutputRegex("[Id]");
            $this->expectOutputRegex("[eko]");
            $this->expectOutputRegex("[Old Password is Wrong]");
        }
    }
}
