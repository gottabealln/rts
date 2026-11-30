document.addEventListener('DOMContentLoaded', () => {
  // -1. Architectural Header & Hero Intro Reveal Animation
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!prefersReducedMotion) {
    document.body.classList.add('intro-ready');
    window.requestAnimationFrame(() => {
      window.requestAnimationFrame(() => {
        document.body.classList.add('intro-active');
        window.setTimeout(() => {
          document.body.classList.add('intro-done');
        }, 2400);
      });
    });
  }

  // 0. Sticky Navbar & Hero Gradient Zoom on Scroll (Desktop & Mobile)
  const siteHeader = document.getElementById('siteHeader');
  const heroSection = document.getElementById('home');
  let scrollTicking = false;

  function handleScrollEffects() {
    const scrollY = window.scrollY || window.pageYOffset || 0;

    if (siteHeader) {
      siteHeader.classList.toggle('is-sticky', scrollY > 40);
    }

    if (heroSection) {
      const range = window.innerWidth <= 900 ? 180 : 280;
      const progress = Math.min(Math.max(scrollY / range, 0), 1);
      heroSection.style.setProperty('--hero-scroll', progress.toFixed(4));
    }

    scrollTicking = false;
  }

  window.addEventListener(
    'scroll',
    () => {
      if (!scrollTicking) {
        window.requestAnimationFrame(handleScrollEffects);
        scrollTicking = true;
      }
    },
    { passive: true }
  );
  window.addEventListener('resize', handleScrollEffects, { passive: true });
  handleScrollEffects();

  // 1. Mobile Navigation Toggle
  const navToggle = document.getElementById('navToggle');
  const siteNav = document.getElementById('siteNav');

  if (navToggle && siteNav) {
    navToggle.addEventListener('click', () => {
      const isOpen = siteNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    siteNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        siteNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 2. Bootstrap 5 Counselling & Assessment Modal
  const modalEl = document.getElementById('actionModal');
  const modalTitle = document.getElementById('modalTitle');
  const modalSubtitle = document.getElementById('modalSubtitle');
  const modalForm = document.getElementById('modalForm');
  const formFeedback = document.getElementById('formFeedback');
  const bsModal = modalEl && window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;

  const modalCopy = {
    counselling: {
      title: 'Book Free Counselling',
      subtitle: 'Schedule your Scientific Career Assessment & Personalised Career Mapping session with our experts.',
      inquiryType: 'counselling',
    },
    assessment: {
      title: 'Start Scientific Career Assessment',
      subtitle: 'Tell us about your stage so we can match you with Scientific Career Assessment & Personalised Career Mapping.',
      inquiryType: 'assessment',
    },
    'study-abroad': {
      title: 'Book Study-Abroad Counselling',
      subtitle: 'Explore top universities across the UK, USA, Canada, Australia, Europe & more. Book your personalised study-abroad appointment.',
      inquiryType: 'counselling',
    },
  };

  let currentInquiryType = 'counselling';

  function openModal(type) {
    const copy = modalCopy[type] || modalCopy.counselling;
    currentInquiryType = copy.inquiryType || 'counselling';
    if (modalTitle) modalTitle.textContent = copy.title;
    if (modalSubtitle) modalSubtitle.textContent = copy.subtitle;
    if (formFeedback) formFeedback.textContent = '';
    if (bsModal) {
      bsModal.show();
    }
  }

  document.querySelectorAll('[data-open-modal]').forEach((el) => {
    el.addEventListener('click', () => {
      openModal(el.getAttribute('data-open-modal'));
    });
    if (el.getAttribute('role') === 'button') {
      el.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openModal(el.getAttribute('data-open-modal'));
        }
      });
    }
  });

  if (modalForm) {
    modalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = modalForm.querySelector('button[type="submit"]');
      const payload = {
        inquiry_type: currentInquiryType,
        name: (modalForm.querySelector('#userName')?.value || '').trim(),
        email: (modalForm.querySelector('#userEmail')?.value || '').trim(),
        phone: (modalForm.querySelector('#userPhone')?.value || '').trim(),
        stage: modalForm.querySelector('#userStage')?.value || 'student',
      };

      if (submitBtn) submitBtn.disabled = true;
      if (formFeedback) formFeedback.textContent = 'Submitting...';

      try {
        const res = await fetch('api/submit-lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (formFeedback) {
          formFeedback.textContent = data.message || (data.success ? 'Request submitted!' : 'Could not submit request.');
        }
        if (data.success) {
          modalForm.reset();
        }
      } catch (err) {
        if (formFeedback) {
          formFeedback.textContent = 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // 2B. Standalone Contact Page Form
  const contactPageForm = document.getElementById('contactPageForm');
  const cpFeedback = document.getElementById('cpFeedback');

  if (contactPageForm) {
    contactPageForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = contactPageForm.querySelector('button[type="submit"]');
      const payload = {
        inquiry_type: contactPageForm.querySelector('#cpType')?.value || 'contact',
        name: (contactPageForm.querySelector('#cpName')?.value || '').trim(),
        email: (contactPageForm.querySelector('#cpEmail')?.value || '').trim(),
        phone: (contactPageForm.querySelector('#cpPhone')?.value || '').trim(),
        stage: contactPageForm.querySelector('#cpStage')?.value || 'student',
        message: (contactPageForm.querySelector('#cpMessage')?.value || '').trim(),
      };

      if (submitBtn) submitBtn.disabled = true;
      if (cpFeedback) cpFeedback.textContent = 'Submitting...';

      try {
        const res = await fetch('api/submit-lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (cpFeedback) {
          cpFeedback.textContent = data.message || (data.success ? 'Thank you! Your enquiry has been submitted.' : 'Could not submit enquiry.');
        }
        if (data.success) {
          contactPageForm.reset();
        }
      } catch (err) {
        if (cpFeedback) {
          cpFeedback.textContent = 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // 3. Stats Number Running (Count-Up) Animation
  const statValues = document.querySelectorAll('.stat-value');
  const statsGrid = document.querySelector('.stats-grid');

  if (statValues.length > 0 && statsGrid) {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let statsAnimated = false;

    const animateCounter = (el) => {
      const rawText = el.textContent.trim();
      const match = rawText.match(/^([^0-9]*)([0-9,.]+)(.*)$/);
      if (!match) return;

      const prefix = match[1];
      const numStr = match[2];
      const suffix = match[3];
      const hasCommas = numStr.includes(',');
      const decimalMatch = numStr.match(/\.(\d+)/);
      const decimals = decimalMatch ? decimalMatch[1].length : 0;
      const target = parseFloat(numStr.replace(/,/g, ''));
      if (Number.isNaN(target)) return;

      const duration = 3200;
      const startTime = performance.now();

      function tick(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = target * eased;

        let formatted = decimals > 0
          ? current.toFixed(decimals)
          : String(Math.round(current));

        if (hasCommas) {
          const parts = formatted.split('.');
          parts[0] = Number(parts[0]).toLocaleString('en-US');
          formatted = parts.join('.');
        }

        el.textContent = `${prefix}${formatted}${suffix}`;

        if (progress < 1) {
          window.requestAnimationFrame(tick);
        } else {
          el.textContent = rawText;
        }
      }

      window.requestAnimationFrame(tick);
    };

    const runCounters = () => {
      if (statsAnimated) return;
      statsAnimated = true;
      statValues.forEach((el) => animateCounter(el));
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      if (!prefersReducedMotion) runCounters();
    } else {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              runCounters();
              observer.disconnect();
            }
          });
        },
        { threshold: 0.3 }
      );
      observer.observe(statsGrid);
    }
  }

  // 4. Techbound-Style Word-by-Word & Slide-Up Scroll Text Reveal
  (function initTextReveal() {
    const wordTargetSelectors = [
      '.section-heading',
      '.about-eyebrow',
      '.about-lead',
      '.solutions-subtitle',
      '.stats-subtitle',
      '.faq-subtitle',
      '.mission-tagline',
      '.why-panel-title',
      '.why-panel-lead',
      '.founder-quote',
      '.cta-title',
      '.cta-subtitle',
      '.contact-form-title',
    ].join(',');

    document.querySelectorAll(wordTargetSelectors).forEach((el) => {
      if (el.closest('.hero-section, header, .site-footer, .testimonials-marquee, .logo-strip')) return;
      if (el.hasAttribute('data-words') || el.hasAttribute('data-animate') || el.classList.contains('is-split')) return;

      const hasChildElements = el.children.length > 0;
      const wordCount = el.textContent.replace(/\s+/g, ' ').trim().split(' ').filter(Boolean).length;

      if (!hasChildElements && wordCount > 0 && wordCount <= 45) {
        el.setAttribute('data-words', '');
        if (wordCount > 22) {
          el.style.setProperty('--w-step', '32ms');
        } else if (wordCount > 10) {
          el.style.setProperty('--w-step', '42ms');
        }
      } else {
        el.setAttribute('data-animate', 'up');
      }
    });

    const slideTargetSelectors = [
      '.about-story-media',
      '.about-manifesto-card',
      '.about-pillar-card',
      '.about-step-card',
      '.about-audience-item',
      '.about-reach-card',
      '.about-body',
      '.feature-card',
      '.why-panel',
      '.why-promise-item',
      '.service-tile',
      '.svc-card',
      '.program-block',
      '.mission-item',
      '.founder-card',
      '.faq-item',
      '.insight-card',
      '.contact-info-card',
      '.contact-form-card',
    ].join(',');

    document.querySelectorAll(slideTargetSelectors).forEach((el) => {
      if (el.closest('.hero-section, header, .site-footer, .testimonials-marquee, .logo-strip')) return;
      if (el.closest('[data-animate]')) return;
      if (el.hasAttribute('data-animate') || el.hasAttribute('data-words') || el.classList.contains('is-visible')) return;
      el.setAttribute('data-animate', 'up');
    });

    // 4a. Word-by-word split & reveal
    const wordEls = Array.from(document.querySelectorAll('[data-words]')).filter(
      (el) => !el.classList.contains('is-split')
    );

    if (wordEls.length) {
      wordEls.forEach((el) => {
        const text = el.textContent.replace(/\s+/g, ' ').trim();
        if (!text) return;
        const words = text.split(' ');

        el.setAttribute('aria-label', text);
        el.textContent = '';

        words.forEach((word, i) => {
          const span = document.createElement('span');
          span.className = 'w';
          span.setAttribute('aria-hidden', 'true');
          span.style.setProperty('--i', i);
          span.textContent = word;
          el.appendChild(span);
          if (i < words.length - 1) el.appendChild(document.createTextNode(' '));
        });

        el.classList.add('is-split');
      });

      if (!('IntersectionObserver' in window) || prefersReducedMotion) {
        wordEls.forEach((el) => el.classList.add('is-visible'));
      } else {
        const wordIO = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                wordIO.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.05, rootMargin: '0px 0px -30px 0px' }
        );

        wordEls.forEach((el) => wordIO.observe(el));
      }
    }

    // 4b. Slide-up scroll reveal (zero blank-screen delay for above-the-fold items)
    const items = document.querySelectorAll('[data-animate]');
    if (items.length) {
      if (!('IntersectionObserver' in window) || prefersReducedMotion) {
        items.forEach((el) => el.classList.add('is-visible'));
      } else {
        const vh = window.innerHeight || document.documentElement.clientHeight || 800;
        const pending = [];

        items.forEach((el) => {
          const r = el.getBoundingClientRect();
          if (r.top < vh + 80) {
            el.classList.add('is-visible');
          } else {
            pending.push(el);
          }
        });

        document.documentElement.classList.add('rts-reveal-ready');

        if (pending.length) {
          const revealIO = new IntersectionObserver(
            (entries, obs) => {
              const batch = entries
                .filter((e) => e.isIntersecting)
                .map((e) => e.target);

              batch.sort((a, b) =>
                a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1
              );

              batch.forEach((el, i) => {
                if (!el.style.getPropertyValue('--d')) {
                  el.style.setProperty('--d', `${Math.min(i * 45, 180)}ms`);
                }
                const d = parseInt(el.style.getPropertyValue('--d'), 10) || 0;

                el.classList.add('is-visible');
                obs.unobserve(el);

                window.setTimeout(() => {
                  el.style.setProperty('--d', '0ms');
                  el.removeAttribute('data-animate');
                }, d + 520);
              });
            },
            { threshold: 0.05, rootMargin: '0px 0px -20px 0px' }
          );

          pending.forEach((el) => revealIO.observe(el));
        }
      }
    }
  })();
});
