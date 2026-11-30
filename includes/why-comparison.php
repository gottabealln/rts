<?php
/**
 * Why Us — Career Assessment & Overseas Education
 * Built strictly in RTS's Figma card layout & slate-to-amber gradient system.
 * Expects $comparisonRows array.
 */
$rowIcons = [
    // Who It's For — Users
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    // Core Tools & Ecosystem — Compass
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
    // Key Deliverables — File Text
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7.5L14.5 2Z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg>',
    // Test & Readiness Support — Book Open
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14.5a1.5 1.5 0 0 0-1.5-1.5H4.5A2.5 2.5 0 0 0 2 20.5v-15Z"/><path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14.5a1.5 1.5 0 0 1 1.5-1.5h6a2.5 2.5 0 0 1 2.5 2.5v-15Z"/></svg>',
    // Counselling & Credentials — Award
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
    // Final Outcome — Target
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg>',
];
?>
<div class="w-100">
  <div class="why-tracks-header text-center">
    <h2 class="section-heading section-heading-center mb-3">Career Assessment &amp; Overseas Education</h2>
    <p class="rts-compare-sub mx-auto mb-0">
      Two structured guidance pathways—start with 5-Dimensional Scientific Career Assessment, pursue global university admissions, or combine both.
    </p>
  </div>

  <div class="row g-4 justify-content-center w-100">
    <!-- Left Card: Career Assessment (Homepage Mint Card) -->
    <div class="col-12 col-lg-6">
      <div class="comparison-card comparison-card-light why-track-card h-100">
        <div class="comparison-card-header">
          <h3 class="comparison-title">Career Assessment</h3>
          <div class="comparison-divider">
            <img src="assets/icons/divider-dark.svg" alt="" aria-hidden="true">
          </div>
        </div>

        <div class="comparison-list why-track-list">
          <?php foreach ($comparisonRows as $idx => $row): ?>
            <div class="comparison-item why-track-item">
              <div class="icon-box-40 icon-box-40-dark why-track-icon-dark">
                <?= $rowIcons[$idx % count($rowIcons)] ?>
              </div>
              <div class="comparison-item-text why-track-text">
                <h4><?= htmlspecialchars($row['dimension'], ENT_QUOTES, 'UTF-8') ?></h4>
                <p class="mb-0"><?= htmlspecialchars($row['assessment'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="why-track-foot mt-auto">
          <button type="button" class="rts-btn btn-dark w-100" data-open-modal="assessment">
            <span>Start Career Assessment</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Right Card: Overseas Education (Homepage Slate-to-Amber Gradient Card) -->
    <div class="col-12 col-lg-6">
      <div class="comparison-card comparison-card-gradient why-track-card h-100">
        <div class="comparison-card-header">
          <h3 class="comparison-title">Overseas Education</h3>
          <div class="comparison-divider">
            <img src="assets/icons/divider-light.svg" alt="" aria-hidden="true">
          </div>
        </div>

        <div class="comparison-list why-track-list">
          <?php foreach ($comparisonRows as $idx => $row): ?>
            <div class="comparison-item why-track-item">
              <div class="icon-box-40 icon-box-40-light why-track-icon-light">
                <?= $rowIcons[$idx % count($rowIcons)] ?>
              </div>
              <div class="comparison-item-text why-track-text">
                <h4><?= htmlspecialchars($row['dimension'], ENT_QUOTES, 'UTF-8') ?></h4>
                <p class="mb-0"><?= htmlspecialchars($row['overseas'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="why-track-foot why-track-foot-light mt-auto">
          <button type="button" class="rts-btn btn-white w-100" data-open-modal="study-abroad">
            <span>Book Study-Abroad Counselling</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
