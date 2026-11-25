<?php
declare(strict_types=1);

/**
 * Application Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * HTML-escape output safely to prevent XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or return the session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token using constant-time comparison.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Load a configuration or data PHP file from the project root.
 */
function load_data(string $relativePath): array
{
    $fullPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath);
    if (!is_file($fullPath)) {
        return [];
    }
    $data = require $fullPath;
    return is_array($data) ? $data : [];
}

/**
 * Return an optional PDO database connection if enabled and reachable.
 */
function get_db_connection(): ?PDO
{
    $db = load_data('config/database.php');
    if (empty($db['enabled'])) {
        return null;
    }

    try {
        $driver = $db['driver'] ?? 'mysql';
        if ($driver === 'pgsql') {
            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                $db['host'] ?? '127.0.0.1',
                $db['port'] ?? '5432',
                $db['database'] ?? 'portfolio_db'
            );
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $db['host'] ?? '127.0.0.1',
                $db['port'] ?? '3306',
                $db['database'] ?? 'portfolio_db',
                $db['charset'] ?? 'utf8mb4'
            );
        }

        return new PDO($dsn, (string) ($db['username'] ?? ''), (string) ($db['password'] ?? ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (Throwable $e) {
        return null;
    }
}
