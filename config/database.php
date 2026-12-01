<?php
/**
 * Database connection & query helpers (PDO / MySQL for XAMPP)
 */

define('DB_HOST', getenv('RTS_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('RTS_DB_PORT') ?: '3306');
define('DB_NAME', getenv('RTS_DB_NAME') ?: 'rts_db');
define('DB_USER', getenv('RTS_DB_USER') ?: 'root');
define('DB_PASS', getenv('RTS_DB_PASS') !== false ? getenv('RTS_DB_PASS') : '');

/**
 * Returns a shared PDO instance, or null if the database is unreachable.
 */
function getDbConnection(): ?PDO
{
    static $pdo = false;

    if ($pdo !== false) {
        return $pdo;
    }

    // Fast pre-flight check: verify MySQL responds with a greeting packet within 400ms
    // so a stalled/frozen XAMPP mysqld process can never hang page loads.
    $fp = @fsockopen(DB_HOST, (int)DB_PORT, $errno, $errstr, 0.4);
    if (!$fp) {
        $pdo = null;
        return null;
    }
    stream_set_timeout($fp, 0, 400000);
    $greeting = @fread($fp, 4);
    fclose($fp);
    if ($greeting === false || strlen($greeting) < 4) {
        $pdo = null;
        return null;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $prevTimeout = ini_get('default_socket_timeout');
    ini_set('default_socket_timeout', '2');

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 2,
        ]);
    } catch (PDOException $e) {
        $pdo = null;
    } finally {
        if ($prevTimeout !== false) {
            ini_set('default_socket_timeout', (string)$prevTimeout);
        }
    }

    return $pdo;
}

/**
 * Fetch rows from a query with a safe fallback array when DB is offline or empty.
 */
function dbFetchAllOrFallback(string $sql, array $params = [], array $fallback = []): array
{
    $pdo = getDbConnection();
    if (!$pdo) {
        return $fallback;
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        return !empty($rows) ? $rows : $fallback;
    } catch (PDOException $e) {
        return $fallback;
    }
}

/**
 * Fetch site_settings as an associative key => value map.
 */
function getSiteSettings(array $defaults = []): array
{
    $pdo = getDbConnection();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $stmt = $pdo->query('SELECT setting_key, setting_value FROM site_settings');
        $map = $defaults;
        foreach ($stmt->fetchAll() as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    } catch (PDOException $e) {
        return $defaults;
    }
}

/**
 * Fetch editable page section content from `page_sections` with safe defaults.
 * Caches all sections for a given page_key in memory for the current request.
 */
function getPageContent(string $pageKey, string $sectionKey, array $defaults = []): array
{
    static $cache = [];

    if (!isset($cache[$pageKey])) {
        $cache[$pageKey] = [];
        $pdo = getDbConnection();
        if ($pdo) {
            try {
                $stmt = $pdo->prepare(
                    'SELECT section_key, eyebrow, title, subtitle, body, cta_label, cta_url FROM page_sections WHERE page_key = :page_key'
                );
                $stmt->execute([':page_key' => $pageKey]);
                foreach ($stmt->fetchAll() as $row) {
                    $cache[$pageKey][$row['section_key']] = $row;
                }
            } catch (PDOException $e) {
                $cache[$pageKey] = [];
            }
        }
    }

    $stored = $cache[$pageKey][$sectionKey] ?? [];
    $merged = $defaults;
    foreach (['eyebrow', 'title', 'subtitle', 'body', 'cta_label', 'cta_url'] as $field) {
        if (isset($stored[$field]) && trim((string)$stored[$field]) !== '') {
            $merged[$field] = (string)$stored[$field];
        }
    }
    return $merged;
}

/**
 * Fetch SEO metadata (meta title, description, keywords, JSON-LD schema) for a PHP page file.
 */
function getPageSeo(string $fileName): ?array
{
    $pdo = getDbConnection();
    if (!$pdo) {
        return null;
    }
    try {
        $stmt = $pdo->prepare('SELECT * FROM `page_seo` WHERE `file_name` = ? AND `is_active` = 1 LIMIT 1');
        $stmt->execute([$fileName]);
        $row = $stmt->fetch();
        return $row ?: null;
    } catch (PDOException $e) {
        return null;
    }
}
