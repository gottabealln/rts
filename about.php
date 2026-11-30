<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'about';
$pageTitle = 'About Us — Road To Success (RTS)';
$pageDescription = 'Learn about Road to Success (RTS) — Education & Career Services led by certified career counsellor Anandhi Iyer.';

$aboutCards = [
    [
        'title' => 'Scientific Career Assessment & Personalised Career Mapping',
        'desc'  => 'Data-backed psychometric profiling that aligns your strengths, aptitude, and long-term ambitions.',
    ],
    [
        'title' => 'Direction, Not Just Courses',
        'desc'  => 'We understand you first, then help you evaluate suitable academic and career pathways.',
    ],
    [
        'title' => 'Indian & Global Admissions',
        'desc'  => 'Structured shortlisting for top universities in India, UK, USA, Canada, Australia, and Europe.',
    ],
    [
        'title' => 'End-to-End Application & Visa Support',
        'desc'  => 'Personalised SOP guidance, scholarship strategy, and step-by-step visa mentorship.',
    ],
];

$missionItems = [
    [
        'badge' => 'Our Vision',
        'text'  => 'To connect aspirations with opportunities and empower individuals to pursue fulfilling futures.',
    ],
    [
        'badge' => 'Our Mission',
        'text'  => 'To enable informed education and career choices by aligning individual interests, abilities and ambitions with the right opportunities.',
    ],
    [
        'badge' => 'Our Commitment',
        'text'  => 'Personalised, transparent and responsible guidance built on trust and integrity.',
    ],
    [
        'badge' => 'Our Approach',
        'text'  => 'Listen. Understand. Guide. Empower.',
    ],
];

