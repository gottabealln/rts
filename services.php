<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'services';
$pageTitle = 'Services — Road To Success (RTS)';
$pageDescription = 'Explore Scientific Career Assessment & Personalised Career Mapping, Overseas Education Counselling, IELTS Training, College Guidance, and Professional Upskilling.';

$defaultServices = [
    [
        'title' => 'Scientific Career Assessment & Personalised Career Mapping',
        'description' => 'Discover your strengths, interests and aptitude. Make informed choices about subjects, courses and careers.',
        'icon_path' => 'assets/icons/target-bullseye.svg', 'cta_label' => 'Know More', 'cta_type' => 'assessment',
    ],
    [
        'title' => 'Overseas Education Counselling',
        'description' => 'Explore global universities, choose the right course and country, and receive end-to-end admission guidance.',
        'icon_path' => 'assets/icons/job-share-dark.svg', 'cta_label' => 'Know More', 'cta_type' => 'study-abroad',
    ],
    [
        'title' => 'IELTS Training',
        'description' => 'Build your English proficiency with structured IELTS preparation, expert guidance and practice sessions.',
        'icon_path' => 'assets/icons/puzzle.svg', 'cta_label' => 'Know More', 'cta_type' => 'ielts',
    ],
    [
        'title' => 'College & Higher Education Guidance',
        'description' => 'Navigate undergraduate and higher education choices with clarity, confidence and personalised support.',
        'icon_path' => 'assets/icons/target-bullseye.svg', 'cta_label' => 'Know More', 'cta_type' => 'counselling',
    ],
    [
        'title' => 'Profile building',
        'description' => 'Enhance your skills and career prospects through flexible online learning opportunities for working professionals.',
        'icon_path' => 'assets/icons/job-share-dark.svg', 'cta_label' => 'Know More', 'cta_type' => 'professionals',
    ],
    [
        'title' => 'Online Degrees',
        'description' => 'Explore flexible UGC-entitled online UG, PG, and MBA degree programmes from top-ranked colleges in India and abroad for working professionals—matched to your career goals and schedule.',
        'icon_path' => 'assets/icons/puzzle.svg', 'cta_label' => 'Explore Online Degrees', 'cta_type' => 'online-degrees',
    ],
];
$services = dbFetchAllOrFallback(
    'SELECT title, description, icon_path, cta_label, cta_type FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC LIMIT 6',
    [],
    $defaultServices
);

$fiveDimensions = [
    [
        'num'   => '01',
        'title' => 'Personality',
        'desc'  => 'Understand how you think, collaborate, handle pressure, and thrive across different academic and workplace environments.',
    ],
    [
        'num'   => '02',
        'title' => 'Career Interests',
        'desc'  => 'Identify the subjects, domains, and problem spaces that genuinely engage you for sustained long-term satisfaction.',
    ],
    [
        'num'   => '03',
        'title' => 'Career Motivators',
        'desc'  => 'Uncover the core values, goals, and rewards—stability, creativity, leadership, or impact—that keep you driven.',
    ],
    [
        'num'   => '04',
        'title' => 'Learning Style',
        'desc'  => 'Discover how you absorb, process, and apply new concepts best so your study methods and courses fit naturally.',
    ],
    [
        'num'   => '05',
        'title' => 'Skills & Abilities',
        'desc'  => 'Measure your natural aptitude and analytical strengths to match your profile with realistic, high-growth career pathways.',
    ],
];

$schoolProgramItems = [
    ['title' => 'Scientific Career Assessment', 'desc' => 'Assess five key dimensions: Personality, Career Interests, Career Motivators, Learning Styles, and Skills & Abilities.'],
    ['title' => '15-Year Career Roadmap', 'desc' => "A structured long-term career plan aligned with the student's strengths, interests and aspirations."],
    ['title' => 'Comprehensive Assessment Report', 'desc' => 'Detailed insights into individual potential, suitable career options and recommended pathways.'],
    ['title' => 'One-to-One Career Counselling', 'desc' => 'Personalised counselling with a Certified Career Analyst to interpret results and guide academic decisions.'],
    ['title' => 'Subject & Stream Selection', 'desc' => 'Make informed choices about subjects, streams, higher education and future career possibilities.'],
];

$graduateProgramItems = [
    ['title' => 'Advanced Scientific Career Assessment', 'desc' => 'Evaluate personality, interests, motivators, learning styles, skills and abilities, along with Emotional Quotient (EQ).'],
    ['title' => 'Course & College Selection', 'desc' => 'Identify suitable courses, universities and colleges based on individual profiles and aspirations.'],
    ['title' => 'Course-Specific Career Mapping', 'desc' => 'Understand career opportunities, specialisations and possible career paths associated with different courses.'],
    ['title' => 'Detailed Assessment & Career Report', 'desc' => 'Gain insights into strengths, emotional intelligence, career suitability and recommended development areas.'],
    ['title' => 'Expert One-to-One Counselling', 'desc' => 'Discuss assessment findings and receive personalised guidance from a Certified Career Analyst.'],
];

