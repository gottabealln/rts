<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'about';
$pageTitle = 'About Us — Road To Success (RTS)';
$pageDescription = 'Learn about Road to Success (RTS) — an independent education and career advisory led by certified career counsellor Anandhi Iyer with 20+ years of experience.';

$principles = [
    [
        'num'   => '01',
        'title' => 'Student-First, Always Unbiased',
        'desc'  => 'Every recommendation is driven strictly by your strengths, goals, and academic profile—never generic tie-ups or pressure.',
    ],
    [
        'num'   => '02',
        'title' => 'Science Before Shortlisting',
        'desc'  => 'We begin with 5-Dimensional Scientific Career Assessment & Personalised Career Mapping so choices rest on clarity, not guesswork.',
    ],
    [
        'num'   => '03',
        'title' => 'European & Global Depth',
        'desc'  => 'Specialised guidance for leading public and private universities across Europe, the UK, USA, Canada, Australia, and India.',
    ],
    [
        'num'   => '04',
        'title' => 'Guidance Across Milestones',
        'desc'  => 'From School Students, Bachelor’s to Master’s admissions and mid-career pivots, RTS stays beside you as a long-term partner.',
    ],
];

$methodologySteps = [
    [
        'step'  => '01',
        'phase' => 'Listen',
        'title' => 'Discovery & Goal Mapping',
        'desc'  => 'We start with an unhurried conversation about your academic record, personal interests, budget priorities, and long-term ambitions.',
    ],
    [
        'step'  => '02',
        'phase' => 'Understand',
        'title' => '5-Dimensional Scientific Assessment',
        'desc'  => 'Evaluate personality, career interests, motivators, learning style, and skills through a structured scientific assessment and 22+ page report.',
    ],
    [
        'step'  => '03',
        'phase' => 'Guide',
        'title' => 'Roadmap & University Shortlisting',
        'desc'  => 'Translate insights into a realistic 15-year roadmap—matching streams, degrees, courses, and top universities in India and overseas.',
    ],
    [
        'step'  => '04',
        'phase' => 'Empower',
        'title' => 'Applications, IELTS & Arrival',
        'desc'  => 'Navigate SOPs, LORs, scholarships, IELTS readiness, visa documentation, and pre-departure preparation with calm, hands-on support.',
    ],
];

$audiences = [
    [
        'stage' => 'Classes 8–12',
        'title' => 'School Students',
        'desc'  => 'Subject and stream selection, early career discovery, and a clear 15-year academic roadmap.',
    ],
    [
        'stage' => 'Undergraduates',
        'title' => 'College Students & Recent Graduates',
        'desc'  => 'Course-specific career mapping, postgraduate planning, and top Indian & international degree selection.',
    ],
    [
        'stage' => 'Global Aspirants',
        'title' => 'Study-Abroad Candidates',
        'desc'  => 'End-to-end admissions mentoring for Europe, UK, USA, Canada, Australia, New Zealand, and Singapore.',
    ],
    [
        'stage' => 'Career Growth',
        'title' => 'Working Professionals',
        'desc'  => 'Strategic career transitions, flexible online degrees, and upskilling aligned with global job markets.',
    ],
];

