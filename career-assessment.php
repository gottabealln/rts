<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'career-assessment';
$pageTitle = '5-Dimensional Scientific Career Assessment — Road To Success (RTS)';
$pageDescription = 'Discover your strengths, aptitude, interests, and ideal career pathway with our 5-Dimensional Scientific Career Assessment, 22+ page career report, and 1:1 counselling backed by CCA & CCCIS certifications.';

$audiences = [
    [
        'badge'      => 'Classes 8 – 10',
        'meta'       => 'Early Clarity & Stream Selection',
        'title'      => 'School Students',
        'desc'       => 'Take the confusion out of choosing between Science, Commerce, Humanities, and emerging interdisciplinary streams before board exams.',
        'highlights' => [
            'Scientific stream & subject combination recommendations',
            'Early discovery of natural strengths, learning style & aptitude',
            'Clear 10–15 year roadmap of aligned degrees and future careers',
        ],
        'samples'    => ['Stream Selection', 'Subject Mapping', 'Learning Style', 'Career Discovery'],
        'cta_label'  => 'Book School Assessment',
        'cta_href'   => 'book-appointment?track=students',
    ],
    [
        'badge'      => 'Classes 11 – 12 ',
        'meta'       => 'Course & College Mapping',
        'title'      => 'Senior Secondary ',
        'desc'       => 'Match your profile to high-growth degrees, specialisations, and top Indian or global universities with complete confidence.',
        'highlights' => [
            'Course-specific career suitability & employability analysis',
            'Shortlisting pathways for Indian colleges & overseas universities',
            'Graduate / Post-Graduate / Online Degree with expert mentorship',
        ],
        'samples'    => ['Degree Selection', 'College Shortlisting', 'Profile Building', 'Global Pathways'],
        'cta_label'  => 'Book College Assessment',
        'cta_href'   => 'book-appointment?track=students',
    ],
    [
        'badge'      => 'Graduates & Professionals',
        'meta'       => 'Career Growth & Transitions',
        'title'      => 'Working Professionals',
        'desc'       => 'Evaluate a career pivot, specialisation, or postgraduate / online degree backed by objective 5-dimensional data and expert mentorship.',
        'highlights' => [
            'Master\'s or MBA in India or Abroad',
            'Clarity on career transitions, upskilling & Executive/Online MBAs',
            '1:1 strategic career roadmap with a Certified Career Counselling for International studies',
        ],
        'samples'    => ['Career Pivot', 'Higher Studies', 'Online Degrees', 'Role Alignment'],
        'cta_label'  => 'Book Professional Session',
        'cta_href'   => 'book-appointment?track=professionals',
    ],
];

$dimensions = [
    [
        'num'   => '01',
        'title' => 'Career Personality',
        'desc'  => 'Understand your natural work style, interpersonal tendencies, decision-making approach, and the environments where you perform best.',
    ],
    [
        'num'   => '02',
        'title' => 'Career Interests',
        'desc'  => 'Identify genuine curiosity clusters and domain areas that keep you motivated and fulfilled over a long-term career.',
    ],
    [
        'num'   => '03',
        'title' => 'Career Motivators',
        'desc'  => 'Uncover your core work values — whether autonomy, innovation, stability, impact, or leadership — that drive lasting satisfaction.',
    ],
    [
        'num'   => '04',
        'title' => 'Learning Style',
        'desc'  => 'Discover how you absorb, process, and apply new concepts most effectively to improve academic outcomes and workplace agility.',
    ],
    [
        'num'   => '05',
        'title' => 'Skills & Abilities',
        'desc'  => 'Measure numerical, verbal, logical, spatial, and analytical aptitude objectively and map them directly to real-world career tracks.',
    ],
];

