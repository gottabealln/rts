<?php
require_once __DIR__ . '/lib/auth.php';

if (admin_current()) {
    header('Location: ' . admin_url('index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_verify()) {
        $error = 'Invalid session token. Please refresh and try again.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        if (admin_login($email, $pass)) {
            header('Location: ' . admin_url('index.php'));
            exit;
        }
        $error = 'Invalid email address or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign In | Road To Success Admin</title>
  <link rel="icon" type="image/png" href="<?= e(site_url('assets/images/favicon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= e(admin_url('assets/admin.css')) ?>?v=<?= filemtime(__DIR__ . '/assets/admin.css') ?>">
</head>
<body class="rts-admin-body">
  <div class="rts-login-page">
    <div class="rts-login-back">
      <a href="<?= e(site_url('index.php')) ?>">
        <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
        <span>Back to website</span>
      </a>
    </div>

    <main class="rts-login-box">
      <a href="<?= e(site_url('index.php')) ?>" class="d-inline-block">
        <img src="<?= e(site_url('assets/images/rts-logo-color.png?v=2')) ?>" alt="Road To Success" class="rts-login-logo">
      </a>
      <h1 class="mb-1" style="font-family:var(--font-display);font-weight:600;font-size:21px;">Sign in</h1>
      <p class="text-muted small mb-4">Enter your admin credentials to continue.</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 px-3 small mb-3 d-flex align-items-center gap-2">
          <span class="material-symbols-outlined" style="font-size:18px;">error</span>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" autocomplete="on">
        <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
        <div class="mb-3">
          <label for="adminEmail" class="form-label small fw-medium">Email</label>
          <input type="email" id="adminEmail" name="email" class="form-control rts-input" required autofocus placeholder="admin@roadtosuccess.co.in" value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-4">
          <label for="adminPassword" class="form-label small fw-medium">Password</label>
          <div class="rts-pwd-wrap">
            <input type="password" id="adminPassword" name="password" class="form-control rts-input pe-5" required placeholder="Enter your password">
            <button type="button" class="rts-pwd-toggle" id="togglePwd" aria-label="Toggle password visibility">
              <span class="material-symbols-outlined" id="pwdIcon">visibility</span>
            </button>
          </div>
        </div>
        <button type="submit" class="rts-btn rts-btn-forest w-100 py-2">Sign in</button>
      </form>
    </main>

    <div class="rts-login-foot">
      &copy; 2026 Road To Success (RTS) &middot; Admin Console
    </div>
  </div>

  <script>
    document.getElementById('togglePwd')?.addEventListener('click', function () {
      var input = document.getElementById('adminPassword');
      var icon = document.getElementById('pwdIcon');
      if (!input || !icon) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      icon.textContent = show ? 'visibility_off' : 'visibility';
    });
  </script>
</body>
</html>