$destinations = [
    'United Kingdom', 'Germany & Europe', 'United States', 'Canada',
    'Australia', 'Ireland', 'New Zealand', 'Singapore', 'India (Premier Institutions)',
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

$aboutHero = getPageContent('about', 'hero', [
    'eyebrow'  => 'ABOUT ROAD TO SUCCESS',
    'title'    => "Two Decades of Turning\nAspirations into Direction.",
    'subtitle' => 'Founded by Anandhi Iyer, Road to Success (RTS) is an independent career and higher-education advisory helping students and professionals navigate India and global study pathways with clarity.',
]);
$aboutHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$aboutHero['title']))));
$founderCms = getPageContent('about', 'founder', [
    'eyebrow'  => 'About Our Founder',
    'title'    => 'Anandhi Iyer',
    'subtitle' => 'Founder – RTS Education & Career Services | Education & Career Consultant | Career Coach | Study Abroad Expert | Higher Education Advisor',
    'body'     => 'Your aspirations matter. Your journey matters. Your success is my mission.',
]);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <!-- Subpage Hero (Homepage Slate-to-Amber Gradient & Wave) -->
  <section class="hero-section page-hero-section" id="home">
    <div class="hero-card page-hero-card">
      <div class="hero-inner page-hero-inner">
        <div class="site-header-spacer" aria-hidden="true"></div>
        <div class="page-hero-content">
          <div class="hero-badge">
            <span><?= htmlspecialchars($aboutHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h1 class="hero-title">
            <?php foreach ($aboutHeroLines as $line): ?>
              <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
            <?php endforeach; ?>
          </h1>
          <p class="hero-subtitle mb-0">
            <?= htmlspecialchars($aboutHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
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

  <!-- Section 1: Our Story & Core Principles -->
  <section class="about-story-band">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-stretch">
        <!-- Left: Heading + Signature Slate-to-Amber Manifesto Card -->
        <div class="col-12 col-lg-5 d-flex flex-column justify-content-between gap-4">
          <div>
            <p class="about-eyebrow">Our Story</p>
            <h2 class="section-heading mb-3">
              <span>Why Road to</span>
              <span>Success Exists</span>
            </h2>
            <p class="about-story-lead mb-0">
              Choosing a stream, degree, or study destination shouldn’t feel like a gamble. RTS was created to replace guesswork with structured, honest, student-centred mentorship.
            </p>
          </div>

          <div class="about-manifesto-card">
            <span class="about-manifesto-tag">Our Founding Belief</span>
            <p class="about-manifesto-quote">
              &ldquo;Most students don’t lack potential—they lack unbiased, structured clarity at the exact moment decisions matter most.&rdquo;
            </p>
            <div class="about-manifesto-meta">
              <div>
                <span class="about-manifesto-val">20+ Years</span>
                <span class="about-manifesto-lbl">Counselling Practice</span>
              </div>
              <div>
                <span class="about-manifesto-val">India &amp; Global</span>
                <span class="about-manifesto-lbl">Online Video or In-person Walk-In</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: 4 Core Principles Grid (Mint Cards) -->
        <div class="col-12 col-lg-7">
          <div class="row g-4 h-100">
            <?php foreach ($principles as $item): ?>
              <div class="col-12 col-sm-6">
                <article class="about-pillar-card h-100">
                  <span class="about-pillar-num"><?= htmlspecialchars($item['num'], ENT_QUOTES, 'UTF-8') ?></span>
                  <h3 class="about-pillar-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p class="about-pillar-desc mb-0"><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 2: Meet Our Founder — Anandhi Iyer -->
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
                  <span class="founder-meta-label">Consultation Modes</span>
                  <span class="founder-meta-value">Online Video or In-person Walk-In</span>
                </div>
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Certifications</span>
                  <div class="founder-cert-badges">
                    <div class="founder-cert-badge">
                      <img src="assets/images/certifications/cca.png?v=2" alt="CCA — Certified Career Analyst" loading="lazy">
                      <span class="founder-cert-name">Certified Career Analyst</span>
                    </div>
                    <div class="founder-cert-badge">
                      <img src="assets/images/certifications/cccis-1.png?v=2" alt="CCCIS — Certified Career Counsellor for International Studies" loading="lazy">
                      <span class="founder-cert-name">Certified Career Counsellor for International Studies</span>
                    </div>
                  </div>
                </div>
                <div class="founder-meta-item">
                  <span class="founder-meta-label">Professional Memberships</span>
                  <div class="founder-cert-badges">
                    <div class="founder-cert-badge">
                      <span class="founder-assoc-abbr">APCDA</span>
                      <span class="founder-cert-name">Asia Pacific Career Development Association</span>
                    </div>
                    <div class="founder-cert-badge">
                      <span class="founder-assoc-abbr">BCPA</span>
                      <span class="founder-cert-name">Bharatiya Counselling Psychology Association</span>
                    </div>
                    <div class="founder-cert-badge">
                      <span class="founder-assoc-abbr">IAAP</span>
                      <span class="founder-cert-name">International Association of Applied Psychology</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-8">
            <p class="about-eyebrow">About Our Founder</p>
            <h2 class="section-heading mb-3">Anandhi Iyer</h2>
            <p class="founder-titles mb-4">
              Founder – RTS Education &amp; Career Services | Education &amp; Career Consultant | Career Coach | Study Abroad Expert | Higher Education Advisor
            </p>
            <div class="founder-bio">
              <p>
                With over two decades of professional experience, Anandhi Iyer has dedicated her career to guiding students and young professionals through important educational and career decisions. Her experience includes mentoring students in pursuing higher education opportunities in India and abroad including European and other leading global universities.
              </p>
              <p>
                She firmly believes that every individual has the potential to build a meaningful and successful future when equipped with the right guidance, opportunities and encouragement. This belief is the heart of the foundation of Road To Success (RTS) – Education &amp; Career Services, an initiative that brings together 5-Dimensional Scientific Career Assessment, Personalised Career Mapping, professional career counselling and higher education application assistance in India and abroad.
              </p>
              <p>
                Through RTS, her vision is to create a professional, supportive and welcoming environment where students and parents feel comfortable exploring possibilities, seeking clarity and making informed decisions. Her mission is to empower individuals to recognise their strengths, discover the right opportunities and confidently progress towards purposeful educational and career pathways.
              </p>
            </div>
            <blockquote class="founder-quote">
              &ldquo;Your aspirations matter. Your journey matters. Your success is my mission.&rdquo;
            </blockquote>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
              <a href="book-appointment" class="rts-btn btn-dark">
                Book Appointment with Anandhi Iyer
              </a>
              <a href="tel:+919633566773" class="rts-btn btn-outline-dark">
                Call Us
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 3: The 4-Step RTS Method (Homepage Forest-Black-Forest Gradient Band) -->
  <section class="solutions-section about-method-section" id="methodology">
    <div class="container-fluid rts-container solutions-inner">
      <div class="solutions-header">
        <h2 class="section-heading section-heading-center solutions-heading">
          Listen. Understand. Guide. Empower.
        </h2>
        <p class="solutions-subtitle">
          Every student’s journey at RTS follows four structured stages—turning uncertainty into a clear, actionable academic and career plan.
        </p>
      </div>

      <div class="row g-4 w-100">
        <?php foreach ($methodologySteps as $step): ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="about-step-card h-100">
              <div class="about-step-top">
                <span class="about-step-num"><?= htmlspecialchars($step['step'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="about-step-phase"><?= htmlspecialchars($step['phase'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <h3 class="about-step-title"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="about-step-desc mb-0"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-cta-wrap">
        <a href="services" class="rts-btn btn-white">
          <span>Explore Our Services</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Section 4: Who We Serve & Global Reach -->
  <section class="about-reach-section" id="reach">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-stretch">
        <!-- Left: Who We Work With -->
        <div class="col-12 col-lg-6">
          <p class="about-eyebrow">Who We Work With</p>
          <h2 class="section-heading mb-4">Guidance Built for Every Stage</h2>
          <div class="about-audience-list">
            <?php foreach ($audiences as $aud): ?>
              <div class="about-audience-item">
                <span class="about-audience-badge"><?= htmlspecialchars($aud['stage'], ENT_QUOTES, 'UTF-8') ?></span>
                <div>
                  <h3 class="about-audience-title"><?= htmlspecialchars($aud['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p class="about-audience-desc mb-0"><?= htmlspecialchars($aud['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right: Global Reach + Live Count-Up Stats -->
        <div class="col-12 col-lg-6">
          <div class="about-reach-card h-100">
            <div>
              <p class="about-eyebrow">Global Footprint</p>
              <h3 class="about-reach-heading mb-3">Study Destinations &amp; Track Record</h3>
              <p class="about-reach-sub mb-4">
                From premier Indian institutions to top-ranked universities across Europe, North America, the UK, and Asia-Pacific, we guide students toward the right academic fit.
              </p>
              <div class="about-dest-tags">
                <?php foreach ($destinations as $dest): ?>
                  <span class="about-dest-tag"><?= htmlspecialchars($dest, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="row g-3 stats-grid about-reach-stats">
              <?php foreach ($stats as $stat): ?>
                <div class="col-6">
                  <div class="about-mini-stat h-100">
                    <p class="stat-value mb-1"><?= htmlspecialchars($stat['stat_value'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="about-mini-stat-lbl mb-0"><?= htmlspecialchars($stat['stat_label'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
    $faqPageKey = 'about';
    $faqSubtitle = 'Common questions about Road To Success (RTS), our founder Anandhi Iyer, and how we mentor students and professionals.';
    include __DIR__ . '/includes/page-faq.php';
  ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
