<?php
/**
 * One-command database initializer for Road To Success (RTS).
 * Usage: php database/setup.php
 */

$host = getenv('RTS_DB_HOST') ?: '127.0.0.1';
$port = getenv('RTS_DB_PORT') ?: '3306';
$user = getenv('RTS_DB_USER') ?: 'root';
$pass = getenv('RTS_DB_PASS') !== false ? getenv('RTS_DB_PASS') : '';

ini_set('default_socket_timeout', '5');

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $host, $port),
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]
    );

    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $seed   = file_get_contents(__DIR__ . '/seed.sql');

    $pdo->exec($schema);
    $pdo->exec($seed);

    $pdo->exec('USE `rts_db`');
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    echo "Database `rts_db` initialized successfully!\n";
    foreach ($tables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
        echo "  - {$table}: {$count} rows\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, "Database setup failed: " . $e->getMessage() . "\n");
    exit(1);
}
