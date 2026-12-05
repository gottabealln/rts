<?php
require_once __DIR__ . '/../lib/auth.php';
$adminUser = admin_require_login();
$pdo = getDbConnection();

// Editable dynamic page sections across all 7 RTS pages
$pageCatalog = [
    'home' => [
        'label' => 'Homepage (index.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Hero Banner',
                'eyebrow'  => 'ROAD TO SUCCESS | EDUCATION & CAREER SERVICES',
                'title'    => "Every Dream Begins with a Vision.\nEvery Success with the Right Guidance.",
                'subtitle' => 'Discover Your Potential. Shape Your Future. Explore Scientific Career Assessment & Personalised Career Mapping, overseas education, IELTS preparation, Indian university admissions, and flexible online degrees — all under one roof.',
                'cta_label'=> 'Book Appointment',
            ],
            'about' => [
                'label'    => 'So, What is Road to Success?',
                'title'    => 'So, What is Road to Success?',
                'subtitle' => 'Road to Success (RTS) is an education and career guidance service built on one belief: the right education and career decision can transform a person’s future. With so many choices in India and overseas, we bring personalised guidance, so you decide with clarity, not confusion.',
                'body'     => 'Through our 5-Dimensional Scientific Career Assessment & Personalised Career Mapping, personalised counselling and end-to-end admission support, we help students and professionals identify their strengths and choose suitable academic and career pathways with confidence.',
            ],
        ],
    ],
    'about' => [
        'label' => 'About Us (about.php)',
        'sections' => [
            'hero' => [
                'label'    => 'About Us Hero',
                'eyebrow'  => 'ABOUT ROAD TO SUCCESS',
                'title'    => "Two Decades of Turning\nAspirations into Direction.",
                'subtitle' => 'Founded by Anandhi Iyer, Road to Success (RTS) is an independent career and higher-education advisory helping students and professionals navigate India and global study pathways with clarity.',
            ],
            'founder' => [
                'label'    => 'Founder Quote & Intro',
                'eyebrow'  => 'About Our Founder',
                'title'    => 'Anandhi Iyer',
                'subtitle' => 'Founder – RTS Education & Career Services | Education & Career Consultant | Career Coach | Study Abroad Expert | Higher Education Advisor',
                'body'     => 'Your aspirations matter. Your journey matters. Your success is my mission.',
            ],
        ],
    ],
    'why-us' => [
        'label' => 'Why Us (why-us.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Why Us Hero',
                'eyebrow'  => 'WHY CHOOSE RTS',
                'title'    => "Why Students & Professionals\nTrust Road to Success",
                'subtitle' => 'Personalised, transparent and responsible guidance built on trust, integrity, and Scientific Career Assessment & Personalised Career Mapping.',
            ],
        ],
    ],
    'services' => [
        'label' => 'Services (services.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Services Hero',
                'eyebrow'  => 'EDUCATION & CAREER SOLUTIONS',
                'title'    => "Education & Career Solutions,\nAll in One Place",
                'subtitle' => 'Whatever your aspirations, we’re here to turn possibilities into opportunities — from Scientific Career Assessment & Personalised Career Mapping to global university admissions and IELTS training.',
            ],
            'five_d' => [
                'label'    => '5-Dimensional Analysis Section',
                'title'    => '5-Dimensional Scientific Career Analysis',
                'subtitle' => 'Before choosing a stream, degree, or university, we evaluate five scientific dimensions of your profile—turning self-discovery into a clear, data-backed career roadmap.',
            ],
        ],
    ],
    'insights' => [
        'label' => 'Insights (insights.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Insights Hero',
                'eyebrow'  => 'RTS INSIGHTS & GUIDES',
                'title'    => "Insights for Smarter\nEducation & Career Decisions",
                'subtitle' => 'Practical guides on 5-Dimensional Scientific Career Assessment, study-abroad admissions, IELTS strategy, and global university updates.',
            ],
        ],
    ],
    'contact' => [
        'label' => 'Contact Us (contact.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Contact Hero',
                'eyebrow'  => 'GET IN TOUCH',
                'title'    => "Start Your Journey\nWith Clear Guidance",
                'subtitle' => 'Reach out to schedule your career counselling session, overseas admission consultation, or IELTS preparation plan.',
            ],
        ],
    ],
    'book-appointment' => [
        'label' => 'Book Appointment (book-appointment.php)',
        'sections' => [
            'hero' => [
                'label'    => 'Counsellor Profile Hero',
                'eyebrow'  => 'LEAD CAREER COUNSELLOR & STUDY ABROAD ADVISOR',
                'title'    => 'Anandhi Iyer',
                'subtitle' => 'With over two decades of experience in Psychology, Counselling, and international higher education, Anandhi Iyer guides school students, graduates, and working professionals through 5-Dimensional Scientific Career Assessment, Indian and global university admissions, online degrees, and IELTS preparation.',
                'body'     => 'Your aspirations matter. Your journey matters. Your success is my mission.',
            ],
        ],
    ],
];

