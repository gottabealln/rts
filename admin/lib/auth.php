<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function admin_base_path(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/admin/index.php');
    $pos = strpos($script, '/admin');
    if ($pos !== false) {
        return substr($script, 0, $pos + 6);
    }
    return '/admin';
}

function admin_url(string $path = ''): string
{
    return rtrim(admin_base_path(), '/') . '/' . ltrim($path, '/');
}

function site_url(string $path = ''): string
{
    $base = preg_replace('#/admin$#', '', admin_base_path());
    return rtrim((string)$base, '/') . '/' . ltrim($path, '/');
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['_rts_csrf'])) {
        $_SESSION['_rts_csrf'] = bin2hex(random_bytes(24));
    }
    return (string)$_SESSION['_rts_csrf'];
}

function admin_csrf_verify(): bool
{
    $token = (string)($_POST['_csrf'] ?? '');
    return $token !== '' && isset($_SESSION['_rts_csrf']) && hash_equals((string)$_SESSION['_rts_csrf'], $token);
}

function admin_flash(string $type, string $message): void
{
    $_SESSION['_rts_flash'] = ['type' => $type, 'message' => $message];
}

function admin_get_flash(): ?array
{
    if (empty($_SESSION['_rts_flash'])) {
        return null;
    }
    $flash = $_SESSION['_rts_flash'];
    unset($_SESSION['_rts_flash']);
    return $flash;
}

function admin_bootstrap_credentials(): array
{
    return [
        'name'  => 'RTS Super Admin',
        'email' => getenv('RTS_ADMIN_EMAIL') ?: 'admin@roadtosuccess.co.in',
        'pass'  => getenv('RTS_ADMIN_PASS') ?: 'Admin12345!',
    ];
}

function admin_ensure_tables(): void
{
    if (!empty($_SESSION['_rts_tables_checked'])) {
        return;
    }
    $pdo = getDbConnection();
    if (!$pdo) {
        return;
    }

    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `admin_users` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `name` VARCHAR(120) NOT NULL,
              `email` VARCHAR(180) NOT NULL,
              `password_hash` VARCHAR(255) NOT NULL,
              `role` ENUM('admin', 'editor') NOT NULL DEFAULT 'admin',
              `active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_admin_users_email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `page_sections` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `page_key` VARCHAR(60) NOT NULL,
              `section_key` VARCHAR(60) NOT NULL,
              `eyebrow` VARCHAR(180) NULL,
              `title` VARCHAR(255) NULL,
              `subtitle` TEXT NULL,
              `body` TEXT NULL,
              `cta_label` VARCHAR(120) NULL,
              `cta_url` VARCHAR(255) NULL,
              `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_page_section` (`page_key`, `section_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Ensure testimonials status ENUM supports 'pending'
        try {
            $col = $pdo->query("SHOW COLUMNS FROM `testimonials` LIKE 'status'")->fetch();
            if ($col && strpos((string)$col['Type'], "'pending'") === false) {
                $pdo->exec("ALTER TABLE `testimonials` MODIFY `status` ENUM('pending','draft','published','archived') NOT NULL DEFAULT 'pending'");
            }
        } catch (Throwable $e) {
            // Skip if testimonials table doesn't exist yet
        }

        // Seed default admin user if table is empty
        $count = (int)$pdo->query("SELECT COUNT(*) FROM `admin_users`")->fetchColumn();
        if ($count === 0) {
            $boot = admin_bootstrap_credentials();
            $stmt = $pdo->prepare('INSERT INTO `admin_users` (name, email, password_hash, role, active) VALUES (?, ?, ?, ?, 1)');
            $stmt->execute([$boot['name'], strtolower($boot['email']), password_hash($boot['pass'], PASSWORD_DEFAULT), 'admin']);
        }

        $_SESSION['_rts_tables_checked'] = true;
    } catch (Throwable $e) {
        // Ignore if DB permissions/tables are unavailable
    }
}

function admin_current(): ?array
{
    return $_SESSION['rts_admin'] ?? null;
}

function admin_login(string $email, string $password): bool
{
    admin_ensure_tables();
    $emailClean = strtolower(trim($email));
    $pdo = getDbConnection();

    if ($pdo) {
        try {
            $stmt = $pdo->prepare('SELECT * FROM `admin_users` WHERE LOWER(email) = ? AND active = 1 LIMIT 1');
            $stmt->execute([$emailClean]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, (string)$user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['rts_admin'] = [
                    'id'    => (int)$user['id'],
                    'name'  => (string)$user['name'],
                    'email' => (string)$user['email'],
                    'role'  => (string)$user['role'],
                ];
                return true;
            }
        } catch (Throwable $e) {
            // Fall through to bootstrap check
        }
    }

    // Bootstrap fallback (works even if MySQL is offline locally)
    $boot = admin_bootstrap_credentials();
    if ($emailClean === strtolower($boot['email']) && hash_equals($boot['pass'], $password)) {
        session_regenerate_id(true);
        $_SESSION['rts_admin'] = [
            'id'          => 0,
            'name'        => $boot['name'],
            'email'       => $boot['email'],
            'role'        => 'admin',
            'is_fallback' => true,
        ];
        return true;
    }

    return false;
}

function admin_logout(): void
{
    unset($_SESSION['rts_admin']);
    session_regenerate_id(true);
}

function admin_require_login(): array
{
    $user = admin_current();
    if (!$user) {
        header('Location: ' . admin_url('login.php'));
        exit;
    }
    admin_ensure_tables();
    return $user;
}

function admin_badge_counts(): array
{
    $counts = ['pending_reviews' => 0, 'new_leads' => 0];
    $pdo = getDbConnection();
    if (!$pdo) {
        return $counts;
    }
    try {
        $counts['pending_reviews'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` IN ('pending','draft')")->fetchColumn();
    } catch (Throwable $e) {}
    try {
        $counts['new_leads'] = (int)$pdo->query("SELECT COUNT(*) FROM `leads` WHERE `status` = 'new'")->fetchColumn();
    } catch (Throwable $e) {}
    return $counts;
}
