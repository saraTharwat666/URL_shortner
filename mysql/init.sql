-- Create the database
CREATE DATABASE IF NOT EXISTS urlshortener;
USE urlshortener;

-- Main table: stores all shortened URLs
CREATE TABLE IF NOT EXISTS urls (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    short_code   VARCHAR(10)  NOT NULL UNIQUE,
    original_url TEXT         NOT NULL,
    clicks       INT UNSIGNED DEFAULT 0,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_short_code (short_code)
);