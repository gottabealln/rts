<?php
$adminUser = admin_require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$activeNav = $activeNav ?? 'dashboard';
$badges = admin_badge_counts();
$flash = admin_get_flash();
$dbOnline = getDbConnection() !== null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($pageTitle) ?> | RTS Admin</title>
  <link rel="icon" type="image/png" href="<?= e(site_url('assets/images/favicon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= e(admin_url('assets/admin.css')) ?>?v=<?= filemtime(__DIR__ . '/assets/admin.css') ?>">
</head>
<body class="rts-admin-body">
<div class="rts-sidebar-backdrop" id="rtsSidebarBackdrop"></div>

<div class="rts-admin-shell">
  <!-- TechBound-style Crisp White Sidebar -->
  <aside class="rts-sidebar" id="rtsSidebar">
    <div class="d-flex flex-column flex-grow-1">
      <div class="rts-sidebar-brand">
        <a href="<?= e(admin_url('index.php')) ?>">
          <img src="<?= e(site_url('assets/images/rts-logo-color.png?v=2')) ?>" alt="Road To Success">
        </a>
        <button type="button" class="rts-btn rts-btn-outline rts-btn-sm rts-mobile-toggle" id="sidebarClose" aria-label="Close menu">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <nav class="rts-sidebar-nav" aria-label="Admin Navigation">
        <span class="rts-nav-group-label">Menu</span>
        <a href="<?= e(admin_url('index.php')) ?>" class="rts-nav-item<?= $activeNav === 'dashboard' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/reviews.php')) ?>" class="rts-nav-item<?= $activeNav === 'reviews' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">rate_review</span>
            <span>Review Approvals</span>
          </span>
          <?php if ($badges['pending_reviews'] > 0): ?>
            <span class="rts-nav-badge rts-nav-badge-amber"><?= (int)$badges['pending_reviews'] ?></span>
          <?php endif; ?>
        </a>
        <a href="<?= e(admin_url('resources/leads.php')) ?>" class="rts-nav-item<?= $activeNav === 'leads' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">mail</span>
            <span>Enquiries &amp; Bookings</span>
          </span>
          <?php if ($badges['new_leads'] > 0): ?>
            <span class="rts-nav-badge"><?= (int)$badges['new_leads'] ?></span>
          <?php endif; ?>
        </a>

        <span class="rts-nav-group-label">Website CMS</span>
        <a href="<?= e(admin_url('resources/pages_seo.php')) ?>" class="rts-nav-item<?= $activeNav === 'pages_seo' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">travel_explore</span>
            <span>Pages &amp; SEO</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/pages.php')) ?>" class="rts-nav-item<?= $activeNav === 'pages' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">web</span>
            <span>Page Content</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/services.php')) ?>" class="rts-nav-item<?= $activeNav === 'services' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">design_services</span>
            <span>Services</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/blogs.php')) ?>" class="rts-nav-item<?= $activeNav === 'blogs' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">article</span>
            <span>Insights &amp; Blogs</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/faqs.php')) ?>" class="rts-nav-item<?= $activeNav === 'faqs' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">help_outline</span>
            <span>FAQs</span>
          </span>
        </a>
        <a href="<?= e(admin_url('resources/stats.php')) ?>" class="rts-nav-item<?= $activeNav === 'stats' ? ' is-active' : '' ?>">
          <span class="rts-nav-item-left">
            <span class="material-symbols-outlined">tune</span>
            <span>Stats &amp; Settings</span>
          </span>
        </a>
      </nav>
    </div>

    <div class="rts-sidebar-foot">
      <div class="rts-sidebar-user">
        <strong><?= e($adminUser['name']) ?></strong>
        <span><?= e($adminUser['email']) ?></span>
      </div>
      <div class="rts-sidebar-actions">
        <a href="<?= e(site_url('index.php')) ?>" target="_blank" class="rts-sidebar-btn">
          <span class="material-symbols-outlined" style="font-size:15px;">open_in_new</span>
          <span>Site</span>
        </a>
        <a href="<?= e(admin_url('logout.php')) ?>" class="rts-sidebar-btn">
          <span class="material-symbols-outlined" style="font-size:15px;">logout</span>
          <span>Sign Out</span>
        </a>
      </div>
    </div>
  </aside>

  <!-- Main Workspace -->
  <div class="rts-admin-main">
    <header class="rts-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="rts-btn rts-btn-outline rts-btn-sm rts-mobile-toggle" id="sidebarToggle" aria-label="Open menu">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <h1 class="rts-topbar-title"><?= e($pageTitle) ?></h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= e(admin_url('resources/reviews.php?filter=pending')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">
          <span class="material-symbols-outlined" style="font-size:16px;">rate_review</span>
          <span>Pending (<?= (int)$badges['pending_reviews'] ?>)</span>
        </a>
        <a href="<?= e(site_url('book-appointment.php')) ?>" target="_blank" class="rts-btn rts-btn-forest rts-btn-sm">
          <span class="material-symbols-outlined" style="font-size:16px;">calendar_month</span>
          <span>Booking Page</span>
        </a>
      </div>
    </header>

    <main class="rts-admin-content">
      <?php if (!$dbOnline): ?>
        <div class="alert alert-warning border mb-4 small" role="alert">
          <strong>Database offline (read-only preview):</strong> MySQL is not currently reachable. Start MySQL in XAMPP (or set <code>RTS_DB_*</code> on Render) to save changes and approve reviews.
        </div>
      <?php endif; ?>

      <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-danger' ?> border mb-4 small" role="status">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>
