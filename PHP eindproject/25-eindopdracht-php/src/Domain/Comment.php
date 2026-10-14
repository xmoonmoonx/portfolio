<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Domain/Comment.php
Role: Domain entity representing a comment on a blog post

Purpose:
- Holds comment state (content, authorship, moderation, threading)
- Provides deletion and purge status checks

Primary responsibilities:
- Store comment attributes immutably after construction
- isDeleted() — checks if comment was soft-deleted
- isPurged() — checks if comment was purged by admin

Key invariants:
- parentCommentId enables future one-level threading (currently only top-level comments are created)
- Either createdByUserId or visitorName is set, not both

Side effects:
- None

Dependencies:
- Internal: None
- External: None
@HEADER_END
*/

namespace App\Domain;

class Comment
{
    public function __construct(
        private int $id,
        private int $postId,
        private ?int $parentCommentId,
        private ?int $createdByUserId,
        private ?string $visitorName,
        private string $content,
        private ?string $ipAddress,
        private \DateTimeImmutable $createdAt,
        private ?\DateTimeImmutable $deletedAt = null,
        private ?int $deletedByUserId = null,
        private ?string $deletionReason = null,
        private ?\DateTimeImmutable $purgedAt = null,
        private ?int $purgedByUserId = null,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getPostId(): int
    {
        return $this->postId;
    }

    public function getParentCommentId(): ?int
    {
        return $this->parentCommentId;
    }

    public function getCreatedByUserId(): ?int
    {
        return $this->createdByUserId;
    }

    public function getVisitorName(): ?string
    {
        return $this->visitorName;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function getDeletedByUserId(): ?int
    {
        return $this->deletedByUserId;
    }

    public function getDeletionReason(): ?string
    {
        return $this->deletionReason;
    }

    public function getPurgedAt(): ?\DateTimeImmutable
    {
        return $this->purgedAt;
    }

    public function getPurgedByUserId(): ?int
    {
        return $this->purgedByUserId;
    }

    public function isDeleted(): bool
    {
        return $this->deletedAt !== null;
    }

    public function isPurged(): bool
    {
        return $this->purgedAt !== null;
    }
}
