<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Domain/UserRole.php
Role: Enum defining user permission levels

Purpose:
- Defines the three user roles in the system

Primary responsibilities:
- Provide AUTHOR, MODERATOR, ADMIN role values
- Back enum with string values matching database ENUM column

Side effects:
- None

Dependencies:
- Internal: None
- External: None
@HEADER_END
*/

namespace App\Domain;

enum UserRole: string
{
    case AUTHOR = 'AUTHOR';
    case MODERATOR = 'MODERATOR';
    case ADMIN = 'ADMIN';
}
