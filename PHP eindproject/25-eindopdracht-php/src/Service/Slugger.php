<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Service/Slugger.php
Role: URL slug generator

Purpose:
- Generates unique, URL-safe slugs from post titles

Primary responsibilities:
- slugify() — transliterate, clean, and deduplicate a title into a slug

Key invariants:
- Slugs are immutable after creation (per decisions.md)
- Uniqueness enforced via numeric suffixing (-2, -3, etc.)

Side effects:
- db (reads from posts table to check slug uniqueness)

Dependencies:
- Internal: App\Infrastructure\PostRepository
- External: iconv
@HEADER_END
*/

namespace App\Service;

use App\Infrastructure\PostRepository;

class Slugger
{
    public function __construct(
        private PostRepository $postRepository,
    ) {}

    /**
     * Generate a unique slug from a title.
     * Appends -2, -3, etc. if the slug already exists.
     */
    public function slugify(string $title): string
    {
        $slug = mb_strtolower($title, 'UTF-8');

        // Transliterate accented characters to ASCII
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug) ?: $slug;

        // Replace non-alphanumeric characters with hyphens
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');

        if ($slug === '') {
            $slug = 'post';
        }

        // Ensure uniqueness
        $base = $slug;
        $counter = 1;
        while ($this->postRepository->slugExists($slug)) {
            $counter++;
            $slug = $base . '-' . $counter;
        }

        return $slug;
    }
}
