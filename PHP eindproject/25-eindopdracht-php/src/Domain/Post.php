<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Domain/Post.php
Role: Domain entity representing a blog post

Purpose:
- Holds post state (title, slug, content, status, timestamps)
- Provides publication status check

Primary responsibilities:
- Store post attributes immutably after construction
- isPublished() — checks if status is PUBLISHED

Side effects:
- None

Dependencies:
- Internal: App\Domain\PostStatus
- External: None
@HEADER_END
*/

namespace App\Domain;

class Post
{
    public function __construct(
        private int $id,
        private int $authorId,
        private string $title,
        private string $slug,
        private string $content,
        private \DateTimeImmutable $publishedAt,
        private ?\DateTimeImmutable $updatedAt,
        private PostStatus $status,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getAuthorId(): int
    {
        return $this->authorId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getPublishedAt(): \DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getStatus(): PostStatus
    {
        return $this->status;
    }

    public function isPublished(): bool
    {
        return $this->status === PostStatus::PUBLISHED;
    }
}
