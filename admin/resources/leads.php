<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

$filter = (string)($_GET['status'] ?? 'all');
if (!in_array($filter, ['all', 'new', 'contacted', 'scheduled', 'closed'], true)) {
    $filter = 'all';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        try {
            if ($action === 'status' && $id > 0) {
                $status = (string)($_POST['status'] ?? 'contacted');
                if (in_array($status, ['new', 'contacted', 'scheduled', 'closed'], true)) {
                    $stmt = $pdo->prepare('UPDATE `leads` SET `status` = ? WHERE `id` = ?');
                    $stmt->execute([$status, $id]);
                    admin_flash('success', 'Lead status updated to ' . ucfirst($status) . '.');
                }
            } elseif ($action === 'delete' && $id > 0) {
                $stmt = $pdo->prepare('DELETE FROM `leads` WHERE `id` = ?');
                $stmt->execute([$id]);
                admin_flash('success', 'Lead deleted.');
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/leads.php?status=' . urlencode($filter)));
    exit;
}

$leads = [];
if ($pdo) {
    try {
        if ($filter === 'all') {
            $leads = $pdo->query('SELECT * FROM `leads` ORDER BY created_at DESC')->fetchAll();
        } else {
            $st = $pdo->prepare('SELECT * FROM `leads` WHERE `status` = ? ORDER BY created_at DESC');
            $st->execute([$filter]);
            $leads = $st->fetchAll();
        }
    } catch (Throwable $e) {}
}

$pageTitle = 'Appointments & Enquiries';
$activeNav = 'leads';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-tabs">
    <?php foreach (['all' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'scheduled' => 'Scheduled', 'closed' => 'Closed'] as $k => $lbl): ?>
      <a href="<?= e(admin_url('resources/leads.php?status=' . $k)) ?>" class="rts-tab<?= $filter === $k ? ' is-active' : '' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Incoming Appointment Requests &amp; Enquiries</h2>
      <span class="small text-muted"><?= count($leads) ?> record(s)</span>
    </div>

    <?php if (empty($leads)): ?>
      <p class="text-muted small mb-0">No appointments or enquiries in this filter.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Track &amp; Details</th>
              <th>Status</th>
              <th>Received</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($leads as $lead): ?>
              <tr>
                <td>
                  <strong><?= e($lead['full_name']) ?></strong>
                  <div class="small text-muted"><?= e($lead['email']) ?></div>
                  <div class="small text-muted"><?= e($lead['phone']) ?></div>
                </td>
                <td style="max-width:420px;">
                  <div class="small fw-semibold text-uppercase" style="color:var(--rts-forest);"><?= e($lead['stage']) ?> &middot; <?= e($lead['inquiry_type']) ?></div>
                  <div class="small text-muted mt-1"><?= e($lead['message'] ?: '—') ?></div>
                </td>
                <td>
                  <form method="post" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="status">
                    <input type="hidden" name="id" value="<?= (int)$lead['id'] ?>">
                    <select name="status" class="form-select form-select-sm rts-input" style="min-width:120px;" onchange="this.form.submit()">
                      <?php foreach (['new', 'contacted', 'scheduled', 'closed'] as $st): ?>
                        <option value="<?= $st ?>"<?= $lead['status'] === $st ? ' selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td class="small text-muted text-nowrap"><?= e(date('d M Y, H:i', strtotime((string)$lead['created_at']))) ?></td>
                <td class="text-end">
                  <form method="post" class="d-inline" onsubmit="return confirm('Delete this enquiry?');">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$lead['id'] ?>">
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
