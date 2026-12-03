<?php
if (function_exists('getSiteSettings')) {
    $siteSettings = getSiteSettings([
        'contact_email'  => 'contact@roadtosuccess.co.in',
        'contact_phone'  => '+91 9633566773',
        'copyright_text' => 'Copyright © 2026. Road To Success, all right reserved',
        'facebook_url'   => '#contact',
        'instagram_url'  => '#contact',
        'linkedin_url'   => '#contact',
        'youtube_url'    => '#contact',
    ]);
} else {
    $siteSettings = [
        'contact_email'  => 'contact@roadtosuccess.co.in',
        'contact_phone'  => '+91 9633566773',
        'copyright_text' => 'Copyright © 2026. Road To Success, all right reserved',
        'facebook_url'   => '#contact',
        'instagram_url'  => '#contact',
        'linkedin_url'   => '#contact',
        'youtube_url'    => '#contact',
    ];
}

$footerServices = [
    ['label' => 'Career Assessment & Mapping', 'href' => 'services'],
    ['label' => 'Overseas Education', 'href' => 'services'],
    ['label' => 'IELTS Training', 'href' => 'services'],
    ['label' => 'Higher Education Guidance', 'href' => 'services'],
];

$footerCompany = [
    ['label' => 'Home', 'href' => './'],
    ['label' => 'About us', 'href' => 'about'],
    ['label' => 'Why us', 'href' => 'why-us'],
    ['label' => 'Insights', 'href' => 'insights'],
    ['label' => 'Contact us', 'href' => 'contact'],
];

