<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'home';
$pageTitle = 'Road To Success (RTS) — Scientific Career Assessment & Personalised Career Mapping';
$pageDescription = 'Road to Success (RTS) — Education & Career Services. Every Dream Begins with a Vision. Every Success with the Right Guidance. Scientific Career Assessment & Personalised Career Mapping.';

$universities = [
    ['name' => 'University of Oxford',                'country' => 'United Kingdom', 'code' => 'UK', 'logo' => 'assets/images/universities/oxford.svg'],
    ['name' => 'Johns Hopkins University',            'country' => 'United States',  'code' => 'US', 'logo' => 'assets/images/universities/johns-hopkins.svg'],
    ['name' => 'University of Toronto',               'country' => 'Canada',         'code' => 'CA', 'logo' => 'assets/images/universities/toronto.svg'],
    ['name' => 'Imperial College London',             'country' => 'United Kingdom', 'code' => 'UK', 'logo' => 'assets/images/universities/imperial.png'],
    ['name' => 'Technical University of Munich',      'country' => 'Germany',        'code' => 'DE', 'logo' => 'assets/images/universities/tum.svg'],
    ['name' => 'HEC Paris',                           'country' => 'France',         'code' => 'FR', 'logo' => 'assets/images/universities/hec-paris.svg'],
    ['name' => 'University of Michigan',              'country' => 'United States',  'code' => 'US', 'logo' => 'assets/images/universities/michigan.svg'],
    ['name' => 'University of Technology Sydney',     'country' => 'Australia',      'code' => 'AU', 'logo' => 'assets/images/universities/uts.svg'],
    ['name' => 'Trinity College Dublin',              'country' => 'Ireland',        'code' => 'IE', 'logo' => 'assets/images/universities/trinity-dublin.svg'],
    ['name' => 'TU Delft',                            'country' => 'Netherlands',    'code' => 'NL', 'logo' => 'assets/images/universities/tu-delft.svg'],
    ['name' => 'KTH Royal Institute of Technology',   'country' => 'Sweden',         'code' => 'SE', 'logo' => 'assets/images/universities/kth.svg'],
    ['name' => 'University of British Columbia',      'country' => 'Canada',         'code' => 'CA', 'logo' => 'assets/images/universities/ubc.svg'],
    ['name' => 'Auckland University of Technology',   'country' => 'New Zealand',    'code' => 'NZ', 'logo' => 'assets/images/universities/aut.svg'],
    ['name' => 'London School of Economics (LSE)',    'country' => 'United Kingdom', 'code' => 'UK', 'logo' => 'assets/images/universities/lse.svg'],
    ['name' => 'Arizona State University',            'country' => 'United States',  'code' => 'US', 'logo' => 'assets/images/universities/asu.svg'],
    ['name' => 'INSEAD',                              'country' => 'France',         'code' => 'FR', 'logo' => 'assets/images/universities/insead.svg'],
];

$aboutCards = [
    [
        'icon'  => 'target',
        'title' => 'Scientific Career Assessment & Personalised Career Mapping',
        'desc'  => 'Data-backed scientific career assessment that aligns your strengths, aptitude, and long-term ambitions.',
    ],
    [
        'icon'  => 'compass',
        'title' => 'Direction, Not Just Courses',
        'desc'  => 'We understand you first, then help you evaluate suitable academic and career pathways.',
    ],
    [
        'icon'  => 'globe',
        'title' => 'Indian & Global Admissions',
        'desc'  => 'Structured shortlisting for top universities in India, UK, USA, Canada, Australia, and Europe.',
    ],
    [
        'icon'  => 'visa',
        'title' => 'End-to-End Application & Visa Support',
        'desc'  => 'Personalised SOP guidance, scholarship strategy, and step-by-step visa mentorship.',
    ],
];

$studentReasons = [
    [
        'title' => 'Career Clarity',
        'desc'  => 'Discover interests, aptitude and strengths to make informed career choices.',
    ],
    [
        'title' => 'Right Academic Choices',
        'desc'  => 'Choose the right subjects, streams, courses and colleges for your future.',
    ],
    [
        'title' => 'Global Education Opportunities',
        'desc'  => 'Explore international universities and suitable study destinations.',
    ],
    [
        'title' => 'Admission & Application Support',
        'desc'  => 'Get guidance through university applications and admission processes.',
    ],
    [
        'title' => 'Personalised Student Guidance',
        'desc'  => 'Make important education and career decisions with clarity and confidence.',
    ],
];