$defaultStats = [
    ['stat_value' => '20+',  'stat_label' => 'Years of Experience'],
    ['stat_value' => '5K+',  'stat_label' => 'Students & Professionals Guided'],
    ['stat_value' => '360+', 'stat_label' => 'Partner Institutions'],
    ['stat_value' => '12+',  'stat_label' => 'Countries Covered'],
];
$stats = dbFetchAllOrFallback(
    'SELECT stat_value, stat_label FROM stats WHERE is_active = 1 ORDER BY display_order ASC, id ASC LIMIT 4',
    [],
    $defaultStats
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
            <span>ROAD TO SUCCESS | ABOUT US</span>
          </div>
          <h1 class="hero-title">
            <span class="hero-line-mask"><span class="hero-line">Empowering Aspirations.</span></span>
            <span class="hero-line-mask"><span class="hero-line">Creating Pathways. Shaping Futures.</span></span>
          </h1>
          <p class="hero-subtitle mb-0">
            Road to Success (RTS) is an education and career guidance service committed to helping students and professionals make informed decisions about their future.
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

  <!-- About Story -->
  <section class="about-section">
    <div class="container-fluid rts-container about-inner">
      <div class="row gy-4 align-items-start">
        <div class="col-12 col-lg-6">
          <h2 class="section-heading">
            <span>So, What is</span>
            <span>Road to Success?</span>
          </h2>
        </div>
        <div class="col-12 col-lg-6 about-desc-col">
          <p>
            Road to Success (RTS) is an education and career guidance service built on one belief: the right education and career decision can transform a person’s future.
          </p>
          <p>
            Through Scientific Career Assessment &amp; Personalised Career Mapping, personalised counselling and education guidance, we help individuals identify their strengths, explore suitable academic and career pathways, and make confident choices.
          </p>
          <p>
            From career planning and course selection to Indian and international university admissions, we provide personalised guidance and end-to-end support at every important stage of the educational journey.
          </p>
          <button type="button" class="rts-btn btn-dark mt-2" data-open-modal="counselling">
            Book a Consultation with Anandhi Iyer
          </button>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($aboutCards as $card): ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="feature-card h-100">
              <div class="icon-box-60">
                <img src="assets/icons/target-bullseye.svg" alt="" width="32" height="32" aria-hidden="true">
              </div>
              <div class="feature-card-body">
                <h3 class="card-title"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="card-desc"><?= htmlspecialchars($card['desc'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Meet Our Founder & Lead Career Counsellor -->
  <section class="founder-section" id="founder">
    <div class="container-fluid rts-container">
      <div class="founder-card">
        <div class="row g-4 g-lg-5 align-items-center">
          <div class="col-12 col-lg-4 text-center text-lg-start">
            <div class="founder-profile-panel">
              <div class="founder-photo-wrap">
                <img src="assets/images/anandhi-iyer.png" alt="Anandhi Iyer — Founder & Lead Career Counsellor at Road To Success (RTS)" class="founder-photo">
              </div>
              <h3 class="founder-name mb-1">Anandhi Iyer</h3>
              <p class="founder-role mb-3">Founder &amp; Lead Career Counsellor</p>
              <div class="founder-meta-list">
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Experience</span>
                  <span class="founder-meta-value">20+ Years</span>
                </div>
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Background</span>
                  <span class="founder-meta-value">Psychology &amp; Counseling</span>
                </div>
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Locations</span>
                  <span class="founder-meta-value">Trivandrum &middot; Nagercoil &middot; Online</span>
                </div>
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Certifications</span>
                  <span class="founder-meta-value">CCA &middot; CCCIS (International Studies)</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-8">
            <p class="about-eyebrow">Meet Our Founder</p>
            <h2 class="section-heading mb-3">Anandhi Iyer</h2>
            <p class="founder-titles mb-4">
              Founder – RTS Education &amp; Career Services &middot; Education &amp; Career Consultant &middot; Career Coach &middot; Study Abroad Expert &middot; Higher Education Advisor
            </p>
            <div class="founder-bio">
              <p>
                I am an Education and Career Consultant and Counsellor with over two decades of professional experience in guiding students and young professionals through important educational and career decisions, including mentoring students for higher education across European and leading global universities.
              </p>
              <p>
                I believe every individual has the potential to create a meaningful future when given the right guidance, opportunity, and encouragement. Through Road To Success (RTS) – Education &amp; Career Services, I bring together Scientific Career Assessment &amp; Personalised Career Mapping, career counselling, and higher education application assistance in India and abroad.
              </p>
              <p>
                My mission is to create a professional, welcoming space where students and professionals can ask questions freely, make informed decisions, and move forward with confidence from their dreams and aspirations toward purposeful educational and career pathways.
              </p>
            </div>
            <blockquote class="founder-quote">
              &ldquo;Your aspirations matter. Your journey matters. Your success is my mission.&rdquo;
            </blockquote>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
              <button type="button" class="rts-btn btn-dark" data-open-modal="counselling">
                Book Appointment with Anandhi Iyer
              </button>
              <a href="tel:+919633566773" class="rts-btn btn-outline-dark">
                Call Us
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Values -->
  <section class="mission-section" id="mission">
    <div class="container-fluid rts-container mission-inner">
      <div class="row g-5 align-items-center justify-content-between w-100">
        <div class="col-12 col-lg-7">
          <h2 class="section-heading mb-4">Our Mission &amp; Values</h2>
          <div class="mission-list">
            <?php foreach ($missionItems as $item): ?>
              <div class="mission-item">
                <span class="mission-badge"><?= htmlspecialchars($item['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <p class="mission-item-text"><?= htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12 col-lg-5 d-flex justify-content-center">
          <div class="mission-media-col">
            <div class="mission-media-bg"></div>
            <div class="mission-media-img-wrap">
              <img src="assets/images/mission-graduate.png?v=2" alt="Smiling graduate with diploma giving thumbs up" class="mission-media-img">
            </div>
          </div>
        </div>
      </div>
      <p class="mission-tagline">From Dreams to Degree. From Aspirations to Achievement.</p>
    </div>
  </section>

  <!-- Stats -->
  <section class="stats-section">
    <div class="container-fluid rts-container stats-inner">
      <div class="stats-header">
        <h2 class="section-heading section-heading-center">Success Since Our Establishment</h2>
        <p class="stats-subtitle">Trusted by students &amp; working professionals across the globe</p>
      </div>
      <div class="row g-4 w-100 stats-grid">
        <?php foreach ($stats as $stat): ?>
          <div class="col-6 col-lg-3">
            <div class="stat-item h-100">
              <p class="stat-value"><?= htmlspecialchars($stat['stat_value'], ENT_QUOTES, 'UTF-8') ?></p>
              <p class="stat-label"><?= htmlspecialchars($stat['stat_label'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
