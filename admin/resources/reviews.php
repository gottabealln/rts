<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

$filter = (string)($_GET['filter'] ?? 'all');
$allowedFilters = ['all', 'pending', 'published', 'archived'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

// Handle POST actions (Approve, Reject/Archive, Delete, Create/Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        try {
            if ($action === 'set_status') {
                $id = (int)($_POST['id'] ?? 0);
                $status = (string)($_POST['status'] ?? 'published');
                if ($id > 0 && in_array($status, ['pending', 'published', 'archived'], true)) {
                    $stmt = $pdo->prepare('UPDATE `testimonials` SET `status` = ? WHERE `id` = ?');
                    $stmt->execute([$status, $id]);
                    $msg = $status === 'published' ? 'Review approved and published live.' : ($status === 'archived' ? 'Review rejected and archived.' : 'Review moved back to pending.');
                    admin_flash('success', $msg);
                }
            } elseif ($action === 'delete') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $pdo->prepare('DELETE FROM `testimonials` WHERE `id` = ?');
                    $stmt->execute([$id]);
                    admin_flash('success', 'Review deleted.');
                }
            } elseif ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);
                $name = trim((string)($_POST['client_name'] ?? ''));
                $role = trim((string)($_POST['client_role'] ?? 'Student'));
                $inst = trim((string)($_POST['company_or_university'] ?? ''));
                $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
                $quote = trim((string)($_POST['quote'] ?? ''));
                $status = (string)($_POST['status'] ?? 'published');
                if (!in_array($status, ['pending', 'published', 'archived'], true)) {
                    $status = 'published';
                }

                if ($name === '' || $quote === '') {
                    admin_flash('error', 'Name and review text are required.');
                } elseif ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE `testimonials` SET client_name=?, client_role=?, company_or_university=?, rating=?, quote=?, status=? WHERE id=?');
                    $stmt->execute([$name, $role, $inst !== '' ? $inst : null, $rating, $quote, $status, $id]);
                    admin_flash('success', 'Review updated.');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO `testimonials` (client_name, client_role, company_or_university, rating, quote, is_featured, display_order, status) VALUES (?, ?, ?, ?, ?, 1, 10, ?)');
                    $stmt->execute([$name, $role, $inst !== '' ? $inst : null, $rating, $quote, $status]);
                    admin_flash('success', 'New review added.');
                }
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/reviews.php?filter=' . urlencode($filter)));
    exit;
}

$reviews = [];
$editReview = null;
$counts = ['all' => 0, 'pending' => 0, 'published' => 0, 'archived' => 0];

