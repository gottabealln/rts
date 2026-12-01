<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

if ($pdo) {
    try {
        $pdo->query('SELECT 1 FROM `page_seo` LIMIT 1');
    } catch (Throwable $e) {
        unset($_SESSION['_rts_tables_checked']);
        admin_ensure_tables();
    }
}

$filter = (string)($_GET['category'] ?? 'all');
if (!in_array($filter, ['all', 'core', 'service', 'landing'], true)) {
    $filter = 'all';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                try {
                    $pdo->prepare('DELETE FROM `page_seo` WHERE id = ?')->execute([$id]);
                    admin_flash('success', 'Page SEO record deleted.');
                } catch (Throwable $e) {
                    admin_flash('error', 'Database error: ' . $e->getMessage());
                }
            }
        }
    }
    header('Location: ' . admin_url('resources/pages_seo.php?category=' . urlencode($filter)));
    exit;
}

$pages = [];
$counts = ['all' => 0, 'core' => 0, 'service' => 0, 'landing' => 0];

if ($pdo) {
    try {
        $allRows = $pdo->query('SELECT * FROM `page_seo` ORDER BY FIELD(category, "core", "service", "landing"), id ASC')->fetchAll();
        $counts['all'] = count($allRows);
        foreach ($allRows as $r) {
            $cat = (string)$r['category'];
            if (isset($counts[$cat])) {
                $counts[$cat]++;
            }
            if ($filter === 'all' || $cat === $filter) {
                $pages[] = $r;
            }
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Pages & SEO';
$activeNav = 'pages_seo';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
    <div>
      <h2 class="mb-1" style="font-family:var(--font-display);font-weight:600;font-size:24px;letter-spacing:-0.02em;">Pages &amp; SEO Settings</h2>
      <p class="text-muted small mb-0">Manage Meta Title, Meta Description, URL Slug, Primary Keyword, Schema JSON-LD, and Image Alt text for every page across the website.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <span class="rts-btn rts-btn-outline rts-btn-sm" style="cursor:default;"><?= (int)$counts['all'] ?> pages</span>
      <a href="<?= e(admin_url('resources/seo_editor.php')) ?>" class="rts-btn rts-btn-forest">
        <span class="material-symbols-outlined" style="font-size:18px;">add</span>
        <span>New Page</span>
      </a>
    </div>
  </div>

  <div class="rts-tabs">
    <a href="<?= e(admin_url('resources/pages_seo.php?category=all')) ?>" class="rts-tab<?= $filter === 'all' ? ' is-active' : '' ?>">All Pages <span class="ms-1 opacity-75"><?= $counts['all'] ?></span></a>
    <a href="<?= e(admin_url('resources/pages_seo.php?category=core')) ?>" class="rts-tab<?= $filter === 'core' ? ' is-active' : '' ?>">Core Pages <span class="ms-1 opacity-75"><?= $counts['core'] ?></span></a>
    <a href="<?= e(admin_url('resources/pages_seo.php?category=service')) ?>" class="rts-tab<?= $filter === 'service' ? ' is-active' : '' ?>">Service Pages <span class="ms-1 opacity-75"><?= $counts['service'] ?></span></a>
    <a href="<?= e(admin_url('resources/pages_seo.php?category=landing')) ?>" class="rts-tab<?= $filter === 'landing' ? ' is-active' : '' ?>">Landing &amp; Booking <span class="ms-1 opacity-75"><?= $counts['landing'] ?></span></a>
  </div>

  <div class="rts-card p-0 overflow-hidden">
    <?php if (empty($pages)): ?>
      <div class="p-4 text-muted small">No pages found in this category.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table mb-0">
          <thead>
            <tr>
              <th>Service / Page</th>
              <th>URL Slug</th>
              <th>Primary Keyword</th>
              <th>SEO Completeness</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pages as $p): ?>
              <?php
              $hasMeta = trim((string)$p['meta_title']) !== '' && trim((string)$p['meta_description']) !== '';
              $hasSchema = trim((string)$p['schema_json']) !== '';
              $hasAlt = trim((string)$p['image_alt']) !== '';
              ?>
              <tr>
                <td>
                  <strong><?= e($p['page_name']) ?></strong>
                  <div class="small text-muted"><?= e($p['file_name']) ?></div>
                </td>
                <td>
                  <span class="small fw-medium" style="color:var(--rts-forest);font-family:monospace;"><?= e($p['url_slug']) ?></span>
                </td>
                <td class="small text-muted" style="max-width:240px;">
                  <?= e($p['primary_keyword'] ?: '—') ?>
                </td>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    <span class="rts-status rts-status-<?= $hasMeta ? 'published' : 'archived' ?>">Meta</span>
                    <span class="rts-status rts-status-<?= $hasSchema ? 'published' : 'archived' ?>">Schema</span>
                    <span class="rts-status rts-status-<?= $hasAlt ? 'published' : 'archived' ?>">Alt</span>
                  </div>
                </td>
                <td>
                  <span class="rts-status rts-status-<?= $p['is_active'] ? 'published' : 'archived' ?>">
                    <?= $p['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?= e(admin_url('resources/faqs.php')) ?>" class="small text-decoration-none text-muted me-2">FAQs</a>
                  <a href="<?= e(admin_url('resources/seo_editor.php?id=' . (int)$p['id'])) ?>" class="small fw-semibold text-decoration-none me-2" style="color:var(--rts-forest);">Edit SEO</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete SEO record for <?= e($p['page_name']) ?>?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="btn btn-link btn-sm p-0 text-danger text-decoration-none small">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
