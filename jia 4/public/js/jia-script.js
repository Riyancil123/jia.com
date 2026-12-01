/**
 * JIA Learning - Interactive Logic
 * Handles Theme Toggle, Mobile Menu, Scroll Reveal, CBT Tabs, Accordions, Filtering, Video Modal, and Live Timers
 */

document.addEventListener('DOMContentLoaded', () => {
  // 0. Theme Toggle (Light / Dark Mode)
  const themeToggleBtn = document.getElementById('themeToggleBtn');
  const rootEl = document.documentElement;

  function applyTheme(theme) {
    if (theme === 'dark') {
      rootEl.setAttribute('data-theme', 'dark');
    } else {
      rootEl.removeAttribute('data-theme');
    }
    try {
      localStorage.setItem('jia_theme', theme);
    } catch (e) {}
  }

  // Sync initial attribute
  try {
    const saved = localStorage.getItem('jia_theme');
    if (saved === 'dark') {
      rootEl.setAttribute('data-theme', 'dark');
    }
  } catch (e) {}

  if (themeToggleBtn) {
    themeToggleBtn.addEventListener('click', () => {
      const isDark = rootEl.getAttribute('data-theme') === 'dark';
      applyTheme(isDark ? 'light' : 'dark');
    });
  }

  // 1. Mobile Menu Toggle with Backdrop & Outside Click
  const mobileToggle = document.getElementById('mobileMenuToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  let drawerBackdrop = document.getElementById('drawerBackdrop');

  if (!drawerBackdrop) {
    drawerBackdrop = document.createElement('div');
    drawerBackdrop.id = 'drawerBackdrop';
    drawerBackdrop.className = 'mobile-drawer-backdrop';
    document.body.appendChild(drawerBackdrop);
  }

  window.toggleMobileMenu = function(open) {
    if (!mobileDrawer) return;
    const shouldOpen = open !== undefined ? open : !mobileDrawer.classList.contains('open');
    mobileDrawer.classList.toggle('open', shouldOpen);
    drawerBackdrop.classList.toggle('open', shouldOpen);
    if (mobileToggle) {
      mobileToggle.innerHTML = shouldOpen 
        ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>'
        : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>';
    }
  };

  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      window.toggleMobileMenu();
    });

    drawerBackdrop.addEventListener('click', () => {
      window.toggleMobileMenu(false);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') window.toggleMobileMenu(false);
    });
  }

  // 1b. Mobile Floating Bottom Action Bar Injection (if not already present in HTML)
  if (!document.querySelector('.mobile-bottom-bar')) {
    const bottomBar = document.createElement('div');
    bottomBar.className = 'mobile-bottom-bar';
    bottomBar.id = 'mobileBottomBar';
    bottomBar.innerHTML = `
      <div class="mobile-bottom-inner">
        <div class="mobile-bottom-info">
          <span class="mobile-bottom-badge">TRY OUT CBT 2027</span>
          <span class="mobile-bottom-title">Simulasi Ujian Gratis</span>
        </div>
        <button type="button" onclick="if(typeof switchView==='function') switchView('paket-bimbingan')" class="btn btn-primary mobile-bottom-cta">
          Daftar CBT &rsaquo;
        </button>
      </div>
    `;
    document.body.appendChild(bottomBar);
  }

  // 1c. Swipe Hint Indicator for Mobile Carousels
  if (window.innerWidth <= 768) {
    const swipeTargets = document.querySelectorAll('.pilar-cards-grid, .video-grid, .testimonials-grid, .roadmap-grid, .mentor-grid, .ekosistem-grid');
    swipeTargets.forEach(target => {
      if (target && !target.previousElementSibling?.classList?.contains('swipe-hint')) {
        const hint = document.createElement('div');
        hint.className = 'swipe-hint';
        hint.innerHTML = '<span style="display:inline-flex; vertical-align:middle; margin-right:4px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span> Geser ke samping untuk lihat opsi lain';
        target.parentNode.insertBefore(hint, target);
      }
    });
  }

  // 2. Sticky Navbar scroll effect
  const siteHeader = document.querySelector('.site-header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) {
      siteHeader?.classList.add('scrolled');
    } else {
      siteHeader?.classList.remove('scrolled');
    }
  });

  // 3. Hero CBT Mockup Interactive Tabs
  const cbtTabs = document.querySelectorAll('.cbt-tab-btn');
  const cbtTestTitle = document.querySelector('.cbt-test-title');
  const cbtTestKicker = document.querySelector('.cbt-test-kicker');
  const cbtScoreTarget = document.querySelector('.cbt-score-target strong');

  if (cbtTabs.length) {
    const tabContents = {
      jadwal: {
        kicker: 'Simulasi CBT SMA Unggulan',
        title: 'Try Out Akbar TKA Seri 1 - 2027',
        target: '850+ Poin'
      },
      analisis: {
        kicker: 'Evaluasi Berbasis IRT',
        title: 'Rapor Kemampuan Subtes & Analisis Kelemahan',
        target: 'Top 5% Nasional'
      },
      soal: {
        kicker: 'Bank Soal & Pembahasan',
        title: 'Bedah 30 Soal HOTS Matematika & Sains',
        target: 'Target Akurasi 90%'
      },
      profil: {
        kicker: 'Pemetaan Target Sekolah',
        title: 'Portofolio Nilai Pejuang SMA Unggulan',
        target: 'Target: SMA Pradita'
      }
    };

    cbtTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        cbtTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const key = tab.getAttribute('data-tab');
        if (tabContents[key] && cbtTestTitle && cbtScoreTarget) {
          if (cbtTestKicker) cbtTestKicker.textContent = tabContents[key].kicker;
          cbtTestTitle.textContent = tabContents[key].title;
          cbtScoreTarget.textContent = tabContents[key].target;
        }
      });
    });
  }

  // 4. Hero Countdown Timer
  const timerBadge = document.getElementById('cbtTimer');
  if (timerBadge) {
    let secondsLeft = 42 * 60 + 15; // 42 minutes 15 seconds
    setInterval(() => {
      if (secondsLeft > 0) {
        secondsLeft--;
        const mins = Math.floor(secondsLeft / 60);
        const secs = secondsLeft % 60;
        timerBadge.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      }
    }, 1000);
  }

  // 5. FAQ Accordion Expand / Collapse
  const accordionItems = document.querySelectorAll('.accordion-item');
  if (accordionItems.length) {
    accordionItems.forEach(item => {
      const header = item.querySelector('.accordion-header');
      if (header) {
        header.addEventListener('click', () => {
          const isActive = item.classList.contains('active');
          accordionItems.forEach(other => {
            if (other !== item) other.classList.remove('active');
          });
          item.classList.toggle('active', !isActive);
        });
      }
    });
  }

  // 6. FAQ Search Filter
  const faqSearchInput = document.getElementById('faqSearchInput');
  if (faqSearchInput && accordionItems.length) {
    faqSearchInput.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();
      accordionItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(query) ? 'block' : 'none';
      });
    });
  }

  // 7. Generic Filter Tabs (Program, Testimoni, FAQ categories)
  const filterTabs = document.querySelectorAll('.filter-tab');
  if (filterTabs.length) {
    filterTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const group = tab.parentElement.querySelectorAll('.filter-tab');
        group.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const category = tab.getAttribute('data-filter');
        const filterGroup = tab.parentElement.getAttribute('data-target-group');

        if (filterGroup) {
          const cards = document.querySelectorAll(`[data-group="${filterGroup}"]`);
          cards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            if (!category || category === 'all' || cardCat === category || cardCat?.includes(category)) {
              card.style.display = '';
            } else {
              card.style.display = 'none';
            }
          });
          if (typeof window.refreshScrollReveal === 'function') {
            window.refreshScrollReveal();
          }
        }
      });
    });
  }

  // 8. Video Modal Popup (Interactive YouTube Player)
  const videoCards = document.querySelectorAll('.video-card');
  const videoModal = document.getElementById('videoModal');
  const modalClose = document.getElementById('modalClose');
  const videoModalTitle = document.getElementById('videoModalTitle');
  const videoPlayerIframe = document.getElementById('videoPlayerIframe');
  const videoPlayerPlaceholder = document.getElementById('videoPlayerPlaceholder');

  function closeVideoModal() {
    if (!videoModal) return;
    videoModal.classList.remove('open');
    if (videoPlayerIframe) {
      videoPlayerIframe.src = '';
      videoPlayerIframe.style.display = 'none';
    }
    if (videoPlayerPlaceholder) {
      videoPlayerPlaceholder.style.display = 'flex';
    }
  }

  if (videoCards.length && videoModal) {
    videoCards.forEach(card => {
      card.addEventListener('click', () => {
        const title = card.getAttribute('data-video-title') || card.querySelector('.video-card-title')?.textContent || 'Cuplikan Pembelajaran TKA';
        const embedUrl = card.getAttribute('data-video-embed');
        const ytId = card.getAttribute('data-video-id');

        if (videoModalTitle) videoModalTitle.textContent = title;

        const finalEmbed = embedUrl || (ytId ? `https://www.youtube-nocookie.com/embed/${ytId}?autoplay=1` : 'https://www.youtube-nocookie.com/embed/GsnANfe4UQw?autoplay=1');

        if (videoPlayerIframe) {
          videoPlayerIframe.src = finalEmbed;
          videoPlayerIframe.style.display = 'block';
          if (videoPlayerPlaceholder) videoPlayerPlaceholder.style.display = 'none';
        }

        videoModal.classList.add('open');
      });
    });

    if (modalClose) {
      modalClose.addEventListener('click', closeVideoModal);
    }

    videoModal.addEventListener('click', (e) => {
      if (e.target === videoModal) {
        closeVideoModal();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && videoModal.classList.contains('open')) {
        closeVideoModal();
      }
    });
  }

  // 9. Smooth Scroll Reveal (IntersectionObserver Powered)
  function setupScrollReveal() {
    if (!('IntersectionObserver' in window)) return;

    document.documentElement.classList.add('has-scroll-reveal');

    const autoSelectors = [
      '.section-header-center',
      '.section-header-split',
      '.pilar-card',
      '.official-pillar-card',
      '.official-book-card',
      '.official-benefit-card',
      '.official-mentor-card',
      '.mettl-why-card',
      '.mettl-metric-box',
      '.mettl-campus-logo-card',
      '.mettl-article-card',
      '.mettl-trust-strip',
      '.mettl-bottom-card',
      '.kl-item-card',
      '.kl-mission-card',
      '.kl-schedule-panel',
      '.ekosistem-card',
      '.video-card',
      '.program-pkg-card',
      '.book-showcase-box',
      '.mentor-card',
      '.testi-card',
      '.qa-session-box',
      '.consultation-card',
      '.stat-metric-card',
      '.impact-stat-card',
      '.accordion-item',
      '.faq-help-card',
      '.faq-demo-cbt-card',
      '.release-update-card'
    ];

    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          if (entry.target.classList.contains('mettl-metric-box')) {
            animateMetricCounter(entry.target.querySelector('.mettl-metric-val'));
          }
          observer.unobserve(entry.target);
        }
      });
    }, { root: null, rootMargin: '0px 0px -30px 0px', threshold: 0.06 });

    function animateMetricCounter(el) {
      if (!el || el.dataset.counted === '1') return;
      const raw = (el.textContent || '').trim();
      const match = raw.match(/^([\d.]+)(.*)$/);
      if (!match) return;
      const targetNum = parseFloat(match[1]);
      const suffix = match[2] || '';
      const hasDecimal = match[1].includes('.');
      if (isNaN(targetNum) || targetNum <= 0) return;

      el.dataset.counted = '1';
      const duration = 850;
      const start = performance.now();

      function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = targetNum * eased;
        el.textContent = (hasDecimal ? current.toFixed(1) : Math.round(current)) + suffix;
        if (progress < 1) {
          requestAnimationFrame(tick);
        } else {
          el.textContent = raw;
        }
      }
      requestAnimationFrame(tick);
    }

    function observeAll() {
      const targets = document.querySelectorAll(autoSelectors.join(', ') + ', .scroll-reveal');
      targets.forEach(el => {
        el.classList.add('scroll-reveal');
        if (el.parentElement) {
          const siblings = Array.from(el.parentElement.children);
          const idx = siblings.indexOf(el);
          if (idx > 0 && idx < 6) {
            el.style.transitionDelay = (idx * 65) + 'ms';
          }
        }
        // Check visibility only if element is currently rendered (not inside display:none tab)
        if (el.offsetParent === null) return;
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
          el.classList.add('revealed');
          if (el.classList.contains('mettl-metric-box')) {
            animateMetricCounter(el.querySelector('.mettl-metric-val'));
          }
        } else if (!el.classList.contains('revealed')) {
          revealObserver.observe(el);
        }
      });
    }

    observeAll();

    window.refreshScrollReveal = function() {
      setTimeout(observeAll, 45);
    };
  }

  setupScrollReveal();
});