$rtsDifferent = [
    [
        'title' => 'Personalised Approach',
        'desc'  => 'Every student is unique. Our guidance considers individual interests, abilities and aspirations.',
    ],
    [
        'title' => 'Beyond Just Admissions',
        'desc'  => 'We guide students from career discovery to higher education and future opportunities.',
    ],
    [
        'title' => 'India & Global Pathways',
        'desc'  => 'Explore educational opportunities locally and internationally with informed guidance.',
    ],
    [
        'title' => 'End-to-End Support',
        'desc'  => 'From university selection and applications to visa guidance and pre-departure support.',
    ],
    [
        'title' => 'A Long-Term Guidance Partner',
        'desc'  => 'Support for students at every important academic and career transition.',
    ],
];

$defaultServices = [
    [
        'title'       => 'Scientific Career Assessment & Personalised Career Mapping',
        'description' => 'Discover your strengths, interests and aptitude. Make informed choices about subjects, courses and careers.',
        'icon_path'   => 'assets/icons/target-bullseye.svg',
        'cta_label'   => 'Know More',
        'cta_type'    => 'assessment',
    ],
    [
        'title'       => 'Overseas Education Counselling',
        'description' => 'Explore global universities, choose the right course and country, and receive end-to-end admission guidance.',
        'icon_path'   => 'assets/icons/job-share-dark.svg',
        'cta_label'   => 'Know More',
        'cta_type'    => 'study-abroad',
    ],
    [
        'title'       => 'IELTS Training',
        'description' => 'Build your English proficiency with structured IELTS preparation, expert guidance and practice sessions.',
        'icon_path'   => 'assets/icons/puzzle.svg',
        'cta_label'   => 'Know More',
        'cta_type'    => 'ielts',
    ],
    [
        'title'       => 'College & Higher Education Guidance',
        'description' => 'Navigate undergraduate and higher education choices with clarity, confidence and personalised support.',
        'icon_path'   => 'assets/icons/target-bullseye.svg',
        'cta_label'   => 'Know More',
        'cta_type'    => 'counselling',
    ],
    [
        'title'       => 'Professional Development',
        'description' => 'Enhance your skills and career prospects through flexible online learning opportunities for working professionals.',
        'icon_path'   => 'assets/icons/job-share-dark.svg',
        'cta_label'   => 'Know More',
        'cta_type'    => 'professionals',
    ],
    [
        'title'       => 'Online Degrees',
        'description' => 'Explore flexible UGC-entitled online UG, PG, and MBA degree programmes from top-ranked colleges in India and abroad for working professionals—matched to your career goals and schedule.',
        'icon_path'   => 'assets/icons/puzzle.svg',
        'cta_label'   => 'Explore Online Degrees',
        'cta_type'    => 'online-degrees',
    ],
];
$services = dbFetchAllOrFallback(
    'SELECT title, description, icon_path, cta_label, cta_type FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC LIMIT 6',
    [],
    $defaultServices
);

$signatureMetrics = [
    ['value' => '5',   'title' => 'Assessment Dimensions', 'sub' => 'For school students'],
    ['value' => '15',  'title' => 'Year Career Roadmap',   'sub' => 'Long-term career planning'],
    ['value' => '1:1', 'title' => 'Personal Counselling',  'sub' => 'Individual guidance'],
    ['value' => 'EQ+', 'title' => 'Graduate Assessment',   'sub' => 'Including Emotional Quotient'],
];

$schoolProgramItems = [
    [
        'title' => 'Scientific Career Assessment',
        'desc'  => 'Assess five key dimensions: Personality, Career Interests, Career Motivators, Learning Styles, and Skills & Abilities.',
    ],
    [
        'title' => '15-Year Career Roadmap',
        'desc'  => "A structured long-term career plan aligned with the student's strengths, interests and aspirations.",
    ],
    [
        'title' => 'Comprehensive Assessment Report',
        'desc'  => 'Detailed insights into individual potential, suitable career options and recommended pathways.',
    ],
    [
        'title' => 'One-to-One Career Counselling',
        'desc'  => 'Personalised counselling with a Certified Career Analyst to interpret results and guide academic decisions.',
    ],
    [
        'title' => 'Subject & Stream Selection',
        'desc'  => 'Make informed choices about subjects, streams, higher education and future career possibilities.',
    ],
];

