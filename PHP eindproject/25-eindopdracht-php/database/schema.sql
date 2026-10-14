-- schema.sql
-- Database structure for the PHP blog system.
-- Run against MariaDB to create all tables from scratch.
--
-- Requires: MariaDB 10.5+ with utf8mb4 support.
-- Usage:   mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS blog
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE blog;

-- ============================================================
-- Users
-- ============================================================

CREATE TABLE users (
    id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    username        VARCHAR(50)     NOT NULL,
    display_name    VARCHAR(150)    NOT NULL,
    password_hash   VARCHAR(255)    NOT NULL,
    email           VARCHAR(255)    NOT NULL,
    role            ENUM('AUTHOR', 'MODERATOR', 'ADMIN') NOT NULL DEFAULT 'AUTHOR',
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at      DATETIME        NULL DEFAULT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Posts
-- ============================================================

CREATE TABLE posts (
    id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    author_id       INT UNSIGNED    NOT NULL,
    title           VARCHAR(255)    NOT NULL,
    slug            VARCHAR(255)    NOT NULL,
    content         LONGTEXT        NOT NULL,
    published_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    status          ENUM('PUBLISHED', 'DRAFT') NOT NULL DEFAULT 'DRAFT',

    PRIMARY KEY (id),
    UNIQUE KEY uq_posts_slug (slug),
    KEY idx_posts_author (author_id),
    KEY idx_posts_published (published_at),

    CONSTRAINT fk_posts_author
        FOREIGN KEY (author_id) REFERENCES users (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Comments
-- ============================================================

CREATE TABLE comments (
    id                  INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    post_id             INT UNSIGNED    NOT NULL,
    parent_comment_id   INT UNSIGNED    NULL DEFAULT NULL,
    created_by_user_id  INT UNSIGNED    NULL DEFAULT NULL,
    visitor_name        VARCHAR(100)    NULL DEFAULT NULL,
    content             TEXT            NOT NULL,
    ip_address          VARCHAR(45)     NULL DEFAULT NULL,
    created_at          DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at          DATETIME        NULL DEFAULT NULL,
    deleted_by_user_id  INT UNSIGNED    NULL DEFAULT NULL,
    deletion_reason     VARCHAR(255)    NULL DEFAULT NULL,
    purged_at           DATETIME        NULL DEFAULT NULL,
    purged_by_user_id   INT UNSIGNED    NULL DEFAULT NULL,

    PRIMARY KEY (id),
    KEY idx_comments_post (post_id),
    KEY idx_comments_parent (parent_comment_id),

    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_comments_parent
        FOREIGN KEY (parent_comment_id) REFERENCES comments (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    CONSTRAINT fk_comments_created_by
        FOREIGN KEY (created_by_user_id) REFERENCES users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    CONSTRAINT fk_comments_deleted_by
        FOREIGN KEY (deleted_by_user_id) REFERENCES users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    CONSTRAINT fk_comments_purged_by
        FOREIGN KEY (purged_by_user_id) REFERENCES users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Blacklist Words
-- ============================================================

CREATE TABLE blacklist_words (
    id      INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    word    VARCHAR(100)    NOT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_blacklist_word (word)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
