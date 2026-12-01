<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                try {
                    $pdo->prepare('DELETE FROM `blogs` WHERE id = ?')->execute([$id]);
                    admin_flash('success', 'Article deleted.');
                } catch (Throwable $e) {
                    admin_flash('error', 'Database error: ' . $e->getMessage());
                }
            }
        }
    }
    header('Location: ' . admin_url('resources/blogs.php'));
    exit;
}

$filter = (string)($_GET['status'] ?? 'all');
if (!in_array($filter, ['all', 'published', 'draft'], true)) {
    $filter = 'all';
}

$blogs = [];
$counts = ['all' => 0, 'published' => 0, 'draft' => 0];
if ($pdo) {
    try {
        $all = $pdo->query('SELECT * FROM `blogs` ORDER BY published_at DESC, id DESC')->fetchAll();
        $counts['all'] = count($all);
        foreach ($all as $b) {
            if ($b['status'] === 'published') $counts['published']++;
            elseif ($b['status'] === 'draft') $counts['draft']++;
            if ($filter === 'all' || $b['status'] === $filter) {
                $blogs[] = $b;
            }
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Insights & Blogs';
$activeNav = 'blogs';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
    <div>
      <h2 class="mb-1" style="font-family:var(--font-display);font-weight:600;font-size:24px;letter-spacing:-0.02em;">Insights &amp; Blog Articles</h2>
      <p class="text-muted small mb-0">Create, edit, and publish career guidance and study-abroad articles for the RTS website.</p>
    </div>
    <a href="<?= e(admin_url('resources/blog_editor.php')) ?>" class="rts-btn rts-btn-forest">
      <span class="material-symbols-outlined" style="font-size:18px;">add</span>
      <span>New Blog Article</span>
    </a>
  </div>

  <div class="rts-tabs">
    <a href="<?= e(admin_url('resources/blogs.php?status=all')) ?>" class="rts-tab<?= $filter === 'all' ? ' is-active' : '' ?>">All Articles (<?= $counts['all'] ?>)</a>
    <a href="<?= e(admin_url('resources/blogs.php?status=published')) ?>" class="rts-tab<?= $filter === 'published' ? ' is-active' : '' ?>">Published (<?= $counts['published'] ?>)</a>
    <a href="<?= e(admin_url('resources/blogs.php?status=draft')) ?>" class="rts-tab<?= $filter === 'draft' ? ' is-active' : '' ?>">Drafts (<?= $counts['draft'] ?>)</a>
  </div>

  <div class="rts-card p-0 overflow-hidden">
    <?php if (empty($blogs)): ?>
      <div class="p-4 text-muted small">No articles found. Click <strong>New Blog Article</strong> to create one.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table mb-0">
          <thead>
            <tr>
              <th>Article</th>
              <th>Author</th>
              <th>Publish Date</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($blogs as $b): ?>
              <tr>
                <td>
                  <strong><?= e($b['title']) ?></strong>
                  <div class="small text-muted mt-1"><?= e($b['excerpt']) ?></div>
                </td>
                <td class="small"><?= e($b['author']) ?></td>
                <td class="small text-nowrap"><?= e($b['published_at']) ?></td>
                <td>
                  <span class="rts-status rts-status-<?= $b['status'] === 'published' ? 'published' : ($b['status'] === 'draft' ? 'pending' : 'archived') ?>">
                    <?= e($b['status']) ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?= e(admin_url('resources/blog_editor.php?id=' . (int)$b['id'])) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete this article?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <button type="submit" class="rts-btn rts-btn-danger rts-btn-sm">Delete</button>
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
