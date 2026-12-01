<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        try {
            if ($action === 'delete') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $pdo->prepare('DELETE FROM `blogs` WHERE id = ?')->execute([$id]);
                    admin_flash('success', 'Article deleted.');
                }
            } elseif ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);
                $title = trim((string)($_POST['title'] ?? ''));
                $slug = trim((string)($_POST['slug'] ?? ''));
                if ($slug === '') {
                    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-')) . '-' . substr(md5($title . microtime()), 0, 4);
                }
                $excerpt = trim((string)($_POST['excerpt'] ?? ''));
                $content = trim((string)($_POST['content'] ?? ''));
                $author = trim((string)($_POST['author'] ?? 'Anandhi Iyer'));
                $pubDate = trim((string)($_POST['published_at'] ?? date('Y-m-d')));
                $status = in_array((string)($_POST['status'] ?? 'published'), ['draft', 'published', 'archived'], true) ? (string)$_POST['status'] : 'published';
                $featured = isset($_POST['is_featured']) ? 1 : 0;

                if ($title === '' || $excerpt === '') {
                    admin_flash('error', 'Title and excerpt are required.');
                } elseif ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE `blogs` SET title=?, excerpt=?, content=?, author=?, published_at=?, is_featured=?, status=? WHERE id=?');
                    $stmt->execute([$title, $excerpt, $content, $author, $pubDate, $featured, $status, $id]);
                    admin_flash('success', 'Article updated.');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO `blogs` (title, slug, excerpt, content, author, featured_image, published_at, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$title, $slug, $excerpt, $content, $author, 'assets/images/insight-card.png', $pubDate, $featured, $status]);
                    admin_flash('success', 'Article published.');
                }
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/blogs.php'));
    exit;
}

$blogs = [];
$editRow = null;
if ($pdo) {
    try {
        $blogs = $pdo->query('SELECT * FROM `blogs` ORDER BY published_at DESC, id DESC')->fetchAll();
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM `blogs` WHERE id = ?');
            $st->execute([$editId]);
            $editRow = $st->fetch() ?: null;
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Insights & Blogs Manager';
$activeNav = 'blogs';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Published &amp; Draft Insights</h2>
    </div>
    <?php if (empty($blogs)): ?>
      <p class="text-muted small mb-0">No blog posts yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>Article</th>
              <th>Author</th>
              <th>Date</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($blogs as $b): ?>
              <tr>
                <td>
                  <strong><?= e($b['title']) ?></strong>
                  <div class="small text-muted"><?= e($b['excerpt']) ?></div>
                </td>
                <td class="small"><?= e($b['author']) ?></td>
                <td class="small text-nowrap"><?= e($b['published_at']) ?></td>
                <td>
                  <span class="rts-status rts-status-<?= $b['status'] === 'published' ? 'published' : ($b['status'] === 'draft' ? 'pending' : 'archived') ?>">
                    <?= e($b['status']) ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?= e(admin_url('resources/blogs.php?edit=' . (int)$b['id'])) ?>#blogForm" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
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

  <div class="rts-card" id="blogForm">
    <div class="rts-card-head">
      <h2 class="rts-card-title"><?= $editRow ? 'Edit Article #' . (int)$editRow['id'] : 'Publish New Insight' ?></h2>
      <?php if ($editRow): ?>
        <a href="<?= e(admin_url('resources/blogs.php')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Cancel</a>
      <?php endif; ?>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Article Title</label>
          <input type="text" name="title" class="form-control rts-input" required value="<?= e($editRow['title'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label small fw-medium">Author</label>
          <input type="text" name="author" class="form-control rts-input" value="<?= e($editRow['author'] ?? 'Anandhi Iyer') ?>">
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label small fw-medium">Publish Date</label>
          <input type="date" name="published_at" class="form-control rts-input" value="<?= e($editRow['published_at'] ?? date('Y-m-d')) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-medium">Short Excerpt</label>
        <textarea name="excerpt" rows="2" class="form-control rts-input" required><?= e($editRow['excerpt'] ?? '') ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-medium">Full Content (Optional)</label>
        <textarea name="content" rows="4" class="form-control rts-input"><?= e($editRow['content'] ?? '') ?></textarea>
      </div>

      <div class="row g-3 align-items-center mb-3">
        <div class="col-6 col-md-3">
          <select name="status" class="form-select rts-input">
            <?php $curSt = (string)($editRow['status'] ?? 'published'); ?>
            <option value="published"<?= $curSt === 'published' ? ' selected' : '' ?>>Published</option>
            <option value="draft"<?= $curSt === 'draft' ? ' selected' : '' ?>>Draft</option>
            <option value="archived"<?= $curSt === 'archived' ? ' selected' : '' ?>>Archived</option>
          </select>
        </div>
        <div class="col-6 col-md-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_featured" id="blogFeatured"<?= !empty($editRow['is_featured']) ? ' checked' : '' ?>>
            <label class="form-check-label small" for="blogFeatured">Feature on Homepage</label>
          </div>
        </div>
      </div>

      <button type="submit" class="rts-btn rts-btn-forest"><?= $editRow ? 'Save Article' : 'Publish Article' ?></button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
