<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'why-us';
$pageTitle = 'Why Choose RTS — Road To Success';
$pageDescription = 'Discover why students and working professionals trust Road to Success (RTS) for Scientific Career Assessment & Personalised Career Mapping and global admissions.';

$comparisonRows = [
    [
        'dimension'  => 'Who It’s For',
        'assessment' => 'School students (Classes 8–12), college undergraduates, and working professionals seeking clear direction.',
        'overseas'   => 'Undergraduate, Master’s, and international study aspirants applying to global universities.',
    ],
    [
        'dimension'  => 'Core Tools & Ecosystem',
        'assessment' => '5-Dimensional Scientific Career Assessment, Career Suitability analysis, Career Library, Student Dashboard & Career Lab.',
        'overseas'   => 'In-depth profile evaluation, country-course fit analysis, and curated European & global university shortlisting.',
    ],
    [
        'dimension'  => 'Key Deliverables',
        'assessment' => '22+ page personalised career report, stream/course mapping, Career Boosters, and a structured 15-year career roadmap.',
        'overseas'   => 'Shortlisted university matrix, SOP & LOR review, application documentation support, and scholarship strategy.',
    ],
    [
        'dimension'  => 'Test & Readiness Support',
        'assessment' => 'Strengths, aptitude, motivators, learning-style insights, and recommended skill-building plan.',
        'overseas'   => 'Structured IELTS preparation, interview readiness, financial planning, and pre-departure orientation.',
    ],
    [
        'dimension'  => 'Counselling & Credentials',
        'assessment' => 'One-to-one report interpretation by a CCA (Certified Career Analyst).',
        'overseas'   => 'End-to-end admissions & visa mentorship backed by CCCIS (Certified Career Counsellor of International Studies), ACCPH-UK.',
    ],
    [
        'dimension'  => 'Final Outcome',
        'assessment' => 'Complete clarity on the right subjects, streams, degrees, and long-term career pathways.',
        'overseas'   => 'Confident international admissions, smooth visa processing, and readiness for life at top global universities.',
    ],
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

$whyHero = getPageContent('why-us', 'hero', [
    'eyebrow'  => 'WHY CHOOSE RTS',
    'title'    => "Why Students & Professionals\nTrust Road to Success",
    'subtitle' => 'Personalised, transparent and responsible guidance built on trust, integrity, and Scientific Career Assessment & Personalised Career Mapping.',
]);
$whyHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$whyHero['title']))));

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
            <span><?= htmlspecialchars($whyHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h1 class="hero-title">
            <?php foreach ($whyHeroLines as $line): ?>
              <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
            <?php endforeach; ?>
          </h1>
          <p class="hero-subtitle mb-0">
            <?= htmlspecialchars($whyHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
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

  <!-- Comparison Section -->
  <section class="why-section">
    <div class="container-fluid rts-container why-inner">
      <?php include __DIR__ . '/includes/why-comparison.php'; ?>

      <!-- Editorial Photo & Promise Band -->
      <div class="row g-4 g-lg-5 align-items-center w-100 why-promise-row">
        <div class="col-12 col-lg-5">
          <div class="editorial-photo-wrap">
            <img
              src="assets/images/why-us-mentorship.jpg"
              alt="Students collaborating with a mentor over laptops in a university library"
              loading="lazy"
            >
          </div>
        </div>
        <div class="col-12 col-lg-7">
          <div class="why-promise-stack">
            <div class="why-promise-entry">
              <span class="why-promise-label">Methodology</span>
              <h4>Scientific &amp; Unbiased</h4>
              <p class="mb-0">Recommendations grounded in 5-Dimensional Scientific Career Assessment and academic fit—never one-size-fits-all tie-ups.</p>
            </div>
            <div class="why-promise-entry">
              <span class="why-promise-label">Credentials</span>
              <h4>20+ Years of Experience</h4>
              <p class="mb-0">Backed by CCA (Certified Career Analyst) &amp; CCCIS (Certified Career Counsellor of International Studies — ACCPH-UK) certifications, with deep expertise in Indian and global admissions.</p>
            </div>
            <div class="why-promise-entry">
              <span class="why-promise-label">Continuity</span>
              <h4>From Clarity to Arrival</h4>
              <p class="mb-0">One dedicated counselling team from career mapping and university shortlisting through visa and pre-departure.</p>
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
        <a href="book-appointment" class="rts-btn btn-outline-dark">
          Book a Certified Consultation
        </a>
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

  <?php
    $faqPageKey = 'why-us';
    $faqSubtitle = 'Questions about our counselling methodology, transparency, and how RTS stands apart.';
    include __DIR__ . '/includes/page-faq.php';
  ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
