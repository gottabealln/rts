<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$article = null;

// Ensure SEO & Category columns exist on `blogs`
if ($pdo) {
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM `blogs`')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('category', $cols, true)) {
            $pdo->exec("ALTER TABLE `blogs` ADD COLUMN `category` VARCHAR(100) NOT NULL DEFAULT 'Career Assessment' AFTER `content`");
        }
        if (!in_array('tags', $cols, true)) {
            $pdo->exec("ALTER TABLE `blogs` ADD COLUMN `tags` VARCHAR(255) NULL AFTER `category`");
        }
        if (!in_array('meta_title', $cols, true)) {
            $pdo->exec("ALTER TABLE `blogs` ADD COLUMN `meta_title` VARCHAR(255) NULL AFTER `tags`");
        }
        if (!in_array('meta_description', $cols, true)) {
            $pdo->exec("ALTER TABLE `blogs` ADD COLUMN `meta_description` TEXT NULL AFTER `meta_title`");
        }
    } catch (Throwable $e) {}
}

$blogCategories = [
    'Career Assessment',
    'Study Abroad',
    'IELTS Preparation',
    'Online Degrees',
    'Higher Education (India)',
    'Career Growth & Upskilling',
];

if ($pdo && $id > 0) {
    try {
        $st = $pdo->prepare('SELECT * FROM `blogs` WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $article = $st->fetch() ?: null;
    } catch (Throwable $e) {}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
        header('Location: ' . admin_url('resources/blog_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    $title = trim((string)($_POST['title'] ?? ''));
    $slug = trim((string)($_POST['slug'] ?? ''));
    if ($slug === '' && $title !== '') {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
    }
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));
    $category = trim((string)($_POST['category'] ?? 'Career Assessment'));
    $tags = trim((string)($_POST['tags'] ?? ''));
    $metaTitle = trim((string)($_POST['meta_title'] ?? ''));
    $metaDesc = trim((string)($_POST['meta_description'] ?? ''));
    $author = trim((string)($_POST['author'] ?? 'Anandhi Iyer'));
    $featuredImg = trim((string)($_POST['featured_image'] ?? 'assets/images/insight-card.png'));
    if ($featuredImg === '') {
        $featuredImg = 'assets/images/insight-card.png';
    }
    $pubDate = trim((string)($_POST['published_at'] ?? date('Y-m-d')));
    $status = (string)($_POST['status'] ?? 'published');
    $submitMode = (string)($_POST['submit_mode'] ?? 'save_return');

    if ($submitMode === 'draft') {
        $status = 'draft';
    } elseif ($submitMode === 'publish') {
        $status = 'published';
    }
    if (!in_array($status, ['draft', 'published', 'archived'], true)) {
        $status = 'published';
    }
    $featured = isset($_POST['is_featured']) ? 1 : 0;

    if ($excerpt === '' && $content !== '') {
        $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($content), ENT_QUOTES, 'UTF-8')));
        $excerpt = mb_substr($plain, 0, 180) . (mb_strlen($plain) > 180 ? '...' : '');
    }
    if ($metaTitle === '' && $title !== '') {
        $metaTitle = mb_substr($title, 0, 60);
    }
    if ($metaDesc === '' && $excerpt !== '') {
        $metaDesc = mb_substr($excerpt, 0, 160);
    }

    if ($title === '') {
        admin_flash('error', 'Article title is required.');
        header('Location: ' . admin_url('resources/blog_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE `blogs` SET title=?, slug=?, excerpt=?, content=?, category=?, tags=?, meta_title=?, meta_description=?, author=?, featured_image=?, published_at=?, is_featured=?, status=? WHERE id=?'
            );
            $stmt->execute([$title, $slug, $excerpt, $content, $category, $tags, $metaTitle, $metaDesc, $author, $featuredImg, $pubDate, $featured, $status, $id]);
            admin_flash('success', 'Article updated successfully.');
        } else {
            $check = $pdo->prepare('SELECT COUNT(*) FROM `blogs` WHERE slug = ?');
            $check->execute([$slug]);
            if ((int)$check->fetchColumn() > 0) {
                $slug .= '-' . substr(md5(microtime()), 0, 4);
            }
            $stmt = $pdo->prepare(
                'INSERT INTO `blogs` (title, slug, excerpt, content, category, tags, meta_title, meta_description, author, featured_image, published_at, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $slug, $excerpt, $content, $category, $tags, $metaTitle, $metaDesc, $author, $featuredImg, $pubDate, $featured, $status]);
            $id = (int)$pdo->lastInsertId();
            admin_flash('success', $status === 'published' ? 'Article published live!' : 'Article saved as draft.');
        }
    } catch (Throwable $e) {
        admin_flash('error', 'Database error: ' . $e->getMessage());
        header('Location: ' . admin_url('resources/blog_editor.php' . ($id > 0 ? '?id=' . $id : '')));
        exit;
    }

    if ($submitMode === 'keep_editing') {
        header('Location: ' . admin_url('resources/blog_editor.php?id=' . $id));
    } else {
        header('Location: ' . admin_url('resources/blogs.php'));
    }
    exit;
}

