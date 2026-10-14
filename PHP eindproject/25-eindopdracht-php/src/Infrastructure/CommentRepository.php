<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Infrastructure/CommentRepository.php
Role: Persistence layer for comments

Purpose:
- Translates between Comment domain objects and database rows
- Provides query methods for listing and CRUD

Primary responsibilities:
- findById() — single comment lookup
- findByPostId() — all comments for a post (ordered, includes author names)
- save() — insert a new comment
- softDelete() — mark comment as deleted with reason and moderator
- countByPostId() — count comments for a post

Inputs:
- PDO connection — constructor injection

Outputs:
- Comment domain objects (or arrays containing Comment + authorName)

Side effects:
- db (reads and writes to comments table)

Dependencies:
- Internal: App\Domain\Comment
- External: PDO
@HEADER_END
*/

namespace App\Infrastructure;

use App\Domain\Comment;

class CommentRepository
{
    public function __construct(
        private \PDO $pdo,
    ) {}

    public function findById(int $id): ?Comment
    {
        $stmt = $this->pdo->prepare('SELECT * FROM comments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Get all comments for a post, ordered by creation date.
     * Returns arrays with 'comment' and 'authorName' keys.
     */
    public function findByPostId(int $postId): array
    {
        $sql = "SELECT c.*,
                    COALESCE(u.display_name, c.visitor_name) AS author_name
                FROM comments c
                LEFT JOIN users u ON u.id = c.created_by_user_id
                WHERE c.post_id = :post_id
                ORDER BY c.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['post_id' => $postId]);

        return array_map(fn(array $row) => [
            'comment' => $this->hydrate($row),
            'authorName' => $row['author_name'],
        ], $stmt->fetchAll());
    }

    public function countByPostId(int $postId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM comments WHERE post_id = :post_id AND deleted_at IS NULL'
        );
        $stmt->execute(['post_id' => $postId]);
        return (int) $stmt->fetchColumn();
    }

    public function save(Comment $comment): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO comments (post_id, parent_comment_id, created_by_user_id, visitor_name, content, ip_address)
             VALUES (:post_id, :parent_comment_id, :created_by_user_id, :visitor_name, :content, :ip_address)'
        );
        $stmt->execute([
            'post_id' => $comment->getPostId(),
            'parent_comment_id' => $comment->getParentCommentId(),
            'created_by_user_id' => $comment->getCreatedByUserId(),
            'visitor_name' => $comment->getVisitorName(),
            'content' => $comment->getContent(),
            'ip_address' => $comment->getIpAddress(),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function softDelete(int $commentId, int $deletedByUserId, string $reason): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE comments
             SET deleted_at = NOW(), deleted_by_user_id = :deleted_by, deletion_reason = :reason
             WHERE id = :id'
        );
        $stmt->execute([
            'deleted_by' => $deletedByUserId,
            'reason' => $reason,
            'id' => $commentId,
        ]);
    }

    private function hydrate(array $row): Comment
    {
        return new Comment(
            id: (int) $row['id'],
            postId: (int) $row['post_id'],
            parentCommentId: $row['parent_comment_id'] ? (int) $row['parent_comment_id'] : null,
            createdByUserId: $row['created_by_user_id'] ? (int) $row['created_by_user_id'] : null,
            visitorName: $row['visitor_name'],
            content: $row['content'],
            ipAddress: $row['ip_address'] ?? null,
            createdAt: new \DateTimeImmutable($row['created_at']),
            deletedAt: $row['deleted_at'] ? new \DateTimeImmutable($row['deleted_at']) : null,
            deletedByUserId: $row['deleted_by_user_id'] ? (int) $row['deleted_by_user_id'] : null,
            deletionReason: $row['deletion_reason'],
            purgedAt: $row['purged_at'] ? new \DateTimeImmutable($row['purged_at']) : null,
            purgedByUserId: $row['purged_by_user_id'] ? (int) $row['purged_by_user_id'] : null,
        );
    }
}
