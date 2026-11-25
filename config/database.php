<?php
declare(strict_types=1);

/**
 * Optional Database Configuration (MySQL / PostgreSQL via PDO)
 *
 * Automatically reads Render's DATABASE_URL (PostgreSQL/MySQL) or DB_* environment
 * variables if configured. When not configured, the contact API gracefully persists
 * messages to storage/messages/submissions.jsonl.
 */

$databaseUrl = getenv('DATABASE_URL') ?: '';
if ($databaseUrl !== '') {
    $parts = parse_url($databaseUrl);
    if (is_array($parts)) {
        $scheme = strtolower((string) ($parts['scheme'] ?? 'pgsql'));
        $driver = in_array($scheme, ['postgres', 'postgresql', 'pgsql'], true) ? 'pgsql' : 'mysql';
        return [
            'enabled' => true,
            'driver' => $driver,
            'host' => (string) ($parts['host'] ?? '127.0.0.1'),
            'port' => (string) ($parts['port'] ?? ($driver === 'pgsql' ? '5432' : '3306')),
            'database' => ltrim((string) ($parts['path'] ?? '/portfolio_db'), '/'),
            'username' => isset($parts['user']) ? urldecode((string) $parts['user']) : '',
            'password' => isset($parts['pass']) ? urldecode((string) $parts['pass']) : '',
            'charset' => 'utf8mb4',
        ];
    }
}

$envEnabled = getenv('DB_ENABLED');
$enabled = $envEnabled !== false
    ? in_array(strtolower($envEnabled), ['1', 'true', 'yes', 'on'], true)
    : false;

return [
    'enabled' => $enabled,
    'driver' => getenv('DB_DRIVER') ?: 'mysql', // Supported: 'mysql' or 'pgsql'
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',      // 3306 for MySQL, 5432 for PostgreSQL
    'database' => getenv('DB_DATABASE') ?: 'portfolio_db',
    'username' => getenv('DB_USERNAME') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'charset' => 'utf8mb4',
];
