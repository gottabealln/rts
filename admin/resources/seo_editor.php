<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

// Auto-migrate extended SEO fields if missing on `page_seo`
if ($pdo) {
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM `page_seo`')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('image_url', $cols, true)) {
            $pdo->exec("ALTER TABLE `page_seo` ADD COLUMN `image_url` VARCHAR(255) NULL AFTER `schema_json`");
        }
        if (!in_array('image_alt_description', $cols, true)) {
            $pdo->exec("ALTER TABLE `page_seo` ADD COLUMN `image_alt_description` TEXT NULL AFTER `image_alt`");
        }
        if (!in_array('short_intro', $cols, true)) {
            $pdo->exec("ALTER TABLE `page_seo` ADD COLUMN `short_intro` TEXT NULL AFTER `image_alt_description`");
        }
        if (!in_array('sort_order', $cols, true)) {
            $pdo->exec("ALTER TABLE `page_seo` ADD COLUMN `sort_order` INT NOT NULL DEFAULT 0 AFTER `short_intro`");
        }
    } catch (Throwable $e) {}
}

$linkedFiles = [
    'index.php'            => 'Home Page (index.php)',
    'about.php'            => 'About Us (about.php)',
    'why-us.php'           => 'Why Choose RTS (why-us.php)',
    'services.php'         => 'Our Services (services.php)',
    'insights.php'         => 'Insights & Blog (insights.php)',
    'contact.php'          => 'Contact Us (contact.php)',
    'book-appointment.php' => 'Book an Appointment (book-appointment.php)',
];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$row = null;