$plans = [
    [
        'id'           => 'stream-selector',
        'category'     => 'school',
        'badge'        => 'Classes 8 – 10',
        'title'        => 'Stream & Subject Selector',
        'subtitle'     => 'Foundation Career Clarity',
        'tagline'      => 'Ideal for students choosing subjects and streams for Classes 11–12 with complete scientific clarity and zero peer-pressure guesswork.',
        'track'        => 'students',
        'deliverables' => [
            'Complete 5-Dimensional Scientific Career Assessment (online, self-paced)',
            '22+ Page Personalised Career & Stream Suitability Report',
            'Top recommended streams, subject combinations & future career clusters',
            '1:1 detailed report walkthrough with a Certified Career Analyst (CCA)',
        ],
    ],
    [
        'id'           => 'career-college',
        'category'     => 'college',
        'badge'        => 'Classes 11 – 12',
        'title'        => 'Career & College Clarity',
        'subtitle'     => 'Degree & Entrance Roadmap',
        'tagline'      => 'Designed for Class 11–12 students shortlisting undergraduate degrees, entrance exams, and top colleges in India or abroad.',
        'track'        => 'students',
        'deliverables' => [
            '5-Dimensional Scientific Career Assessment & Personalised Career Mapping',
            'Top 5 best-fit career pathways with Indian & global degree options',
            'Structured 15-Year Career Roadmap with entrance & backup planning',
            '1:1 counselling session + Student Dashboard & Career Library access',
        ],
    ],
    [
        'id'           => 'graduate-launchpad',
        'category'     => 'college',
        'badge'        => 'Undergraduates & Graduates',
        'title'        => 'Graduate Career Launchpad',
        'subtitle'     => 'Specialisation & Postgrad Mapping',
        'tagline'      => 'Helps college students and recent graduates decide between placements, specialised Master’s degrees, MBA, or emerging industry roles.',
        'track'        => 'students',
        'deliverables' => [
            'Advanced 5-Dimensional Assessment tailored for higher education & industry',
            'Course-specific career mapping & skill-gap identification',
            'Clarity on higher studies (India / Abroad) vs. immediate career entry',
            '1:1 strategy session with actionable 12-month execution milestones',
        ],
    ],
    [
        'id'           => 'professional-pivot',
        'category'     => 'professional',
        'badge'        => 'Working Professionals',
        'title'        => 'Professional Career Pivot & Growth',
        'subtitle'     => 'Mid-Career Clarity & Upskilling',
        'tagline'      => 'Built for working professionals evaluating a role switch, leadership track, professional development programme, or flexible online degree.',
        'track'        => 'professionals',
        'deliverables' => [
            '5-Dimensional Strengths, Motivators & Career Alignment Evaluation',
            'Objective comparison of transition paths, specialisations & online degrees',
            'Personalised career progression & skill-positioning strategy',
            '1:1 confidential consultation with a Certified Career Analyst (CCA)',
        ],
    ],
    [
        'id'           => 'clarity-global-combo',
        'category'     => 'college',
        'badge'        => 'Assessment + Study Abroad',
        'title'        => 'Career Clarity + Global Studies Combo',
        'subtitle'     => 'End-to-End International Pathway',
        'tagline'      => 'Combines our 5-Dimensional Scientific Career Assessment with country, university, and profile building strategy for overseas aspirants.',
        'track'        => 'abroad',
        'deliverables' => [
            'Full 5-Dimensional Career Assessment & 22+ Page Personalised Report',
            'Best-fit study destinations & international degree shortlisting (22+ countries)',
            'Profile building, IELTS & scholarship readiness roadmap',
            'Joint CCA & CCCIS certified mentorship session',
        ],
    ],
    [
        'id'           => 'career-ecosystem',
        'category'     => 'school',
        'badge'        => 'Digital Career Toolkit',
        'title'        => 'Student Dashboard & Career Library',
        'subtitle'     => 'Ongoing Career Exploration Suite',
        'tagline'      => 'Explore 150+ structured career profiles, salary & growth trends, college directories, and Career Boosters inside your personalised dashboard.',
        'track'        => 'students',
        'deliverables' => [
            'Personalised Student Dashboard with saved Career Suitability matches',
            'Access to Career Library covering 150+ traditional & emerging careers',
            'Career Lab resources & Career Boosters for continuous skill growth',
            'Follow-up check-in option as academic milestones evolve',
        ],
    ],
];

