<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Service/BlacklistService.php
Role: Blacklist enforcement service

Purpose:
- Validates text against prohibited words from the database
- Used by both post and comment submission flows

Primary responsibilities:
- check() — returns array of prohibited words found in text (empty = clean)

Inputs:
- Text to validate — caller (handler or other service)

Outputs:
- Array of matched prohibited words (empty if clean)

Side effects:
- db (reads blacklist_words via BlacklistRepository, cached after first load)

Dependencies:
- Internal: App\Infrastructure\BlacklistRepository
- External: None
@HEADER_END
*/

namespace App\Service;

use App\Infrastructure\BlacklistRepository;

class BlacklistService
{
    private ?array $words = null;

    public function __construct(
        private BlacklistRepository $blacklistRepository,
    ) {}

    /**
     * Check text for prohibited words.
     *
     * @return string[] Matched prohibited words (empty if clean).
     */
    public function check(string $text): array
    {
        $words = $this->getWords();
        $matches = [];

        foreach ($words as $word) {
            $pattern = '/\b' . preg_quote($word, '/') . '\b/iu';
            if (preg_match($pattern, $text) === 1) {
                $matches[] = $word;
            }
        }

        return $matches;
    }

    /**
     * @return string[]
     */
    private function getWords(): array
    {
        if ($this->words === null) {
            $this->words = $this->blacklistRepository->findAll();
        }
        return $this->words;
    }
}
