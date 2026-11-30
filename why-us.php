<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'why-us';
$pageTitle = 'Why Choose RTS — Road To Success';
$pageDescription = 'Discover why students and working professionals trust Road to Success (RTS) for Scientific Career Assessment & Personalised Career Mapping and global admissions.';

$studentReasons = [
    ['title' => 'Career Clarity', 'desc' => 'Discover interests, aptitude and strengths to make informed career choices.'],
    ['title' => 'Right Academic Choices', 'desc' => 'Choose the right subjects, streams, courses and colleges for your future.'],
    ['title' => 'Global Education Opportunities', 'desc' => 'Explore international universities and suitable study destinations.'],
    ['title' => 'Admission & Application Support', 'desc' => 'Get guidance through university applications and admission processes.'],
    ['title' => 'Personalised Student Guidance', 'desc' => 'Make important education and career decisions with clarity and confidence.'],
];

$rtsDifferent = [
    ['title' => 'Personalised Approach', 'desc' => 'Every student is unique. Our guidance considers individual interests, abilities and aspirations.'],
    ['title' => 'Beyond Just Admissions', 'desc' => 'We guide students from career discovery to higher education and future opportunities.'],
    ['title' => 'India & Global Pathways', 'desc' => 'Explore educational opportunities locally and internationally with informed guidance.'],
    ['title' => 'End-to-End Support', 'desc' => 'From university selection and applications to visa guidance and pre-departure support.'],
    ['title' => 'A Long-Term Guidance Partner', 'desc' => 'Support for students at every important academic and career transition.'],
];