$defaultFaqs = [
    [
        'question' => 'What is included in Scientific Career Assessment & Personalised Career Mapping?',
        'answer' => 'Our 5-dimensional scientific career assessment evaluates your interests, aptitude, personality, and work values—paired with a 22+ page career report and one-on-one personalised counselling to map out the best academic and career pathways.',
        'is_open_default' => 1,
    ],
    [
        'question' => 'How do international students get admitted to top global universities?',
        'answer' => 'Successful global admissions combine the right course-country fit, strategic university shortlisting, compelling SOPs, scholarship planning, and timely visa preparation. At RTS, we guide you end-to-end across the UK, USA, Canada, Australia, Europe, and more.',
        'is_open_default' => 0,
    ],
    [
        'question' => 'Do you support both Indian and overseas university admissions?',
        'answer' => 'Yes. From stream and degree selection in India to international Master’s and undergraduate admissions across the UK, USA, Canada, Australia, Europe, Singapore, and New Zealand.',
        'is_open_default' => 0,
    ],
];
$faqs = dbFetchAllOrFallback(
    'SELECT question, answer, is_open_default FROM faqs WHERE is_active = 1 ORDER BY display_order ASC, id ASC',
    [],
    $defaultFaqs
);

$svcHero = getPageContent('services', 'hero', [
    'eyebrow'  => 'EDUCATION & CAREER SOLUTIONS',
    'title'    => "Education & Career Solutions,\nAll in One Place",
    'subtitle' => 'Whatever your aspirations, we’re here to turn possibilities into opportunities — from Scientific Career Assessment & Personalised Career Mapping to global university admissions and IELTS training.',
]);
$svcHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$svcHero['title']))));
$svcFiveD = getPageContent('services', 'five_d', [
    'title'    => '5-Dimensional Scientific Career Analysis',
    'subtitle' => 'Before choosing a stream, degree, or university, we evaluate five scientific dimensions of your profile—turning self-discovery into a clear, data-backed career roadmap.',
]);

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
            <span><?= htmlspecialchars($svcHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h1 class="hero-title">
            <?php foreach ($svcHeroLines as $line): ?>
              <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
            <?php endforeach; ?>
          </h1>
          <p class="hero-subtitle mb-0">
            <?= htmlspecialchars($svcHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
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

  <!-- Core Services Catalog -->
  <section class="services-catalog-section" id="catalog">
    <div class="container-fluid rts-container">
      <div class="svc-catalog-header">
        <div>
          <p class="about-eyebrow">What We Offer</p>
          <h2 class="section-heading mb-0">Comprehensive Guidance at Every Stage</h2>
        </div>
        <a href="book-appointment.php" class="rts-btn btn-dark">
          <span>Book Free Consultation</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>

      <?php
      $serviceIcons = [
          // 01 Scientific Career Assessment — Compass / Target
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg>',
          // 02 Overseas Education — Globe
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 3.6 9 14 14 0 0 1-3.6 9 14 14 0 0 1-3.6-9A14 14 0 0 1 12 3Z"/></svg>',
          // 03 IELTS Training — Book Open
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14.5a1.5 1.5 0 0 0-1.5-1.5H4.5A2.5 2.5 0 0 0 2 20.5v-15Z"/><path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14.5a1.5 1.5 0 0 1 1.5-1.5h6a2.5 2.5 0 0 1 2.5 2.5v-15Z"/></svg>',
          // 04 College & Higher Education — Graduation Cap
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>',
          // 05 Professional Upskilling — Trending Up
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
          // 06 Online Degrees — Monitor / Laptop Learning
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/><path d="M9 16v4"/><path d="M15 16v4"/></svg>',
      ];
      ?>

      <div class="row g-4">
        <?php foreach ($services as $idx => $service): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="svc-card h-100" data-open-modal="<?= htmlspecialchars($service['cta_type'], ENT_QUOTES, 'UTF-8') ?>" role="button" tabindex="0">
              <div class="svc-card-top">
                <div class="svc-card-icon">
                  <?= $serviceIcons[$idx % count($serviceIcons)] ?>
                </div>
                <span class="svc-card-num"><?= sprintf('%02d', $idx + 1) ?></span>
              </div>
              <div class="svc-card-body">
                <h3 class="svc-card-title"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="svc-card-desc mb-0"><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
              <div class="svc-card-foot">
                <span class="svc-card-link">
                  <span><?= htmlspecialchars($service['cta_label'], ENT_QUOTES, 'UTF-8') ?></span>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                  </svg>
                </span>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5-Dimensional Scientific Career Analysis Spotlight -->
  <section class="solutions-section five-dim-section" id="five-dimensional-analysis">
    <div class="container-fluid rts-container solutions-inner">
      <div class="solutions-header">
        <h2 class="section-heading section-heading-center solutions-heading">
          <?= htmlspecialchars($svcFiveD['title'], ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <p class="solutions-subtitle">
          <?= htmlspecialchars($svcFiveD['subtitle'], ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>

      <div class="row g-4 w-100">
        <?php foreach ($fiveDimensions as $dim): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="five-dim-card h-100">
              <div class="five-dim-top">
                <span class="five-dim-num"><?= htmlspecialchars($dim['num'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="five-dim-label">Dimension</span>
              </div>
              <h3 class="five-dim-title"><?= htmlspecialchars($dim['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="five-dim-desc mb-0"><?= htmlspecialchars($dim['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>

        <!-- 6th Grid Slot: Outcome & Action Card (Homepage Slate-to-Amber Gradient) -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="five-dim-summary-card h-100">
            <div>
              <span class="five-dim-summary-tag">What You Receive</span>
              <h3 class="five-dim-summary-title">Clarity You Can Act On</h3>
              <ul class="five-dim-deliverables list-unstyled mb-0">
                <li>22+ Page Personalised Career Report</li>
                <li>15-Year Structured Career Roadmap</li>
                <li>1-on-1 Session with a Certified Career Analyst (CCA)</li>
              </ul>
            </div>
            <a href="book-appointment.php?track=students" class="rts-btn btn-white w-100">
              <span>Take the 5D Assessment</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stage-Specific Program Cards -->
  <section class="signature-section">
    <div class="container-fluid rts-container signature-inner">
      <div class="row g-4">
        <div class="col-12 col-lg-6">
          <div class="program-block h-100">
            <h3 class="program-label">1. For School Students (Classes 8–12)</h3>
            <div class="program-card program-card-light">
              <div class="program-card-head">
                <h4>Discover Your Potential. Plan Your Future.</h4>
                <p>Scientific Career Assessment &amp; Personalised Career Mapping</p>
              </div>
              <div class="program-items">
                <?php foreach ($schoolProgramItems as $item): ?>
                  <div class="program-item">
                    <span class="program-dot" aria-hidden="true"></span>
                    <div>
                      <h5><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h5>
                      <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-6">
          <div class="program-block h-100">
            <h3 class="program-label">2. For Graduates &amp; Higher Education Aspirants</h3>
            <div class="program-card program-card-dark">
              <div class="program-card-head">
                <h4>Make Informed Choices. Build a Successful Career.</h4>
                <p>Advanced Career Assessment &amp; Course-Specific Career Mapping</p>
              </div>
              <div class="program-items">
                <?php foreach ($graduateProgramItems as $item): ?>
                  <div class="program-item">
                    <span class="program-dot program-dot-amber" aria-hidden="true"></span>
                    <div>
                      <h5><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h5>
                      <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-start">
        <div class="col-12 col-lg-5">
          <h2 class="section-heading mb-3">
            <span>Frequently asked</span>
            <span>questions</span>
          </h2>
          <p class="faq-subtitle">
            Everything you need to know about Scientific Career Assessment &amp; Personalised Career Mapping and study-abroad admissions is covered here.
          </p>
          <div class="editorial-photo-wrap editorial-photo-faq mt-4">
            <img
              src="assets/images/services-campus.jpg"
              alt="Graduates celebrating with mortarboard caps against a global city skyline"
              loading="lazy"
            >
          </div>
        </div>
        <div class="col-12 col-lg-7">
          <div class="accordion rts-accordion" id="servicesFaqAccordion">
            <?php foreach ($faqs as $index => $faq): ?>
              <?php $isOpen = !empty($faq['is_open_default']); ?>
              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="sfaq-heading-<?= $index ?>">
                  <button class="accordion-button rts-accordion-btn<?= $isOpen ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#sfaq-panel-<?= $index ?>" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-controls="sfaq-panel-<?= $index ?>">
                    <span class="faq-question"><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
                  </button>
                </h3>
                <div id="sfaq-panel-<?= $index ?>" class="accordion-collapse collapse<?= $isOpen ? ' show' : '' ?>" aria-labelledby="sfaq-heading-<?= $index ?>" data-bs-parent="#servicesFaqAccordion">
                  <div class="accordion-body pt-0">
                    <p class="faq-answer mb-0"><?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
