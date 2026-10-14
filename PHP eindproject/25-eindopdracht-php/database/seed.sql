-- seed.sql
-- Initial data for development and testing.
-- Run after schema.sql.
--
-- Usage: mysql -u root blog < database/seed.sql

-- ============================================================
-- Authors
-- ============================================================
-- Passwords (plaintext → bcrypt):
--   kevin        → kevin123
--   donut        → donut123
--   genevieve    → genevieve123
--   gutenberg    → gutenberg123

INSERT INTO users (username, display_name, password_hash, email, role) VALUES
    ('kevin',       'Kevin van Dijk',                                '$2y$12$oUxz2kTTnIAglD9DLBfAYessdyd9/zxMl2qfmEQMCcioQdWOEzZh2', 'kevin@example.com',      'ADMIN'),
    ('donut',       'Donut van Dijk',                                '$2y$12$wAi7OwLJcU1XtiKgXdXDGuwommCc2pULgJx00Mx0DJM9BxOpIl3AO', 'donut@example.com',      'MODERATOR'),
    ('genevieve',   'Geneviève Isabella Rebecca Louise van Dijk',     '$2y$12$v4pBYWdao2/n9WZRfoMiCOWpa1uPwCLo2wDHHptrtd7BUlKQTwypK', 'genevieve@example.com',  'MODERATOR'),
    ('gutenberg',   'Project Gutenberg',                             '$2y$12$aoV8DgVgxp6s5hPYIyLojuw8ffVrd8zlrfbGJuLI/s7cnEMhSzhW.', 'gutenberg@example.com',  'AUTHOR');

-- ============================================================
-- Blacklist Words (minimum 10 required by assignment)
-- ============================================================

INSERT INTO blacklist_words (word) VALUES
    ('kut'),
    ('kanker'),
    ('hoer'),
    ('mongool'),
    ('tyfus'),
    ('tering'),
    ('godverdomme'),
    ('klootzak'),
    ('lul'),
    ('trut');
