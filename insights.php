<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'insights';
$pageTitle = 'Insights & Articles — Road To Success (RTS)';
$pageDescription = 'Career guidance articles, study-abroad updates, and insights from Road to Success (RTS).';

$defaultInsights = [
    [
        'featured_image' => 'assets/images/insight-card.png',
        'published_at'   => '2026-11-17',
        'author'         => 'Mishika Khandelwal',
        'title'          => 'Federal Court Strikes Down the F-1 Duration of Status.',
        'excerpt'        => 'On November 16, 2026, a federal judge in Boston struck down the proposed rule that would have replaced Duration of Status with fixed admission periods.',
    ],
    [
        'featured_image' => 'assets/images/insight-card.png',
        'published_at'   => '2026-11-10',
        'author'         => 'Anandhi Iyer',
        'title'          => 'How Scientific Career Assessment Helps Students Choose the Right Stream After Class 10.',
        'excerpt'        => 'Moving beyond guesswork: how 5-dimensional scientific career assessment aligns personality, interests, and aptitude with a 15-year career roadmap.',
    ],
    [
        'featured_image' => 'assets/images/insight-card.png',
        'published_at'   => '2026-10-28',
        'author'         => 'RTS Editorial',
        'title'          => 'Comparing Study-Abroad Destinations: UK, USA, Canada, Australia & Europe.',
        'excerpt'        => 'Key factors every student should evaluate—tuition, post-study work visas, scholarship timelines, and global university rankings.',
    ],
    [
        'featured_image' => 'assets/images/insight-card.png',
        'published_at'   => '2026-10-14',
        'author'         => 'Anandhi Iyer',
        'title'          => 'Writing a Standout Statement of Purpose (SOP) for Top Global Universities.',
        'excerpt'        => 'Practical tips to connect your academic journey, projects, and career vision into a compelling narrative admissions committees remember.',
    ],
];

$insights = dbFetchAllOrFallback(
    "SELECT title, excerpt, author, featured_image, published_at FROM blogs WHERE status = 'published' ORDER BY is_featured DESC, published_at DESC, id ASC",
    [],
    $defaultInsights
);

$insightsHero = getPageContent('insights', 'hero', [
    'eyebrow'  => 'RTS INSIGHTS & BLOG',
    'title'    => "Insights That Empower\nCareers & Futures",
    'subtitle' => 'Stay ahead with curated guidance on Scientific Career Assessment & Personalised Career Mapping, global university admissions, visas, and career growth.',
]);
$insightsHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$insightsHero['title']))));

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <!-- Subpage Hero -->
  <section class="hero-section page-hero-section" id="home">
    <div class="hero-card page-hero-card">
      <div class="hero-inner page-hero-inner">
        <div class="site-header-spacer" aria-hidden="true"></div>
        <div class="page-hero-content">
          <div class="hero-badge">
            <span><?= htmlspecialchars($insightsHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h1 class="hero-title">
            <?php foreach ($insightsHeroLines as $line): ?>
              <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
            <?php endforeach; ?>
          </h1>
          <p class="hero-subtitle mb-0">
            <?= htmlspecialchars($insightsHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
          </p>
        </div>
      </div>
      <div class="hero-wave" aria-hidden="true">
        <svg class="wave-svg wave-back" viewBox="0 0 2880 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0,48 C240,12 480,84 720,48 C960,12 1200,84 1440,48 C1680,12 1920,84 2160,48 C2400,12 2640,84 2880,48 L2880,120 L0,120 Z" fill="rgba(255,255,255,0.16)" />
        </svg>
        <svg class="wave-svg wave-mid" viewBox="0 0 2880 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0,68 C240,98 480,38 720,68 C960,98 1200,38 1440,68 C1680,98 1920,38 2160,68 C2400,98 2640,38 2880,68 L2880,120 L0,120 Z" fill="rgba(255,255,255,0.32)" />
        </svg>
        <svg class="wave-svg wave-front" viewBox="0 0 2880 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0,86 C240,62 480,110 720,86 C960,62 1200,110 1440,86 C1680,62 1920,110 2160,86 C2400,62 2640,110 2880,86 L2880,120 L0,120 Z" fill="#ffffff" />
        </svg>
      </div>
    </div>
  </section>

  <!-- Articles Grid -->
  <section class="insights-section">
    <div class="container-fluid rts-container insights-inner">
      <div class="row g-4">
        <?php foreach ($insights as $post): ?>
          <?php $formattedDate = date('F j, Y', strtotime($post['published_at'])); ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="insight-card h-100">
              <div class="insight-thumb">
                <img src="<?= htmlspecialchars($post['featured_image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?>">
              </div>
              <div class="insight-body">
                <div class="insight-meta">
                  <span><?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?></span>
                  <img src="assets/icons/dot.svg" alt="" width="18" height="18" aria-hidden="true">
                  <span><?= htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="insight-text">
                  <h3 class="insight-title"><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p class="insight-excerpt"><?= htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php
    $faqPageKey = 'insights';
    $faqSubtitle = 'Answers to common questions from students and parents exploring career and study-abroad resources.';
    include __DIR__ . '/includes/page-faq.php';
  ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
