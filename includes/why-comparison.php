<?php
/**
 * Shared redesigned "For Students" & "What Makes RTS Different" comparison section.
 * Expects $studentReasons and $rtsDifferent arrays.
 */
$studentIcons = [
    // 01 Career Clarity — Compass
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
    // 02 Right Academic Choices — Book Open
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14.5a1.5 1.5 0 0 0-1.5-1.5H4.5A2.5 2.5 0 0 0 2 20.5v-15Z"/><path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14.5a1.5 1.5 0 0 1 1.5-1.5h6a2.5 2.5 0 0 1 2.5 2.5v-15Z"/></svg>',
    // 03 Global Education Opportunities — Globe
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 3.6 9 14 14 0 0 1-3.6 9 14 14 0 0 1-3.6-9A14 14 0 0 1 12 3Z"/></svg>',
    // 04 Admission & Application Support — File Check
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7.5L14.5 2Z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>',
    // 05 Personalised Student Guidance — User Check
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/></svg>',
];

$differentIcons = [
    // 01 Personalised Approach — Sliders / Tailored
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/><path d="M12 12v3"/></svg>',
    // 02 Beyond Just Admissions — Milestone / Route
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/></svg>',
    // 03 India & Global Pathways — Map / Compass Pin
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11s-8-6-8-11a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    // 04 End-to-End Support — Shield Check
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>',
    // 05 A Long-Term Guidance Partner — Award / Partnership
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
];
?>
<div class="row g-4 align-items-stretch w-100 why-compare-row" data-node-id="68:630">
  <!-- Left Panel: For Students -->
  <div class="col-12 col-lg-6">
    <div class="why-panel why-panel-light h-100" data-node-id="68:631">
      <div class="why-panel-head" data-node-id="68:632">
        <span class="why-panel-eyebrow">Student Outcomes</span>
        <h3 class="why-panel-title" data-node-id="68:633">For Students</h3>
        <p class="why-panel-lead mb-0">
          Clear direction, confident academic decisions, and practical support at every step.
        </p>
      </div>
      <ol class="why-feature-list list-unstyled mb-0" data-node-id="68:635">
        <?php foreach ($studentReasons as $idx => $item): ?>
          <li class="why-feature-row">
            <div class="why-feature-marker">
              <span class="why-feature-num"><?= sprintf('%02d', $idx + 1) ?></span>
              <span class="why-feature-icon"><?= $studentIcons[$idx % count($studentIcons)] ?></span>
            </div>
            <div class="why-feature-copy">
              <h4><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h4>
              <p class="mb-0"><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>

  <!-- Right Panel: What Makes RTS Different -->
  <div class="col-12 col-lg-6">
    <div class="why-panel why-panel-dark h-100" data-node-id="68:681">
      <div class="why-panel-head" data-node-id="68:682">
        <span class="why-panel-eyebrow why-panel-eyebrow-amber">The RTS Difference</span>
        <h3 class="why-panel-title" data-node-id="68:683">What Makes RTS Different</h3>
        <p class="why-panel-lead mb-0">
          Responsible, personalised mentorship that looks far beyond a single admission form.
        </p>
      </div>
      <ol class="why-feature-list list-unstyled mb-0" data-node-id="68:685">
        <?php foreach ($rtsDifferent as $idx => $item): ?>
          <li class="why-feature-row">
            <div class="why-feature-marker">
              <span class="why-feature-num"><?= sprintf('%02d', $idx + 1) ?></span>
              <span class="why-feature-icon"><?= $differentIcons[$idx % count($differentIcons)] ?></span>
            </div>
            <div class="why-feature-copy">
              <h4><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h4>
              <p class="mb-0"><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</div>
