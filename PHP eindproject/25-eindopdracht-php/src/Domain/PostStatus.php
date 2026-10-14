<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Domain/PostStatus.php
Role: Enum defining post publication states

Purpose:
- Defines whether a post is published or in draft

Primary responsibilities:
- Provide PUBLISHED, DRAFT status values
- Back enum with string values matching database ENUM column

Side effects:
- None

Dependencies:
- Internal: None
- External: None
@HEADER_END
*/

namespace App\Domain;

enum PostStatus: string
{
    case PUBLISHED = 'PUBLISHED';
    case DRAFT = 'DRAFT';
}
