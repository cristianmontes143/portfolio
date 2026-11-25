-- ============================================================================
-- Portfolio Database Schema (MySQL 8+ & PostgreSQL 13+ compatible notes)
-- Import this file if you enable database persistence in config/database.php
-- ============================================================================

-- MySQL version:
CREATE TABLE IF NOT EXISTS contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_created_at (created_at),
    INDEX idx_contact_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- PostgreSQL equivalent (uncomment if using driver => 'pgsql'):
-- ----------------------------------------------------------------------------
-- CREATE TABLE IF NOT EXISTS contact_messages (
--     id BIGSERIAL PRIMARY KEY,
--     name VARCHAR(100) NOT NULL,
--     email VARCHAR(150) NOT NULL,
--     subject VARCHAR(150) NOT NULL,
--     message TEXT NOT NULL,
--     ip_address VARCHAR(45),
--     user_agent VARCHAR(255),
--     is_read BOOLEAN NOT NULL DEFAULT FALSE,
--     created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
-- );
-- CREATE INDEX IF NOT EXISTS idx_contact_created_at ON contact_messages (created_at);
-- CREATE INDEX IF NOT EXISTS idx_contact_email ON contact_messages (email);
