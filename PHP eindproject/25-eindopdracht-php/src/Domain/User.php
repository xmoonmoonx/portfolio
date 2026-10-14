<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Domain/User.php
Role: Domain entity representing a system user

Purpose:
- Holds user state (credentials, role, display name, timestamps)
- Provides identity and role-checking methods

Primary responsibilities:
- Store user attributes immutably after construction
- isActive() — checks if user is not soft-deleted
- hasRole() — compares against a given UserRole

Side effects:
- None

Dependencies:
- Internal: App\Domain\UserRole
- External: None
@HEADER_END
*/

namespace App\Domain;

class User
{
    public function __construct(
        private int $id,
        private string $username,
        private string $displayName,
        private string $passwordHash,
        private string $email,
        private UserRole $role,
        private \DateTimeImmutable $createdAt,
        private ?\DateTimeImmutable $deletedAt = null,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function isActive(): bool
    {
        return $this->deletedAt === null;
    }

    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }
}
