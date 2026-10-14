<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Infrastructure/UserRepository.php
Role: Persistence layer for users

Purpose:
- Translates between User domain objects and database rows
- Provides lookup methods for authentication and display

Primary responsibilities:
- findById() — lookup by primary key
- findByUsername() — lookup for login authentication

Inputs:
- PDO connection — constructor injection

Outputs:
- User domain objects

Side effects:
- db (reads from users table)

Dependencies:
- Internal: App\Domain\User, App\Domain\UserRole
- External: PDO
@HEADER_END
*/

namespace App\Infrastructure;

use App\Domain\User;
use App\Domain\UserRole;

class UserRepository
{
    public function __construct(
        private \PDO $pdo,
    ) {}

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function findByUsername(string $username): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    private function hydrate(array $row): User
    {
        return new User(
            id: (int) $row['id'],
            username: $row['username'],
            displayName: $row['display_name'],
            passwordHash: $row['password_hash'],
            email: $row['email'],
            role: UserRole::from($row['role']),
            createdAt: new \DateTimeImmutable($row['created_at']),
            deletedAt: $row['deleted_at'] ? new \DateTimeImmutable($row['deleted_at']) : null,
        );
    }
}