$defaultTestimonials = [
    [
        'client_name' => 'Venkatraman J', 'client_role' => 'International Student',
        'company_or_university' => 'Denmark Technical University, Denmark', 'rating' => 5,
        'quote' => 'Mrs. Anandhi Iyer is an excellent career counsellor who will guide you throughout the process. I highly recommend RTS.',
    ],
    [
        'client_name' => 'Nivedha Sathyanarayanan', 'client_role' => 'Engineering Graduate',
        'company_or_university' => 'Top 50 Global University', 'rating' => 5,
        'quote' => 'She helped me identify programs that genuinely matched my interests, narrow down universities, and shape my application to tell the best version of my story. I ended up with multiple acceptances and found a Top 50 university that laid the foundation for my career abroad.',
    ],
    [
        'client_name' => 'Medha Iyer', 'client_role' => 'Study-Abroad Candidate',
        'company_or_university' => 'International Admissions', 'rating' => 5,
        'quote' => 'Applying to study abroad can be challenging and it’s often smart to seek external help. Mrs. Anandhi’s expertise helped me navigate every step from university selection to visa with personalised feedback that makes your application stand out.',
    ],
    [
        'client_name' => 'Sangeetha Easwaran', 'client_role' => 'Study Abroad Mentorship',
        'company_or_university' => 'International Admissions', 'rating' => 5,
        'quote' => 'Ms. Anandhi has been a wonderful mentor. She is very professional and thorough in providing all the necessary details about universities and programs, taking personal care to guide students toward the right future and prepare for life abroad.',
    ],
    [
        'client_name' => 'Ishwarya Sankar', 'client_role' => 'Undergraduate Student Pathway',
        'company_or_university' => 'BA (Media, Communication & Psychology) Honors', 'rating' => 5,
        'quote' => 'An excellent career guidance counselling session before choosing BA (Media, Communication & Psychology) Honors—aligning academic interests with long-term ambitions to pursue a Master’s degree abroad.',
    ],
];
$testimonials = dbFetchAllOrFallback(
    "SELECT client_name, client_role, company_or_university, rating, quote FROM testimonials WHERE status = 'published' ORDER BY display_order ASC, id ASC LIMIT 6",
    [],
    $defaultTestimonials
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
            <span>WHY CHOOSE RTS</span>
          </div>
          <h1 class="hero-title">
            <span class="hero-line-mask"><span class="hero-line">Why Students &amp; Professionals</span></span>
            <span class="hero-line-mask"><span class="hero-line">Trust Road to Success</span></span>
          </h1>
          <p class="hero-subtitle mb-0">
            Personalised, transparent and responsible guidance built on trust, integrity, and Scientific Career Assessment &amp; Personalised Career Mapping.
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

  <!-- Comparison Cards -->
  <section class="why-section">
    <div class="container-fluid rts-container why-inner">
      <div class="row g-4 justify-content-center w-100">
        <div class="col-12 col-lg-6 col-xl-5">
          <div class="comparison-card comparison-card-light h-100">
            <div class="comparison-card-header">
              <h3 class="comparison-title">For Students</h3>
              <div class="comparison-divider">
                <img src="assets/icons/divider-dark.svg" alt="" aria-hidden="true">
              </div>
            </div>
            <div class="comparison-list">
              <?php foreach ($studentReasons as $item): ?>
                <div class="comparison-item">
                  <div class="icon-box-40 icon-box-40-dark">
                    <img src="assets/icons/job-share-dark.svg" alt="" width="22" height="21" aria-hidden="true">
                  </div>
                  <div class="comparison-item-text">
                    <h4><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-5">
          <div class="comparison-card comparison-card-gradient h-100">
            <div class="comparison-card-header">
              <h3 class="comparison-title">What Makes RTS Different</h3>
              <div class="comparison-divider">
                <img src="assets/icons/divider-light.svg" alt="" aria-hidden="true">
              </div>
            </div>
            <div class="comparison-list">
              <?php foreach ($rtsDifferent as $item): ?>
                <div class="comparison-item">
                  <div class="icon-box-40 icon-box-40-light">
                    <img src="assets/icons/job-share-light.svg" alt="" width="22" height="21" aria-hidden="true">
                  </div>
                  <div class="comparison-item-text">
                    <h4><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Verified Reviews Marquee -->
  <section class="testimonials-section">
    <div class="container-fluid rts-container testimonials-inner">
      <div class="testimonials-header">
        <div>
          <p class="about-eyebrow">Verified 5.0&#9733; Google &amp; Edumilestones Reviews</p>
          <h2 class="section-heading">What Students Say</h2>
        </div>
        <button type="button" class="rts-btn btn-outline-dark" data-open-modal="counselling">
          Book a Session with Anandhi Iyer
        </button>
      </div>
    </div>

    <div class="testimonials-marquee">
      <div class="testimonials-track">
        <?php for ($set = 0; $set < 2; $set++): ?>
          <div class="testimonials-group"<?= $set === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($testimonials as $review): ?>
              <article class="testimonial-card">
                <div class="testimonial-stars" aria-label="<?= (int)$review['rating'] ?> out of 5 stars">
                  <?= str_repeat('&#9733;', max(1, min(5, (int)$review['rating']))) ?>
                </div>
                <p class="testimonial-quote">&ldquo;<?= htmlspecialchars($review['quote'], ENT_QUOTES, 'UTF-8') ?>&rdquo;</p>
                <div class="testimonial-author">
                  <div class="testimonial-avatar" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                      <circle cx="12" cy="8.25" r="3.75" fill="currentColor" />
                      <path d="M5 19.25C5 15.9363 8.13401 13.5 12 13.5C15.866 13.5 19 15.9363 19 19.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                  </div>
                  <div>
                    <p class="testimonial-name mb-0"><?= htmlspecialchars($review['client_name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="testimonial-meta mb-0">
                      <?= htmlspecialchars($review['client_role'], ENT_QUOTES, 'UTF-8') ?>
                      <?php if (!empty($review['company_or_university'])): ?>
                        &middot; <?= htmlspecialchars($review['company_or_university'], ENT_QUOTES, 'UTF-8') ?>
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
