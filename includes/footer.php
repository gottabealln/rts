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
    ['label' => 'Career Assessment & Mapping', 'href' => 'services.php'],
    ['label' => 'Overseas Education', 'href' => 'services.php'],
    ['label' => 'IELTS Training', 'href' => 'services.php'],
    ['label' => 'Higher Education Guidance', 'href' => 'services.php'],
];

$footerCompany = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'About us', 'href' => 'about.php'],
    ['label' => 'Why us', 'href' => 'why-us.php'],
    ['label' => 'Insights', 'href' => 'insights.php'],
    ['label' => 'Contact us', 'href' => 'contact.php'],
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
          <button type="button" class="rts-btn btn-white" data-open-modal="counselling" data-node-id="68:1027">
            Book free guidance
          </button>
          <button type="button" class="rts-btn btn-outline-white" data-open-modal="assessment" data-node-id="68:1029">
            Get started : Take the assessment
          </button>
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
            <a href="#home" class="footer-logo-wrap" aria-label="Road To Success Home" data-node-id="68:968">
              <img src="assets/images/rts-logo-color.png?v=2" alt="Road To Success — Education and Career Services" class="footer-logo-img">
            </a>
            <p class="footer-desc mb-0" data-node-id="68:969">
              Empowering Aspirations. Creating Pathways. Shaping Futures. We guide students and professionals through Scientific Career Assessment &amp; Personalised Career Mapping and global university admissions.
            </p>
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
              <h3 class="footer-col-title" data-node-id="68:987">Corporate address</h3>
              <div class="footer-contact-items" data-node-id="68:988">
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

            <div class="footer-social-block" data-node-id="68:1002">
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
      </div>

      <div class="footer-divider" data-node-id="68:1015">
        <img src="assets/icons/footer-divider.svg" alt="" aria-hidden="true">
      </div>

      <div class="footer-bottom d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2" data-node-id="68:1016">
        <p class="mb-0" data-node-id="68:1017"><?= htmlspecialchars($siteSettings['copyright_text'], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="footer-legal d-flex align-items-center gap-3" data-node-id="68:1018">
          <a href="#contact" data-node-id="68:1019">Privacy Policy</a>
          <a href="#contact" data-node-id="68:1020">Terms</a>
        </div>
      </div>
    </div>
  </footer>
</section>

<!-- Bootstrap 5 Counselling / Assessment Modal -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rts-modal-content">
      <div class="modal-header border-0 pb-0">
        <h3 class="modal-title" id="modalTitle">Book Free Counselling</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-2">
        <p class="modal-subtitle" id="modalSubtitle">Schedule your Scientific Career Assessment &amp; Personalised Career Mapping session with our experts.</p>
        <form class="modal-form" id="modalForm">
          <div class="mb-3">
            <label for="userName" class="form-label">Full Name</label>
            <input type="text" class="form-control rts-input" id="userName" name="name" required placeholder="Enter your full name">
          </div>
          <div class="mb-3">
            <label for="userEmail" class="form-label">Email Address</label>
            <input type="email" class="form-control rts-input" id="userEmail" name="email" required placeholder="you@example.com">
          </div>
          <div class="mb-3">
            <label for="userPhone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control rts-input" id="userPhone" name="phone" required placeholder="+91 98765 43210">
          </div>
          <div class="mb-3">
            <label for="userStage" class="form-label">Current Stage</label>
            <select class="form-select rts-input" id="userStage" name="stage">
              <option value="student">High School / College Student</option>
              <option value="graduate">Recent Graduate</option>
              <option value="professional">Working Professional</option>
            </select>
          </div>
          <button type="submit" class="rts-btn btn-dark w-100">Submit Request</button>
          <p class="form-feedback mt-2 mb-0" id="formFeedback" role="status" aria-live="polite"></p>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
