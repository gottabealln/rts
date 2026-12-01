<?php
require_once __DIR__ . '/lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

// Quick 1-click Review Approve / Reject directly from Dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $action = (string)($_POST['action'] ?? '');
        $reviewId = (int)($_POST['review_id'] ?? 0);
        if ($reviewId > 0 && in_array($action, ['approve', 'reject'], true)) {
            $newStatus = $action === 'approve' ? 'published' : 'archived';
            $stmt = $pdo->prepare('UPDATE `testimonials` SET `status` = ? WHERE `id` = ?');
            $stmt->execute([$newStatus, $reviewId]);
            admin_flash('success', $action === 'approve' ? 'Review approved and published live on the website.' : 'Review rejected and archived.');
        }
    }
    header('Location: ' . admin_url('index.php'));
    exit;
}

$statsCounts = [
    'leads'             => 0,
    'new_leads'         => 0,
    'pending_reviews'   => 0,
    'published_reviews' => 0,
    'services'          => 0,
    'blogs'             => 0,
    'faqs'              => 0,
];
$pendingReviews = [];
$recentLeads = [];

if ($pdo) {
    try {
        $statsCounts['leads'] = (int)$pdo->query('SELECT COUNT(*) FROM `leads`')->fetchColumn();
        $statsCounts['new_leads'] = (int)$pdo->query("SELECT COUNT(*) FROM `leads` WHERE `status` = 'new'")->fetchColumn();
        $statsCounts['pending_reviews'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` IN ('pending','draft')")->fetchColumn();
        $statsCounts['published_reviews'] = (int)$pdo->query("SELECT COUNT(*) FROM `testimonials` WHERE `status` = 'published'")->fetchColumn();
        $statsCounts['services'] = (int)$pdo->query('SELECT COUNT(*) FROM `services` WHERE `is_active` = 1')->fetchColumn();
        $statsCounts['blogs'] = (int)$pdo->query("SELECT COUNT(*) FROM `blogs` WHERE `status` = 'published'")->fetchColumn();
        $statsCounts['faqs'] = (int)$pdo->query('SELECT COUNT(*) FROM `faqs` WHERE `is_active` = 1')->fetchColumn();

        $pendingReviews = $pdo->query("SELECT id, client_name, client_role, company_or_university, rating, quote, created_at FROM `testimonials` WHERE `status` IN ('pending','draft') ORDER BY created_at DESC LIMIT 6")->fetchAll();
        $recentLeads = $pdo->query('SELECT id, inquiry_type, full_name, email, phone, stage, message, status, created_at FROM `leads` ORDER BY created_at DESC LIMIT 6')->fetchAll();
    } catch (Throwable $e) {
        // Keep safe defaults
    }
}

$pageTitle = 'Dashboard Overview';
$activeNav = 'dashboard';
require __DIR__ . '/_header.php';
?>

<div class="d-flex flex-column gap-4">
  <!-- KPI Metrics Row -->
  <div class="row g-3">
    <div class="col-6 col-lg-3">
      <a href="<?= e(admin_url('resources/reviews.php?filter=pending')) ?>" class="rts-metric-card<?= $statsCounts['pending_reviews'] > 0 ? ' rts-metric-card-alert' : '' ?> h-100">
        <span class="rts-metric-label">Pending Reviews</span>
        <div class="rts-metric-value"><?= number_format($statsCounts['pending_reviews']) ?></div>
        <p class="rts-metric-sub"><?= number_format($statsCounts['published_reviews']) ?> live on site</p>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= e(admin_url('resources/leads.php')) ?>" class="rts-metric-card h-100">
        <span class="rts-metric-label">Appointments &amp; Leads</span>
        <div class="rts-metric-value"><?= number_format($statsCounts['leads']) ?></div>
        <p class="rts-metric-sub"><?= number_format($statsCounts['new_leads']) ?> new enquiries</p>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= e(admin_url('resources/services.php')) ?>" class="rts-metric-card h-100">
        <span class="rts-metric-label">Active Services</span>
        <div class="rts-metric-value"><?= number_format($statsCounts['services']) ?></div>
        <p class="rts-metric-sub">Synced to Home &amp; Services</p>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= e(admin_url('resources/blogs.php')) ?>" class="rts-metric-card h-100">
        <span class="rts-metric-label">Insights &amp; FAQs</span>
        <div class="rts-metric-value"><?= number_format($statsCounts['blogs']) ?></div>
        <p class="rts-metric-sub"><?= number_format($statsCounts['faqs']) ?> active FAQs</p>
      </a>
    </div>
  </div>

  <!-- Pending Review Approval Queue -->
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Pending Review Approvals</h2>
      <a href="<?= e(admin_url('resources/reviews.php')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">Manage All Reviews</a>
    </div>

    <?php if (empty($pendingReviews)): ?>
      <p class="text-muted small mb-0">No reviews waiting for approval right now. New reviews submitted on the Book an Appointment page will appear here.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>Reviewer</th>
              <th>Rating</th>
              <th>Review</th>
              <th>Submitted</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pendingReviews as $rev): ?>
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
                <td style="max-width:420px;"><?= e($rev['quote']) ?></td>
                <td class="small text-muted text-nowrap"><?= e(date('d M Y', strtotime((string)$rev['created_at']))) ?></td>
                <td class="text-end text-nowrap">
                  <form method="post" class="d-inline">
                    <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
                    <input type="hidden" name="review_id" value="<?= (int)$rev['id'] ?>">
                    <button type="submit" name="action" value="approve" class="rts-btn rts-btn-forest rts-btn-sm">Approve</button>
                    <button type="submit" name="action" value="reject" class="rts-btn rts-btn-danger rts-btn-sm">Reject</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Recent Appointments & Enquiries -->
  <div class="rts-card">
    <div class="rts-card-head">
      <h2 class="rts-card-title">Recent Appointments &amp; Enquiries</h2>
      <a href="<?= e(admin_url('resources/leads.php')) ?>" class="rts-btn rts-btn-outline rts-btn-sm">View All Leads</a>
    </div>

    <?php if (empty($recentLeads)): ?>
      <p class="text-muted small mb-0">No appointment requests yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rts-table">
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Track / Details</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentLeads as $lead): ?>
              <tr>
                <td>
                  <strong><?= e($lead['full_name']) ?></strong>
                  <div class="small text-muted"><?= e($lead['email']) ?> &middot; <?= e($lead['phone']) ?></div>
                </td>
                <td style="max-width:440px;">
                  <div class="small fw-semibold text-uppercase" style="color:var(--rts-forest);"><?= e($lead['stage']) ?></div>
                  <div class="small text-muted"><?= e($lead['message'] ?: 'General enquiry') ?></div>
                </td>
                <td>
                  <span class="rts-status rts-status-<?= $lead['status'] === 'new' ? 'new' : ($lead['status'] === 'closed' ? 'archived' : 'published') ?>">
                    <?= e($lead['status']) ?>
                  </span>
                </td>
                <td class="small text-muted text-nowrap"><?= e(date('d M Y', strtotime((string)$lead['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
