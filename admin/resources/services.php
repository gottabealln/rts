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
                    $pdo->prepare('DELETE FROM `services` WHERE id = ?')->execute([$id]);
                    admin_flash('success', 'Service deleted.');
                }
            } elseif ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);
                $title = trim((string)($_POST['title'] ?? ''));
                $slug = trim((string)($_POST['slug'] ?? ''));
                if ($slug === '') {
                    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
                }
                $desc = trim((string)($_POST['description'] ?? ''));
                $ctaLabel = trim((string)($_POST['cta_label'] ?? 'Know More'));
                $ctaType = trim((string)($_POST['cta_type'] ?? 'counselling'));
                if (!in_array($ctaType, ['assessment', 'counselling', 'link'], true)) {
                    $ctaType = 'counselling';
                }
                $order = (int)($_POST['display_order'] ?? 0);
                $active = isset($_POST['is_active']) ? 1 : 0;

                if ($title === '' || $desc === '') {
                    admin_flash('error', 'Title and description are required.');
                } elseif ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE `services` SET title=?, slug=?, description=?, cta_label=?, cta_type=?, display_order=?, is_active=? WHERE id=?');
                    $stmt->execute([$title, $slug, $desc, $ctaLabel, $ctaType, $order, $active, $id]);
                    admin_flash('success', 'Service updated.');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO `services` (title, slug, description, icon_path, cta_label, cta_type, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$title, $slug, $desc, 'assets/icons/target-bullseye.svg', $ctaLabel, $ctaType, $order, $active]);
                    admin_flash('success', 'New service added.');
                }
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/services.php'));
    exit;
}

$services = [];
$editRow = null;
if ($pdo) {
    try {
        $services = $pdo->query('SELECT * FROM `services` ORDER BY display_order ASC, id ASC')->fetchAll();
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM `services` WHERE id = ?');
            $st->execute([$editId]);
            $editRow = $st->fetch() ?: null;
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Services Manager';
$activeNav = 'services';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Live Services (Home &amp; Services Page)</h2>
    </div>
    <?php if (empty($services)): ?>
      <p class="text-muted small mb-0">No services found in database.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Service</th>
              <th>CTA</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($services as $svc): ?>
              <tr>
                <td><?= (int)$svc['display_order'] ?></td>
                <td>
                  <strong><?= e($svc['title']) ?></strong>
                  <div class="small text-muted"><?= e($svc['description']) ?></div>
                </td>
                <td class="small"><?= e($svc['cta_label']) ?></td>
                <td>
                  <span class="rts-status rts-status-<?= $svc['is_active'] ? 'published' : 'archived' ?>">
                    <?= $svc['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?= e(admin_url('resources/services.php?edit=' . (int)$svc['id'])) ?>#serviceForm" class="rts-btn rts-btn-outline rts-btn-sm">Edit</a>
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete this service?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$svc['id'] ?>">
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

  <div class="rts-card" id="serviceForm">
    <div class="rts-card-head">
      <h2 class="rts-card-title"><?= $editRow ? 'Edit Service #' . (int)$editRow['id'] : 'Add Service' ?></h2>
      <?php if ($editRow): ?>
        <a href="<?= e(admin_url('resources/services.php')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Cancel</a>
      <?php endif; ?>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Service Title</label>
          <input type="text" name="title" class="form-control rts-input" required value="<?= e($editRow['title'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label small fw-medium">CTA Label</label>
          <input type="text" name="cta_label" class="form-control rts-input" value="<?= e($editRow['cta_label'] ?? 'Know More') ?>">
        </div>
        <div class="col-12 col-md-3">
          <label class="form-label small fw-medium">Display Order</label>
          <input type="number" name="display_order" class="form-control rts-input" value="<?= (int)($editRow['display_order'] ?? 7) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-medium">Description</label>
        <textarea name="description" rows="3" class="form-control rts-input" required><?= e($editRow['description'] ?? '') ?></textarea>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" id="svcActive"<?= !isset($editRow) || !empty($editRow['is_active']) ? ' checked' : '' ?>>
        <label class="form-check-label small" for="svcActive">Active (visible on site)</label>
      </div>

      <button type="submit" class="rts-btn rts-btn-forest"><?= $editRow ? 'Save Service' : 'Add Service' ?></button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