$isEdit = $article !== null;
$curStatus = (string)($article['status'] ?? 'published');
$pageTitle = $isEdit ? 'Edit Blog Article' : 'New Blog Article';
$activeNav = 'blogs';
require __DIR__ . '/../_header.php';
?>

<style>
  .rts-word-canvas {
    min-height: 400px;
    padding: 26px 28px;
    border: 1px solid #d1d8d4;
    border-radius: 10px;
    background-color: #ffffff;
    font-family: var(--font-body);
    font-size: 15px;
    line-height: 1.78;
    color: #162028;
    outline: none;
  }
  .rts-word-canvas:focus {
    border-color: var(--rts-forest);
    box-shadow: 0 0 0 3px rgba(7, 68, 53, 0.1);
  }
  .rts-word-canvas:empty::before {
    content: attr(data-placeholder);
    color: #9aa5ad;
    pointer-events: none;
  }
  .rts-word-canvas h2, .rts-word-canvas h3, .rts-word-canvas h4 {
    font-family: var(--font-display);
    font-weight: 600;
    color: #111827;
    margin: 1.1em 0 0.45em;
  }
  .rts-word-canvas h2 { font-size: 22px; }
  .rts-word-canvas h3 { font-size: 18px; }
  .rts-word-canvas h4 { font-size: 16px; }
  .rts-word-canvas blockquote {
    margin: 14px 0;
    padding: 10px 16px;
    border-left: 3px solid var(--rts-forest);
    background-color: var(--rts-mint);
    color: #374550;
    border-radius: 0 8px 8px 0;
  }
  .rts-word-canvas img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 14px 0;
    display: block;
  }
  .rts-word-canvas table {
    width: 100%;
    border-collapse: collapse;
    margin: 16px 0;
  }
  .rts-word-canvas th, .rts-word-canvas td {
    border: 1px solid #cfd8d3;
    padding: 8px 12px;
    min-width: 60px;
  }
  .rts-word-canvas th {
    background-color: var(--rts-mint);
    font-family: var(--font-display);
    font-weight: 600;
  }
</style>

