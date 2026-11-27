<?php
$navLinks = [
    ['label' => 'Home', 'href' => '#home'],
    ['label' => 'About us', 'href' => '#about'],
    ['label' => 'Why us', 'href' => '#why-us'],
    ['label' => 'Services', 'href' => '#services'],
    ['label' => 'Contact us', 'href' => '#contact'],
];
?>
<header class="site-header d-flex align-items-center justify-content-between" id="siteHeader" data-node-id="68:520">
  <a href="#home" class="brand-logo" aria-label="Road To Success Home" data-node-id="68:521">
    <img src="assets/images/rts-logo-white.png" alt="Road To Success Logo" class="logo-white" width="60" height="40">
    <span class="logo-color-wrap">
      <img src="assets/images/rts-logo-color.png" alt="Road To Success Logo" class="logo-color">
    </span>
  </a>

  <nav class="site-nav" id="siteNav" aria-label="Primary Navigation" data-node-id="68:522">
    <?php foreach ($navLinks as $link): ?>
      <a href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>" class="nav-link">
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
<div class="site-header-spacer" aria-hidden="true"></div>
