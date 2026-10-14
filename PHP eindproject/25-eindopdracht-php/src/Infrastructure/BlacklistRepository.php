<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Infrastructure/BlacklistRepository.php
Role: Persistence layer for blacklist words

Purpose:
- Reads prohibited words from the blacklist_words table

Primary responsibilities:
- findAll() — return all blacklisted words as an array of strings

Inputs:
- PDO connection — constructor injection

Outputs:
- Array of lowercase blacklisted words

Side effects:
- db (reads from blacklist_words table)

Dependencies:
- Internal: None
- External: PDO
@HEADER_END
*/

namespace App\Infrastructure;

class BlacklistRepository
{
    public function __construct(
        private \PDO $pdo,
    ) {}

    /**
     * @return string[] All blacklisted words, lowercased.
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT LOWER(word) AS word FROM blacklist_words');
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}
