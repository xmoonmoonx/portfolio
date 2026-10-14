<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Service/AuthService.php
Role: Authentication service

Purpose:
- Manages user login, logout, and session-based authentication

Primary responsibilities:
- login() — verify credentials, start session
- logout() — destroy session
- currentUser() — return logged-in User or null

Side effects:
- session (reads/writes $_SESSION)

Dependencies:
- Internal: App\Domain\User, App\Infrastructure\UserRepository
- External: None

If it breaks, check:
- Session configuration in php.ini
- UserRepository::findByUsername() / findById()
@HEADER_END
*/

namespace App\Service;

use App\Domain\User;
use App\Infrastructure\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {}

    /**
     * Attempt to log in. Returns the User on success, null on failure.
     */
    public function login(string $username, string $password): ?User
    {
        $user = $this->userRepository->findByUsername($username);

        if ($user === null) {
            return null;
        }

        if (!$user->isActive()) {
            return null;
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        $this->startSession();
        $_SESSION['user_id'] = $user->getId();

        return $user;
    }

    public function logout(): void
    {
        $this->startSession();
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Get the currently logged-in user, or null if not authenticated.
     */
    public function currentUser(): ?User
    {
        $this->startSession();

        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        $user = $this->userRepository->findById($_SESSION['user_id']);

        if ($user === null || !$user->isActive()) {
            unset($_SESSION['user_id']);
            return null;
        }

        return $user;
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
