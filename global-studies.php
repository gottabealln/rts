<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'global-studies';
$pageTitle = 'Global Studies & Overseas Education — Road To Success (RTS)';
$pageDescription = 'One integrated platform for global admissions across 22+ countries, India international campuses, and flexible online degrees — guided by Certified Career Counsellor of International Studies (CCCIS) Anandhi Iyer.';

$pathways = [
    [
        'id'        => 'global',
        'badge'     => 'Direct Overseas',
        'title'     => 'Start Global Admissions',
        'desc'      => 'Structured end-to-end admissions to world-ranked universities across 22+ countries with scholarship strategy and full visa mentorship.',
        'highlights'=> [
            '850+ partner & top-ranked universities across USA, UK, Canada, Europe & Australia',
            'Personalised university shortlisting, SOP/LOR editing & application tracking',
            'Merit scholarship positioning & high-confidence visa interview preparation',
        ],
        'samples'   => ['MS Computer Science', 'Global MBA', 'Data Analytics', 'Biomedical Sciences'],
        'meta'      => 'Fall & Spring Intakes Active',
        'cta_label' => 'Start Global Admissions',
        'cta_href'  => 'book-appointment.php?track=abroad',
    ],
    [
        'id'        => 'india-campus',
        'badge'     => 'Foreign Campuses in India',
        'title'     => 'India Campus Pathways',
        'desc'      => 'Earn internationally recognised university degrees at approved global branch campuses and 2+2 twinned programmes right in India.',
        'highlights'=> [
            'Approved international branch campuses & 2+2 global twinning pathways',
            'Identical global university curriculum without immediate relocation',
            'Save up to 60% on combined international tuition and living expenses',
        ],
        'samples'   => ['B.Tech / BS Computing', 'Global Finance & FinTech', 'Cybersecurity', 'International Business'],
        'meta'      => 'Upcoming Academic Intakes Open',
        'cta_label' => 'Explore India Campus',
        'cta_href'  => 'book-appointment.php?track=students',
    ],
    [
        'id'        => 'online-degree',
        'badge'     => '100% Remote & Flexible',
        'title'     => 'Online Degrees',
        'desc'      => 'Accredited Bachelor’s, Master’s, and Executive MBA degrees from top-ranked colleges in India and abroad — designed for working professionals.',
        'highlights'=> [
            'UGC-entitled Indian & globally accredited UK, US, and Australian degrees',
            'Flexible self-paced learning with live faculty sessions & mentorship',
            'Globally recognised credentials with convenient semester & EMI options',
        ],
        'samples'   => ['Online Executive MBA', 'MS Artificial Intelligence', 'MSc Data Science', 'Global Management'],
        'meta'      => 'Rolling Monthly & Quarterly Intakes',
        'cta_label' => 'Explore Online Degrees',
        'cta_href'  => 'book-appointment.php?track=online-degrees',
    ],
];

