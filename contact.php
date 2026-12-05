<?php
require_once __DIR__ . '/config/database.php';

$activePage = 'contact';
$pageTitle = 'Contact Us — Road To Success (RTS)';
$pageDescription = 'Book a free career counselling session or study-abroad appointment with Road to Success (RTS).';

$siteSettings = getSiteSettings([
    'contact_email' => 'contact@roadtosuccess.co.in',
    'contact_phone' => '+91 9633566773',
]);

$contactHero = getPageContent('contact', 'hero', [
    'eyebrow'  => 'CONTACT ROAD TO SUCCESS',
    'title'    => "Let’s Build Your Study &\nCareer Roadmap Together",
    'subtitle' => 'Reach out for Scientific Career Assessment & Personalised Career Mapping, Indian or overseas admissions, and IELTS preparation.',
]);
$contactHeroLines = array_values(array_filter(array_map('trim', explode("\n", (string)$contactHero['title']))));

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
            <span><?= htmlspecialchars($contactHero['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h1 class="hero-title">
            <?php foreach ($contactHeroLines as $line): ?>
              <span class="hero-line-mask"><span class="hero-line"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></span></span>
            <?php endforeach; ?>
          </h1>
          <p class="hero-subtitle mb-0">
            <?= htmlspecialchars($contactHero['subtitle'], ENT_QUOTES, 'UTF-8') ?>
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

  <!-- Contact Form & Direct Info -->
  <section class="contact-page-section">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-start">
        <div class="col-12 col-lg-5">
          <p class="about-eyebrow">Get in Touch</p>
          <h2 class="section-heading mb-3">Book Your Free Guidance Session</h2>
          <p class="contact-lead mb-4">
            Whether you’re choosing a stream in school, shortlisting global universities, or planning your next career move, we’re here to help.
          </p>

          <div class="contact-info-cards">
            <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email'], ENT_QUOTES, 'UTF-8') ?>" class="contact-info-card">
              <div class="icon-box-40 icon-box-40-dark">
                <img src="assets/icons/mail.svg" alt="" width="20" height="16" aria-hidden="true">
              </div>
              <div>
                <p class="contact-info-label mb-0">Email Us</p>
                <p class="contact-info-val mb-0"><?= htmlspecialchars($siteSettings['contact_email'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </a>

            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $siteSettings['contact_phone']), ENT_QUOTES, 'UTF-8') ?>" class="contact-info-card">
              <div class="icon-box-40 icon-box-40-dark">
                <img src="assets/icons/phone.svg" alt="" width="20" height="20" aria-hidden="true">
              </div>
              <div>
                <p class="contact-info-label mb-0">Call or WhatsApp</p>
                <p class="contact-info-val mb-0"><?= htmlspecialchars($siteSettings['contact_phone'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </a>

            <div class="contact-info-card">
              <div class="icon-box-40 icon-box-40-dark">
                <img src="assets/icons/target-bullseye.svg" alt="" width="22" height="22" aria-hidden="true">
              </div>
              <div>
                <p class="contact-info-label mb-0">Counselling Hours</p>
                <p class="contact-info-val mb-0">Mon – Sat · 9:30 AM to 6:00 PM</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-7">
          <div class="contact-form-card">
            <h3 class="contact-form-title mb-2">Send Us a Message</h3>
            <p class="contact-form-sub mb-4">Fill out the form below and our team will reach out shortly.</p>

            <form id="contactPageForm" class="contact-page-form">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label for="cpName" class="form-label">Full Name</label>
                  <input type="text" class="form-control rts-input" id="cpName" name="name" required placeholder="Your full name">
                </div>
                <div class="col-12 col-md-6">
                  <label for="cpEmail" class="form-label">Email Address</label>
                  <input type="email" class="form-control rts-input" id="cpEmail" name="email" required placeholder="you@example.com">
                </div>
                <div class="col-12 col-md-6">
                  <label for="cpPhone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control rts-input" id="cpPhone" name="phone" required placeholder="+91 98765 43210">
                </div>
                <div class="col-12 col-md-6">
                  <label for="cpStage" class="form-label">Current Stage</label>
                  <select class="form-select rts-input" id="cpStage" name="stage">
                    <option value="student">High School / College Student</option>
                    <option value="graduate">Recent Graduate</option>
                    <option value="professional">Working Professional</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="cpType" class="form-label">What can we help you with?</label>
                  <select class="form-select rts-input" id="cpType" name="inquiry_type">
                    <option value="counselling">Free Career / Study-Abroad Counselling</option>
                    <option value="assessment">Scientific Career Assessment &amp; Personalised Career Mapping</option>
                    <option value="contact">General Enquiry / IELTS / Admissions</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="cpMessage" class="form-label">Message (Optional)</label>
                  <textarea class="form-control rts-input" id="cpMessage" name="message" rows="4" placeholder="Tell us about your academic background, preferred country, or career goals..."></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="rts-btn btn-dark w-100">Submit Enquiry</button>
                  <p class="form-feedback mt-2 mb-0" id="cpFeedback" role="status" aria-live="polite"></p>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
    $faqPageKey = 'contact';
    $faqSubtitle = 'Quick answers about office locations, consultation modes, and how to reach our team.';
    include __DIR__ . '/includes/page-faq.php';
  ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