$activePageKey = (string)($_GET['page'] ?? 'home');
if (!isset($pageCatalog[$activePageKey])) {
    $activePageKey = 'home';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!admin_csrf_verify()) {
        admin_flash('error', 'Invalid security token.');
    } else {
        $pKey = (string)($_POST['page_key'] ?? 'home');
        $sKey = (string)($_POST['section_key'] ?? 'hero');
        if (isset($pageCatalog[$pKey]['sections'][$sKey])) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO `page_sections` (page_key, section_key, eyebrow, title, subtitle, body, cta_label)
                     VALUES (:pk, :sk, :ey, :ti, :su, :bo, :cl)
                     ON DUPLICATE KEY UPDATE
                       eyebrow = VALUES(eyebrow),
                       title = VALUES(title),
                       subtitle = VALUES(subtitle),
                       body = VALUES(body),
                       cta_label = VALUES(cta_label)'
                );
                $stmt->execute([
                    ':pk' => $pKey,
                    ':sk' => $sKey,
                    ':ey' => trim((string)($_POST['eyebrow'] ?? '')),
                    ':ti' => trim((string)($_POST['title'] ?? '')),
                    ':su' => trim((string)($_POST['subtitle'] ?? '')),
                    ':bo' => trim((string)($_POST['body'] ?? '')),
                    ':cl' => trim((string)($_POST['cta_label'] ?? '')),
                ]);
                admin_flash('success', 'Saved live content for ' . $pageCatalog[$pKey]['label'] . ' → ' . $pageCatalog[$pKey]['sections'][$sKey]['label'] . '.');
            } catch (Throwable $e) {
                admin_flash('error', 'Could not save section: ' . $e->getMessage());
            }
        }
    }
    header('Location: ' . admin_url('resources/pages.php?page=' . urlencode($activePageKey)));
    exit;
}

$pageTitle = 'Dynamic Pages CMS';
$activeNav = 'pages';
require __DIR__ . '/../_header.php';
?>

<div class="d-flex flex-column gap-4">
  <div class="rts-tabs">
    <?php foreach ($pageCatalog as $k => $info): ?>
      <a href="<?= e(admin_url('resources/pages.php?page=' . $k)) ?>" class="rts-tab<?= $activePageKey === $k ? ' is-active' : '' ?>">
        <?= e(explode(' (', $info['label'])[0]) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <?php foreach ($pageCatalog[$activePageKey]['sections'] as $secKey => $defaults): ?>
    <?php $current = getPageContent($activePageKey, $secKey, $defaults); ?>
    <div class="rts-card">
      <div class="rts-card-head">
        <h2 class="rts-card-title"><?= e($pageCatalog[$activePageKey]['label']) ?> &mdash; <?= e($defaults['label']) ?></h2>
      </div>
      <form method="post">
        <input type="hidden" name="_csrf" value="<?= e(admin_csrf_token()) ?>">
        <input type="hidden" name="page_key" value="<?= e($activePageKey) ?>">
        <input type="hidden" name="section_key" value="<?= e($secKey) ?>">

        <?php if (array_key_exists('eyebrow', $defaults)): ?>
          <div class="mb-3">
            <label class="form-label small fw-medium">Badge / Eyebrow</label>
            <input type="text" name="eyebrow" class="form-control rts-input" value="<?= e($current['eyebrow'] ?? '') ?>">
          </div>
        <?php endif; ?>

        <?php if (array_key_exists('title', $defaults)): ?>
          <div class="mb-3">
            <label class="form-label small fw-medium">Heading (use newline for line break where supported)</label>
            <textarea name="title" rows="2" class="form-control rts-input"><?= e($current['title'] ?? '') ?></textarea>
          </div>
        <?php endif; ?>

        <?php if (array_key_exists('subtitle', $defaults)): ?>
          <div class="mb-3">
            <label class="form-label small fw-medium">Subtitle / Lead Paragraph</label>
            <textarea name="subtitle" rows="3" class="form-control rts-input"><?= e($current['subtitle'] ?? '') ?></textarea>
          </div>
        <?php endif; ?>

        <?php if (array_key_exists('body', $defaults)): ?>
          <div class="mb-3">
            <label class="form-label small fw-medium">Secondary Paragraph / Quote</label>
            <textarea name="body" rows="3" class="form-control rts-input"><?= e($current['body'] ?? '') ?></textarea>
          </div>
        <?php endif; ?>

        <?php if (array_key_exists('cta_label', $defaults)): ?>
          <div class="mb-3">
            <label class="form-label small fw-medium">Primary Button Label</label>
            <input type="text" name="cta_label" class="form-control rts-input" value="<?= e($current['cta_label'] ?? '') ?>">
          </div>
        <?php endif; ?>

        <button type="submit" class="rts-btn rts-btn-forest">Save &amp; Publish to Live Page</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