$packages = [
    [
        'id'          => 'global-elite',
        'category'    => 'flagship',
        'badge'       => 'Top Global Admit',
        'title'       => 'Global Elite Super 7 Package',
        'subtitle'    => 'Ultra-Selective Global Admissions',
        'tagline'     => 'High-touch 1-on-1 mentorship for ultra-selective global universities including Oxford, Cambridge, Imperial, LSE, Johns Hopkins & University of Michigan.',
        'deliverables'=> [
            'Deep profile positioning & competitive spike roadmap',
            'Custom SOP, personal statement & LOR narrative strategy for 7 target universities',
            'Interview coaching, scholarship essays & financial aid guidance',
            'Complete offer evaluation & pre-departure transition support',
        ],
    ],
    [
        'id'          => 'super-uk',
        'category'    => 'country',
        'badge'       => 'Russell Group Direct',
        'title'       => 'UK Super 30 Package',
        'subtitle'    => 'Russell Group Fast-Track',
        'tagline'     => 'Expedited admissions to premier UK & Russell Group universities (Oxford, Imperial, LSE & more) with CAS guidance and 2-Year Graduate Route visa support.',
        'deliverables'=> [
            'Shortlisting across Russell Group & top UK universities',
            'UCAS / direct postgraduate application & personal statement editing',
            'CAS readiness audit, tuberculosis & financial documentation review',
            'UK Student Visa filing support & 2-Year Graduate Route planning',
        ],
    ],
    [
        'id'          => 'super-usa',
        'category'    => 'country',
        'badge'       => '3-Year STEM OPT Suite',
        'title'       => 'USA Super 30 Package',
        'subtitle'    => 'Tier-1 STEM & Business Powerhouse',
        'tagline'     => 'Comprehensive US admissions suite covering top research universities (Johns Hopkins, UMichigan, UC, ASU), 3-year STEM OPT pathways & assistantship funding.',
        'deliverables'=> [
            'Data-backed shortlisting of Ambitious, Target & Safe US universities',
            'SOP, academic CV, LOR coordination & scholarship/TA/RA guidance',
            'I-20 review, SEVIS fee guidance & DS-160 accuracy check',
            '1-on-1 F-1 visa mock interviews with detailed feedback',
        ],
    ],
    [
        'id'          => 'super-germany',
        'category'    => 'country',
        'badge'       => 'Zero Tuition Public Unis',
        'title'       => 'Germany Super 30 Package',
        'subtitle'    => 'Zero-Tuition Engineering & Tech',
        'tagline'     => 'Unlock world-leading German public universities (TUM, RWTH Aachen & more) with zero tuition fees, APS certification guidance & Blocked Account setup.',
        'deliverables'=> [
            'Course-credit & ECTS eligibility matching for German public universities',
            'Uni-Assist & direct portal applications with Motivation Letter crafting',
            'APS verification guidance, Blocked Account & health insurance support',
            'German National Student Visa filing & 18-month job-seeker guidance',
        ],
    ],
    [
        'id'          => 'super-canada',
        'category'    => 'country',
        'badge'       => '3-Year PGWP Route',
        'title'       => 'Canada Super 30 Package',
        'subtitle'    => 'PAL & 3-Yr PGWP Pathway',
        'tagline'     => 'Target top Designated Learning Institutions (University of Toronto, UBC & more) with Provincial Attestation Letter (PAL) checks and 3-year PGWP clarity.',
        'deliverables'=> [
            'DLI university & co-op programme shortlisting aligned to PR/PGWP goals',
            'PAL requirement verification & complete application submission',
            'GIC setup, Statement of Purpose for Study Permit & financial audit',
            'End-to-end Canadian Study Permit filing support',
        ],
    ],
    [
        'id'          => 'super-australia',
        'category'    => 'country',
        'badge'       => 'Top-Ranked & Scholarships',
        'title'       => 'Australia & NZ Super 30 Package',
        'subtitle'    => 'Australia & New Zealand Premier',
        'tagline'     => 'Direct admissions to leading Australian & New Zealand institutions (UTS, AUT & more) with Genuine Student (GS) audit, scholarship applications & priority visa filing.',
        'deliverables'=> [
            'University & course mapping across Australia & New Zealand',
            'Genuine Student (GS) statement review & financial capacity audit',
            'CoE issuance tracking, OSHC & merit scholarship applications',
            'Subclass 500 / NZ Student Visa filing & post-study work guidance',
        ],
    ],
    [
        'id'          => 'super-ireland',
        'category'    => 'country',
        'badge'       => 'European Tech Capital',
        'title'       => 'Ireland Super 30 Package',
        'subtitle'    => 'European Tech & Pharma Hub',
        'tagline'     => 'Study in Europe’s fastest-growing tech & pharma hub (Trinity College Dublin, UCD, UCC) with 2-year Stamp 1G stay-back work visa guidance.',
        'deliverables'=> [
            'Shortlisting across Trinity College Dublin, UCD, UCC & top Irish institutes',
            'Tailored SOPs aligned to Ireland’s Critical Skills occupation sectors',
            'Scholarship applications & education loan documentation checklist',
            'Irish Study Visa filing & Stamp 1G post-study transition guide',
        ],
    ],
    [
        'id'          => 'super-europe',
        'category'    => 'country',
        'badge'       => 'France · NL · Sweden',
        'title'       => 'Continental Europe Super 30',
        'subtitle'    => 'France, Netherlands & Sweden',
        'tagline'     => 'Targeted admissions to Europe’s elite business & engineering schools — HEC Paris, INSEAD, ESSEC, TU Delft, KTH Royal, Uppsala & Chalmers.',
        'deliverables'=> [
            'English-taught Bachelor’s, Master’s & Grande École shortlisting',
            'Campus France, Studielink & UniversityAdmissions.se portal support',
            'Motivation letters, academic CV & European scholarship applications',
            'Schengen / National Long-Stay Student Visa & housing guidance',
        ],
    ],
    [
        'id'          => 'super-mbbs',
        'category'    => 'flagship',
        'badge'       => 'Globally Accredited',
        'title'       => 'Super 30 MBBS Abroad Package',
        'subtitle'    => 'International Clinical Degree Suite',
        'tagline'     => 'Strictly accredited 6-year English-medium medical degrees with extensive hospital clinical rotations, NMC guideline compliance & zero capitation donation.',
        'deliverables'=> [
            'NMC & WHO-listed university verification and transparent fee breakdown',
            'Admission letter, invitation letter & apostille documentation support',
            'Hostel assurance, Indian mess options & airport pickup coordination',
            'FMGE / NEXT exam readiness roadmap from Year 1',
        ],
    ],
    [
        'id'          => 'portfolio-building',
        'category'    => 'flagship',
        'badge'       => 'Profile Spike Accelerator',
        'title'       => 'Profile Building & Research Package',
        'subtitle'    => 'Candidate Profile Spike Accelerator',
        'tagline'     => 'Build an extraordinary academic, research, and extracurricular portfolio 6–24 months ahead of applications to unlock top admits and merit scholarships.',
        'deliverables'=> [
            '5-Dimensional Career Clarity + long-term academic profile audit',
            'Research paper, capstone project, internship & competition guidance',
            'Leadership narrative & personal brand positioning for admissions committees',
            'Quarterly milestone reviews with your Certified Career Counsellor',
        ],
    ],
];

