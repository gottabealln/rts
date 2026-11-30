<?php
$activePage = $activePage ?? 'home';
$navLinks = [
    ['id' => 'home',     'label' => 'Home',       'href' => 'index.php'],
    ['id' => 'about',    'label' => 'About us',   'href' => 'about.php'],
    ['id' => 'why-us',   'label' => 'Why us',     'href' => 'why-us.php'],
    ['id' => 'services', 'label' => 'Services',   'href' => 'services.php'],
    ['id' => 'contact',  'label' => 'Contact us', 'href' => 'contact.php'],
];
?>
<header class="site-header d-flex align-items-center justify-content-between" id="siteHeader" data-node-id="68:520">
  <a href="index.php" class="brand-logo" aria-label="Road To Success Home" data-node-id="68:521">
    <img src="assets/images/rts-logo-white.png?v=2" alt="Road To Success — Education and Career Services" class="logo-white" width="215" height="42">
    <span class="logo-color-wrap">
      <img src="assets/images/rts-logo-color.png?v=2" alt="Road To Success — Education and Career Services" class="logo-color" width="215" height="42">
    </span>
  </a>

  <nav class="site-nav" id="siteNav" aria-label="Primary Navigation" data-node-id="68:522">
    <?php foreach ($navLinks as $link): ?>
      <a href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>" class="nav-link<?= $activePage === $link['id'] ? ' is-active' : '' ?>">
        <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="header-actions d-flex align-items-center gap-2">
    <a href="mailto:contact@roadtosuccess.co.in" class="rts-btn btn-outline-white btn-call" data-node-id="68:528">
      <span>Email us</span>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect width="20" height="16" x="2" y="4" rx="2" />
        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
      </svg>
    </a>
    <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="siteNav">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</header>
