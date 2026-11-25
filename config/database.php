<?php
declare(strict_types=1);

/**
 * Optional Database Configuration (MySQL / PostgreSQL via PDO)
 *
 * Set 'enabled' => true and provide your credentials to persist contact messages
 * directly to MySQL or PostgreSQL. When disabled (or if the database is unreachable),
 * the contact API gracefully falls back to secure local JSON storage in storage/messages/.
 */
return [
    'enabled' => false,
    'driver' => 'mysql', // Supported: 'mysql' or 'pgsql'
    'host' => '127.0.0.1',
    'port' => '3306',    // 3306 for MySQL, 5432 for PostgreSQL
    'database' => 'portfolio_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