$processSteps = [
    [
        'num'   => '01',
        'title' => 'Certified Counselling & Shortlisting',
        'desc'  => 'Start with our 5-Dimensional Scientific Career Assessment and a 1-on-1 strategy session with Anandhi Iyer (CCA & CCCIS) to match your strengths, budget, and career outcomes to the right countries and universities.',
    ],
    [
        'num'   => '02',
        'title' => 'Applications, IELTS & Scholarships',
        'desc'  => 'Craft compelling SOPs and LORs, prepare for IELTS 8.5+ band targets, submit error-free applications across global portals, and position your profile for maximum merit scholarships.',
    ],
    [
        'num'   => '03',
        'title' => 'Visa, Accommodation & Departure',
        'desc'  => 'Navigate financial documentation, mock visa interviews, student accommodation, education loans, and flight planning — ensuring a confident, stress-free transition to your campus.',
    ],
];

$supportServices = [
    [
        'icon'  => 'ielts',
        'title' => 'IELTS 8.5+ Band Prep',
        'desc'  => 'Structured diagnostic tests, personalised writing & speaking feedback, and exam-day strategies to hit your target band score.',
    ],
    [
        'icon'  => 'hostel',
        'title' => 'Student Accommodation',
        'desc'  => 'Verified on-campus residences and safe, student-friendly housing close to your university before you fly.',
    ],
    [
        'icon'  => 'loan',
        'title' => 'Scholarships & Loans',
        'desc'  => 'Merit scholarship discovery, essay positioning, and transparent guidance on collateral & non-collateral education loans.',
    ],
    [
        'icon'  => 'flight',
        'title' => 'Visa & Pre-Departure',
        'desc'  => 'Mock visa interviews, forex & travel insurance checklists, student flight deals, and pre-departure orientation.',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
  <!-- Section 1: Global Studies Hero -->
  <section class="gs-hero-section">
    <div class="gs-hero-card">
      <div class="gs-hero-inner">
        <div class="site-header-spacer" aria-hidden="true"></div>

        <div class="container-fluid rts-container gs-hero-body">
          <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
              <div class="gs-eyebrow">
                <span class="gs-eyebrow-dot" aria-hidden="true"></span>
                <span>One Integrated Platform for Admissions Globally</span>
              </div>
              <h1 class="gs-hero-title">
                <span>Global Admissions.</span>
                <span class="gs-hero-title-accent">22+ Countries. One Clear Pathway.</span>
              </h1>
              <p class="gs-hero-subtitle">
                Road To Success (RTS) gives students and working professionals a single structured pathway to apply across
                <strong>22+ countries</strong>, India&rsquo;s top international branch campuses, and flexible online degree
                programmes &mdash; backed by Certified Career Counselling from start to visa.
              </p>

              <div class="gs-hero-actions d-flex flex-wrap align-items-center gap-3">
                <a href="#gs-packages" class="rts-btn btn-dark">
                  <span>Explore Study Packages</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                  </svg>
                </a>
                <a href="book-appointment.php?track=abroad" class="rts-btn btn-outline-white">
                  Book Appointment
                </a>
                <button type="button" class="gs-text-cta" data-open-modal="ielts">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" /><polygon points="10 8 16 12 10 16 10 8" fill="currentColor" stroke="none" />
                  </svg>
                  <span>Book Free IELTS Demo</span>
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

  <!-- Section 2: Three Admission Pathways -->
  <section class="gs-pathways-section" id="gs-pathways">
    <div class="container-fluid rts-container">
      <div class="gs-section-head">
        <div>
          <span class="gs-section-kicker">Admission Pathways</span>
          <h2 class="section-heading mb-2">Three Ways to Earn a Global Degree</h2>
          <p class="gs-section-sub mb-0">
            Whether you plan to fly abroad, study at an international branch campus in India, or pursue a globally accredited online degree while working &mdash; we guide every step.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($pathways as $pw): ?>
          <div class="col-12 col-lg-4">
            <article class="gs-pathway-card h-100">
              <div class="gs-pathway-top">
                <span class="gs-pathway-tag"><?= htmlspecialchars($pw['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gs-pathway-intake"><?= htmlspecialchars($pw['meta'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <h3 class="gs-pathway-title"><?= htmlspecialchars($pw['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-pathway-desc"><?= htmlspecialchars($pw['desc'], ENT_QUOTES, 'UTF-8') ?></p>

              <ul class="gs-pathway-list list-unstyled">
                <?php foreach ($pw['highlights'] as $hl): ?>
                  <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                    <span><?= htmlspecialchars($hl, ENT_QUOTES, 'UTF-8') ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>

              <div class="gs-pathway-samples">
                <span class="gs-samples-label">Popular Programmes</span>
                <div class="gs-samples-row">
                  <?php foreach ($pw['samples'] as $sp): ?>
                    <span class="gs-sample-chip"><?= htmlspecialchars($sp, ENT_QUOTES, 'UTF-8') ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <a href="<?= htmlspecialchars($pw['cta_href'], ENT_QUOTES, 'UTF-8') ?>" class="rts-btn btn-dark w-100 mt-auto">
                <span><?= htmlspecialchars($pw['cta_label'], ENT_QUOTES, 'UTF-8') ?></span>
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

  <!-- Section 3: Destination & Flagship Packages -->
  <section class="gs-packages-section" id="gs-packages">
    <div class="container-fluid rts-container">
      <div class="gs-packages-head">
        <div>
          <span class="gs-section-kicker">Structured Admissions Plans</span>
          <h2 class="section-heading mb-2">
            A package for every destination <span class="gs-heading-accent">and every plan.</span>
          </h2>
          <p class="gs-section-sub mb-0">
            Choose a country-focused admissions suite or a specialised flagship mentorship plan tailored to your target intake.
          </p>
        </div>

        <div class="gs-filter-tabs" role="tablist" aria-label="Filter global study packages">
          <button type="button" class="gs-filter-btn is-active" data-gs-filter="all" role="tab" aria-selected="true">All Plans (<?= count($packages) ?>)</button>
          <button type="button" class="gs-filter-btn" data-gs-filter="country" role="tab" aria-selected="false">Country Specific</button>
          <button type="button" class="gs-filter-btn" data-gs-filter="flagship" role="tab" aria-selected="false">Flagship &amp; Specialised</button>
        </div>
      </div>

      <div class="row g-4" id="gsPackagesGrid">
        <?php foreach ($packages as $pkg): ?>
          <div class="col-12 col-md-6 col-xl-4 gs-pkg-col" data-gs-category="<?= htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8') ?>" data-gs-pkg-id="<?= htmlspecialchars($pkg['id'], ENT_QUOTES, 'UTF-8') ?>">
            <article class="gs-pkg-card h-100">
              <div class="gs-pkg-head">
                <span class="gs-pkg-badge"><?= htmlspecialchars($pkg['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gs-pkg-type"><?= $pkg['category'] === 'flagship' ? 'Flagship' : 'Country Suite' ?></span>
              </div>
              <h3 class="gs-pkg-title"><?= htmlspecialchars($pkg['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-pkg-subtitle"><?= htmlspecialchars($pkg['subtitle'], ENT_QUOTES, 'UTF-8') ?></p>
              <p class="gs-pkg-tagline"><?= htmlspecialchars($pkg['tagline'], ENT_QUOTES, 'UTF-8') ?></p>

              <div class="gs-pkg-actions mt-auto">
                <button
                  type="button"
                  class="gs-pkg-detail-btn"
                  data-pkg-modal-title="<?= htmlspecialchars($pkg['title'], ENT_QUOTES, 'UTF-8') ?>"
                  data-pkg-modal-sub="<?= htmlspecialchars($pkg['subtitle'], ENT_QUOTES, 'UTF-8') ?>"
                  data-pkg-modal-badge="<?= htmlspecialchars($pkg['badge'], ENT_QUOTES, 'UTF-8') ?>"
                  data-pkg-modal-desc="<?= htmlspecialchars($pkg['tagline'], ENT_QUOTES, 'UTF-8') ?>"
                  data-pkg-modal-items="<?= htmlspecialchars(json_encode($pkg['deliverables']), ENT_QUOTES, 'UTF-8') ?>"
                >
                  <span>View What&rsquo;s Included</span>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                  </svg>
                </button>
                <a href="book-appointment.php?track=abroad" class="gs-pkg-book-link">Enquire &rarr;</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Section 4: How Global Admissions Works (3-Step Dark Forest Band) -->
  <section class="gs-process-section" id="gs-how-it-works">
    <div class="container-fluid rts-container">
      <div class="gs-process-head">
        <div>
          <span class="gs-process-kicker">Step-by-Step Clarity</span>
          <h2 class="gs-process-title mb-2">How Global Admissions Works</h2>
          <p class="gs-process-sub mb-0">
            From your first career clarity conversation to landing on campus &mdash; a structured, transparent 3-stage process with zero guesswork.
          </p>
        </div>
        <a href="book-appointment.php?track=abroad" class="rts-btn btn-white">
          Start Your Journey
        </a>
      </div>

      <div class="row g-4">
        <?php foreach ($processSteps as $step): ?>
          <div class="col-12 col-lg-4">
            <article class="gs-step-card h-100">
              <span class="gs-step-num"><?= htmlspecialchars($step['num'], ENT_QUOTES, 'UTF-8') ?></span>
              <h3 class="gs-step-title"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-step-desc mb-0"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Section 5: Student Support & IELTS Masterclass -->
  <section class="gs-support-section" id="gs-support">
    <div class="container-fluid rts-container">
      <div class="gs-section-head">
        <div>
          <span class="gs-section-kicker">Beyond the Offer Letter</span>
          <h2 class="section-heading mb-2">Complete Pre-Departure &amp; Test Prep Support</h2>
          <p class="gs-section-sub mb-0">
            Everything you need around your admission &mdash; IELTS preparation, verified housing, scholarship &amp; loan planning, and travel readiness.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($supportServices as $svc): ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="gs-support-card h-100">
              <div class="gs-support-icon" aria-hidden="true">
                <?php if ($svc['icon'] === 'ielts'): ?>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    <path d="M9 7h6" /><path d="M9 11h6" />
                  </svg>
                <?php elseif ($svc['icon'] === 'hostel'): ?>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18" />
                    <path d="M5 21V7l7-4 7 4v14" />
                    <path d="M9 21v-6h6v6" />
                  </svg>
                <?php elseif ($svc['icon'] === 'loan'): ?>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9.5" />
                    <path d="M15 9.5c0-1.4-1.3-2.5-3-2.5s-3 1.1-3 2.5 1.3 2 3 2.5 3 1.1 3 2.5-1.3 2.5-3 2.5-3-1.1-3-2.5" />
                    <path d="M12 5.5v13" />
                  </svg>
                <?php else: ?>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
                  </svg>
                <?php endif; ?>
              </div>
              <h3 class="gs-support-title"><?= htmlspecialchars($svc['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="gs-support-desc mb-0"><?= htmlspecialchars($svc['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- IELTS Live Demo Banner -->
      <div class="gs-ielts-banner mt-5">
        <div class="gs-ielts-copy">
          <span class="gs-ielts-tag">IELTS 8.5+ Band Masterclass</span>
          <h3 class="gs-ielts-title mb-2">Aiming for Band 7.5&ndash;8.5+? Start with a Free Diagnostic Demo.</h3>
          <p class="gs-ielts-desc mb-0">
            Get a personalised score roadmap across Listening, Reading, Writing, and Speaking tailored to your university&rsquo;s exact admission requirement.
          </p>
        </div>
        <div class="gs-ielts-cta">
          <a href="book-appointment.php?track=ielts" class="rts-btn btn-white">
            Book Free IELTS Demo
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 6: Meet Your Global Studies Counsellor -->
  <section class="gs-counsellor-section" id="gs-counsellor">
    <div class="container-fluid rts-container">
      <div class="gs-counsellor-card">
        <div class="row g-4 g-lg-5 align-items-center">
          <div class="col-12 col-lg-4">
            <div class="gs-counsellor-profile-box">
              <div class="gs-counsellor-photo">
                <img src="assets/images/anandhi-iyer.png" alt="Anandhi Iyer — Founder &amp; Certified Career Counsellor of International Studies" loading="lazy">
              </div>
              <div class="gs-counsellor-identity">
                <h2 class="gs-counsellor-name mb-1">Anandhi Iyer</h2>
                <p class="gs-counsellor-role mb-0">Founder &amp; Lead Counsellor</p>
              </div>
              <div class="gs-counsellor-facts">
                <div class="gs-fact-item">
                  <strong>20+ Years</strong>
                  <span>Mentoring Experience</span>
                </div>
                <div class="gs-fact-item">
                  <strong>22+ Countries</strong>
                  <span>Global Admissions</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-8">
            <span class="gs-section-kicker">Your Global Education Mentor</span>
            <h3 class="gs-counsellor-headline mb-3">Certified Career Analyst (CCA) &amp; Certified Career Counsellor of International Studies (CCCIS)</h3>
            <p class="gs-counsellor-bio mb-4">
              With over two decades of mentoring students and working professionals across India and 22+ international destinations, Anandhi combines scientific 5-dimensional career clarity with honest, ethical overseas admissions counselling &mdash; ensuring every university choice aligns with long-term career growth, not commissions.
            </p>
            <div class="gs-counsellor-footer">
              <div class="gs-cert-badges">
                <img src="assets/images/certifications/cca.png" alt="Certified Career Analyst (CCA)" loading="lazy">
                <img src="assets/images/certifications/cccis-1.png" alt="Certified Career Counsellor of International Studies (CCCIS)" loading="lazy">
              </div>
              <a href="book-appointment.php?track=abroad" class="rts-btn btn-dark">
                Book 1-on-1 Session
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- Package Details Modal -->
<div class="modal fade" id="gsPackageModal" tabindex="-1" aria-labelledby="gsPkgModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content gs-pkg-modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <span class="gs-pkg-badge mb-2 d-inline-block" id="gsPkgModalBadge">Package</span>
          <h3 class="gs-pkg-modal-title mb-1" id="gsPkgModalTitle">Package Title</h3>
          <p class="gs-pkg-modal-sub mb-0" id="gsPkgModalSub">Subtitle</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <p class="gs-pkg-modal-desc" id="gsPkgModalDesc"></p>
        <h4 class="gs-pkg-modal-list-title">What&rsquo;s Included in This Plan</h4>
        <ul class="gs-pkg-modal-list list-unstyled mb-4" id="gsPkgModalList"></ul>
        <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between pt-3 border-top">
          <span class="gs-pkg-modal-note">Personalised 1-on-1 guidance with CCA &amp; CCCIS Counsellor Anandhi Iyer</span>
          <a href="book-appointment.php?track=abroad" class="rts-btn btn-dark">
            Book Consultation for This Plan
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Filter tabs for packages
  const filterBtns = document.querySelectorAll('.gs-filter-btn');
  const pkgCols = document.querySelectorAll('.gs-pkg-col');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = btn.getAttribute('data-gs-filter');
      filterBtns.forEach(function (b) {
        b.classList.remove('is-active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-selected', 'true');

      pkgCols.forEach(function (col) {
        const cat = col.getAttribute('data-gs-category');
        col.style.display = (target === 'all' || cat === target) ? '' : 'none';
      });
    });
  });

  // Package details modal
  const pkgModalEl = document.getElementById('gsPackageModal');
  if (pkgModalEl && typeof bootstrap !== 'undefined') {
    const pkgModal = new bootstrap.Modal(pkgModalEl);
    const titleEl = document.getElementById('gsPkgModalTitle');
    const subEl = document.getElementById('gsPkgModalSub');
    const badgeEl = document.getElementById('gsPkgModalBadge');
    const descEl = document.getElementById('gsPkgModalDesc');
    const listEl = document.getElementById('gsPkgModalList');

    document.querySelectorAll('.gs-pkg-detail-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        titleEl.textContent = btn.getAttribute('data-pkg-modal-title') || '';
        subEl.textContent = btn.getAttribute('data-pkg-modal-sub') || '';
        badgeEl.textContent = btn.getAttribute('data-pkg-modal-badge') || '';
        descEl.textContent = btn.getAttribute('data-pkg-modal-desc') || '';

        let items = [];
        try { items = JSON.parse(btn.getAttribute('data-pkg-modal-items') || '[]'); } catch (e) {}
        listEl.innerHTML = items.map(function (item) {
          return '<li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#074435" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg><span>' + item + '</span></li>';
        }).join('');

        pkgModal.show();
      });
    });
  }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
