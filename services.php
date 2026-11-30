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
        'icon_path' => 'assets/icons/puzzle.svg', 'cta_label' => 'Know More', 'cta_type' => 'counselling',
    ],
    [
        'title' => 'College & Higher Education Guidance',
        'description' => 'Navigate undergraduate and higher education choices with clarity, confidence and personalised support.',
        'icon_path' => 'assets/icons/target-bullseye.svg', 'cta_label' => 'Know More', 'cta_type' => 'counselling',
    ],
    [
        'title' => 'Professional Upskilling',
        'description' => 'Enhance your skills and career prospects through flexible online learning opportunities for working professionals.',
        'icon_path' => 'assets/icons/job-share-dark.svg', 'cta_label' => 'Know More', 'cta_type' => 'counselling',
    ],
    [
        'title' => 'Free Career Consultation',
        'description' => 'Not sure where to begin? Connect with our guidance team to discuss your educational and career goals.',
        'icon_path' => 'assets/icons/phone.svg', 'cta_label' => 'Book a Consultation', 'cta_type' => 'counselling',
    ],
];
$services = dbFetchAllOrFallback(
    'SELECT title, description, icon_path, cta_label, cta_type FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC LIMIT 6',
    [],
    $defaultServices
);

$schoolProgramItems = [
    ['title' => 'Scientific Psychometric Assessment', 'desc' => 'Assess five key dimensions: Personality, Career Interests, Career Motivators, Learning Styles, and Skills & Abilities.'],
    ['title' => '15-Year Career Roadmap', 'desc' => "A structured long-term career plan aligned with the student's strengths, interests and aspirations."],
    ['title' => 'Comprehensive Assessment Report', 'desc' => 'Detailed insights into individual potential, suitable career options and recommended pathways.'],
    ['title' => 'One-to-One Career Counselling', 'desc' => 'Personalised counselling with a Certified Career Analyst to interpret results and guide academic decisions.'],
    ['title' => 'Subject & Stream Selection', 'desc' => 'Make informed choices about subjects, streams, higher education and future career possibilities.'],
];

$graduateProgramItems = [
    ['title' => 'Advanced Psychometric Assessment', 'desc' => 'Evaluate personality, interests, motivators, learning styles, skills and abilities, along with Emotional Quotient (EQ).'],
    ['title' => 'Course & College Selection', 'desc' => 'Identify suitable courses, universities and colleges based on individual profiles and aspirations.'],
    ['title' => 'Course-Specific Career Mapping', 'desc' => 'Understand career opportunities, specialisations and possible career paths associated with different courses.'],
    ['title' => 'Detailed Assessment & Career Report', 'desc' => 'Gain insights into strengths, emotional intelligence, career suitability and recommended development areas.'],
    ['title' => 'Expert One-to-One Counselling', 'desc' => 'Discuss assessment findings and receive personalised guidance from a Certified Career Analyst.'],
];

$defaultFaqs = [
    [
        'question' => 'What is included in Scientific Career Assessment & Personalised Career Mapping?',
        'answer' => 'Our 5-dimensional psychometric assessment evaluates your interests, aptitude, personality, and work values—paired with a 22+ page career report and one-on-one personalised counselling to map out the best academic and career pathways.',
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
            <span>EDUCATION &amp; CAREER SOLUTIONS</span>
          </div>
          <h1 class="hero-title">
            <span class="hero-line-mask"><span class="hero-line">Education &amp; Career Solutions,</span></span>
            <span class="hero-line-mask"><span class="hero-line">All in One Place</span></span>
          </h1>
          <p class="hero-subtitle mb-0">
            Whatever your aspirations, we’re here to turn possibilities into opportunities — from Scientific Career Assessment &amp; Personalised Career Mapping to global university admissions and IELTS training.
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
        <button type="button" class="rts-btn btn-dark" data-open-modal="counselling">
          <span>Book Free Consultation</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
          </svg>
        </button>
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
          // 06 Free Career Consultation — Phone Call
          '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>',
      ];
      ?>

      <div class="row g-4">
        <?php foreach ($services as $idx => $service): ?>
          <?php $isFeatured = ($idx === count($services) - 1); ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="svc-card<?= $isFeatured ? ' svc-card-featured' : '' ?> h-100" data-open-modal="<?= htmlspecialchars($service['cta_type'], ENT_QUOTES, 'UTF-8') ?>" role="button" tabindex="0">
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
