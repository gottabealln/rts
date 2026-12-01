<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Book an Appointment — Anandhi Iyer | Road To Success (RTS)';
$pageDescription = 'Book a personalised consultation with Anandhi Iyer (CCA & CCCIS) for Students, Professionals, Abroad Studies, Online Degrees, and IELTS preparation.';

$validTracks = ['students', 'professionals', 'abroad', 'online-degrees', 'ielts'];
$requestedTrack = strtolower(trim((string)($_GET['track'] ?? 'students')));
$initialTrack = in_array($requestedTrack, $validTracks, true) ? $requestedTrack : 'students';

$defaultTestimonials = [
    [
        'client_name'           => 'Venkatraman J',
        'client_role'           => 'International Student',
        'company_or_university' => 'Denmark Technical University, Denmark',
        'rating'                => 5,
        'quote'                 => 'Mrs. Anandhi Iyer is an excellent career counsellor who will guide you throughout the process. I highly recommend RTS.',
    ],
    [
        'client_name'           => 'Nivedha Sathyanarayanan',
        'client_role'           => 'Engineering Graduate',
        'company_or_university' => 'Top 50 Global University',
        'rating'                => 5,
        'quote'                 => 'She helped me identify programs that genuinely matched my interests, narrow down universities, and shape my application to tell the best version of my story. I ended up with multiple acceptances and found a Top 50 university that laid the foundation for my career abroad.',
    ],
    [
        'client_name'           => 'Medha Iyer',
        'client_role'           => 'Study-Abroad Candidate',
        'company_or_university' => 'International Admissions',
        'rating'                => 5,
        'quote'                 => 'Applying to study abroad can be challenging and it’s often smart to seek external help. Mrs. Anandhi’s expertise helped me navigate every step from university selection to visa with personalised feedback that makes your application stand out.',
    ],
    [
        'client_name'           => 'Sangeetha Easwaran',
        'client_role'           => 'Study Abroad Mentorship',
        'company_or_university' => 'International Admissions',
        'rating'                => 5,
        'quote'                 => 'Ms. Anandhi has been a wonderful mentor. She is very professional and thorough in providing all the necessary details about universities and programs, taking personal care to guide students toward the right future and prepare for life abroad.',
    ],
    [
        'client_name'           => 'Ishwarya Sankar',
        'client_role'           => 'Undergraduate Student Pathway',
        'company_or_university' => 'BA (Media, Communication & Psychology) Honors',
        'rating'                => 5,
        'quote'                 => 'An excellent career guidance counselling session before choosing BA (Media, Communication & Psychology) Honors—aligning academic interests with long-term ambitions to pursue a Master’s degree abroad.',
    ],
];

// Only approved (published) reviews are displayed live on the page
$approvedReviews = dbFetchAllOrFallback(
    "SELECT client_name, client_role, company_or_university, rating, quote FROM testimonials WHERE status = 'published' ORDER BY display_order ASC, id DESC",
    [],
    $defaultTestimonials
);

$apptHero = getPageContent('book-appointment', 'hero', [
    'eyebrow'  => 'LEAD CAREER COUNSELLOR & STUDY ABROAD ADVISOR',
    'title'    => 'Anandhi Iyer',
    'subtitle' => 'With over two decades of experience in Psychology, Counselling, and international higher education, Anandhi Iyer guides school students, graduates, and working professionals through 5-Dimensional Scientific Career Assessment, Indian and global university admissions, online degrees, and IELTS preparation.',
    'body'     => 'Your aspirations matter. Your journey matters. Your success is my mission.',
]);

include __DIR__ . '/includes/header.php';
?>