if ($pdo) {
    try {
        $counts['all'] = (int)$pdo->query('SELECT COUNT(*) FROM `testimonials`')->fetchColumn();
        $counts['pending'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` IN ('pending','draft')")->fetchColumn();
        $counts['published'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` = 'published'")->fetchColumn();
        $counts['archived'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` = 'archived'")->fetchColumn();

        $where = '';
        if ($filter === 'pending') {
            $where = "WHERE `status` IN ('pending','draft')";
        } elseif ($filter === 'published') {
            $where = "WHERE `status` = 'published'";
        } elseif ($filter === 'archived') {
            $where = "WHERE `status` = 'archived'";
        }

        $reviews = $pdo->query("SELECT * FROM `testimonials` {$where} ORDER BY FIELD(status,'pending','draft','published','archived'), created_at DESC")->fetchAll();

        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM `testimonials` WHERE id = ?');
            $st->execute([$editId]);
            $editReview = $st->fetch() ?: null;
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Review Approvals & Testimonials';
$activeNav = 'reviews';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <!-- Filter Tabs -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="rts-tabs">
      <a href="<?= e(admin_url('resources/reviews.php?filter=all')) ?>" class="rts-tab<?= $filter === 'all' ? ' is-active' : '' ?>">All (<?= $counts['all'] ?>)</a>
      <a href="<?= e(admin_url('resources/reviews.php?filter=pending')) ?>" class="rts-tab<?= $filter === 'pending' ? ' is-active' : '' ?>">Pending Approval (<?= $counts['pending'] ?>)</a>
      <a href="<?= e(admin_url('resources/reviews.php?filter=published')) ?>" class="rts-tab<?= $filter === 'published' ? ' is-active' : '' ?>">Published Live (<?= $counts['published'] ?>)</a>
      <a href="<?= e(admin_url('resources/reviews.php?filter=archived')) ?>" class="rts-tab<?= $filter === 'archived' ? ' is-active' : '' ?>">Archived (<?= $counts['archived'] ?>)</a>
    </div>
  </div>

  <!-- Reviews Table -->
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Submitted &amp; Published Reviews</h2>
      <span class="small text-muted">Only <strong>Published</strong> reviews appear live on the website.</span>
    </div>

    <?php if (empty($reviews)): ?>
      <p class="text-muted small mb-0">No reviews found in this filter.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>Reviewer</th>
              <th>Rating</th>
              <th>Review</th>
              <th>Status</th>
              <th class="text-end">Moderation</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reviews as $rev): ?>
              <?php
              $st = (string)$rev['status'];
              $badgeClass = $st === 'published' ? 'published' : ($st === 'archived' ? 'archived' : 'pending');
              $stLabel = in_array($st, ['pending', 'draft'], true) ? 'Pending' : ucfirst($st);
              ?>
              <tr>
                <td>
                  <strong><?= e($rev['client_name']) ?></strong>
                  <div class="small text-muted">
                    <?= e($rev['client_role']) ?>
                    <?php if (!empty($rev['company_or_university'])): ?>
                      &middot; <?= e($rev['company_or_university']) ?>
                    <?php endif; ?>
                  </div>
                </td>
                <td style="color:#f49d33;white-space:nowrap;"><?= str_repeat('&#9733;', max(1, min(5, (int)$rev['rating']))) ?></td>
                <td style="max-width:440px;"><?= e($rev['quote']) ?></td>
                <td><span class="rts-status rts-status-<?= $badgeClass ?>"><?= e($stLabel) ?></span></td>
                <td class="text-end text-nowrap">
                  <form method="post" class="d-inline">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$rev['id'] ?>">
                    <input type="hidden" name="action" value="set_status">
                    <?php if ($st !== 'published'): ?>
                      <button type="submit" name="status" value="published" class="rts-btn rts-btn-forest rts-btn-sm">Approve</button>
                    <?php else: ?>
                      <button type="submit" name="status" value="archived" class="rts-btn rts-btn-outline rts-btn-sm">Unpublish</button>
                    <?php endif; ?>
                  </form>
                  <a href="<?= e(admin_url('resources/reviews.php?filter=' . urlencode($filter) . '&edit=' . (int)$rev['id'])) ?>#reviewForm" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Permanently delete this review?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$rev['id'] ?>">
                    <input type="hidden" name="action" value="delete">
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

  <!-- Add / Edit Review Form -->
  <div class="rts-card" id="reviewForm">
    <div class="rts-card-head">
      <h2 class="rts-card-title"><?= $editReview ? 'Edit Review #' . (int)$editReview['id'] : 'Add Review Manually' ?></h2>
      <?php if ($editReview): ?>
        <a href="<?= e(admin_url('resources/reviews.php?filter=' . urlencode($filter))) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Cancel Edit</a>
      <?php endif; ?>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editReview['id'] ?? 0) ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
          <label class="form-label small fw-medium">Client / Student Name</label>
          <input type="text" name="client_name" class="form-control rts-input" required value="<?= e($editReview['client_name'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label small fw-medium">Role / Program</label>
          <input type="text" name="client_role" class="form-control rts-input" required value="<?= e($editReview['client_role'] ?? 'Student') ?>">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label small fw-medium">University / Organisation</label>
          <input type="text" name="company_or_university" class="form-control rts-input" value="<?= e($editReview['company_or_university'] ?? '') ?>">
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
          <label class="form-label small fw-medium">Rating</label>
          <select name="rating" class="form-select rts-input">
            <?php for ($r = 5; $r >= 1; $r--): ?>
              <option value="<?= $r ?>"<?= (int)($editReview['rating'] ?? 5) === $r ? ' selected' : '' ?>><?= $r ?> Stars</option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small fw-medium">Status</label>
          <select name="status" class="form-select rts-input">
            <?php $curSt = (string)($editReview['status'] ?? 'published'); ?>
            <option value="published"<?= $curSt === 'published' ? ' selected' : '' ?>>Published (Live)</option>
            <option value="pending"<?= in_array($curSt, ['pending', 'draft'], true) ? ' selected' : '' ?>>Pending Approval</option>
            <option value="archived"<?= $curSt === 'archived' ? ' selected' : '' ?>>Archived</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-medium">Review Text</label>
        <textarea name="quote" rows="3" class="form-control rts-input" required><?= e($editReview['quote'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="rts-btn rts-btn-forest"><?= $editReview ? 'Save Changes' : 'Add Review' ?></button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
