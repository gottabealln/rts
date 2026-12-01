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
                    $pdo->prepare('DELETE FROM `faqs` WHERE id = ?')->execute([$id]);
                    admin_flash('success', 'FAQ deleted.');
                }
            } elseif ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);
                $q = trim((string)($_POST['question'] ?? ''));
                $a = trim((string)($_POST['answer'] ?? ''));
                $order = (int)($_POST['display_order'] ?? 0);
                $openDef = isset($_POST['is_open_default']) ? 1 : 0;
                $active = isset($_POST['is_active']) ? 1 : 0;

                if ($q === '' || $a === '') {
                    admin_flash('error', 'Question and answer are required.');
                } elseif ($id > 0) {
                    $pdo->prepare('UPDATE `faqs` SET question=?, answer=?, display_order=?, is_open_default=?, is_active=? WHERE id=?')
                        ->execute([$q, $a, $order, $openDef, $active, $id]);
                    admin_flash('success', 'FAQ updated.');
                } else {
                    $pdo->prepare('INSERT INTO `faqs` (question, answer, display_order, is_open_default, is_active) VALUES (?, ?, ?, ?, ?)')
                        ->execute([$q, $a, $order, $openDef, $active]);
                    admin_flash('success', 'FAQ added.');
                }
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/faqs.php'));
    exit;
}

$faqs = [];
$editRow = null;
if ($pdo) {
    try {
        $faqs = $pdo->query('SELECT * FROM `faqs` ORDER BY display_order ASC, id ASC')->fetchAll();
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM `faqs` WHERE id = ?');
            $st->execute([$editId]);
            $editRow = $st->fetch() ?: null;
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'FAQs Manager';
$activeNav = 'faqs';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Frequently Asked Questions</h2>
    </div>
    <?php if (empty($faqs)): ?>
      <p class="text-muted small mb-0">No FAQs found in database.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Question &amp; Answer</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($faqs as $f): ?>
              <tr>
                <td><?= (int)$f['display_order'] ?></td>
                <td>
                  <strong><?= e($f['question']) ?></strong>
                  <div class="small text-muted mt-1"><?= e($f['answer']) ?></div>
                </td>
                <td>
                  <span class="rts-status rts-status-<?= $f['is_active'] ? 'published' : 'archived' ?>">
                    <?= $f['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?= e(admin_url('resources/faqs.php?edit=' . (int)$f['id'])) ?>#faqForm" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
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

  <div class="rts-card" id="faqForm">
    <div class="rts-card-head">
      <h2 class="rts-card-title"><?= $editRow ? 'Edit FAQ #' . (int)$editRow['id'] : 'Add FAQ' ?></h2>
      <?php if ($editRow): ?>
        <a href="<?= e(admin_url('resources/faqs.php')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Cancel</a>
      <?php endif; ?>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-9">
          <label class="form-label small fw-medium">Question</label>
          <input type="text" name="question" class="form-control rts-input" required value="<?= e($editRow['question'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label small fw-medium">Order</label>
          <input type="number" name="display_order" class="form-control rts-input" value="<?= (int)($editRow['display_order'] ?? 6) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-medium">Answer</label>
        <textarea name="answer" rows="3" class="form-control rts-input" required><?= e($editRow['answer'] ?? '') ?></textarea>
      </div>

      <div class="d-flex gap-4 mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" id="faqActive"<?= !isset($editRow) || !empty($editRow['is_active']) ? ' checked' : '' ?>>
          <label class="form-check-label small" for="faqActive">Active</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_open_default" id="faqOpen"<?= !empty($editRow['is_open_default']) ? ' checked' : '' ?>>
          <label class="form-check-label small" for="faqOpen">Open by Default</label>
        </div>
      </div>

      <button type="submit" class="rts-btn rts-btn-forest"><?= $editRow ? 'Save FAQ' : 'Add FAQ' ?></button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