<form method="post" id="rtsBlogEditorForm">
  <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$id ?>">

  <!-- Breadcrumb + Top Action Bar -->
  <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-4">
    <div>
      <div class="small text-uppercase fw-semibold mb-1" style="font-size:11px;letter-spacing:0.06em;color:#6b7280;">
        <a href="<?= e(admin_url('index.php')) ?>" class="text-decoration-none text-muted">Home</a>
        <span class="mx-1">&rsaquo;</span>
        <a href="<?= e(admin_url('resources/blogs.php')) ?>" class="text-decoration-none text-muted">Blog Posts</a>
        <span class="mx-1">&rsaquo;</span>
        <span style="color:var(--rts-forest);"><?= $isEdit ? 'Edit Article' : 'Create Article' ?></span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <h2 class="mb-0" style="font-family:var(--font-display);font-weight:600;font-size:24px;letter-spacing:-0.02em;">
          <?= $isEdit ? 'Edit Blog Article' : 'New Blog Article' ?>
        </h2>
        <span class="rts-status rts-status-<?= $curStatus === 'published' ? 'published' : 'pending' ?>">
          <?= ucfirst($curStatus) ?>
        </span>
      </div>
      <p class="text-muted small mb-0 mt-1">Write and format your article visually just like MS Word — no HTML or code needed.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="<?= e(admin_url('resources/blogs.php')) ?>" class="rts-btn rts-btn-outline">
        <span class="material-symbols-outlined" style="font-size:17px;">arrow_back</span>
        <span>All Articles</span>
      </a>
      <button type="submit" name="submit_mode" value="draft" class="rts-btn rts-btn-outline">
        <span class="material-symbols-outlined" style="font-size:17px;">save</span>
        <span>Save Draft</span>
      </button>
      <button type="submit" name="submit_mode" value="publish" class="rts-btn rts-btn-forest">
        <span class="material-symbols-outlined" style="font-size:17px;">publish</span>
        <span>Save &amp; Publish</span>
      </button>
    </div>
  </div>

  <!-- 2-Column Workspace -->
  <div class="row g-4 align-items-start">
    <!-- Left Column: Title, Permalink, MS Word Visual Editor, Excerpt -->
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">
      <!-- Title & Permalink -->
      <div class="rts-card">
        <label for="blogTitle" class="form-label small fw-semibold mb-2">Article Title <span class="text-danger">*</span></label>
        <input
          type="text"
          id="blogTitle"
          name="title"
          class="form-control rts-input mb-3"
          style="font-family:var(--font-display);font-size:20px;font-weight:600;padding:12px 14px;"
          required
          placeholder="e.g. How 5-Dimensional Career Assessment Helps Choose the Right Stream"
          value="<?= e($article['title'] ?? '') ?>"
        >
        <div class="d-flex flex-wrap align-items-center gap-2 p-2 px-3 rounded-3 border" style="background:#f8fbf9;">
          <span class="material-symbols-outlined text-muted" style="font-size:17px;">link</span>
          <span class="small text-muted">Permalink: <strong style="color:var(--rts-forest);">/insights/</strong></span>
          <input
            type="text"
            id="blogSlug"
            name="slug"
            class="form-control form-control-sm rts-input flex-grow-1"
            style="max-width:340px;font-family:monospace;font-size:12.5px;"
            placeholder="auto-generated-slug"
            value="<?= e($article['slug'] ?? '') ?>"
          >
          <button type="button" id="regenSlugBtn" class="rts-btn rts-btn-outline rts-btn-sm">Regenerate</button>
        </div>
      </div>

      <!-- MS Word-Style Visual Document Editor -->
      <div class="rts-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="color:var(--rts-forest);">description</span>
            <h3 class="rts-card-title mb-0">Article Content</h3>
          </div>
          <div class="small text-muted d-flex align-items-center gap-3">
            <span id="wordCountLabel">0 words</span>
            <span>&middot;</span>
            <span id="readTimeLabel">1 min read</span>
          </div>
        </div>

        <!-- MS Word Formatting Ribbon -->
        <div class="d-flex flex-wrap align-items-center gap-1 p-2 rounded-3 border mb-3" style="background:#f8fbf9;" id="editorToolbar">
          <select id="wordBlockFormat" class="form-select form-select-sm rts-input" style="width:auto;min-width:130px;padding:4px 28px 4px 10px;font-size:12.5px;" aria-label="Text style">
            <option value="P">Normal Text</option>
            <option value="H2">Heading 2</option>
            <option value="H3">Heading 3</option>
            <option value="H4">Heading 4</option>
            <option value="BLOCKQUOTE">Quote</option>
          </select>

          <span class="vr mx-1 text-muted"></span>

          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm fw-bold" data-cmd="bold" title="Bold (Ctrl+B)">B</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm fst-italic" data-cmd="italic" title="Italic (Ctrl+I)">I</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm text-decoration-underline" data-cmd="underline" title="Underline (Ctrl+U)">U</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm text-decoration-line-through" data-cmd="strikeThrough" title="Strikethrough">S</button>

          <span class="vr mx-1 text-muted"></span>

          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="justifyLeft" title="Align Left">
            <span class="material-symbols-outlined" style="font-size:16px;">format_align_left</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="justifyCenter" title="Align Center">
            <span class="material-symbols-outlined" style="font-size:16px;">format_align_center</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="justifyRight" title="Align Right">
            <span class="material-symbols-outlined" style="font-size:16px;">format_align_right</span>
          </button>

          <span class="vr mx-1 text-muted"></span>

          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="insertUnorderedList" title="Bullet List">
            <span class="material-symbols-outlined" style="font-size:16px;">format_list_bulleted</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="insertOrderedList" title="Numbered List">
            <span class="material-symbols-outlined" style="font-size:16px;">format_list_numbered</span>
          </button>

          <span class="vr mx-1 text-muted"></span>

          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="insertLinkBtn" title="Insert Link">
            <span class="material-symbols-outlined" style="font-size:16px;">link</span>
            <span>Link</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="openInsertImageBtn" title="Upload or Insert Image">
            <span class="material-symbols-outlined" style="font-size:16px;">add_photo_alternate</span>
            <span>Image</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="openInsertTableBtn" title="Insert Editable Table">
            <span class="material-symbols-outlined" style="font-size:16px;">table</span>
            <span>Table</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="insertHorizontalRule" title="Horizontal Line">
            <span class="material-symbols-outlined" style="font-size:16px;">horizontal_rule</span>
          </button>

          <span class="vr mx-1 text-muted"></span>

          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="undo" title="Undo">
            <span class="material-symbols-outlined" style="font-size:16px;">undo</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="redo" title="Redo">
            <span class="material-symbols-outlined" style="font-size:16px;">redo</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-cmd="removeFormat" title="Clear Formatting">
            <span class="material-symbols-outlined" style="font-size:16px;">format_clear</span>
          </button>
        </div>

        <!-- Visual Document Writing Canvas -->
        <div
          id="wordVisualEditor"
          class="rts-word-canvas"
          contenteditable="true"
          data-placeholder="Start writing your article here just like MS Word... Select text to format headings, bold, lists, links, images, or tables."
        ><?= (string)($article['content'] ?? '') ?></div>

        <textarea id="blogContent" name="content" class="d-none"><?= e($article['content'] ?? '') ?></textarea>
      </div>

      <!-- Short Excerpt -->
      <div class="rts-card">
        <label for="blogExcerpt" class="form-label small fw-semibold mb-1">Short Excerpt</label>
        <p class="small text-muted mb-2">Shown on the Insights archive and homepage cards (auto-generated from body if left blank).</p>
        <textarea id="blogExcerpt" name="excerpt" rows="3" class="form-control rts-input" placeholder="Concise 1–2 sentence summary of the article..."><?= e($article['excerpt'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- Right Column: Publishing Status, SEO Metadata, Category & Tags, Author & Banner -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
      <div class="rts-card">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="material-symbols-outlined" style="color:var(--rts-forest);">publish</span>
          <h3 class="rts-card-title">Publishing Status</h3>
        </div>

        <label class="form-label small fw-medium mb-2">Article Visibility</label>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="d-block p-2 px-3 rounded-3 border" style="cursor:pointer;background:<?= $curStatus === 'published' ? 'rgba(7,68,53,0.06)' : '#fff' ?>;border-color:<?= $curStatus === 'published' ? 'var(--rts-forest)' : '#d6ded9' ?> !important;">
              <input type="radio" name="status" value="published"<?= $curStatus === 'published' ? ' checked' : '' ?> class="me-1">
              <strong class="small d-block">Published</strong>
              <span class="text-muted" style="font-size:11.5px;">Live on site</span>
            </label>
          </div>
          <div class="col-6">
            <label class="d-block p-2 px-3 rounded-3 border" style="cursor:pointer;background:<?= $curStatus !== 'published' ? 'rgba(244,157,51,0.08)' : '#fff' ?>;">
              <input type="radio" name="status" value="draft"<?= $curStatus !== 'published' ? ' checked' : '' ?> class="me-1">
              <strong class="small d-block">Draft</strong>
              <span class="text-muted" style="font-size:11.5px;">Hidden</span>
            </label>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <label for="blogPubDate" class="form-label small fw-medium mb-0">Publish Date</label>
            <button type="button" id="setTodayBtn" class="btn btn-link btn-sm p-0 text-decoration-none small" style="color:var(--rts-forest);">Set to Today</button>
          </div>
          <input type="date" id="blogPubDate" name="published_at" class="form-control rts-input" value="<?= e($article['published_at'] ?? date('Y-m-d')) ?>">
          <div class="text-muted mt-1" style="font-size:11.5px;">Controls chronological sorting on the Insights archive.</div>
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="is_featured" id="blogFeatured"<?= !empty($article['is_featured']) ? ' checked' : '' ?>>
          <label class="form-check-label small" for="blogFeatured">Feature on Homepage</label>
        </div>

        <div class="d-grid gap-2">
          <button type="submit" name="submit_mode" value="save_return" class="rts-btn rts-btn-forest w-100 py-2">
            <span class="material-symbols-outlined" style="font-size:17px;">check_circle</span>
            <span>Save &amp; Return</span>
          </button>
          <button type="submit" name="submit_mode" value="keep_editing" class="rts-btn rts-btn-outline w-100 py-2">
            <span class="material-symbols-outlined" style="font-size:17px;">save</span>
            <span>Save &amp; Keep Editing</span>
          </button>
        </div>
      </div>

      <div class="rts-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="color:var(--rts-forest);">travel_explore</span>
            <h3 class="rts-card-title">SEO Metadata</h3>
          </div>
          <button type="button" id="autoFillSeoBtn" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold small" style="color:var(--rts-forest);">Auto-fill</button>
        </div>

        <div class="mb-3">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <label for="blogMetaTitle" class="form-label small fw-medium mb-0">Meta Title</label>
            <span class="small text-muted" id="blogMetaTitleCount">0 / 60</span>
          </div>
          <input type="text" id="blogMetaTitle" name="meta_title" class="form-control rts-input" maxlength="255" placeholder="Auto-generated from title" value="<?= e($article['meta_title'] ?? '') ?>">
        </div>

        <div class="mb-2">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <label for="blogMetaDesc" class="form-label small fw-medium mb-0">Meta Description</label>
            <span class="small text-muted" id="blogMetaDescCount">0 / 160</span>
          </div>
          <textarea id="blogMetaDesc" name="meta_description" rows="3" class="form-control rts-input" placeholder="Auto-generated from excerpt or content"><?= e($article['meta_description'] ?? '') ?></textarea>
        </div>
        <div class="text-muted" style="font-size:11.5px;">Automatically generated from the article if left blank.</div>
      </div>

      <div class="rts-card">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="material-symbols-outlined" style="color:var(--rts-forest);">category</span>
          <h3 class="rts-card-title">Category &amp; Tags</h3>
        </div>

        <div class="mb-3">
          <label for="blogCategory" class="form-label small fw-medium">Primary Category <span class="text-danger">*</span></label>
          <select id="blogCategory" name="category" class="form-select rts-input" required>
            <?php $curCat = (string)($article['category'] ?? 'Career Assessment'); ?>
            <?php foreach ($blogCategories as $cat): ?>
              <option value="<?= e($cat) ?>"<?= $curCat === $cat ? ' selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label for="blogTags" class="form-label small fw-medium">Tags &amp; Keywords</label>
          <input type="text" id="blogTags" name="tags" class="form-control rts-input" placeholder="e.g. 5D Career Assessment, Study in Europe, IELTS" value="<?= e($article['tags'] ?? '') ?>">
          <div class="text-muted mt-1" style="font-size:11.5px;">Comma-separated keywords for search and related articles.</div>
        </div>
      </div>

      <div class="rts-card">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="material-symbols-outlined" style="color:var(--rts-forest);">person</span>
          <h3 class="rts-card-title">Author &amp; Banner</h3>
        </div>
        <div class="mb-3">
          <label for="blogAuthor" class="form-label small fw-medium">Author Name</label>
          <input type="text" id="blogAuthor" name="author" class="form-control rts-input" value="<?= e($article['author'] ?? 'Anandhi Iyer') ?>">
        </div>
        <div>
          <label for="blogImage" class="form-label small fw-medium">Featured Banner Image</label>
          <div class="input-group mb-2">
            <input type="text" id="blogImage" name="featured_image" class="form-control rts-input" value="<?= e($article['featured_image'] ?? 'assets/images/insight-card.png') ?>">
            <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="uploadBannerBtn">Upload</button>
          </div>
          <input type="file" id="bannerFileInput" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">
          <div id="bannerUploadStatus" class="small text-muted"></div>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- Insert Image Modal -->
<div class="modal fade" id="insertImageModal" tabindex="-1" aria-labelledby="insertImageTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;border:1px solid var(--rts-border);">
      <div class="modal-header border-bottom">
        <h5 class="modal-title" id="insertImageTitle" style="font-family:var(--font-display);font-weight:600;font-size:17px;">Insert Image into Article</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="inlineImgFile" class="form-label small fw-semibold">Upload Image from Computer</label>
          <input type="file" id="inlineImgFile" class="form-control rts-input" accept="image/jpeg,image/png,image/webp,image/gif">
          <div class="text-muted mt-1" style="font-size:11.5px;">JPG, PNG, WebP, or GIF (max 5 MB). Saved to <code>assets/images/blogs/</code>.</div>
        </div>
        <div class="text-center text-muted small my-2">&mdash; or paste image URL / path &mdash;</div>
        <div class="mb-3">
          <label for="inlineImgUrl" class="form-label small fw-semibold">Image URL or Path</label>
          <input type="text" id="inlineImgUrl" class="form-control rts-input" placeholder="assets/images/blogs/... or https://...">
        </div>
        <div class="mb-2">
          <label for="inlineImgAlt" class="form-label small fw-semibold">Image Alt Text</label>
          <input type="text" id="inlineImgAlt" class="form-control rts-input" placeholder="Describe the image for SEO & accessibility">
        </div>
        <div id="inlineImgFeedback" class="small mt-2"></div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="rts-btn rts-btn-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="rts-btn rts-btn-forest" id="confirmInsertImgBtn">Insert Image</button>
      </div>
    </div>
  </div>
</div>

<!-- Insert Editable Table Modal -->
<div class="modal fade" id="insertTableModal" tabindex="-1" aria-labelledby="insertTableTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius:14px;border:1px solid var(--rts-border);">
      <div class="modal-header border-bottom">
        <h5 class="modal-title" id="insertTableTitle" style="font-family:var(--font-display);font-weight:600;font-size:17px;">Insert Table</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-6">
            <label for="tblCols" class="form-label small fw-semibold">Columns</label>
            <input type="number" id="tblCols" class="form-control rts-input" min="2" max="6" value="3">
          </div>
          <div class="col-6">
            <label for="tblRows" class="form-label small fw-semibold">Body Rows</label>
            <input type="number" id="tblRows" class="form-control rts-input" min="1" max="10" value="3">
          </div>
        </div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="rts-btn rts-btn-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="rts-btn rts-btn-forest" id="confirmInsertTableBtn">Insert Table</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var formEl = document.getElementById('rtsBlogEditorForm');
  var titleEl = document.getElementById('blogTitle');
  var slugEl = document.getElementById('blogSlug');
  var visualEl = document.getElementById('wordVisualEditor');
  var contentEl = document.getElementById('blogContent');
  var toolbarEl = document.getElementById('editorToolbar');
  var blockSel = document.getElementById('wordBlockFormat');
  var wordLabel = document.getElementById('wordCountLabel');
  var readLabel = document.getElementById('readTimeLabel');
  var savedRange = null;

  function makeSlug(str) {
    return str.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }

  document.getElementById('regenSlugBtn')?.addEventListener('click', function () {
    if (titleEl && slugEl) slugEl.value = makeSlug(titleEl.value);
  });

  titleEl?.addEventListener('blur', function () {
    if (slugEl && !slugEl.value.trim()) slugEl.value = makeSlug(titleEl.value);
  });

  document.getElementById('setTodayBtn')?.addEventListener('click', function () {
    var d = new Date();
    var iso = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    var input = document.getElementById('blogPubDate');
    if (input) input.value = iso;
  });

  function syncContent() {
    if (!visualEl || !contentEl) return;
    contentEl.value = visualEl.innerHTML;
    var plain = (visualEl.innerText || '').replace(/\s+/g, ' ').trim();
    var words = plain ? plain.split(' ').length : 0;
    var mins = Math.max(1, Math.ceil(words / 200));
    if (wordLabel) wordLabel.textContent = words + ' words';
    if (readLabel) readLabel.textContent = mins + ' min read';
  }

  function saveSelection() {
    var sel = window.getSelection();
    if (sel && sel.rangeCount > 0 && visualEl && visualEl.contains(sel.anchorNode)) {
      savedRange = sel.getRangeAt(0).cloneRange();
    }
  }

  function restoreSelection() {
    if (!visualEl) return;
    visualEl.focus();
    if (savedRange) {
      var sel = window.getSelection();
      sel.removeAllRanges();
      sel.addRange(savedRange);
    }
  }

  function insertHtmlAtCursor(html) {
    restoreSelection();
    document.execCommand('insertHTML', false, html);
    syncContent();
  }

  visualEl?.addEventListener('input', syncContent);
  visualEl?.addEventListener('keyup', saveSelection);
  visualEl?.addEventListener('mouseup', saveSelection);
  formEl?.addEventListener('submit', syncContent);
  syncContent();

  toolbarEl?.querySelectorAll('[data-cmd]').forEach(function (btn) {
    btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
    btn.addEventListener('click', function () {
      if (!visualEl) return;
      visualEl.focus();
      document.execCommand(btn.getAttribute('data-cmd'), false, null);
      syncContent();
    });
  });

  blockSel?.addEventListener('change', function () {
    if (!visualEl) return;
    visualEl.focus();
    document.execCommand('formatBlock', false, blockSel.value);
    syncContent();
  });

  document.getElementById('insertLinkBtn')?.addEventListener('click', function () {
    saveSelection();
    var url = window.prompt('Enter the link URL (e.g. https://roadtosuccess.co.in):', 'https://');
    if (!url || url === 'https://') return;
    restoreSelection();
    var selText = window.getSelection()?.toString();
    if (selText) {
      document.execCommand('createLink', false, url);
    } else {
      insertHtmlAtCursor('<a href="' + url.replace(/"/g, '&quot;') + '" target="_blank" rel="noopener noreferrer">' + url + '</a>');
    }
    syncContent();
  });

  var metaTitleEl = document.getElementById('blogMetaTitle');
  var metaDescEl = document.getElementById('blogMetaDesc');
  var metaTitleCnt = document.getElementById('blogMetaTitleCount');
  var metaDescCnt = document.getElementById('blogMetaDescCount');
  var excerptEl = document.getElementById('blogExcerpt');

  function updateSeoCounts() {
    if (metaTitleEl && metaTitleCnt) metaTitleCnt.textContent = metaTitleEl.value.length + ' / 60';
    if (metaDescEl && metaDescCnt) metaDescCnt.textContent = metaDescEl.value.length + ' / 160';
  }
  metaTitleEl?.addEventListener('input', updateSeoCounts);
  metaDescEl?.addEventListener('input', updateSeoCounts);
  updateSeoCounts();

  document.getElementById('autoFillSeoBtn')?.addEventListener('click', function () {
    if (metaTitleEl && titleEl) {
      metaTitleEl.value = titleEl.value.trim().slice(0, 60);
    }
    if (metaDescEl) {
      var src = (excerptEl?.value || '').trim();
      if (!src && visualEl) {
        src = (visualEl.innerText || '').replace(/\s+/g, ' ').trim();
      }
      metaDescEl.value = src.slice(0, 160);
    }
    updateSeoCounts();
  });

  var uploadUrl = <?= json_encode(admin_url('resources/upload_blog_image.php')) ?>;
  var csrfToken = <?= json_encode(admin_csrf_token()) ?>;
  var imgModalEl = document.getElementById('insertImageModal');
  var imgFileIn = document.getElementById('inlineImgFile');
  var imgUrlIn = document.getElementById('inlineImgUrl');
  var imgAltIn = document.getElementById('inlineImgAlt');
  var imgFeedback = document.getElementById('inlineImgFeedback');

  async function uploadImageFile(file) {
    var fd = new FormData();
    fd.append('_csrf', csrfToken);
    fd.append('image', file);
    var res = await fetch(uploadUrl, { method: 'POST', body: fd });
    return await res.json();
  }

  document.getElementById('openInsertImageBtn')?.addEventListener('click', function () {
    saveSelection();
    if (imgFileIn) imgFileIn.value = '';
    if (imgUrlIn) imgUrlIn.value = '';
    if (imgAltIn) imgAltIn.value = '';
    if (imgFeedback) imgFeedback.textContent = '';
    if (imgModalEl && window.bootstrap) {
      new window.bootstrap.Modal(imgModalEl).show();
    }
  });

  document.getElementById('confirmInsertImgBtn')?.addEventListener('click', async function () {
    var btn = this;
    var url = (imgUrlIn?.value || '').trim();
    var alt = (imgAltIn?.value || '').trim() || 'Article image';
    var file = imgFileIn?.files?.[0];

    if (file) {
      btn.disabled = true;
      if (imgFeedback) imgFeedback.textContent = 'Uploading image...';
      try {
        var data = await uploadImageFile(file);
        if (!data.success) {
          if (imgFeedback) imgFeedback.textContent = data.message || 'Upload failed.';
          btn.disabled = false;
          return;
        }
        url = data.preview_url || ('../../' + data.path);
      } catch (e) {
        if (imgFeedback) imgFeedback.textContent = 'Network error uploading image.';
        btn.disabled = false;
        return;
      }
      btn.disabled = false;
    }

    if (!url) {
      if (imgFeedback) imgFeedback.textContent = 'Please upload an image or paste an image URL.';
      return;
    }

    var safeAlt = alt.replace(/"/g, '&quot;');
    var safeUrl = url.replace(/"/g, '&quot;');
    insertHtmlAtCursor('<p><img src="' + safeUrl + '" alt="' + safeAlt + '"></p><p><br></p>');

    if (imgModalEl && window.bootstrap) {
      window.bootstrap.Modal.getInstance(imgModalEl)?.hide();
    }
  });

  var tblModalEl = document.getElementById('insertTableModal');
  document.getElementById('openInsertTableBtn')?.addEventListener('click', function () {
    saveSelection();
    if (tblModalEl && window.bootstrap) {
      new window.bootstrap.Modal(tblModalEl).show();
    }
  });

  document.getElementById('confirmInsertTableBtn')?.addEventListener('click', function () {
    var cols = Math.max(2, Math.min(6, parseInt(document.getElementById('tblCols')?.value || '3', 10)));
    var rows = Math.max(1, Math.min(10, parseInt(document.getElementById('tblRows')?.value || '3', 10)));
    var th = Array.from({ length: cols }, function (_, i) { return '<th>Header ' + (i + 1) + '</th>'; }).join('');
    var trs = Array.from({ length: rows }, function () {
      return '<tr>' + Array.from({ length: cols }, function () { return '<td>&nbsp;</td>'; }).join('') + '</tr>';
    }).join('');
    insertHtmlAtCursor('<table><thead><tr>' + th + '</tr></thead><tbody>' + trs + '</tbody></table><p><br></p>');

    if (tblModalEl && window.bootstrap) {
      window.bootstrap.Modal.getInstance(tblModalEl)?.hide();
    }
  });

  var bannerBtn = document.getElementById('uploadBannerBtn');
  var bannerFile = document.getElementById('bannerFileInput');
  var bannerInput = document.getElementById('blogImage');
  var bannerStatus = document.getElementById('bannerUploadStatus');

  bannerBtn?.addEventListener('click', function () { bannerFile?.click(); });
  bannerFile?.addEventListener('change', async function () {
    var file = bannerFile.files?.[0];
    if (!file) return;
    if (bannerStatus) bannerStatus.textContent = 'Uploading banner...';
    try {
      var data = await uploadImageFile(file);
      if (data.success && bannerInput) {
        bannerInput.value = data.path;
        if (bannerStatus) bannerStatus.textContent = 'Uploaded: ' + data.path;
      } else if (bannerStatus) {
        bannerStatus.textContent = data.message || 'Upload failed.';
      }
    } catch (e) {
      if (bannerStatus) bannerStatus.textContent = 'Network error uploading banner.';
    }
  });
})();
</script>

<?php require __DIR__ . '/../_footer.php'; ?>
