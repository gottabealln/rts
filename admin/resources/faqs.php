<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();
if ($pdo) {
    ensureFaqsPageKeyColumn($pdo);
}

$pageOptions = getFaqPageOptions();
$filterPage = trim((string)($_GET['page'] ?? ''));
if ($filterPage !== '' && !isset($pageOptions[$filterPage])) {
    $filterPage = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $redirectPage = trim((string)($_POST['return_page'] ?? ''));
    if ($redirectPage !== '' && !isset($pageOptions[$redirectPage])) {
        $redirectPage = '';
    }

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
                $pageKey = trim((string)($_POST['page_key'] ?? 'home'));
                if (!isset($pageOptions[$pageKey])) {
                    $pageKey = 'home';
                }
                $q = trim((string)($_POST['question'] ?? ''));
                $a = trim((string)($_POST['answer'] ?? ''));
                $order = (int)($_POST['display_order'] ?? 0);
                $openDef = isset($_POST['is_open_default']) ? 1 : 0;
                $active = isset($_POST['is_active']) ? 1 : 0;

                if ($q === '' || $a === '') {
                    admin_flash('error', 'Question and answer are required.');
                } elseif ($id > 0) {
                    $pdo->prepare('UPDATE `faqs` SET page_key=?, question=?, answer=?, display_order=?, is_open_default=?, is_active=? WHERE id=?')
                        ->execute([$pageKey, $q, $a, $order, $openDef, $active, $id]);
                    admin_flash('success', 'FAQ updated.');
                } else {
                    $pdo->prepare('INSERT INTO `faqs` (page_key, question, answer, display_order, is_open_default, is_active) VALUES (?, ?, ?, ?, ?, ?)')
                        ->execute([$pageKey, $q, $a, $order, $openDef, $active]);
                    admin_flash('success', 'FAQ added to ' . $pageOptions[$pageKey] . '.');
                }
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    $redirectUrl = admin_url('resources/faqs.php') . ($redirectPage !== '' ? '?page=' . urlencode($redirectPage) : '');
    header('Location: ' . $redirectUrl);
    exit;
}

$faqs = [];
$pageCounts = [];
$totalCount = 0;
$editRow = null;
if ($pdo) {
    try {
        foreach ($pdo->query('SELECT page_key, COUNT(*) AS cnt FROM `faqs` GROUP BY page_key')->fetchAll() as $row) {
            $k = (string)($row['page_key'] ?: 'home');
            $pageCounts[$k] = (int)$row['cnt'];
            $totalCount += (int)$row['cnt'];
        }

        if ($filterPage !== '') {
            $st = $pdo->prepare('SELECT * FROM `faqs` WHERE page_key = ? ORDER BY display_order ASC, id ASC');
            $st->execute([$filterPage]);
            $faqs = $st->fetchAll();
        } else {
            $faqs = $pdo->query('SELECT * FROM `faqs` ORDER BY page_key ASC, display_order ASC, id ASC')->fetchAll();
        }

        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM `faqs` WHERE id = ?');
            $st->execute([$editId]);
            $editRow = $st->fetch() ?: null;
        }
    } catch (Throwable $e) {}
}

$selectedPageKey = $editRow ? (string)($editRow['page_key'] ?? 'home') : ($filterPage !== '' ? $filterPage : 'home');
$defaultOrder = count($faqs) + 1;

$pageTitle = 'FAQs Manager';
$activeNav = 'faqs';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-card">
    <div class="rts-card-head flex-wrap gap-2">
      <div>
        <h2 class="rts-card-title mb-1">Frequently Asked Questions</h2>
        <p class="text-muted small mb-0">Assign FAQs to any website page or choose <strong>All Pages (Global)</strong>. Pages automatically display an FAQ accordion as soon as at least one active FAQ is added.</p>
      </div>
      <a href="#faqForm" class="rts-btn rts-btn-forest rts-btn-sm">+ Add FAQ</a>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
      <a href="<?= e(admin_url('resources/faqs.php')) ?>" class="rts-btn rts-btn-sm <?= $filterPage === '' ? 'rts-btn-forest' : 'rts-btn-outline' ?>">
        All (<?= $totalCount ?>)
      </a>
      <?php foreach ($pageOptions as $key => $label): ?>
        <?php
          $shortLabel = preg_replace('/\s*\([^)]*\)$/', '', $label);
          $cnt = $pageCounts[$key] ?? 0;
        ?>
        <a href="<?= e(admin_url('resources/faqs.php?page=' . urlencode($key))) ?>" class="rts-btn rts-btn-sm <?= $filterPage === $key ? 'rts-btn-forest' : 'rts-btn-outline' ?>">
          <?= e($shortLabel) ?> (<?= $cnt ?>)
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($faqs)): ?>
      <p class="text-muted small mb-0">
        <?= $filterPage !== '' ? 'No FAQs added yet for ' . e($pageOptions[$filterPage]) . '. Use the form below to add one.' : 'No FAQs found in database.' ?>
      </p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Page</th>
              <th>Question &amp; Answer</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($faqs as $f): ?>
              <?php
                $rowPageKey = (string)($f['page_key'] ?? 'home');
                $rowPageLabel = $pageOptions[$rowPageKey] ?? $rowPageKey;
                $rowPageShort = preg_replace('/\s*\([^)]*\)$/', '', $rowPageLabel);
              ?>
              <tr>
                <td><?= (int)$f['display_order'] ?></td>
                <td class="text-nowrap">
                  <span class="rts-status rts-status-published" style="background: rgba(15, 76, 58, 0.1); color: #0f4c3a;">
                    <?= e($rowPageShort) ?>
                  </span>
                </td>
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
                  <?php $editQuery = ($filterPage !== '' ? 'page=' . urlencode($filterPage) . '&' : '') . 'edit=' . (int)$f['id']; ?>
                  <a href="<?= e(admin_url('resources/faqs.php?' . $editQuery)) ?>#faqForm" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                    <input type="hidden" name="return_page" value="<?= e($filterPage) ?>">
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
        <a href="<?= e(admin_url('resources/faqs.php' . ($filterPage !== '' ? '?page=' . urlencode($filterPage) : ''))) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Cancel</a>
      <?php endif; ?>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">
      <input type="hidden" name="return_page" value="<?= e($filterPage) ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
          <label class="form-label small fw-medium">Target Page</label>
          <select name="page_key" class="form-select rts-input" required>
            <?php foreach ($pageOptions as $key => $label): ?>
              <option value="<?= e($key) ?>"<?= $selectedPageKey === $key ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Question</label>
          <input type="text" name="question" class="form-control rts-input" required value="<?= e($editRow['question'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-2">
          <label class="form-label small fw-medium">Order</label>
          <input type="number" name="display_order" class="form-control rts-input" value="<?= (int)($editRow['display_order'] ?? $defaultOrder) ?>">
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
