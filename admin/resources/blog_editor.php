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
        $plain = preg_replace('/!\[[^\]]*\]\([^\)]*\)/', ' ', $content);
        $plain = preg_replace('/\[([^\]]+)\]\([^\)]*\)/', '$1', (string)$plain);
        $plain = preg_replace('/[#*_>`~-]+/', ' ', strip_tags((string)$plain));
        $plain = trim(preg_replace('/\s+/', ' ', (string)$plain));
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
            // Ensure unique slug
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
        <span class="rts-status rts-status-<?= $curStatus === 'published' ? 'published' : 'pending' ?>" id="headerStatusBadge">
          <?= ucfirst($curStatus) ?>
        </span>
      </div>
      <p class="text-muted small mb-0 mt-1">Fill in the article title, body content, author details, and publishing status below.</p>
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

  <!-- 2-Column TechBound-Style Editor Workspace -->
  <div class="row g-4 align-items-start">
    <!-- Left Column: Title, Slug, Rich Write/Preview Editor, Excerpt -->
    <div class="col-12 col-lg-8 d-flex flex-column gap-4">
      <!-- Title & Permalink Card -->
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

      <!-- Write / Live Preview Content Card -->
      <div class="rts-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="rts-btn rts-btn-forest rts-btn-sm" id="tabWriteBtn">
              <span class="material-symbols-outlined" style="font-size:16px;">edit_note</span>
              <span>Write (Markdown)</span>
            </button>
            <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="tabPreviewBtn">
              <span class="material-symbols-outlined" style="font-size:16px;">visibility</span>
              <span>Live Preview</span>
            </button>
          </div>
          <div class="small text-muted d-flex align-items-center gap-3">
            <span id="wordCountLabel">0 words</span>
            <span>&middot;</span>
            <span id="readTimeLabel">1 min read</span>
          </div>
        </div>

        <!-- Markdown Formatting Toolbar -->
        <div class="d-flex flex-wrap align-items-center gap-1 p-2 rounded-3 border mb-3" style="background:#f8fbf9;" id="editorToolbar">
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="## |">H2</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="### |">H3</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="#### |">H4</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm fw-bold" data-wrap="**|**">B</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm fst-italic" data-wrap="*|*">I</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="- |">List</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="1. |">1. List</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="> |">Quote</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="[|](https://)">Link</button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="openInsertImageBtn">
            <span class="material-symbols-outlined" style="font-size:15px;">add_photo_alternate</span>
            <span>Add Image</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" id="openInsertTableBtn">
            <span class="material-symbols-outlined" style="font-size:15px;">table</span>
            <span>Table</span>
          </button>
          <button type="button" class="rts-btn rts-btn-outline rts-btn-sm" data-wrap="\n---\n|">Divider</button>
        </div>

        <!-- Markdown Editor Textarea -->
        <textarea
          id="blogContent"
          name="content"
          rows="12"
          class="form-control rts-input"
          style="font-family:monospace;font-size:13.5px;line-height:1.65;"
          placeholder="Write your article in Markdown... e.g. ## Heading, **bold**, *italic*, - bullet points, > quote, [link](https://...)"
        ><?= e($article['content'] ?? '') ?></textarea>

        <!-- Live Preview Pane -->
        <div id="blogPreviewPane" class="d-none p-4 rounded-3 border bg-white" style="min-height:280px;line-height:1.7;"></div>
      </div>

      <!-- Short Excerpt Card -->
      <div class="rts-card">
        <label for="blogExcerpt" class="form-label small fw-semibold mb-1">Short Excerpt</label>
        <p class="small text-muted mb-2">Shown on the Insights archive and homepage cards (auto-generated from body if left blank).</p>
        <textarea id="blogExcerpt" name="excerpt" rows="3" class="form-control rts-input" placeholder="Concise 1–2 sentence summary of the article..."><?= e($article['excerpt'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- Right Column: Publishing Status & Author/Banner -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
      <div class="rts-card">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="material-symbols-outlined" style="color:var(--rts-forest);">publish</span>
          <h3 class="rts-card-title">Publishing Status</h3>
        </div>

        <label class="form-label small fw-medium mb-2">Article Visibility</label>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="d-block p-2 px-3 rounded-3 border cursor-pointer" style="cursor:pointer;background:<?= $curStatus === 'published' ? 'rgba(7,68,53,0.06)' : '#fff' ?>;border-color:<?= $curStatus === 'published' ? 'var(--rts-forest)' : '#d6ded9' ?> !important;">
              <input type="radio" name="status" value="published"<?= $curStatus === 'published' ? ' checked' : '' ?> class="me-1">
              <strong class="small d-block">Published</strong>
              <span class="text-muted" style="font-size:11.5px;">Live on site</span>
            </label>
          </div>
          <div class="col-6">
            <label class="d-block p-2 px-3 rounded-3 border cursor-pointer" style="cursor:pointer;background:<?= $curStatus !== 'published' ? 'rgba(244,157,51,0.08)' : '#fff' ?>;">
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

      <!-- SEO Metadata Card (TechBound-style) -->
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

      <!-- Category & Tags Card (TechBound-style) -->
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

<!-- Insert Image Modal (Upload from Computer or Paste URL) -->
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

<!-- Insert Markdown Table Modal -->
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
  var titleEl = document.getElementById('blogTitle');
  var slugEl = document.getElementById('blogSlug');
  var contentEl = document.getElementById('blogContent');
  var previewEl = document.getElementById('blogPreviewPane');
  var toolbarEl = document.getElementById('editorToolbar');
  var wordLabel = document.getElementById('wordCountLabel');
  var readLabel = document.getElementById('readTimeLabel');
  var tabWrite = document.getElementById('tabWriteBtn');
  var tabPreview = document.getElementById('tabPreviewBtn');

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

  function stripMarkdown(md) {
    return md
      .replace(/!\[[^\]]*\]\([^\)]*\)/g, ' ')
      .replace(/\[([^\]]+)\]\([^\)]*\)/g, '$1')
      .replace(/[#*_>`~-]+/g, ' ')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function renderMarkdown(md) {
    if (!md || !md.trim()) return '<p class="text-muted">Nothing written yet.</p>';
    var esc = function (s) {
      return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    };
    var inline = function (s) {
      return esc(s)
        .replace(/!\[([^\]]*)\]\(([^\)]+)\)/g, function (_, alt, url) {
          var src = /^https?:\/\//i.test(url) || url.startsWith('/') ? url : '../../' + url.replace(/^\/+/, '');
          return '<img src="' + src + '" alt="' + alt + '" class="img-fluid rounded my-3 d-block">';
        })
        .replace(/\[([^\]]+)\]\(([^\)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>')
        .replace(/\*\*([^\*]+)\*\*/g, '<strong>$1</strong>')
        .replace(/\*([^\*]+)\*/g, '<em>$1</em>')
        .replace(/`([^`]+)`/g, '<code class="px-1 rounded bg-light">$1</code>');
    };

    var lines = md.replace(/\r\n/g, '\n').split('\n');
    var html = [];
    var inUl = false, inOl = false, inTable = false, tableHeaderDone = false;
    var closeBlocks = function () {
      if (inUl) { html.push('</ul>'); inUl = false; }
      if (inOl) { html.push('</ol>'); inOl = false; }
      if (inTable) { html.push('</tbody></table></div>'); inTable = false; tableHeaderDone = false; }
    };

    lines.forEach(function (line) {
      var t = line.trim();
      if (!t) { closeBlocks(); return; }
      if (/^\|.+\|$/.test(t)) {
        if (inUl) { html.push('</ul>'); inUl = false; }
        if (inOl) { html.push('</ol>'); inOl = false; }
        var cells = t.slice(1, -1).split('|').map(function (c) { return c.trim(); });
        var isDivider = cells.every(function (c) { return /^:?-{2,}:?$/.test(c); });
        if (!inTable) {
          inTable = true;
          tableHeaderDone = false;
          html.push('<div class="table-responsive my-3"><table class="table table-bordered table-sm mb-0"><thead class="table-light"><tr>' + cells.map(function (c) { return '<th>' + inline(c) + '</th>'; }).join('') + '</tr></thead><tbody>');
          return;
        }
        if (isDivider && !tableHeaderDone) {
          tableHeaderDone = true;
          return;
        }
        html.push('<tr>' + cells.map(function (c) { return '<td>' + inline(c) + '</td>'; }).join('') + '</tr>');
        return;
      }
      if (inTable) { html.push('</tbody></table></div>'); inTable = false; tableHeaderDone = false; }
      if (/^---+$/.test(t)) { closeBlocks(); html.push('<hr class="my-3">'); return; }
      if (/^####\s+/.test(t)) { closeBlocks(); html.push('<h4 class="mt-3 mb-2 fw-semibold">' + inline(t.replace(/^####\s+/, '')) + '</h4>'); return; }
      if (/^###\s+/.test(t)) { closeBlocks(); html.push('<h3 class="mt-4 mb-2 fw-semibold">' + inline(t.replace(/^###\s+/, '')) + '</h3>'); return; }
      if (/^##\s+/.test(t)) { closeBlocks(); html.push('<h2 class="mt-4 mb-2 fw-semibold">' + inline(t.replace(/^##\s+/, '')) + '</h2>'); return; }
      if (/^#\s+/.test(t)) { closeBlocks(); html.push('<h1 class="mt-4 mb-2 fw-semibold">' + inline(t.replace(/^#\s+/, '')) + '</h1>'); return; }
      if (/^>\s?/.test(t)) { closeBlocks(); html.push('<blockquote class="ps-3 py-1 my-3 border-start border-3 border-success text-muted">' + inline(t.replace(/^>\s?/, '')) + '</blockquote>'); return; }
      if (/^[-*]\s+/.test(t)) {
        if (inOl) { html.push('</ol>'); inOl = false; }
        if (!inUl) { html.push('<ul class="mb-3">'); inUl = true; }
        html.push('<li>' + inline(t.replace(/^[-*]\s+/, '')) + '</li>');
        return;
      }
      if (/^\d+\.\s+/.test(t)) {
        if (inUl) { html.push('</ul>'); inUl = false; }
        if (!inOl) { html.push('<ol class="mb-3">'); inOl = true; }
        html.push('<li>' + inline(t.replace(/^\d+\.\s+/, '')) + '</li>');
        return;
      }
      closeBlocks();
      html.push('<p class="mb-3">' + inline(t) + '</p>');
    });
    closeBlocks();
    return html.join('\n');
  }

  function updateStats() {
    if (!contentEl) return;
    var text = stripMarkdown(contentEl.value);
    var words = text ? text.split(' ').length : 0;
    var mins = Math.max(1, Math.ceil(words / 200));
    if (wordLabel) wordLabel.textContent = words + ' words';
    if (readLabel) readLabel.textContent = mins + ' min read';
  }
  contentEl?.addEventListener('input', updateStats);
  updateStats();

  toolbarEl?.querySelectorAll('[data-wrap]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!contentEl) return;
      var parts = btn.getAttribute('data-wrap').replace(/\\n/g, '\n').split('|');
      var start = contentEl.selectionStart || 0;
      var end = contentEl.selectionEnd || 0;
      var sel = contentEl.value.substring(start, end) || 'Text here';
      var inserted = (parts[0] || '') + sel + (parts[1] || '');
      contentEl.setRangeText(inserted, start, end, 'end');
      contentEl.focus();
      updateStats();
    });
  });

  tabWrite?.addEventListener('click', function () {
    contentEl?.classList.remove('d-none');
    toolbarEl?.classList.remove('d-none');
    previewEl?.classList.add('d-none');
    tabWrite.className = 'rts-btn rts-btn-forest rts-btn-sm';
    tabPreview.className = 'rts-btn rts-btn-outline rts-btn-sm';
  });

  tabPreview?.addEventListener('click', function () {
    if (previewEl && contentEl) {
      previewEl.innerHTML = renderMarkdown(contentEl.value);
    }
    contentEl?.classList.add('d-none');
    toolbarEl?.classList.add('d-none');
    previewEl?.classList.remove('d-none');
    tabPreview.className = 'rts-btn rts-btn-forest rts-btn-sm';
    tabWrite.className = 'rts-btn rts-btn-outline rts-btn-sm';
  });

  // SEO Metadata live counters + Auto-fill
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
      if (!src && contentEl) {
        src = contentEl.value.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
      }
      metaDescEl.value = src.slice(0, 160);
    }
    updateSeoCounts();
  });

  // Upload & Insert Image in Markdown at cursor
  var uploadUrl = <?= json_encode(admin_url('resources/upload_blog_image.php')) ?>;
  var csrfToken = <?= json_encode(admin_csrf_token()) ?>;
  var imgModalEl = document.getElementById('insertImageModal');
  var imgFileIn = document.getElementById('inlineImgFile');
  var imgUrlIn = document.getElementById('inlineImgUrl');
  var imgAltIn = document.getElementById('inlineImgAlt');
  var imgFeedback = document.getElementById('inlineImgFeedback');
  var savedCursorStart = 0;
  var savedCursorEnd = 0;

  async function uploadImageFile(file) {
    var fd = new FormData();
    fd.append('_csrf', csrfToken);
    fd.append('image', file);
    var res = await fetch(uploadUrl, { method: 'POST', body: fd });
    return await res.json();
  }

  document.getElementById('openInsertImageBtn')?.addEventListener('click', function () {
    if (contentEl) {
      savedCursorStart = contentEl.selectionStart || contentEl.value.length;
      savedCursorEnd = contentEl.selectionEnd || savedCursorStart;
    }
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
        url = data.path;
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

    var mdSnippet = '\n\n![' + alt + '](' + url + ')\n\n';
    if (contentEl) {
      contentEl.setRangeText(mdSnippet, savedCursorStart, savedCursorEnd, 'end');
      contentEl.focus();
      updateStats();
    }

    if (imgModalEl && window.bootstrap) {
      window.bootstrap.Modal.getInstance(imgModalEl)?.hide();
    }
  });

  // Insert Markdown Table at cursor
  var tblModalEl = document.getElementById('insertTableModal');
  document.getElementById('openInsertTableBtn')?.addEventListener('click', function () {
    if (contentEl) {
      savedCursorStart = contentEl.selectionStart || contentEl.value.length;
      savedCursorEnd = contentEl.selectionEnd || savedCursorStart;
    }
    if (tblModalEl && window.bootstrap) {
      new window.bootstrap.Modal(tblModalEl).show();
    }
  });

  document.getElementById('confirmInsertTableBtn')?.addEventListener('click', function () {
    var cols = Math.max(2, Math.min(6, parseInt(document.getElementById('tblCols')?.value || '3', 10)));
    var rows = Math.max(1, Math.min(10, parseInt(document.getElementById('tblRows')?.value || '3', 10)));
    var header = '| ' + Array.from({ length: cols }, function (_, i) { return 'Header ' + (i + 1); }).join(' | ') + ' |';
    var sep    = '| ' + Array.from({ length: cols }, function () { return '---'; }).join(' | ') + ' |';
    var body   = Array.from({ length: rows }, function (_, r) {
      return '| ' + Array.from({ length: cols }, function (_, c) { return 'Cell ' + (r + 1) + '.' + (c + 1); }).join(' | ') + ' |';
    }).join('\n');
    var tableMd = '\n\n' + header + '\n' + sep + '\n' + body + '\n\n';
    if (contentEl) {
      contentEl.setRangeText(tableMd, savedCursorStart, savedCursorEnd, 'end');
      contentEl.focus();
      updateStats();
    }
    if (tblModalEl && window.bootstrap) {
      window.bootstrap.Modal.getInstance(tblModalEl)?.hide();
    }
  });

  // Featured Banner quick upload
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
