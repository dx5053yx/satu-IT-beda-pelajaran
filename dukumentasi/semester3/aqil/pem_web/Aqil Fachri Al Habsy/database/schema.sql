-- ============================================================
-- TaskFlow — Database Schema
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================

CREATE DATABASE IF NOT EXISTS taskflow_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE taskflow_db;

-- ----------------------------------------------------------
-- Tabel: users
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    name                 VARCHAR(100)    NOT NULL,
    email                VARCHAR(190)    NOT NULL,
    password_hash        VARCHAR(255)    NOT NULL,
    role                 ENUM('admin','user') NOT NULL DEFAULT 'user',
    status               ENUM('active','inactive') NOT NULL DEFAULT 'active',
    must_change_password TINYINT(1)      NOT NULL DEFAULT 0,
    last_login_at        DATETIME        DEFAULT NULL,
    created_at           DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uk_email (email),
    KEY idx_role_status (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Tabel: categories
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED  NOT NULL,
    name        VARCHAR(80)   NOT NULL,
    color       CHAR(7)       NOT NULL DEFAULT '#64748B',
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uk_user_category (user_id, name),
    KEY idx_user_id (user_id),

    CONSTRAINT fk_categories_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Tabel: tasks
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS tasks (
    id            INT UNSIGNED                            NOT NULL AUTO_INCREMENT,
    user_id       INT UNSIGNED                            NOT NULL,
    category_id   INT UNSIGNED                            DEFAULT NULL,
    title         VARCHAR(160)                            NOT NULL,
    description   TEXT                                    DEFAULT NULL,
    priority      ENUM('low','medium','high')             NOT NULL DEFAULT 'medium',
    status        ENUM('todo','in_progress','completed')  NOT NULL DEFAULT 'todo',
    start_date    DATE                                    DEFAULT NULL,
    due_date      DATE                                    DEFAULT NULL,
    completed_at  DATETIME                                DEFAULT NULL,
    created_at    DATETIME                                NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME                                NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_user_status   (user_id, status),
    KEY idx_user_due      (user_id, due_date),
    KEY idx_user_category (user_id, category_id),

    CONSTRAINT fk_tasks_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    CONSTRAINT fk_tasks_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
