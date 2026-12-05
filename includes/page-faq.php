<?php
/**
 * Reusable per-page FAQ accordion section powered by the Admin FAQs Manager.
 *
 * Expected optional variables before include:
 *   $faqPageKey      (string) — page_key in `faqs` table (e.g. 'about', 'contact')
 *   $faqFallback     (array)  — optional default FAQ rows if DB has none for this page
 *   $faqSubtitle     (string) — optional subtitle under the heading
 *   $faqSectionClass (string) — optional section CSS classes (default: 'faq-section faq-section--white')
 *   $faqSectionId    (string) — optional HTML id attribute (default: 'faq')
 */
$_faqKey = isset($faqPageKey) ? (string)$faqPageKey : '';
$_faqFallback = isset($faqFallback) && is_array($faqFallback) ? $faqFallback : [];
$_faqItems = $_faqKey !== '' ? getPageFaqs($_faqKey, $_faqFallback) : [];

if (!empty($_faqItems)):
    $_faqSubtitle = isset($faqSubtitle) && trim((string)$faqSubtitle) !== ''
        ? (string)$faqSubtitle
        : 'Answers to the most common questions about our services, process, and guidance.';
    $_faqClass = isset($faqSectionClass) && trim((string)$faqSectionClass) !== ''
        ? (string)$faqSectionClass
        : 'faq-section faq-section--white';
    $_faqId = isset($faqSectionId) && trim((string)$faqSectionId) !== ''
        ? (string)$faqSectionId
        : 'faq';
    $_faqSlug = preg_replace('/[^a-z0-9_-]/i', '-', $_faqKey);
    $_accordionId = 'rtsFaqAccordion-' . $_faqSlug;
?>
  <!-- Dynamic Page FAQs (managed via Admin Dashboard) -->
  <section class="<?= htmlspecialchars($_faqClass, ENT_QUOTES, 'UTF-8') ?>" id="<?= htmlspecialchars($_faqId, ENT_QUOTES, 'UTF-8') ?>">
    <div class="container-fluid rts-container">
      <div class="row g-5 align-items-start">
        <div class="col-12 col-lg-5">
          <h2 class="section-heading mb-3">
            <span>Frequently asked</span>
            <span>questions</span>
          </h2>
          <p class="faq-subtitle mb-0">
            <?= htmlspecialchars($_faqSubtitle, ENT_QUOTES, 'UTF-8') ?>
          </p>
        </div>

        <div class="col-12 col-lg-7">
          <div class="accordion rts-accordion" id="<?= htmlspecialchars($_accordionId, ENT_QUOTES, 'UTF-8') ?>">
            <?php foreach ($_faqItems as $_idx => $_faq): ?>
              <?php
                $_q = (string)($_faq['question'] ?? $_faq['q'] ?? '');
                $_a = (string)($_faq['answer'] ?? $_faq['a'] ?? '');
                $_isOpen = !empty($_faq['is_open_default']);
                $_headId = 'pfaq-' . $_faqSlug . '-h-' . $_idx;
                $_panelId = 'pfaq-' . $_faqSlug . '-p-' . $_idx;
              ?>
              <div class="accordion-item faq-item">
                <h3 class="accordion-header" id="<?= htmlspecialchars($_headId, ENT_QUOTES, 'UTF-8') ?>">
                  <button
                    class="accordion-button rts-accordion-btn<?= $_isOpen ? '' : ' collapsed' ?>"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#<?= htmlspecialchars($_panelId, ENT_QUOTES, 'UTF-8') ?>"
                    aria-expanded="<?= $_isOpen ? 'true' : 'false' ?>"
                    aria-controls="<?= htmlspecialchars($_panelId, ENT_QUOTES, 'UTF-8') ?>"
                  >
                    <span class="faq-question"><?= htmlspecialchars($_q, ENT_QUOTES, 'UTF-8') ?></span>
                  </button>
                </h3>
                <div
                  id="<?= htmlspecialchars($_panelId, ENT_QUOTES, 'UTF-8') ?>"
                  class="accordion-collapse collapse<?= $_isOpen ? ' show' : '' ?>"
                  aria-labelledby="<?= htmlspecialchars($_headId, ENT_QUOTES, 'UTF-8') ?>"
                  data-bs-parent="#<?= htmlspecialchars($_accordionId, ENT_QUOTES, 'UTF-8') ?>"
                >
                  <div class="accordion-body pt-0">
                    <p class="faq-answer mb-0"><?= nl2br(htmlspecialchars($_a, ENT_QUOTES, 'UTF-8')) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php
endif;
unset($faqPageKey, $faqFallback, $faqSubtitle, $faqSectionClass, $faqSectionId, $_faqKey, $_faqFallback, $_faqItems, $_faqSubtitle, $_faqClass, $_faqId, $_faqSlug, $_accordionId, $_idx, $_faq, $_q, $_a, $_isOpen, $_headId, $_panelId);
?>