$graduateProgramItems = [
    [
        'title' => 'Advanced Scientific Career Assessment',
        'desc'  => 'Evaluate personality, interests, motivators, learning styles, skills and abilities, along with Emotional Quotient (EQ).',
    ],
    [
        'title' => 'Course & College Selection',
        'desc'  => 'Identify suitable courses, universities and colleges based on individual profiles and aspirations.',
    ],
    [
        'title' => 'Course-Specific Career Mapping',
        'desc'  => 'Understand career opportunities, specialisations and possible career paths associated with different courses.',
    ],
    [
        'title' => 'Detailed Assessment & Career Report',
        'desc'  => 'Gain insights into strengths, emotional intelligence, career suitability and recommended development areas.',
    ],
    [
        'title' => 'Expert One-to-One Counselling',
        'desc'  => 'Discuss assessment findings and receive personalised guidance from a Certified Career Analyst.',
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
$testimonials = dbFetchAllOrFallback(
    "SELECT client_name, client_role, company_or_university, rating, quote FROM testimonials WHERE status = 'published' ORDER BY display_order ASC, id ASC LIMIT 6",
    [],
    $defaultTestimonials
);

$defaultFaqs = [
    [
        'question'        => 'What is included in Scientific Career Assessment & Personalised Career Mapping?',
        'answer'          => 'Our 5-dimensional scientific career assessment evaluates your interests, aptitude, personality, and work values—paired with a 22+ page career report and one-on-one personalised counselling to map out the best academic and career pathways.',
        'is_open_default' => 0,
    ],
    [
        'question'        => 'How do international students get admitted to top global universities?',
        'answer'          => 'Successful global admissions combine the right course-country fit, strategic university shortlisting, compelling SOPs, scholarship planning, and timely visa preparation. At RTS, we guide you end-to-end across the UK, USA, Canada, Australia, Europe, and more.',
        'is_open_default' => 1,
    ],
    [
        'question'        => 'Who can benefit from Road to Success (RTS) counselling?',
        'answer'          => 'High school students (Grades 8–12), college undergraduates, recent graduates, and working professionals looking for clarity, higher education planning, or career transitions.',
        'is_open_default' => 0,
    ],
    [
        'question'        => 'Do you support both Indian and overseas university admissions?',
        'answer'          => 'Yes. From stream and degree selection in India to international Master’s and undergraduate admissions across the UK, USA, Canada, Australia, Europe, Singapore, and New Zealand.',
        'is_open_default' => 0,
    ],
    [
        'question'        => 'How do I book a study-abroad or career counselling session?',
        'answer'          => 'Click any "Book Appointment" or "Request a Call Back" button on this page to submit an enquiry, or call us directly at +91 9633566773.',
        'is_open_default' => 0,
    ],
];
$faqs = dbFetchAllOrFallback(
    'SELECT question, answer, is_open_default FROM faqs WHERE is_active = 1 ORDER BY display_order ASC, id ASC',
    [],
    $defaultFaqs
);

$defaultInsights = array_fill(0, 4, [
    'featured_image' => 'assets/images/insight-card.png',
    'published_at'   => '2026-11-17',
    'author'         => 'Mishika Khandelwal',
    'title'          => 'Federal Court Strikes Down the F-1 Duration of Status.',
    'excerpt'        => 'On November 16, 2026, a federal judge in Boston struck down the rule that wou..',
]);
$insights = dbFetchAllOrFallback(
    "SELECT title, excerpt, author, featured_image, published_at FROM blogs WHERE status = 'published' ORDER BY is_featured DESC, published_at DESC, id ASC LIMIT 4",
    [],
    $defaultInsights
);

$homeHero = getPageContent('home', 'hero', [
    'eyebrow'   => 'ROAD TO SUCCESS | EDUCATION & CAREER SERVICES',
    'title'     => 'Every Dream Begins with a Vision. Every Success with the Right Guidance.',
    'subtitle'  => 'Discover Your Potential. Shape Your Future.',
    'body'      => 'Your journey to a brighter future starts here. Explore expert services across career assessment, overseas education, IELTS preparation, Indian university admissions, flexible online degrees and much more — all under one roof.',
    'cta_label' => 'Book Appointment',
]);
$homeAbout = getPageContent('home', 'about', [
    'title'    => 'So, What is Road to Success?',
    'subtitle' => 'Road to Success (RTS) is an education and career guidance service built on one belief: the right education and career decision can transform a person’s future. With so many choices in India and overseas, we bring personalised guidance, so you decide with clarity, not confusion.',
    'body'     => 'Through our 5-Dimensional Scientific Career Assessment & Personalised Career Mapping, Counselling for higher education with end-to-end admission support, we help students and professionals identify their strengths and choose suitable academic and career pathways with confidence.',
]);
$homeHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$homeHero['title']))));

