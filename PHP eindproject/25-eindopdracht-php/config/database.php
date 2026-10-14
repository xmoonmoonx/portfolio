<?php
declare(strict_types=1);

/**
 * Database configuration.
 *
 * Returns a PDO instance connected to the blog database.
 * Called once during bootstrap; the returned connection
 * is passed into repositories via constructor injection.
 */

return new PDO(
    dsn: 'mysql:host=127.0.0.1;dbname=blog;charset=utf8mb4',
    username: 'root',
    password: '',
    options: [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
);