$socialLinks = [
    ['name' => 'Facebook', 'icon' => 'assets/icons/facebook.svg', 'href' => $siteSettings['facebook_url']],
    ['name' => 'Instagram', 'icon' => 'assets/icons/instagram.svg', 'href' => $siteSettings['instagram_url']],
    ['name' => 'LinkedIn', 'icon' => 'assets/icons/linkedin.svg', 'href' => $siteSettings['linkedin_url']],
    ['name' => 'YouTube', 'icon' => 'assets/icons/youtube.svg', 'href' => $siteSettings['youtube_url']],
    ['name' => 'Facebook Community', 'icon' => 'assets/icons/facebook.svg', 'href' => $siteSettings['facebook_url']],
];
?>
<section class="footer-wrapper" id="contact" data-node-id="68:963">
  <!-- Overlapping CTA Banner -->
  <div class="container-fluid rts-container cta-container">
    <div class="cta-banner" data-node-id="68:1021">
      <div class="cta-content" data-node-id="68:1023">
        <h2 class="cta-heading" data-node-id="68:1024">
          Not Sure Which Stream, Course, or Career Fits You Best? Let’s Find Out
        </h2>
        <p class="cta-text mb-0" data-node-id="68:1025">
          Right decisions start with clarity—from school days to higher studies. Reach out and let’s build your study and career roadmap together.
        </p>
        <div class="cta-buttons d-flex flex-wrap align-items-center gap-3" data-node-id="68:1026">
          <a href="book-appointment" class="rts-btn btn-white" data-node-id="68:1027">
            Book free guidance
          </a>
          <a href="book-appointment?track=students" class="rts-btn btn-outline-white" data-node-id="68:1029">
            Get started : Take the assessment
          </a>
        </div>
      </div>
      <div class="cta-image-wrap" data-node-id="68:1022">
        <img src="assets/images/cta-graduate-globe.png?v=3" alt="Smiling graduate holding books" class="cta-image">
      </div>
    </div>
  </div>

  <!-- Main Footer -->
  <footer class="site-footer" data-node-id="68:964">
    <div class="container-fluid rts-container footer-inner" data-node-id="68:965">
      <div class="row gy-4 justify-content-between align-items-start" data-node-id="68:966">
        <div class="col-12 col-lg-4" data-node-id="68:967">
          <div class="footer-brand">
            <a href="./" class="footer-logo-wrap" aria-label="Road To Success Home" data-node-id="68:968">
              <img src="assets/images/rts-logo-color.png?v=2" alt="Road To Success — Education and Career Services" class="footer-logo-img">
            </a>
            <p class="footer-desc mb-0" data-node-id="68:969">
              Empowering Aspirations. Creating Pathways. We guide students through Scientific Career Assessment &amp; Personalised Career Mapping and global university admissions.
            </p>
            <div class="footer-social-block mt-3" data-node-id="68:1002">
              <h3 class="footer-col-title" data-node-id="68:1003">Follow us on</h3>
              <div class="footer-social-list" data-node-id="68:1004">
                <?php foreach ($socialLinks as $social): ?>
                  <a href="<?= htmlspecialchars($social['href'], ENT_QUOTES, 'UTF-8') ?>" class="social-link" aria-label="<?= htmlspecialchars($social['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <img src="<?= htmlspecialchars($social['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="" width="24" height="24">
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3" data-node-id="68:971">
          <div class="footer-col">
            <h3 class="footer-col-title" data-node-id="68:972">Our Services</h3>
            <ul class="footer-list" data-node-id="68:973">
              <?php foreach ($footerServices as $item): ?>
                <li>
                  <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-2" data-node-id="68:978">
          <div class="footer-col">
            <h3 class="footer-col-title" data-node-id="68:979">Company</h3>
            <ul class="footer-list" data-node-id="68:980">
              <?php foreach ($footerCompany as $item): ?>
                <li>
                  <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="col-12 col-md-4 col-lg-3" data-node-id="68:985">
          <div class="footer-contact">
            <div class="footer-contact-block" data-node-id="68:986">
              <h3 class="footer-col-title" data-node-id="68:987">Office address</h3>
              <div class="footer-contact-items" data-node-id="68:988">
                <div class="footer-contact-link align-items-start" style="line-height: 1.55;">
                  <span class="contact-icon-wrap mt-1" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                      <circle cx="12" cy="10" r="3" />
                    </svg>
                  </span>
                  <span>1st Floor, TC/ 4199 Delta Point,<br> Pallinada, Kazhakootam,<br> Kovalam NH Bypass, Thiruvananthapuram<br> Pin 695582</span>
                </div>
                <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email'], ENT_QUOTES, 'UTF-8') ?>" class="footer-contact-link" data-node-id="68:989">
                  <span class="contact-icon-wrap" aria-hidden="true">
                    <img src="assets/icons/mail.svg" alt="" width="22" height="17">
                  </span>
                  <span><?= htmlspecialchars($siteSettings['contact_email'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $siteSettings['contact_phone']), ENT_QUOTES, 'UTF-8') ?>" class="footer-contact-link" data-node-id="68:996">
                  <span class="contact-icon-wrap" aria-hidden="true">
                    <img src="assets/icons/phone.svg" alt="" width="21" height="21">
                  </span>
                  <span><?= htmlspecialchars($siteSettings['contact_phone'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-divider" data-node-id="68:1015">
        <img src="assets/icons/footer-divider.svg" alt="" aria-hidden="true">
      </div>

      <div class="footer-bottom d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2" data-node-id="68:1016">
        <p class="mb-0" data-node-id="68:1017">
          Copyright &copy; 2026. <a href="./" class="footer-inline-link">Road To Success</a>, all rights reserved.
        </p>
        <p class="footer-credit mb-0">
          Crafted by <a href="https://medowaglobal.com/" target="_blank" rel="noopener noreferrer" class="footer-inline-link">Medowa Global</a>
        </p>
        <div class="footer-legal d-flex align-items-center gap-3" data-node-id="68:1018">
          <a href="#contact" data-node-id="68:1019">Privacy Policy</a>
          <a href="#contact" data-node-id="68:1020">Terms</a>
        </div>
      </div>
    </div>
  </footer>
</section>

<!-- Bootstrap 5 Professional Book an Appointment Modal -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rts-modal-content rts-appt-modal overflow-hidden p-0">
      <div class="row g-0">
        <!-- Left Brand & Selected Track Details Panel -->
        <div class="col-12 col-lg-5 rts-appt-aside">
          <div class="rts-appt-aside-top">
            <span class="rts-appt-eyebrow">Road To Success</span>
            <h3 class="rts-appt-title" id="modalTitle">Book an Appointment</h3>
            <p class="rts-appt-subtitle mb-0" id="modalSubtitle">
              Select your area of interest to view session details and schedule your personalised consultation.
            </p>
          </div>

          <div class="rts-appt-summary" id="apptSummaryBox" aria-live="polite">
            <span class="rts-appt-summary-label" id="apptSummaryLabel">Selected Track</span>
            <h4 class="rts-appt-summary-title" id="apptSummaryTitle">For Students</h4>
            <p class="rts-appt-summary-desc" id="apptSummaryDesc">
              Clarity on subjects, streams, courses, and colleges backed by 5-Dimensional Scientific Career Assessment.
            </p>
            <ul class="rts-appt-summary-list list-unstyled mb-0" id="apptSummaryList">
              <li>5-Dimensional Scientific Career Analysis</li>
              <li>22+ Page Personalised Career Report</li>
              <li>15-Year Structured Career Roadmap</li>
              <li class="mt-3 pt-2" style="border-top:1px solid rgba(255,255,255,0.18);">Bachelor’s / Master’s Application — India / Abroad</li>
            </ul>
          </div>

          <div class="rts-appt-aside-foot">
            <div class="rts-appt-counsellor">
              <strong>Road To Success (RTS)</strong>
              <span>CCA &middot; CCCIS (ACCPH-UK)</span>
            </div>
            <div class="rts-appt-contact-line">
              <span>+91 9633566773</span>
              <span>&middot;</span>
              <span>Online Video or In-person Walk-In</span>
            </div>
          </div>
        </div>

        <!-- Right Dynamic Appointment Form -->
        <div class="col-12 col-lg-7 rts-appt-form-col">
          <div class="rts-appt-form-head">
            <div>
              <span class="rts-appt-step-label">Appointment Details</span>
              <h4 class="rts-appt-form-title mb-0">Tell us how we can help</h4>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <form class="modal-form rts-appt-form" id="modalForm">
            <div class="mb-3">
              <label for="apptCategory" class="form-label">Select Consultation Category</label>
              <select class="form-select rts-input rts-appt-select" id="apptCategory" name="category" required>
                <option value="students">Students</option>
                <option value="professionals">Professionals</option>
                <option value="abroad">Abroad Studies</option>
                <option value="online-degrees">Online Degrees</option>
                <option value="ielts">IELTS</option>
              </select>
            </div>

            <!-- Dynamic Category-Specific Fields -->
            <div class="rts-appt-dynamic row g-3 mb-3" id="apptDynamicFields"></div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="userName" class="form-label">Full Name</label>
                <input type="text" class="form-control rts-input" id="userName" name="name" required placeholder="Enter your full name">
              </div>
              <div class="col-12 col-sm-6">
                <label for="userPhone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control rts-input" id="userPhone" name="phone" required placeholder="+91 98765 43210">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-7">
                <label for="userEmail" class="form-label">Email Address</label>
                <input type="email" class="form-control rts-input" id="userEmail" name="email" required placeholder="you@example.com">
              </div>
              <div class="col-12 col-sm-5">
                <label for="apptMode" class="form-label">Session Mode</label>
                <select class="form-select rts-input" id="apptMode" name="mode">
                  <option value="Online (Video Call)">Online (Video Call)</option>
                  <option value="In-person Walk-In">In-person Walk-In</option>
                </select>
              </div>
            </div>

            <button type="submit" class="rts-btn btn-dark w-100 mt-1">
              <span>Confirm Appointment Request</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
              </svg>
            </button>
            <p class="form-feedback mt-2 mb-0" id="formFeedback" role="status" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