// ==================== KITALULUS-STYLE HOME SEARCH -> PROGRAM DIRECTORY FILTER ====================
window.klApplyFilter = function(query, category) {
  const grid = document.getElementById('klProgramDirectoryGrid');
  if (!grid) return;

  const q = (query || '').trim().toLowerCase();
  const cat = (category || 'all').toLowerCase();
  const cards = grid.querySelectorAll('.kl-item-card');
  let visible = 0;

  cards.forEach((card) => {
    const cardCat = (card.getAttribute('data-kl-cat') || '').toLowerCase();
    const keywords = (card.getAttribute('data-kl-keywords') || card.textContent || '').toLowerCase();
    const matchCat = cat === 'all' || cardCat.includes(cat);
    const matchQ = !q || keywords.includes(q);

    if (matchCat && matchQ) {
      card.style.display = 'flex';
      visible++;
    } else {
      card.style.display = 'none';
    }
  });

  const emptyEl = document.getElementById('klProgramEmptyState');
  if (emptyEl) {
    emptyEl.style.display = visible === 0 ? 'block' : 'none';
  }
};

window.klSearchToProgram = function(e) {
  if (e && e.preventDefault) e.preventDefault();
  const q = document.getElementById('klHomeSearchInput')?.value || '';
  const cat = document.getElementById('klHomeCategorySelect')?.value || 'all';
  if (typeof window.switchView === 'function') {
    window.switchView('paket-bimbingan');
  }
  const progInput = document.getElementById('klProgramSearchInput');
  if (progInput) progInput.value = q;
  document.querySelectorAll('#kl-program-directory .kl-dir-tab').forEach((btn) => {
    btn.classList.toggle('active', btn.getAttribute('data-kl-filter') === cat);
  });
  window.klApplyFilter(q, cat);
  setTimeout(() => {
    const sec = document.getElementById('kl-program-directory');
    if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 120);
  return false;
};

window.klQuickJump = function(query, cat) {
  const input = document.getElementById('klHomeSearchInput');
  const selectEl = document.getElementById('klHomeCategorySelect');
  if (input) input.value = query;
  if (selectEl) selectEl.value = cat || 'all';
  window.klSearchToProgram();
};

window.klSetProgramFilter = function(cat, btn) {
  document.querySelectorAll('#kl-program-directory .kl-dir-tab').forEach((b) => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
  const q = document.getElementById('klProgramSearchInput')?.value || '';
  window.klApplyFilter(q, cat);
};

window.klFilterProgramPage = function() {
  const q = document.getElementById('klProgramSearchInput')?.value || '';
  const activeTab = document.querySelector('#kl-program-directory .kl-dir-tab.active');
  const cat = activeTab ? activeTab.getAttribute('data-kl-filter') : 'all';
  window.klApplyFilter(q, cat);
};

window.klResetProgramFilter = function() {
  const input = document.getElementById('klProgramSearchInput');
  if (input) input.value = '';
  document.querySelectorAll('#kl-program-directory .kl-dir-tab').forEach((b) => {
    b.classList.toggle('active', b.getAttribute('data-kl-filter') === 'all');
  });
  window.klApplyFilter('', 'all');
};
