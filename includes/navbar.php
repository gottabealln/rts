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
    <img src="assets/images/rts-logo-white.png" alt="Road To Success Logo" class="logo-white" width="60" height="40">
    <span class="logo-color-wrap">
      <img src="assets/images/rts-logo-color.png" alt="Road To Success Logo" class="logo-color">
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
    <button type="button" class="rts-btn btn-outline-white btn-call" data-open-modal="counselling" data-node-id="68:528">
      <span>Book free call</span>
      <img src="assets/icons/phone-outline.svg" alt="" width="21" height="21" aria-hidden="true">
    </button>
    <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="siteNav">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</header>