include __DIR__ . '/includes/header.php';
?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
  <!-- Section 1: Hero -->
  <section class="hero-section" id="home" data-node-id="68:518">
    <div class="hero-card" data-node-id="68:519">
      <div class="hero-inner">
        <div class="site-header-spacer" aria-hidden="true"></div>

        <div class="hero-content" data-node-id="68:532">
          <div class="hero-text-col" data-node-id="68:533">
            <div class="hero-copy" data-node-id="68:534">
              
              <h1 class="hero-title" data-node-id="68:537">
                <?php foreach ($homeHeroLines as $line): ?>
                  <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
                <?php endforeach; ?>
              </h1>
              <p class="hero-lead mb-0">
                <?= htmlspecialchars($homeHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
              </p>
              <p class="hero-subtitle mb-0" data-node-id="68:538">
                <?= htmlspecialchars($homeHero['body'] ?? 'Your journey to a brighter future starts here. Explore expert services across career assessment, overseas education, IELTS preparation, Indian university admissions, flexible online degrees and much more — all under one roof.', ENT_QUOTES, 'UTF-8') ?>
              </p>
              <p class="hero-closing mb-0">
                Whatever your aspirations, we&rsquo;re here to turn possibilities into opportunities.
              </p>
            </div>
            <div class="hero-actions d-flex flex-wrap align-items-center gap-3" data-node-id="68:539">
              <a href="book-appointment.php" class="rts-btn btn-dark" data-node-id="68:540">
                <?= htmlspecialchars($homeHero['cta_label'], ENT_QUOTES, 'UTF-8') ?>
              </a>
              <button type="button" class="rts-btn btn-outline-white" data-open-modal="callback" data-node-id="68:542">
                Request a Call Back
              </button>
            </div>
          </div>

          <div class="hero-media-col" data-node-id="68:544">
            <img src="assets/images/hero-graduates.png?v=2" alt="Smiling graduates giving thumbs up" width="626" height="603">
          </div>
        </div>
      </div>

      <!-- Layered Organic Wave Divider (Seamless Slow Motion) -->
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

  <!-- Section 2: Global Universities Continuous Marquee -->
  <section class="global-uni-section" id="universities" data-node-id="68:546">
    <div class="container-fluid rts-container">
      <div class="global-uni-header" data-node-id="68:547">
        <span class="uni-eyebrow-pill">Road to Success &middot; Global Education</span>
        <h2 class="uni-heading" data-node-id="68:548">
          <span>Global Opportunities.</span>
          <span>Limitless Possibilities.</span>
        </h2>
        <p class="uni-subtitle mb-0">
          Students placed in Top Ranked Colleges and Universities across the globe.
        </p>
        <p class="uni-highlight mb-0">You can be next!</p>
        <div class="uni-divider-bar" aria-hidden="true"></div>
        <p class="uni-explore-label mb-4">Explore Leading Global Universities</p>
      </div>
    </div>

    <div class="uni-marquee" data-node-id="68:549" aria-label="Leading global universities">
      <div class="uni-track">
        <?php for ($set = 0; $set < 2; $set++): ?>
          <div class="uni-group"<?= $set === 1 ? ' aria-hidden="true"' : '' ?>>
            <?php foreach ($universities as $uni): ?>
              <article class="uni-card">
                <div class="uni-logo-box">
                  <img
                    src="<?= htmlspecialchars($uni['logo'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($uni['name'], ENT_QUOTES, 'UTF-8') ?>"
                    loading="lazy"
                  >
                </div>
                <div class="uni-card-info">
                  <h3 class="uni-card-name mb-0"><?= htmlspecialchars($uni['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p class="uni-card-country mb-0">
                    <span><?= htmlspecialchars($uni['country'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="uni-country-code"><?= htmlspecialchars($uni['code'], ENT_QUOTES, 'UTF-8') ?></span>
                  </p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <div class="container-fluid rts-container">
      <p class="uni-cta-hint mb-0">
        Illustrative university selection &middot; <a href="book-appointment.php?track=abroad" class="uni-cta-link">Explore study-abroad pathways &rarr;</a>
      </p>
    </div>
  </section>

  <!-- Section 2B: So, What is Road to Success? -->
  <section class="about-section" id="about" data-node-id="68:586">
    <div class="container-fluid rts-container about-inner" data-node-id="68:587">
      <div class="row gy-4 align-items-lg-center" data-node-id="68:588">
        <div class="col-12 col-lg-6" data-node-id="68:589">
          <h2 class="section-heading" data-node-id="68:590">
            <span>Let's Break The Ice,</span>
            <span>Shall We?</span>
          </h2>
          <figure class="about-story-media mb-0">
            <div class="about-story-img-wrap">
              <img
                src="assets/images/about-counselling.jpg?v=2"
                alt="One-to-one career and study-abroad counselling session at Road to Success (RTS)"
                loading="lazy"
              >
            </div>
          </figure>
        </div>
        <div class="col-12 col-lg-6 about-desc-col" data-node-id="68:591">
          <p data-node-id="68:592">
            <?= htmlspecialchars($homeAbout['subtitle'], ENT_QUOTES, 'UTF-8') ?>
          </p>
          <p data-node-id="68:593">
            <?= htmlspecialchars($homeAbout['body'], ENT_QUOTES, 'UTF-8') ?>
          </p>
          <div class="about-highlights">
            <div class="about-highlight-item">
              <span class="about-highlight-val">20+ Years</span>
              <span class="about-highlight-lbl">Counselling Experience</span>
            </div>
            <div class="about-highlight-item">
              <span class="about-highlight-val">5-Dimensional</span>
              <span class="about-highlight-lbl">Scientific Assessment</span>
            </div>
            <div class="about-highlight-item">
              <span class="about-highlight-val">12+ Countries</span>
              <span class="about-highlight-lbl">India &amp; Global Admissions</span>
            </div>
          </div>
          <a href="about.php" class="about-link" data-node-id="68:594">
            <span>About us</span>
            <img src="assets/icons/arrow-right-dark.svg" alt="" width="20" height="20" aria-hidden="true">
          </a>
        </div>
      </div>

      <div class="row g-4" data-node-id="68:598">
        <?php foreach ($aboutCards as $card): ?>
          <div class="col-12 col-sm-6 col-xl-3">
            <article class="feature-card h-100">
              <div class="icon-box-60" aria-hidden="true">
                <?php if ($card['icon'] === 'target'): ?>
                  <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#283841" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <circle cx="12" cy="12" r="5" />
                    <circle cx="12" cy="12" r="1.5" fill="#283841" />
                    <path d="M19 5l-5.5 5.5" />
                    <path d="M16 5h3v3" />
                  </svg>
                <?php elseif ($card['icon'] === 'compass'): ?>
                  <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#283841" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9.5" />
                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
                  </svg>
                <?php elseif ($card['icon'] === 'globe'): ?>
                  <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#283841" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9.5" />
                    <ellipse cx="12" cy="12" rx="4.2" ry="9.5" />
                    <path d="M2.8 9.5h18.4" />
                    <path d="M2.8 14.5h18.4" />
                  </svg>
                <?php else: ?>
                  <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#283841" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2.5H7a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7.5L14 2.5z" />
                    <polyline points="14 2.5 14 7.5 19 7.5" />
                    <path d="M9 14.5l2 2 4-4" />
                  </svg>
                <?php endif; ?>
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

  <!-- Section 3: Why Students & Professionals Choose RTS -->
  <section class="why-section" id="why-us" data-node-id="68:627">
    <div class="container-fluid rts-container why-inner" data-node-id="68:628">
      <h2 class="section-heading section-heading-center why-heading" data-node-id="68:629">
        Why Students &amp; Professionals Choose RTS
      </h2>

      <div class="row g-4 justify-content-center w-100" data-node-id="68:630">
        <!-- Light Card -->
        <div class="col-12 col-lg-6 col-xl-5">
          <div class="comparison-card comparison-card-light h-100" data-node-id="68:631">
            <div class="comparison-card-header" data-node-id="68:632">
              <h3 class="comparison-title" data-node-id="68:633">For Students</h3>
              <div class="comparison-divider" data-node-id="68:634">
                <img src="assets/icons/divider-dark.svg" alt="" aria-hidden="true">
              </div>
            </div>
            <div class="comparison-list" data-node-id="68:635">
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

        <!-- Gradient Card -->
        <div class="col-12 col-lg-6 col-xl-5">
          <div class="comparison-card comparison-card-gradient h-100" data-node-id="68:681">
            <div class="comparison-card-header" data-node-id="68:682">
              <h3 class="comparison-title" data-node-id="68:683">What Makes RTS Different</h3>
              <div class="comparison-divider" data-node-id="68:684">
                <img src="assets/icons/divider-light.svg" alt="" aria-hidden="true">
              </div>
            </div>
            <div class="comparison-list" data-node-id="68:685">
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

      <div class="section-cta-wrap">
        <a href="why-us.php" class="rts-btn btn-dark">
          <span>Why Choose RTS</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Section 4: Service Tile Section (6 Authentic RTS Services) -->
  <section class="solutions-section" id="services" data-node-id="68:731">
    <div class="container-fluid rts-container solutions-inner" data-node-id="68:732">
      <div class="solutions-header" data-node-id="68:733">
        <h2 class="section-heading section-heading-center solutions-heading" data-node-id="68:734">
          Education &amp; Career Solutions, All in One Place
        </h2>
        <p class="solutions-subtitle" data-node-id="68:735">
          Whatever your aspirations, we’re here to turn possibilities into opportunities — from Scientific Career Assessment &amp; Personalised Career Mapping to global university admissions and IELTS training.
        </p>
      </div>

      <div class="row g-4 w-100" data-node-id="68:736">
        <?php foreach ($services as $service): ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="service-tile h-100" data-open-modal="<?= htmlspecialchars($service['cta_type'], ENT_QUOTES, 'UTF-8') ?>" role="button" tabindex="0">
              <div class="service-tile-icon">
                <img src="<?= htmlspecialchars($service['icon_path'], ENT_QUOTES, 'UTF-8') ?>" alt="" width="26" height="26" aria-hidden="true">
              </div>
              <h3 class="service-tile-title"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="service-tile-desc"><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <span class="service-tile-link">
                <span><?= htmlspecialchars($service['cta_label'], ENT_QUOTES, 'UTF-8') ?></span>
                <span aria-hidden="true">&rarr;</span>
              </span>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-cta-wrap">
        <a href="services.php" class="rts-btn btn-white">
          <span>Explore All Services</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Section 4B: School & Graduate Programs -->
  <section class="signature-section" id="signature-service">
    <div class="container-fluid rts-container signature-inner">
      <!-- Two Stage-Specific Program Cards -->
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

  <!-- Section 5: Our Mission & Values + Success Stats -->
  <section class="mission-section" id="mission" data-node-id="68:828">
    <div class="container-fluid rts-container mission-inner" data-node-id="68:829">
      <div class="row g-5 align-items-center justify-content-between w-100" data-node-id="68:830">
        <div class="col-12 col-lg-7" data-node-id="68:831">
          <h2 class="section-heading mb-4" data-node-id="68:832">Our Mission &amp; Values</h2>
          <div class="mission-list" data-node-id="68:833">
            <?php foreach ($missionItems as $item): ?>
              <div class="mission-item">
                <span class="mission-badge"><?= htmlspecialchars($item['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                <p class="mission-item-text"><?= htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="col-12 col-lg-5 d-flex justify-content-center" data-node-id="68:846">
          <div class="mission-media-col">
            <div class="mission-media-bg" data-node-id="68:847"></div>
            <div class="mission-media-img-wrap" data-node-id="68:848">
              <img src="assets/images/mission-graduate.png?v=2" alt="Smiling graduate with diploma giving thumbs up" class="mission-media-img">
            </div>
          </div>
        </div>
      </div>

      <p class="mission-tagline" data-node-id="68:849">
        From Dreams to Degree. From Aspirations to Achievement.
      </p>
    </div>
  </section>

  <section class="stats-section" data-node-id="68:850">
    <div class="container-fluid rts-container stats-inner" data-node-id="68:851">
      <div class="stats-header" data-node-id="68:852">
        <h2 class="section-heading section-heading-center" data-node-id="68:853">
          Success Since Our Establishment
        </h2>
        <p class="stats-subtitle" data-node-id="68:854">
          Trusted by students &amp; working professionals across the globe
        </p>
      </div>

      <div class="row g-4 w-100 stats-grid" data-node-id="68:855">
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

  <!-- Section 5B: Authentic Student Reviews (Single-Line Horizontal Scroll) -->
  <section class="testimonials-section" id="reviews">
    <div class="container-fluid rts-container testimonials-inner">
      <div class="testimonials-header">
        <div>
          <p class="about-eyebrow">Verified 5.0&#9733; Google &amp; Edumilestones Reviews</p>
          <h2 class="section-heading">What Students Say</h2>
        </div>
        <a href="book-appointment.php" class="rts-btn btn-outline-dark">
          Book a Session with Anandhi Iyer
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
                    <?php if (!empty($review['avatar_image'])): ?>
                      <img src="<?= htmlspecialchars($review['avatar_image'], ENT_QUOTES, 'UTF-8') ?>" alt="" width="42" height="42">
                    <?php else: ?>
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="12" cy="8.25" r="3.75" fill="currentColor" />
                        <path d="M5 19.25C5 15.9363 8.13401 13.5 12 13.5C15.866 13.5 19 15.9363 19 19.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                      </svg>
                    <?php endif; ?>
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

  <!-- Section 6: Bootstrap 5 FAQ Accordion + Insights -->
  <section class="faq-section" id="faq" data-node-id="68:869">
    <div class="container-fluid rts-container" data-node-id="68:870">
      <div class="row g-5 align-items-start">
        <div class="col-12 col-lg-5" data-node-id="68:871">
          <h2 class="section-heading mb-3" data-node-id="68:872">
            <span>Frequently asked</span>
            <span>questions</span>
          </h2>
          <p class="faq-subtitle" data-node-id="68:873">
            Everything you need to know about Scientific Career Assessment &amp; Personalised Career Mapping and study-abroad admissions is covered here.
          </p>
        </div>

        <div class="col-12 col-lg-7">
          <div class="accordion rts-accordion" id="rtsFaqAccordion" data-node-id="68:874">
            <?php foreach ($faqs as $index => $faq): ?>
              <?php $isOpen = !empty($faq['is_open_default']); ?>
              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="faq-heading-<?= $index ?>">
                  <button
                    class="accordion-button rts-accordion-btn<?= $isOpen ? '' : ' collapsed' ?>"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faq-panel-<?= $index ?>"
                    aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                    aria-controls="faq-panel-<?= $index ?>"
                  >
                    <span class="faq-question"><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
                  </button>
                </h3>
                <div
                  id="faq-panel-<?= $index ?>"
                  class="accordion-collapse collapse<?= $isOpen ? ' show' : '' ?>"
                  aria-labelledby="faq-heading-<?= $index ?>"
                  data-bs-parent="#rtsFaqAccordion"
                >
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

  <section class="insights-section" id="insights" data-node-id="68:912">
    <div class="container-fluid rts-container insights-inner" data-node-id="68:913">
      <div class="insights-header" data-node-id="68:914">
        <h2 class="section-heading insights-heading" data-node-id="68:915">
          Insights That Empower Careers &amp; Businesses
        </h2>
        <a href="insights.php" class="rts-btn btn-outline-dark" data-node-id="68:916">
          View all insights
        </a>
      </div>

      <div class="row g-4" data-node-id="68:918">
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
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
