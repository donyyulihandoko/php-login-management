<?php

namespace App\App {
    function header(string $value)
    {
        echo $value;
    }
}

namespace Tests\Controller {

    use App\Repository\UserRepository;
    use App\Service\UserServices;
    use PHPUnit\Framework\TestCase;
    use App\Config\Database;
    use App\Model\UserRegisterRequest;
    use App\Controller\UserController;
    use App\Domain\User;
    use App\Exception\ValidationException;

    class UserControllerTest extends TestCase
    {
        private UserController $userController;
        private UserRepository $userRepository;
        private UserServices $userServices;

        protected function setUp(): void
        {
            $this->userRepository = new UserRepository(Database::getConnection());
            $this->userServices = new UserServices($this->userRepository);
            $this->userController = new UserController();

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
    }
}