$steps = [
    [
        'num'   => '01',
        'title' => 'Take the Online 5D Assessment',
        'desc'  => 'Complete a structured, scientifically validated 45–60 minute online assessment comfortably from home across all five career dimensions.',
    ],
    [
        'num'   => '02',
        'title' => 'Receive Your 22+ Page Report',
        'desc'  => 'Get an in-depth, easy-to-understand personalised career report ranking your top career matches, strengths, and development areas.',
    ],
    [
        'num'   => '03',
        'title' => '1:1 Certified Counselling',
        'desc'  => 'Walk through every insight with a Certified Career Analyst (CCA) to ask questions, compare options, and eliminate confusion.',
    ],
    [
        'num'   => '04',
        'title' => '15-Year Roadmap & Dashboard',
        'desc'  => 'Leave with a clear subject, college, and career execution roadmap plus access to your Student Dashboard & Career Library.',
    ],
];

$caFaqs = [
    [
        'q' => 'What is included in the 5-Dimensional Scientific Career Assessment?',
        'a' => 'The assessment evaluates five core dimensions — Career Personality, Career Interests, Career Motivators, Learning Style, and Skills & Abilities — and pairs the results with a 22+ page personalised report and a 1:1 counselling session with a Certified Career Analyst (CCA).',
    ],
    [
        'q' => 'How long does the assessment take and is it conducted online?',
        'a' => 'Yes, the assessment is 100% online and takes approximately 45 to 60 minutes. You can complete it from your laptop or desktop at a convenient time before your 1:1 counselling session.',
    ],
    [
        'q' => 'Who should take this career assessment?',
        'a' => 'It is designed for school students (Classes 8–12) choosing streams and degrees, college students and graduates planning specialisations or higher studies, and working professionals exploring career growth, transitions, or online degrees.',
    ],
    [
        'q' => 'How is RTS different from generic free online career quizzes?',
        'a' => 'Unlike generic quizzes that only look at surface-level interests, RTS uses a validated 5-dimensional framework combined with human interpretation by a Certified Career Analyst (CCA & CCCIS) with 20+ years of experience to produce a realistic 15-year academic and career roadmap.',
    ],
    [
        'q' => 'Can I combine the Career Assessment with Study Abroad or Indian Admissions guidance?',
        'a' => 'Absolutely. Many students start with the 5-Dimensional Career Assessment to lock in the right field and degree first, and then continue with RTS for Indian college admissions, profile building, IELTS preparation, or overseas university applications.',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
  <!-- Section 1: Career Assessment Hero -->
  <section class="gs-hero-section">
    <div class="gs-hero-card">
      <div class="gs-hero-inner">
        <div class="site-header-spacer" aria-hidden="true"></div>

        <div class="container-fluid rts-container gs-hero-body">
          <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
              <h1 class="gs-hero-title ca-hero-title">
                <span>5-Dimensional Scientific</span>
                <span class="gs-hero-title-accent">Career Assessment &amp; Personalised Mapping.</span>
              </h1>
              <p class="gs-hero-subtitle">
                Make confident stream, degree, and career decisions backed by science &mdash; not guesswork. Combine our
                <em>5-dimensional scientific analysis</em>, a <em>22+ page personalised report</em>, and
                1:1 counselling backed by Certified Career Analyst (CCA) &amp; CCCIS credentials.
              </p>

              <div class="gs-hero-actions d-flex flex-wrap align-items-center gap-3">
                <a href="#ca-plans" class="rts-btn btn-dark">
                  <span>Explore Assessment Plans</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                  </svg>
                </a>
                <a href="book-appointment?track=students" class="rts-btn btn-outline-white">
                  Book Appointment
                </a>
                <button type="button" class="gs-text-cta" data-open-modal="callback">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                  </svg>
                  <span>Request a Call Back</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Layered Organic Wave Divider -->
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

  <!-- Section 2: Who Is This Assessment For? -->
  <section class="gs-pathways-section" id="ca-audiences">
    <div class="container-fluid rts-container">
      <div class="gs-section-head">
        <div>
          <span class="gs-section-kicker">Tailored to Your Stage</span>
          <h2 class="section-heading mb-2">Clarity at Every Academic &amp; Career Milestone</h2>
          <p class="gs-section-sub mb-0">
            Whether you are selecting your high-school stream, finalising a university degree, or planning your next professional move &mdash; our assessment adapts to your exact stage.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($audiences as $aud): ?>
          <div class="col-12 col-lg-4">
            <article class="gs-pathway-card h-100">
              <div class="gs-pathway-top">
                <span class="gs-pathway-tag"><?= htmlspecialchars($aud['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gs-pathway-intake"><?= htmlspecialchars($aud['meta'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <h3 class="gs-pathway-title"><?= htmlspecialchars($aud['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-pathway-desc"><?= htmlspecialchars($aud['desc'], ENT_QUOTES, 'UTF-8') ?></p>

              <ul class="gs-pathway-list list-unstyled">
                <?php foreach ($aud['highlights'] as $hl): ?>
                  <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                    <span><?= htmlspecialchars($hl, ENT_QUOTES, 'UTF-8') ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>

              <div class="gs-pathway-samples">
                <span class="gs-samples-label">Key Outcomes</span>
                <div class="gs-samples-row">
                  <?php foreach ($aud['samples'] as $sp): ?>
                    <span class="gs-sample-chip"><?= htmlspecialchars($sp, ENT_QUOTES, 'UTF-8') ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <a href="<?= htmlspecialchars($aud['cta_href'], ENT_QUOTES, 'UTF-8') ?>" class="rts-btn btn-dark w-100 mt-auto">
                <span><?= htmlspecialchars($aud['cta_label'], ENT_QUOTES, 'UTF-8') ?></span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
              </a>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Section 3: 5-Dimensional Scientific Framework (Dark Forest Band) -->
  <section class="gs-process-section" id="ca-dimensions">
    <div class="container-fluid rts-container">
      <div class="gs-process-head">
        <div>
          <span class="gs-process-kicker">The RTS Scientific Framework</span>
          <h2 class="gs-process-title mb-2">Five Dimensions. One Unmistakable Direction.</h2>
          <p class="gs-process-sub mb-0">
            Instead of looking at marks or interests in isolation, our assessment synthesises five scientific dimensions to map careers where you will both excel and thrive.
          </p>
        </div>
        <a href="book-appointment?track=students" class="rts-btn btn-white">
          Take the 5D Assessment
        </a>
      </div>

      <div class="row g-4">
        <?php foreach ($dimensions as $dim): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="gs-step-card h-100">
              <span class="gs-step-num"><?= htmlspecialchars($dim['num'], ENT_QUOTES, 'UTF-8') ?></span>
              <h3 class="gs-step-title"><?= htmlspecialchars($dim['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-step-desc mb-0"><?= htmlspecialchars($dim['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>

        <!-- 6th Card: Deliverables & CTA (Signature Slate-to-Amber Gradient) -->
        <div class="col-12 col-md-6 col-lg-4">
          <article class="ca-deliverable-card h-100">
            <div>
              <span class="ca-deliverable-tag">What You Receive</span>
              <h3 class="ca-deliverable-title">Clarity You Can Act On</h3>
              <ul class="ca-deliverable-list list-unstyled mb-0">
                <li>22+ Page Personalised Career Report</li>
                <li>15-Year Structured Career Roadmap</li>
                <li>1:1 Session with a Certified Career Analyst (CCA)</li>
                <li>Student Dashboard &amp; 150+ Career Library Access</li>
              </ul>
            </div>
            <a href="book-appointment?track=students" class="rts-btn btn-white w-100 mt-4">
              <span>Book Your Assessment</span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 4: Filterable Career Assessment Plans -->
  <section class="gs-packages-section" id="ca-plans">
    <div class="container-fluid rts-container">
      <div class="gs-packages-head">
        <div>
          <span class="gs-section-kicker">Assessment Programmes</span>
          <h2 class="section-heading mb-2">
            An assessment plan for every stage <span class="gs-heading-accent">and every goal.</span>
          </h2>
          <p class="gs-section-sub mb-0">
            Explore our structured career clarity programmes and view everything included in each plan.
          </p>
        </div>

        <div class="gs-filter-tabs" role="tablist" aria-label="Filter career assessment plans">
          <button type="button" class="gs-filter-btn is-active" data-ca-filter="all" role="tab" aria-selected="true">All Plans (<?= count($plans) ?>)</button>
          <button type="button" class="gs-filter-btn" data-ca-filter="school" role="tab" aria-selected="false">School Students</button>
          <button type="button" class="gs-filter-btn" data-ca-filter="college" role="tab" aria-selected="false">College &amp; Graduates</button>
          <button type="button" class="gs-filter-btn" data-ca-filter="professional" role="tab" aria-selected="false">Professionals</button>
        </div>
      </div>

      <div class="row g-4" id="caPlansGrid">
        <?php foreach ($plans as $plan): ?>
          <div class="col-12 col-md-6 col-xl-4 ca-plan-col" data-ca-category="<?= htmlspecialchars($plan['category'], ENT_QUOTES, 'UTF-8') ?>">
            <article class="gs-pkg-card h-100">
              <div class="gs-pkg-head">
                <span class="gs-pkg-badge"><?= htmlspecialchars($plan['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gs-pkg-type">5D Assessment</span>
              </div>
              <h3 class="gs-pkg-title"><?= htmlspecialchars($plan['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-pkg-subtitle"><?= htmlspecialchars($plan['subtitle'], ENT_QUOTES, 'UTF-8') ?></p>
              <p class="gs-pkg-tagline"><?= htmlspecialchars($plan['tagline'], ENT_QUOTES, 'UTF-8') ?></p>

              <div class="gs-pkg-actions mt-auto">
                <button
                  type="button"
                  class="gs-pkg-detail-btn ca-plan-detail-btn"
                  data-plan-title="<?= htmlspecialchars($plan['title'], ENT_QUOTES, 'UTF-8') ?>"
                  data-plan-sub="<?= htmlspecialchars($plan['subtitle'], ENT_QUOTES, 'UTF-8') ?>"
                  data-plan-badge="<?= htmlspecialchars($plan['badge'], ENT_QUOTES, 'UTF-8') ?>"
                  data-plan-desc="<?= htmlspecialchars($plan['tagline'], ENT_QUOTES, 'UTF-8') ?>"
                  data-plan-track="<?= htmlspecialchars($plan['track'], ENT_QUOTES, 'UTF-8') ?>"
                  data-plan-items="<?= htmlspecialchars(json_encode($plan['deliverables']), ENT_QUOTES, 'UTF-8') ?>"
                >
                  <span>View What&rsquo;s Included</span>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                  </svg>
                </button>
                <a href="book-appointment?track=<?= htmlspecialchars($plan['track'], ENT_QUOTES, 'UTF-8') ?>" class="gs-pkg-book-link">Book Now &rarr;</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Section 5: How It Works (4-Step Journey on White) -->
  <section class="gs-support-section" id="ca-how-it-works">
    <div class="container-fluid rts-container">
      <div class="gs-section-head">
        <div>
          <span class="gs-section-kicker">Simple 4-Step Process</span>
          <h2 class="section-heading mb-2">How Your Career Mapping Journey Works</h2>
          <p class="gs-section-sub mb-0">
            From taking your online assessment to walking away with a 15-year action plan &mdash; structured, personal, and completely transparent.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($steps as $st): ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="gs-support-card h-100">
              <span class="ca-step-badge"><?= htmlspecialchars($st['num'], ENT_QUOTES, 'UTF-8') ?></span>
              <h3 class="gs-support-title"><?= htmlspecialchars($st['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-support-desc mb-0"><?= htmlspecialchars($st['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Sample Report / Consultation Banner -->
      <div class="gs-ielts-banner mt-5">
        <div class="gs-ielts-copy">
          <span class="gs-ielts-tag">Not Sure Which Plan Fits Best?</span>
          <h3 class="gs-ielts-title mb-2">Speak with a Certified Career Analyst Before You Begin.</h3>
          <p class="gs-ielts-desc mb-0">
            Tell us your current academic or professional stage and we&rsquo;ll recommend the exact assessment module and counselling pathway for your goals.
          </p>
        </div>
        <div class="gs-ielts-cta">
          <a href="book-appointment?track=students" class="rts-btn btn-white">
            Book Discovery Session
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 6: Accredited Certifications -->
  <section class="gs-counsellor-section" id="ca-certifications">
    <div class="container-fluid rts-container">
      <div class="gs-counsellor-card">
        <div class="row g-4 g-lg-5 align-items-center">
          <div class="col-12 col-lg-4">
            <div class="gs-counsellor-profile-box">
              <span class="gs-pathway-tag">Accredited &amp; Certified</span>
              <div class="gs-cert-emblem-row">
                <div class="gs-cert-emblem-box">
                  <img src="assets/images/certifications/cca.png?v=2" alt="Certified Career Analyst (CCA)" loading="lazy">
                </div>
                <div class="gs-cert-emblem-box">
                  <img src="assets/images/certifications/cccis-1.png?v=2" alt="Certified Career Counsellor of International Studies (CCCIS)" loading="lazy">
                </div>
              </div>
              <div class="gs-counsellor-facts">
                <div class="gs-fact-item">
                  <strong>CCA</strong>
                  <span>Certified Career Analyst</span>
                </div>
                <div class="gs-fact-item">
                  <strong>CCCIS</strong>
                  <span>Certified Career Counsellor for International Studies</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-8">
            <span class="gs-section-kicker">Globally Recognised Credentials</span>
            <h3 class="gs-counsellor-headline mb-3">Certified Career Analyst (CCA) &amp; Certified Career Counsellor of International Studies (CCCIS)</h3>
            <p class="gs-counsellor-bio mb-4">
              Every career assessment at Road To Success (RTS) is backed by internationally recognised CCA and CCCIS (ACCPH-UK) certifications &mdash; blending validated 5-dimensional scientific evaluation with deeply empathetic, unbiased 1:1 counselling for school students, graduates, and working professionals.
            </p>
            <div class="gs-counsellor-footer">
              <a href="book-appointment?track=students" class="rts-btn btn-dark">
                Book 1:1 Assessment
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 7: Career Assessment FAQs -->
  <section class="faq-section faq-section--white" id="ca-faq">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-start">
        <div class="col-12 col-lg-5">
          <span class="gs-section-kicker">Common Questions</span>
          <h2 class="section-heading mb-3">
            <span>Frequently asked</span>
            <span>questions</span>
          </h2>
          <p class="faq-subtitle mb-0">
            Everything you need to know about our 5-Dimensional Scientific Career Assessment, report walkthrough, and personalised career mapping.
          </p>
        </div>
        <div class="col-12 col-lg-7">
          <div class="accordion rts-accordion" id="caFaqAccordion">
            <?php
              $defaultCaFaqs = array_map(static function (array $row, int $i): array {
                  return [
                      'question'        => $row['q'],
                      'answer'          => $row['a'],
                      'is_open_default' => $i === 0 ? 1 : 0,
                  ];
              }, $caFaqs, array_keys($caFaqs));
              $displayCaFaqs = getPageFaqs('career-assessment', $defaultCaFaqs);
            ?>
            <?php foreach ($displayCaFaqs as $idx => $faq): ?>
              <?php $isOpen = !empty($faq['is_open_default']); ?>
              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="cafaq-heading-<?= $idx ?>">
                  <button class="accordion-button rts-accordion-btn<?= $isOpen ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#cafaq-panel-<?= $idx ?>" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-controls="cafaq-panel-<?= $idx ?>">
                    <span class="faq-question"><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
                  </button>
                </h3>
                <div id="cafaq-panel-<?= $idx ?>" class="accordion-collapse collapse<?= $isOpen ? ' show' : '' ?>" aria-labelledby="cafaq-heading-<?= $idx ?>" data-bs-parent="#caFaqAccordion">
                  <div class="accordion-body pt-0">
                    <p class="faq-answer mb-0"><?= nl2br(htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8')) ?></p>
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

<!-- Assessment Plan Details Modal (Clean Single Card, No Outer Border) -->
<div class="modal fade" id="caPlanModal" tabindex="-1" aria-labelledby="caPlanModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content gs-pkg-modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <span class="gs-pkg-badge mb-2 d-inline-block" id="caPlanModalBadge">5D Assessment</span>
          <h3 class="gs-pkg-modal-title mb-1" id="caPlanModalTitle">Plan Title</h3>
          <p class="gs-pkg-modal-sub mb-0" id="caPlanModalSub">Subtitle</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <p class="gs-pkg-modal-desc" id="caPlanModalDesc"></p>
        <h4 class="gs-pkg-modal-list-title">What&rsquo;s Included in This Plan</h4>
        <ul class="gs-pkg-modal-list list-unstyled mb-4" id="caPlanModalList"></ul>
        <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between pt-3 border-top">
          <span class="gs-pkg-modal-note">Personalised 1:1 guidance backed by CCA &amp; CCCIS certifications</span>
          <a href="book-appointment?track=students" class="rts-btn btn-dark" id="caPlanModalCta">
            Book This Assessment Plan
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Filter tabs for assessment plans
  const filterBtns = document.querySelectorAll('[data-ca-filter]');
  const planCols = document.querySelectorAll('.ca-plan-col');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = btn.getAttribute('data-ca-filter');
      filterBtns.forEach(function (b) {
        b.classList.remove('is-active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-selected', 'true');

      planCols.forEach(function (col) {
        const cat = col.getAttribute('data-ca-category');
        col.style.display = (target === 'all' || cat === target) ? '' : 'none';
      });
    });
  });

  // Plan details modal
  const planModalEl = document.getElementById('caPlanModal');
  if (planModalEl && typeof bootstrap !== 'undefined') {
    const planModal = new bootstrap.Modal(planModalEl);
    const titleEl = document.getElementById('caPlanModalTitle');
    const subEl = document.getElementById('caPlanModalSub');
    const badgeEl = document.getElementById('caPlanModalBadge');
    const descEl = document.getElementById('caPlanModalDesc');
    const listEl = document.getElementById('caPlanModalList');
    const ctaEl = document.getElementById('caPlanModalCta');

    document.querySelectorAll('.ca-plan-detail-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        titleEl.textContent = btn.getAttribute('data-plan-title') || '';
        subEl.textContent = btn.getAttribute('data-plan-sub') || '';
        badgeEl.textContent = btn.getAttribute('data-plan-badge') || '';
        descEl.textContent = btn.getAttribute('data-plan-desc') || '';
        const track = btn.getAttribute('data-plan-track') || 'students';
        ctaEl.setAttribute('href', 'book-appointment?track=' + encodeURIComponent(track));

        let items = [];
        try { items = JSON.parse(btn.getAttribute('data-plan-items') || '[]'); } catch (e) {}
        listEl.innerHTML = items.map(function (item) {
          return '<li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg><span>' + item + '</span></li>';
        }).join('');

        planModal.show();
      });
    });
  }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
