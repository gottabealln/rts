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

  // 2. Bootstrap 5 Professional Book an Appointment Modal (Dynamic Category Dropdown)
  const modalEl = document.getElementById('actionModal');
  const modalTitle = document.getElementById('modalTitle');
  const modalSubtitle = document.getElementById('modalSubtitle');
  const modalForm = document.getElementById('modalForm');
  const formFeedback = document.getElementById('formFeedback');
  const apptCategory = document.getElementById('apptCategory');
  const apptDynamicFields = document.getElementById('apptDynamicFields');
  const apptSummaryTitle = document.getElementById('apptSummaryTitle');
  const apptSummaryDesc = document.getElementById('apptSummaryDesc');
  const apptSummaryList = document.getElementById('apptSummaryList');
  const bsModal = modalEl && window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;

  const appointmentCategories = {
    students: {
      label: 'Students',
      inquiryType: 'assessment',
      stageValue: 'student',
      summaryTitle: 'For Students',
      summaryDesc: 'Clarity on subjects, streams, courses, and colleges backed by 5-Dimensional Scientific Career Assessment.',
      highlights: [
        '5-Dimensional Scientific Career Analysis',
        '22+ Page Personalised Career Report',
        '15-Year Structured Career Roadmap',
        { text: 'Bachelor’s / Master’s Application — India / Abroad', gap: true },
      ],
      fields: [
        {
          id: 'apptStudentLevel',
          label: 'Current Class / Level',
          options: ['Classes 8–10', 'Classes 11–12', 'Undergraduate / College', 'Recent Graduate'],
        },
        {
          id: 'apptStudentGoal',
          label: 'Primary Focus',
          options: [
            '5-Dimensional Career Assessment',
            'Subject & Stream Selection',
            'College & Course Shortlisting',
            'Personalised Career Mapping',
            'Higher Education (UG/PG)',
          ],
        },
      ],
    },
    professionals: {
      label: 'Professionals',
      inquiryType: 'counselling',
      stageValue: 'professional',
      summaryTitle: 'For Working Professionals',
      summaryDesc: 'Strategic career transitions, upskilling pathways, and higher-education planning aligned with your growth goals.',
      highlights: [
        'Advanced Scientific Career & EQ Assessment',
        'Career Pivot & Role Transition Strategy',
        'Executive & Upskilling Pathway Mapping',
      ],
      fields: [
        {
          id: 'apptProfExp',
          label: 'Years of Experience',
          options: ['0–2 Years', '3–5 Years', '6–10 Years', '10+ Years'],
        },
        {
          id: 'apptProfGoal',
          label: 'Primary Objective',
          options: [
            'Career Transition / Pivot',
            'Profile Building & Upskilling',
            'Higher Education / MBA',
            '5-Dimensional Career Assessment',
          ],
        },
      ],
    },
    abroad: {
      label: 'Abroad Studies',
      inquiryType: 'counselling',
      stageValue: 'study-abroad',
      summaryTitle: 'Overseas Education',
      summaryDesc: 'End-to-end global admissions mentoring across Europe, the UK, USA, Canada, Australia, and leading universities.',
      highlights: [
        'Unbiased Country & University Shortlisting',
        'SOP, LOR & Scholarship Application Support',
        'Visa Documentation & Pre-Departure Readiness',
      ],
      fields: [
        {
          id: 'apptAbroadDest',
          label: 'Preferred Destination',
          options: [
            'Europe / Germany',
            'United Kingdom',
            'United States',
            'Canada',
            'Australia / New Zealand',
            'Ireland / Singapore',
            'Not Decided Yet',
          ],
        },
        {
          id: 'apptAbroadLevel',
          label: 'Target Degree Level',
          options: ['Master’s / MS', 'Bachelor’s / UG', 'MBA / Executive', 'PhD / Research'],
        },
      ],
    },
    'online-degrees': {
      label: 'Online Degrees',
      inquiryType: 'counselling',
      stageValue: 'online-degrees',
      summaryTitle: 'Online Degrees',
      summaryDesc: 'Flexible UGC-entitled online UG, PG, and MBA programmes from top-ranked colleges in India and abroad for working professionals.',
      highlights: [
        'Top-Ranked Colleges in India & Abroad',
        'UGC-Entitled Flexible UG, PG & MBA Tracks',
        'Matched to Your Career Goals & Schedule',
      ],
      fields: [
        {
          id: 'apptOnlineProg',
          label: 'Programme Type',
          options: [
            'Online MBA / Executive MBA',
            'Online PG (MCA / M.Com / MA)',
            'Online UG (BBA / BCA / B.Com)',
            'Global Online Degree',
          ],
        },
        {
          id: 'apptOnlineRegion',
          label: 'Preferred Region',
          options: ['Top-Ranked Colleges in India', 'Abroad / International Universities', 'Both India & Abroad'],
        },
      ],
    },
    ielts: {
      label: 'IELTS',
      inquiryType: 'counselling',
      stageValue: 'ielts',
      summaryTitle: 'IELTS Preparation',
      summaryDesc: 'Structured IELTS Academic & General Training with personalised band-improvement coaching and mock tests.',
      highlights: [
        'All 4 Modules: Listening, Reading, Writing, Speaking',
        'Personalised Feedback & Practice Sessions',
        'Target Band Strategy for Admissions & Visas',
      ],
      fields: [
        {
          id: 'apptIeltsModule',
          label: 'IELTS Module',
          options: ['IELTS Academic', 'IELTS General Training', 'Not Sure Yet'],
        },
        {
          id: 'apptIeltsTarget',
          label: 'Target Band / Timeline',
          options: ['Band 7.0+ (1–2 Months)', 'Band 7.5+ (1–2 Months)', 'Exam in 3+ Months', 'Just Starting Prep'],
        },
      ],
    },
  };

  let currentInquiryType = 'counselling';

  function renderCategoryDetails(catKey) {
    const cfg = appointmentCategories[catKey] || appointmentCategories.students;
    currentInquiryType = cfg.inquiryType;

    if (apptSummaryTitle) apptSummaryTitle.textContent = cfg.summaryTitle;
    if (apptSummaryDesc) apptSummaryDesc.textContent = cfg.summaryDesc;
    if (apptSummaryList) {
      apptSummaryList.innerHTML = cfg.highlights
        .map((h) =>
          typeof h === 'string'
            ? `<li>${h}</li>`
            : `<li${h.gap ? ' class="mt-3 pt-2" style="border-top:1px solid rgba(255,255,255,0.18);"' : ''}>${h.text}</li>`
        )
        .join('');
    }

    if (apptDynamicFields) {
      apptDynamicFields.innerHTML = cfg.fields
        .map(
          (field) => `
            <div class="col-12 col-sm-6">
              <label for="${field.id}" class="form-label">${field.label}</label>
              <select class="form-select rts-input" id="${field.id}" data-dynamic-label="${field.label}">
                ${field.options.map((opt) => `<option value="${opt}">${opt}</option>`).join('')}
              </select>
            </div>
          `
        )
        .join('');
    }
  }

  if (apptCategory) {
    apptCategory.addEventListener('change', (e) => {
      renderCategoryDetails(e.target.value);
    });
    renderCategoryDetails(apptCategory.value || 'students');
  }

  const modalTriggerMap = {
    counselling: {
      category: 'students',
      title: 'Book an Appointment',
      subtitle: 'Choose your consultation category to see tailored session details and reserve your slot.',
    },
    callback: {
      category: 'students',
      title: 'Request a Call Back',
      subtitle: 'Share your details and our career counsellor will call you back at your preferred time.',
    },
    assessment: {
      category: 'students',
      title: 'Start 5-Dimensional Assessment',
      subtitle: 'Schedule your 5-Dimensional Scientific Career Assessment & Personalised Career Mapping session.',
    },
    'study-abroad': {
      category: 'abroad',
      title: 'Book Study-Abroad Consultation',
      subtitle: 'Explore top universities across Europe, the UK, USA, Canada, Australia & more.',
    },
    'online-degrees': {
      category: 'online-degrees',
      title: 'Explore Online Degrees',
      subtitle: 'Get matched with top-ranked online UG, PG, and MBA programmes in India and abroad.',
    },
    ielts: {
      category: 'ielts',
      title: 'IELTS Training Consultation',
      subtitle: 'Build a structured IELTS preparation plan tailored to your target band score.',
    },
    professionals: {
      category: 'professionals',
      title: 'Professional Career Consultation',
      subtitle: 'Discuss career transitions, upskilling, and higher education options with our experts.',
    },
  };

  function openModal(type) {
    const preset = modalTriggerMap[type] || modalTriggerMap.counselling;
    if (modalTitle) modalTitle.textContent = preset.title;
    if (modalSubtitle) modalSubtitle.textContent = preset.subtitle;
    if (apptCategory) {
      apptCategory.value = preset.category;
      renderCategoryDetails(preset.category);
    }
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
      const catKey = apptCategory ? apptCategory.value : 'students';
      const cfg = appointmentCategories[catKey] || appointmentCategories.students;

      const dynamicSummary = Array.from(modalForm.querySelectorAll('[data-dynamic-label]'))
        .map((sel) => `${sel.getAttribute('data-dynamic-label')}: ${sel.value}`)
        .join(' | ');
      const modeVal = modalForm.querySelector('#apptMode')?.value || 'Online (Video Call)';

      const payload = {
        inquiry_type: currentInquiryType,
        name: (modalForm.querySelector('#userName')?.value || '').trim(),
        email: (modalForm.querySelector('#userEmail')?.value || '').trim(),
        phone: (modalForm.querySelector('#userPhone')?.value || '').trim(),
        stage: cfg.stageValue,
        message: `Category: ${cfg.label} | ${dynamicSummary} | Mode: ${modeVal}`,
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
          formFeedback.textContent = data.message || (data.success ? 'Appointment request submitted!' : 'Could not submit request.');
        }
        if (data.success) {
          modalForm.reset();
          if (apptCategory) {
            apptCategory.value = catKey;
            renderCategoryDetails(catKey);
          }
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

  // 2C. Standalone Book an Appointment Page (book-appointment.php)
  const standaloneApptForm = document.getElementById('standaloneApptForm');
  const saCategory = document.getElementById('saCategory');
  const saDynamicFields = document.getElementById('saDynamicFields');
  const saDetailTitle = document.getElementById('saDetailTitle');
  const saDetailDesc = document.getElementById('saDetailDesc');
  const saDetailList = document.getElementById('saDetailList');
  const saDetailAudience = document.getElementById('saDetailAudience');
  const saFeedback = document.getElementById('saFeedback');

  const standaloneAudiences = {
    students: 'School Students (Classes 8–12), Undergraduates & Recent Graduates',
    professionals: 'Working Professionals & Mid-Career Aspirants',
    abroad: 'Undergraduate, Master’s & International Study Aspirants',
    'online-degrees': 'Working Professionals & Flexible-Degree Learners (India & Abroad)',
    ielts: 'Study-Abroad & Global Migration Candidates',
  };

  function renderStandaloneCategory(catKey) {
    const cfg = appointmentCategories[catKey] || appointmentCategories.students;
    if (saDetailTitle) saDetailTitle.textContent = cfg.summaryTitle;
    if (saDetailDesc) saDetailDesc.textContent = cfg.summaryDesc;
    if (saDetailList) {
      saDetailList.innerHTML = cfg.highlights
        .map((h) =>
          typeof h === 'string'
            ? `<li>${h}</li>`
            : `<li${h.gap ? ' class="mt-3 pt-2" style="border-top:1px solid rgba(255,255,255,0.18);"' : ''}>${h.text}</li>`
        )
        .join('');
    }
    if (saDetailAudience) {
      saDetailAudience.textContent = standaloneAudiences[catKey] || standaloneAudiences.students;
    }
    if (saDynamicFields) {
      saDynamicFields.innerHTML = cfg.fields
        .map(
          (field) => `
            <div class="col-12 col-sm-6">
              <label for="sa_${field.id}" class="form-label">${field.label}</label>
              <select class="form-select rts-input" id="sa_${field.id}" data-sa-label="${field.label}">
                ${field.options.map((opt) => `<option value="${opt}">${opt}</option>`).join('')}
              </select>
            </div>
          `
        )
        .join('');
    }
  }

  if (standaloneApptForm && saCategory) {
    const initialTrack = standaloneApptForm.getAttribute('data-initial-track') || saCategory.value || 'students';
    saCategory.value = initialTrack;
    renderStandaloneCategory(initialTrack);

    saCategory.addEventListener('change', (e) => {
      renderStandaloneCategory(e.target.value);
    });

    standaloneApptForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = standaloneApptForm.querySelector('button[type="submit"]');
      const catKey = saCategory.value;
      const cfg = appointmentCategories[catKey] || appointmentCategories.students;

      const dynamicSummary = Array.from(standaloneApptForm.querySelectorAll('[data-sa-label]'))
        .map((sel) => `${sel.getAttribute('data-sa-label')}: ${sel.value}`)
        .join(' | ');
      const modeVal = standaloneApptForm.querySelector('#saMode')?.value || 'Online (Video Call)';
      const notesVal = (standaloneApptForm.querySelector('#saNotes')?.value || '').trim();

      const payload = {
        inquiry_type: cfg.inquiryType,
        name: (standaloneApptForm.querySelector('#saName')?.value || '').trim(),
        email: (standaloneApptForm.querySelector('#saEmail')?.value || '').trim(),
        phone: (standaloneApptForm.querySelector('#saPhone')?.value || '').trim(),
        stage: cfg.stageValue,
        message: `Category: ${cfg.label} | ${dynamicSummary} | Mode: ${modeVal}${notesVal ? ` | Notes: ${notesVal}` : ''}`,
      };

      if (submitBtn) submitBtn.disabled = true;
      if (saFeedback) saFeedback.textContent = 'Submitting your appointment request...';

      try {
        const res = await fetch('api/submit-lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (saFeedback) {
          saFeedback.textContent = data.message || (data.success ? 'Appointment request submitted!' : 'Could not submit request.');
        }
        if (data.success) {
          standaloneApptForm.reset();
          saCategory.value = catKey;
          renderStandaloneCategory(catKey);
        }
      } catch (err) {
        if (saFeedback) {
          saFeedback.textContent = 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // 2D. Review Submission Form (Admin-Moderated — book-appointment.php)
  const reviewSubmitForm = document.getElementById('reviewSubmitForm');
  const revStarPicker = document.getElementById('revStarPicker');
  const revRatingInput = document.getElementById('revRating');
  const revFeedback = document.getElementById('revFeedback');

  if (revStarPicker && revRatingInput) {
    const starBtns = Array.from(revStarPicker.querySelectorAll('.appt-star-btn'));
    const paintStars = (val) => {
      starBtns.forEach((btn) => {
        const r = parseInt(btn.getAttribute('data-rating'), 10);
        btn.classList.toggle('is-active', r <= val);
      });
    };
    starBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = parseInt(btn.getAttribute('data-rating'), 10) || 5;
        revRatingInput.value = String(val);
        paintStars(val);
      });
    });
  }

  if (reviewSubmitForm) {
    reviewSubmitForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = reviewSubmitForm.querySelector('button[type="submit"]');
      const payload = {
        client_name: (reviewSubmitForm.querySelector('#revName')?.value || '').trim(),
        client_role: (reviewSubmitForm.querySelector('#revRole')?.value || '').trim(),
        company_or_university: (reviewSubmitForm.querySelector('#revInst')?.value || '').trim(),
        rating: parseInt(revRatingInput?.value || '5', 10),
        quote: (reviewSubmitForm.querySelector('#revQuote')?.value || '').trim(),
      };

      if (submitBtn) submitBtn.disabled = true;
      if (revFeedback) revFeedback.textContent = 'Submitting your review...';

      try {
        const res = await fetch('api/submit-review.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (revFeedback) {
          revFeedback.textContent = data.message || (data.success ? 'Review submitted for admin approval!' : 'Could not submit review.');
        }
        if (data.success) {
          reviewSubmitForm.reset();
          if (revRatingInput) revRatingInput.value = '5';
          if (revStarPicker) {
            revStarPicker.querySelectorAll('.appt-star-btn').forEach((b) => b.classList.add('is-active'));
          }
        }
      } catch (err) {
        if (revFeedback) {
          revFeedback.textContent = 'Network error. Please try again.';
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
      '.five-dim-card',
      '.five-dim-summary-card',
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
