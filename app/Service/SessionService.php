<?php

namespace App\Service;

use App\Domain\Session;
use App\Domain\User;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;

class SessionService
{
    public static string $COOKIE_NAME = "X-PZN-SESSION";
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    public function __construct(SessionRepository $sessionRepository, UserRepository $userRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->userRepository = $userRepository;
    }

    public function create(string $userId): Session
    {
        $sesion = new Session();
        $sesion->id = uniqid();
        $sesion->userId = $userId;

        $this->sessionRepository->save($sesion);
        setcookie(self::$COOKIE_NAME, $sesion->id, time() + (60 * 60 * 24 * 30), '/');

        return $sesion;
    }

    public function destroy()
    {
        $sessionId = $_COOKIE[self::$COOKIE_NAME] ?? '';
        $this->sessionRepository->deleteById($sessionId);
        setcookie(self::$COOKIE_NAME, '', 1, '/');
    }

    public function current(): ?User
    {
        $sessionId = $_COOKIE[self::$COOKIE_NAME] ?? '';
        $session = $this->sessionRepository->findById($sessionId);
        if ($session == null) return null;

        return $this->userRepository->findById($session->userId);
    }
}
