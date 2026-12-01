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
            if ($action === 'save_settings') {
                $keys = ['contact_email', 'contact_phone', 'facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'];
                $stmt = $pdo->prepare('INSERT INTO `site_settings` (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
                foreach ($keys as $k) {
                    $stmt->execute([$k, trim((string)($_POST[$k] ?? ''))]);
                }
                admin_flash('success', 'Site settings updated.');
            } elseif ($action === 'save_stats') {
                $ids = $_POST['stat_id'] ?? [];
                $vals = $_POST['stat_value'] ?? [];
                $lbls = $_POST['stat_label'] ?? [];
                $stmt = $pdo->prepare('UPDATE `stats` SET stat_value = ?, stat_label = ? WHERE id = ?');
                foreach ($ids as $i => $id) {
                    $stmt->execute([trim((string)($vals[$i] ?? '')), trim((string)($lbls[$i] ?? '')), (int)$id]);
                }
                admin_flash('success', 'Impact statistics updated.');
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Database error: ' . $e->getMessage());
        }
    }
    header('Location: ' . admin_url('resources/stats.php'));
    exit;
}

$settings = getSiteSettings([
    'contact_email' => 'contact@roadtosuccess.co.in',
    'contact_phone' => '+91 9633566773',
    'facebook_url'  => '#contact',
    'instagram_url' => '#contact',
    'linkedin_url'  => '#contact',
    'youtube_url'   => '#contact',
]);
$stats = [];
if ($pdo) {
    try {
        $stats = $pdo->query('SELECT * FROM `stats` ORDER BY display_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {}
}

$pageTitle = 'Stats & Site Settings';
$activeNav = 'stats';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Impact Statistics (Home &amp; About Us)</h2>
    </div>
    <?php if (empty($stats)): ?>
      <p class="text-muted small mb-0">No stats rows found in database.</p>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
        <input type="hidden" name="action" value="save_stats">
        <div class="row g-3 mb-3">
          <?php foreach ($stats as $s): ?>
            <div class="col-12 col-md-6 col-lg-3">
              <div class="p-3 rounded-3 border" style="background:var(--rts-mint);">
                <input type="hidden" name="stat_id[]" value="<?= (int)$s['id'] ?>">
                <label class="form-label small fw-medium">Value</label>
                <input type="text" name="stat_value[]" class="form-control rts-input mb-2" value="<?= e($s['stat_value']) ?>" required>
                <label class="form-label small fw-medium">Label</label>
                <input type="text" name="stat_label[]" class="form-control rts-input" value="<?= e($s['stat_label']) ?>" required>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <button type="submit" class="rts-btn rts-btn-forest">Save Statistics</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Global Contact &amp; Social Settings</h2>
    </div>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
      <input type="hidden" name="action" value="save_settings">
      <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Contact Email</label>
          <input type="email" name="contact_email" class="form-control rts-input" value="<?= e($settings['contact_email']) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Contact Phone</label>
          <input type="text" name="contact_phone" class="form-control rts-input" value="<?= e($settings['contact_phone']) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Facebook URL</label>
          <input type="text" name="facebook_url" class="form-control rts-input" value="<?= e($settings['facebook_url']) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">Instagram URL</label>
          <input type="text" name="instagram_url" class="form-control rts-input" value="<?= e($settings['instagram_url']) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">LinkedIn URL</label>
          <input type="text" name="linkedin_url" class="form-control rts-input" value="<?= e($settings['linkedin_url']) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-medium">YouTube URL</label>
          <input type="text" name="youtube_url" class="form-control rts-input" value="<?= e($settings['youtube_url']) ?>">
        </div>
      </div>
      <button type="submit" class="rts-btn rts-btn-forest">Save Settings</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