<main class="appt-standalone-page">
  <!-- Standalone Counsellor Hero (No Site Navbar / No Site Footer) -->
  <section class="hero-section appt-page-hero" id="top">
    <div class="hero-card appt-hero-card">
      <div class="container-fluid rts-container appt-hero-inner">
        <!-- Minimal Return Bar -->
        <div class="appt-topbar">
          <a href="index.php" class="appt-topbar-logo" aria-label="Back to Road To Success Home">
            <img src="assets/images/rts-logo-white.png?v=2" alt="Road To Success — Education and Career Services" width="210" height="41">
          </a>
          <a href="index.php" class="appt-back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M19 12H5" /><path d="m12 19-7-7 7-7" />
            </svg>
            <span>Back to Website</span>
          </a>
        </div>

        <!-- Counsellor Profile Header -->
        <div class="row g-4 g-lg-5 align-items-center appt-counsellor-row">
          <div class="col-12 col-lg-4 text-center text-lg-start">
            <div class="appt-portrait-card">
              <div class="appt-portrait-ring">
                <img
                  src="assets/images/anandhi-iyer.png"
                  alt="Anandhi Iyer — Founder & Lead Career Counsellor at Road To Success (RTS)"
                  class="appt-portrait-img"
                >
              </div>
              <div class="appt-portrait-meta">
                <span class="appt-exp-pill">20+ Years Experience</span>
                <p class="appt-loc-text mb-0">Trivandrum &middot; Nagercoil &middot; Online</p>
              </div>
              <div class="appt-cert-row">
                <div class="appt-cert-chip">
                  <img src="assets/images/certifications/cca.png" alt="CCA — Certified Career Analyst">
                </div>
                <div class="appt-cert-chip">
                  <img src="assets/images/certifications/cccis-1.png" alt="CCCIS — Certified Career Counsellor for International Studies">
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-8">
            <div class="hero-badge mb-3">
              <span><?= htmlspecialchars($apptHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h1 class="appt-hero-name"><?= htmlspecialchars($apptHero['title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="appt-hero-roles">
              Founder – Road To Success (RTS) &middot; Education &amp; Career Consultant &middot; Certified Career Analyst (CCA) &middot; Certified Career Counsellor for International Studies (CCCIS, ACCPH-UK)
            </p>
            <p class="appt-hero-bio">
              <?= htmlspecialchars($apptHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <blockquote class="appt-hero-quote">
              &ldquo;<?= htmlspecialchars($apptHero['body'], ENT_QUOTES, 'UTF-8') ?>&rdquo;
            </blockquote>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
              <a href="#book-section" class="rts-btn btn-white">
                <span>Book an Appointment</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 5v14" /><path d="m19 12-7 7-7-7" />
                </svg>
              </a>
              <a href="#reviews-section" class="rts-btn btn-outline-white">
                <span>Read &amp; Write Reviews</span>
              </a>
              <a href="tel:+919633566773" class="rts-btn btn-outline-white">
                <span>Call us</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Layered Organic Wave Divider (Matches Homepage) -->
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

  <!-- Section 1: Book an Appointment (Dynamic Category Dropdown + Tailored Details) -->
  <section class="appt-booking-section" id="book-section">
    <div class="container-fluid rts-container">
      <div class="appt-section-head">
        <div>
          <p class="about-eyebrow">Schedule Your Session</p>
          <h2 class="section-heading mb-2">Book an Appointment</h2>
          <p class="appt-section-sub mb-0">
            Select a consultation category below to view tailored session details and reserve your one-to-one appointment with Anandhi Iyer.
          </p>
        </div>
      </div>

      <div class="row g-4 g-lg-5 align-items-stretch">
        <!-- Left Column: Live Details Panel for Selected Dropdown Track -->
        <div class="col-12 col-lg-5">
          <div class="comparison-card comparison-card-gradient appt-details-card h-100" id="saDetailsPanel" aria-live="polite">
            <div class="appt-details-top">
              <span class="appt-details-kicker" id="saDetailKicker">Selected Consultation</span>
              <h3 class="appt-details-title" id="saDetailTitle">For Students</h3>
              <p class="appt-details-desc mb-0" id="saDetailDesc">
                Clarity on subjects, streams, courses, and colleges backed by 5-Dimensional Scientific Career Assessment &amp; Personalised Career Mapping.
              </p>
            </div>

            <div class="comparison-divider">
              <img src="assets/icons/divider-light.svg" alt="" aria-hidden="true">
            </div>

            <div class="appt-details-body">
              <p class="appt-details-subhead">What’s Included in This Track</p>
              <ul class="appt-details-list list-unstyled mb-0" id="saDetailList">
                <li>5-Dimensional Scientific Career Analysis</li>
                <li>22+ Page Personalised Career Report</li>
                <li>15-Year Structured Career Roadmap</li>
                <li>One-to-One Session with Certified Career Analyst (CCA)</li>
              </ul>
            </div>

            <div class="appt-details-foot mt-auto">
              <div class="appt-details-info-row">
                <span class="appt-info-label">Ideal For</span>
                <span class="appt-info-val" id="saDetailAudience">School Students (Classes 8–12) &amp; Undergraduates</span>
              </div>
              <div class="appt-details-info-row">
                <span class="appt-info-label">Consultation Modes</span>
                <span class="appt-info-val">Online Video &middot; Trivandrum &middot; Nagercoil</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Booking Form -->
        <div class="col-12 col-lg-7">
          <div class="appt-form-card h-100">
            <form id="standaloneApptForm" class="appt-standalone-form" data-initial-track="<?= htmlspecialchars($initialTrack, ENT_QUOTES, 'UTF-8') ?>">
              <div class="mb-4">
                <label for="saCategory" class="form-label">Select Consultation Category</label>
                <select class="form-select rts-input rts-appt-select" id="saCategory" name="category" required>
                  <option value="students"<?= $initialTrack === 'students' ? ' selected' : '' ?>>Students</option>
                  <option value="professionals"<?= $initialTrack === 'professionals' ? ' selected' : '' ?>>Professionals</option>
                  <option value="abroad"<?= $initialTrack === 'abroad' ? ' selected' : '' ?>>Abroad Studies</option>
                  <option value="online-degrees"<?= $initialTrack === 'online-degrees' ? ' selected' : '' ?>>Online Degrees</option>
                  <option value="ielts"<?= $initialTrack === 'ielts' ? ' selected' : '' ?>>IELTS</option>
                </select>
              </div>

              <!-- Dynamic Category-Specific Fields -->
              <div class="rts-appt-dynamic row g-3 mb-4" id="saDynamicFields"></div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="saName" class="form-label">Full Name</label>
                  <input type="text" class="form-control rts-input" id="saName" name="name" required placeholder="Enter your full name">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="saPhone" class="form-label">Phone / WhatsApp Number</label>
                  <input type="tel" class="form-control rts-input" id="saPhone" name="phone" required placeholder="+91 98765 43210">
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="saEmail" class="form-label">Email Address</label>
                  <input type="email" class="form-control rts-input" id="saEmail" name="email" required placeholder="you@example.com">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="saMode" class="form-label">Preferred Session Mode</label>
                  <select class="form-select rts-input" id="saMode" name="mode">
                    <option value="Online (Video Call)">Online (Video Call)</option>
                    <option value="In-Person — Trivandrum">In-Person — Trivandrum</option>
                    <option value="In-Person — Nagercoil">In-Person — Nagercoil</option>
                  </select>
                </div>
              </div>

              <div class="mb-4">
                <label for="saNotes" class="form-label">Additional Notes <span class="text-muted fw-normal">(Optional)</span></label>
                <textarea class="form-control rts-input" id="saNotes" name="notes" rows="3" placeholder="Share your preferred day/time or specific questions you would like to discuss..."></textarea>
              </div>

              <button type="submit" class="rts-btn btn-dark w-100">
                <span>Confirm Appointment Request</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
              </button>
              <p class="form-feedback mt-3 mb-0" id="saFeedback" role="status" aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 2: Verified Approved Reviews & Write a Review (Admin Moderated) -->
  <section class="appt-reviews-section" id="reviews-section">
    <div class="container-fluid rts-container">
      <div class="appt-reviews-head">
        <div>
          <p class="about-eyebrow">Verified 5.0&#9733; Feedback</p>
          <h2 class="section-heading mb-0">Student &amp; Client Reviews</h2>
        </div>
        <a href="#write-review" class="rts-btn btn-outline-dark">
          <span>Write a Review</span>
        </a>
      </div>
    </div>

    <!-- Continuous Non-Stop Infinite Reviews Marquee -->
    <div class="testimonials-marquee appt-reviews-marquee mb-5">
      <div class="testimonials-track">
        <?php for ($set = 0; $set < 2; $set++): ?>
          <div class="testimonials-group"<?= $set === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($approvedReviews as $review): ?>
              <article class="testimonial-card appt-marquee-card">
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

    <div class="container-fluid rts-container">
      <!-- Write a Review Form (Pending Admin Approval) -->
      <div class="appt-write-review-card" id="write-review">
        <div class="row g-4 g-lg-5 align-items-start">
          <div class="col-12 col-lg-4">
            <p class="about-eyebrow">Share Your Experience</p>
            <h3 class="appt-write-title mb-3">Write a Review</h3>
            <p class="appt-write-desc mb-3">
              Have you taken a career assessment, IELTS coaching, or admission counselling session with Anandhi Iyer? Share your experience to help future students decide with confidence.
            </p>
          </div>

          <div class="col-12 col-lg-8">
            <form id="reviewSubmitForm" class="appt-review-form">
              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="revName" class="form-label">Your Full Name</label>
                  <input type="text" class="form-control rts-input" id="revName" name="client_name" required placeholder="e.g. Ananya Nair">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="revRole" class="form-label">Your Role / Program</label>
                  <input type="text" class="form-control rts-input" id="revRole" name="client_role" required placeholder="e.g. Study-Abroad Candidate, Working Professional">
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-12 col-sm-7">
                  <label for="revInst" class="form-label">University / Course / Organisation <span class="text-muted fw-normal">(Optional)</span></label>
                  <input type="text" class="form-control rts-input" id="revInst" name="company_or_university" placeholder="e.g. Technical University of Munich">
                </div>
                <div class="col-12 col-sm-5">
                  <label class="form-label d-block">Your Rating</label>
                  <div class="appt-star-picker" id="revStarPicker" role="radiogroup" aria-label="Rating out of 5 stars">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                      <button type="button" class="appt-star-btn is-active" data-rating="<?= $s ?>" aria-label="<?= $s ?> star<?= $s > 1 ? 's' : '' ?>">&#9733;</button>
                    <?php endfor; ?>
                    <input type="hidden" id="revRating" name="rating" value="5">
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label for="revQuote" class="form-label">Your Review</label>
                <textarea class="form-control rts-input" id="revQuote" name="quote" rows="4" required minlength="12" placeholder="Tell us how RTS and Anandhi Iyer helped with your career clarity, university admissions, online degree, or IELTS preparation..."></textarea>
              </div>

              <button type="submit" class="rts-btn btn-dark">
                <span>Submit Your Review</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
              </button>
              <p class="form-feedback mt-3 mb-0" id="revFeedback" role="status" aria-live="polite"></p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Minimal Standalone Legal Strip (No Full Site Footer) -->
  <div class="appt-minimal-bottom">
    <div class="container-fluid rts-container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
      <span>&copy; 2026 <a href="index.php">Road To Success</a> (RTS) &middot; Education &amp; Career Services</span>
      <span>Crafted by <a href="https://medowaglobal.com/" target="_blank" rel="noopener noreferrer">Medowa Global</a></span>
    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
</body>
</html>