if ($pdo && $id > 0) {
    try {
        $st = $pdo->prepare('SELECT * FROM `page_seo` WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch() ?: null;
    } catch (Throwable $e) {}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
        header('Location: ' . admin_url('resources/seo_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    $pageName   = trim((string)($_POST['page_name'] ?? ''));
    $fileName   = trim((string)($_POST['file_name'] ?? ''));
    $category   = in_array((string)($_POST['category'] ?? 'core'), ['core', 'service', 'landing'], true)
        ? (string)$_POST['category'] : 'core';
    $rawSlug    = ltrim(trim((string)($_POST['url_slug'] ?? '')), '/');
    $urlSlug    = '/' . $rawSlug;
    $keyword    = trim((string)($_POST['primary_keyword'] ?? ''));
    $metaTitle  = trim((string)($_POST['meta_title'] ?? ''));
    $metaDesc   = trim((string)($_POST['meta_description'] ?? ''));
    $imageUrl   = trim((string)($_POST['image_url'] ?? ''));
    $imageAlt   = trim((string)($_POST['image_alt'] ?? ''));
    $imageAltD  = trim((string)($_POST['image_alt_description'] ?? ''));
    $schemaJson = trim((string)($_POST['schema_json'] ?? ''));
    $shortIntro = trim((string)($_POST['short_intro'] ?? ''));
    $sortOrder  = (int)($_POST['sort_order'] ?? 0);
    $active     = isset($_POST['is_active']) ? 1 : 0;
    $submitMode = (string)($_POST['submit_mode'] ?? 'save_return');

    if ($pageName === '' || $fileName === '') {
        admin_flash('error', 'Service / Page Name and Linked Page File are required.');
        header('Location: ' . admin_url('resources/seo_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE `page_seo` SET page_name=?, file_name=?, category=?, url_slug=?, primary_keyword=?, meta_title=?, meta_description=?, schema_json=?, image_url=?, image_alt=?, image_alt_description=?, short_intro=?, sort_order=?, is_active=? WHERE id=?'
            );
            $stmt->execute([$pageName, $fileName, $category, $urlSlug, $keyword, $metaTitle, $metaDesc, $schemaJson, $imageUrl, $imageAlt, $imageAltD, $shortIntro, $sortOrder, $active, $id]);
            admin_flash('success', 'SEO settings updated for ' . $pageName . '.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO `page_seo` (page_name, file_name, category, url_slug, primary_keyword, meta_title, meta_description, schema_json, image_url, image_alt, image_alt_description, short_intro, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$pageName, $fileName, $category, $urlSlug, $keyword, $metaTitle, $metaDesc, $schemaJson, $imageUrl, $imageAlt, $imageAltD, $shortIntro, $sortOrder, $active]);
            $id = (int)$pdo->lastInsertId();
            admin_flash('success', 'New page SEO record created.');
        }
    } catch (Throwable $e) {
        admin_flash('error', 'Database error: ' . $e->getMessage());
        header('Location: ' . admin_url('resources/seo_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    if ($submitMode === 'keep_editing') {
        header('Location: ' . admin_url('resources/seo_editor.php?id=' . $id));
    } else {
        header('Location: ' . admin_url('resources/pages_seo.php'));
    }
    exit;
}

$isEdit = $row !== null;
$isActive = !isset($row) || !empty($row['is_active']);
$slugNoLeading = ltrim((string)($row['url_slug'] ?? ''), '/');
$pageTitle = $isEdit ? 'Edit: ' . $row['page_name'] : 'New Page SEO';
$activeNav = 'pages_seo';
require __DIR__ . '/../_header.php';
?>

<form method="post">
  <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$id ?>">

  <!-- Breadcrumb + Top Action Bar -->
  <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-4">
    <div>
      <div class="small text-uppercase fw-semibold mb-1" style="font-size:11px;letter-spacing:0.06em;color:#6b7280;">
        <a href="<?= e(admin_url('index.php')) ?>" class="text-decoration-none text-muted">Home</a>
        <span class="mx-1">&rsaquo;</span>
        <a href="<?= e(admin_url('resources/pages_seo.php')) ?>" class="text-decoration-none text-muted">Pages &amp; SEO</a>
        <span class="mx-1">&rsaquo;</span>
        <span style="color:var(--rts-forest);"><?= $isEdit ? 'Edit SEO' : 'New Page' ?></span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <h2 class="mb-0" style="font-family:var(--font-display);font-weight:600;font-size:24px;letter-spacing:-0.02em;">
          <?= $isEdit ? 'Edit: ' . e($row['page_name']) : 'Add New Page SEO' ?>
        </h2>
        <span class="rts-status rts-status-<?= $isActive ? 'published' : 'archived' ?>">
          <?= $isActive ? 'Active' : 'Hidden' ?>
        </span>
      </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="<?= e(admin_url('resources/pages_seo.php')) ?>" class="rts-btn rts-btn-outline">
        <span class="material-symbols-outlined" style="font-size:17px;">arrow_back</span>
        <span>All Pages</span>
      </a>
      <button type="submit" name="submit_mode" value="save_return" class="rts-btn rts-btn-forest">
        <span class="material-symbols-outlined" style="font-size:17px;">check_circle</span>
        <span>Save Changes</span>
      </button>
    </div>
  </div>

  <!-- Full Editable SEO Settings Form -->
  <div class="row g-4 align-items-start">
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">
      <div class="rts-card">
        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Service / Page Name <span class="text-danger">*</span></label>
            <input type="text" id="seoPageName" name="page_name" class="form-control rts-input" required placeholder="e.g. Home Page" value="<?= e($row['page_name'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Linked Page File</label>
            <?php $curFile = (string)($row['file_name'] ?? 'index.php'); ?>
            <select name="file_name" class="form-select rts-input">
              <?php foreach ($linkedFiles as $fKey => $fLabel): ?>
                <option value="<?= e($fKey) ?>"<?= $curFile === $fKey ? ' selected' : '' ?>><?= e($fLabel) ?></option>
              <?php endforeach; ?>
              <?php if ($curFile !== '' && !isset($linkedFiles[$curFile])): ?>
                <option value="<?= e($curFile) ?>" selected><?= e($curFile) ?></option>
              <?php endif; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold">Slug (URL)</label>
          <div class="input-group">
            <span class="input-group-text bg-light text-muted" style="border-color:#d1d8d4;">/</span>
            <input type="text" id="seoSlug" name="url_slug" class="form-control rts-input" style="font-family:monospace;" placeholder="about.php" value="<?= e($slugNoLeading) ?>">
          </div>
          <div class="text-muted mt-1" style="font-size:11.5px;">Used for canonical URLs and structured schema output.</div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="seoMetaTitle" class="form-label small fw-semibold mb-0">Meta Title</label>
            <span class="small text-muted" id="metaTitleCount">0 / 60</span>
          </div>
          <input type="text" id="seoMetaTitle" name="meta_title" class="form-control rts-input" maxlength="255" value="<?= e($row['meta_title'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="seoMetaDesc" class="form-label small fw-semibold mb-0">Meta Description</label>
            <span class="small text-muted" id="metaDescCount">0 / 160</span>
          </div>
          <textarea id="seoMetaDesc" name="meta_description" rows="3" class="form-control rts-input"><?= e($row['meta_description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold">Primary Keyword</label>
          <input type="text" name="primary_keyword" class="form-control rts-input" placeholder="e.g. career counselling in Trivandrum & study abroad" value="<?= e($row['primary_keyword'] ?? '') ?>">
        </div>

        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Image URL / Path</label>
            <input type="text" name="image_url" class="form-control rts-input" placeholder="assets/images/hero-graduates.png" value="<?= e($row['image_url'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Image Alt Text</label>
            <input type="text" name="image_alt" class="form-control rts-input" placeholder="Road To Success Career Counselling" value="<?= e($row['image_alt'] ?? '') ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold">Image Alt Description</label>
          <textarea name="image_alt_description" rows="3" class="form-control rts-input" placeholder="Detailed image alt description (no character limit)..."><?= e($row['image_alt_description'] ?? '') ?></textarea>
          <div class="text-muted mt-1" style="font-size:11.5px;">No character limit. Use for rich accessibility and visual context descriptions.</div>
        </div>

        <div class="mb-3">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <label for="seoSchema" class="form-label small fw-semibold mb-0">Schema Data (JSON-LD)</label>
            <button type="button" id="genSchemaBtn" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold small" style="color:var(--rts-forest);">Generate default Service schema</button>
          </div>
          <textarea id="seoSchema" name="schema_json" rows="8" class="form-control rts-input" style="font-family:monospace;font-size:12.5px;"><?= e($row['schema_json'] ?? '') ?></textarea>
          <div class="text-muted mt-1" style="font-size:11.5px;">Valid JSON-LD is automatically injected into <code>&lt;head&gt;</code> on the page.</div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-12 col-md-9">
            <label class="form-label small fw-semibold">Short Intro</label>
            <input type="text" name="short_intro" class="form-control rts-input" placeholder="Concise summary of this page or service..." value="<?= e($row['short_intro'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold">Sort Order</label>
            <input type="number" name="sort_order" class="form-control rts-input" value="<?= (int)($row['sort_order'] ?? 0) ?>">
          </div>
        </div>

        <div class="row g-3 align-items-center">
          <div class="col-12 col-md-6">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="seoActive"<?= $isActive ? ' checked' : '' ?>>
              <label class="form-check-label small fw-medium" for="seoActive">Active (published)</label>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold">Page Category</label>
            <select name="category" class="form-select rts-input">
              <?php $curCat = (string)($row['category'] ?? 'core'); ?>
              <option value="core"<?= $curCat === 'core' ? ' selected' : '' ?>>Core Page</option>
              <option value="service"<?= $curCat === 'service' ? ' selected' : '' ?>>Service Page</option>
              <option value="landing"<?= $curCat === 'landing' ? ' selected' : '' ?>>Landing &amp; Booking</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Live Search Preview & Save Actions -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
      <div class="rts-card">
        <h3 class="rts-card-title mb-3">Search Result Preview</h3>
        <div class="p-3 rounded-3 border" style="background:#fafcfb;">
          <div class="small text-muted mb-1 text-truncate" id="serpUrl">https://roadtosuccess.co.in/<?= e($slugNoLeading) ?></div>
          <div class="fw-semibold mb-1" id="serpTitle" style="color:#1a0dab;font-size:16px;"><?= e($row['meta_title'] ?? 'Page Title') ?></div>
          <div class="small text-muted" id="serpDesc"><?= e($row['meta_description'] ?? 'Meta description preview will appear here.') ?></div>
        </div>
      </div>

      <div class="rts-card">
        <h3 class="rts-card-title mb-3">Save Actions</h3>
        <div class="d-grid gap-2">
          <button type="submit" name="submit_mode" value="save_return" class="rts-btn rts-btn-forest w-100 py-2">Save Changes</button>
          <button type="submit" name="submit_mode" value="keep_editing" class="rts-btn rts-btn-outline w-100 py-2">Save &amp; Keep Editing</button>
          <a href="<?= e(admin_url('resources/pages_seo.php')) ?>" class="rts-btn rts-btn-outline w-100 py-2">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
(function () {
  var tIn = document.getElementById('seoMetaTitle');
  var dIn = document.getElementById('seoMetaDesc');
  var sIn = document.getElementById('seoSlug');
  var nameIn = document.getElementById('seoPageName');
  var tCnt = document.getElementById('metaTitleCount');
  var dCnt = document.getElementById('metaDescCount');
  var sTitle = document.getElementById('serpTitle');
  var sDesc = document.getElementById('serpDesc');
  var sUrl = document.getElementById('serpUrl');

  function syncPreview() {
    if (tIn && tCnt) tCnt.textContent = tIn.value.length + ' / 60';
    if (dIn && dCnt) dCnt.textContent = dIn.value.length + ' / 160';
    if (sTitle && tIn) sTitle.textContent = tIn.value.trim() || 'Page Title';
    if (sDesc && dIn) sDesc.textContent = dIn.value.trim() || 'Meta description preview will appear here.';
    if (sUrl && sIn) sUrl.textContent = 'https://roadtosuccess.co.in/' + sIn.value.replace(/^\/+/, '');
  }
  [tIn, dIn, sIn].forEach(function (el) { el?.addEventListener('input', syncPreview); });
  syncPreview();

  document.getElementById('genSchemaBtn')?.addEventListener('click', function () {
    var box = document.getElementById('seoSchema');
    if (!box) return;
    var slug = (sIn?.value || '').replace(/^\/+/, '');
    box.value = JSON.stringify({
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["EducationalOrganization", "ProfessionalService"],
          "name": "Road To Success (RTS) — Education & Career Services",
          "url": "https://roadtosuccess.co.in/" + slug,
          "description": (dIn?.value || "5-Dimensional Scientific Career Assessment & Overseas Education Counselling."),
          "telephone": "+91 9633566773",
          "email": "contact@roadtosuccess.co.in",
          "serviceType": (nameIn?.value || "Education & Career Services")
        }
      ]
    }, null, 2);
  });
})();
</script>

<?php require __DIR__ . '/../_footer.php'; ?>
