<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Infrastructure/PostRepository.php
Role: Persistence layer for blog posts

Purpose:
- Translates between Post domain objects and database rows
- Provides query methods for listing, searching, and CRUD

Primary responsibilities:
- findById(), findBySlug() — single post lookup
- listPublished() — paginated post listing with sort options
- search() — full-text search across title, content, author
- save() — insert or update a post
- delete() — hard delete a post
- slugExists() — uniqueness check for slug generation

Inputs:
- PDO connection — constructor injection

Outputs:
- Post domain objects (or arrays containing Post + authorName)

Side effects:
- db (reads and writes to posts table)

Dependencies:
- Internal: App\Domain\Post, App\Domain\PostStatus
- External: PDO
@HEADER_END
*/

namespace App\Infrastructure;

use App\Domain\Post;
use App\Domain\PostStatus;

class PostRepository
{
    public function __construct(
        private \PDO $pdo,
    ) {}

    public function findById(int $id): ?Post
    {
        $stmt = $this->pdo->prepare('SELECT * FROM posts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function findBySlug(string $slug): ?Post
    {
        $stmt = $this->pdo->prepare('SELECT * FROM posts WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    /**
     * List published posts for the index page.
     *
     * @param string $sort One of: 'new', 'old', 'author_az', 'author_za'
     */
    public function listPublished(int $limit, int $offset, string $sort = 'new'): array
    {
        $orderBy = match ($sort) {
            'old'       => 'p.published_at ASC',
            'author_az' => 'u.display_name ASC, p.published_at DESC',
            'author_za' => 'u.display_name DESC, p.published_at DESC',
            default     => 'p.published_at DESC',
        };

        $sql = "SELECT p.*, u.display_name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status = 'PUBLISHED'
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return array_map(fn(array $row) => [
            'post' => $this->hydrate($row),
            'authorName' => $row['author_name'],
        ], $stmt->fetchAll());
    }

    /**
     * Count total published posts (for pagination).
     */
    public function countPublished(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'PUBLISHED'");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Search published posts by title, author, or content.
     */
    public function search(string $term, int $limit, int $offset, string $sort = 'new'): array
    {
        $orderBy = match ($sort) {
            'old'       => 'p.published_at ASC',
            'author_az' => 'u.display_name ASC, p.published_at DESC',
            'author_za' => 'u.display_name DESC, p.published_at DESC',
            default     => 'p.published_at DESC',
        };

        $sql = "SELECT p.*, u.display_name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status = 'PUBLISHED'
                  AND (p.title LIKE :term OR p.content LIKE :term2 OR u.display_name LIKE :term3)
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $likeTerm = '%' . $term . '%';
        $stmt->bindValue('term', $likeTerm);
        $stmt->bindValue('term2', $likeTerm);
        $stmt->bindValue('term3', $likeTerm);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return array_map(fn(array $row) => [
            'post' => $this->hydrate($row),
            'authorName' => $row['author_name'],
        ], $stmt->fetchAll());
    }

    public function countSearch(string $term): int
    {
        $sql = "SELECT COUNT(*)
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status = 'PUBLISHED'
                  AND (p.title LIKE :term OR p.content LIKE :term2 OR u.display_name LIKE :term3)";

        $stmt = $this->pdo->prepare($sql);
        $likeTerm = '%' . $term . '%';
        $stmt->bindValue('term', $likeTerm);
        $stmt->bindValue('term2', $likeTerm);
        $stmt->bindValue('term3', $likeTerm);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function save(Post $post): int
    {
        if ($post->getId() === 0) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO posts (author_id, title, slug, content, status)
                 VALUES (:author_id, :title, :slug, :content, :status)'
            );
            $stmt->execute([
                'author_id' => $post->getAuthorId(),
                'title'     => $post->getTitle(),
                'slug'      => $post->getSlug(),
                'content'   => $post->getContent(),
                'status'    => $post->getStatus()->value,
            ]);
            return (int) $this->pdo->lastInsertId();
        }

        $stmt = $this->pdo->prepare(
            'UPDATE posts SET title = :title, content = :content, status = :status
             WHERE id = :id'
        );
        $stmt->execute([
            'title'   => $post->getTitle(),
            'content' => $post->getContent(),
            'status'  => $post->getStatus()->value,
            'id'      => $post->getId(),
        ]);
        return $post->getId();
    }

    public function slugExists(string $slug): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM posts WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    private function hydrate(array $row): Post
    {
        return new Post(
            id: (int) $row['id'],
            authorId: (int) $row['author_id'],
            title: $row['title'],
            slug: $row['slug'],
            content: $row['content'],
            publishedAt: new \DateTimeImmutable($row['published_at']),
            updatedAt: $row['updated_at'] ? new \DateTimeImmutable($row['updated_at']) : null,
            status: PostStatus::from($row['status']),
        );
    }
}
