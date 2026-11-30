(() => {
  const iconPaths = {
    calendar: 'M3 6h18v15H3z M7 3v6m10-6v6M3 11h18',
    layers: 'm2 8 10-5 10 5-10 5z M2 12l10 5 10-5M2 16l10 5 10-5',
    team: 'M4 21v-3a6 6 0 0 1 12 0v3 M14 4a4 4 0 0 1 0 8M18 15a5 5 0 0 1 3 5 M13 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0',
    office: 'M3 21h18M5 21V7l9-4v18m0-12h5v12M8 9v2m3-3v2m-3 4v2m3-3v2',
    leaf: 'M3 20C3 9 9 4 21 3c0 10-3 16-13 16M3 21 16 9',
    lamp: 'M6 21V7a4 4 0 0 1 4-4h7l3 4h-8M3 21h6',
    energy: 'm14 2-10 12h7l-1 8 10-13h-7z',
    pipe: 'M2 6h9v8h11m-20-4h5v8h15M3 4v8m17 0v8',
    solar: 'm5 5-3 12h20L19 5zM4 11h16M10 5 8 17m6-12 2 12m-4 0v4m-5 0h10',
    medical: 'M3 7h18v14H3zM8 7V4h8v3m-4 3v8m-4-4h8',
    tree: 'm12 2-6 8h3l-5 7h16l-5-7h3zM12 17v5',
    shield: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
    award: 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zm-3.5-1.5L7 22l5-3 5 3-1.5-8.5',
    check: 'M20 6 9 17l-5-5',
    'hard-hat': 'M2 18h20M4 18v-2a8 8 0 0 1 16 0v2M10 10V5a2 2 0 0 1 4 0v5',
    briefcase: 'M3 7h18v12H3zM8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18',
    truck: 'M1 3h15v13H1zM16 8h4l3 3v5h-7V8zM5.5 18.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zm13 0a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
    trending: 'M23 6 13.5 15.5l-5-5L1 18M17 6h6v6',
    users: 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm14 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'
  };

  // Render inline SVG icons for any element with [data-icon]
  document.querySelectorAll('[data-icon]').forEach((el) => {
    const key = el.getAttribute('data-icon');
    const path = iconPaths[key] || iconPaths.layers;
    el.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${path}"/></svg>`;
  });

  // Mobile Menu Drawer
  const toggle = document.querySelector('#toggle');
  const nav = document.querySelector('#nav');
  if (toggle && nav) {
    const setMenu = (open) => {
      toggle.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('open', open);
      toggle.textContent = open ? 'Close' : 'Menu';
    };
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') === 'false'));
    nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('open')) {
        setMenu(false);
        toggle.focus();
      }
    });
  }

  // Smooth Scroll / Page-Load Reveal Animations
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
  if (revealEls.length) {
    const showEl = (el) => {
      if (el.classList.contains('revealed')) return;
      const delay = Number(el.getAttribute('data-delay')) || 0;
      if (delay > 0) el.style.transitionDelay = `${delay}ms`;
      el.classList.add('revealed');
    };

    if (motion.matches || !('IntersectionObserver' in window)) {
      revealEls.forEach(showEl);
    } else {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          showEl(entry.target);
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

      revealEls.forEach((el) => observer.observe(el));

      // Ensure elements skipped during rapid scrollbar jumps also reveal
      let scrollTick = false;
      window.addEventListener('scroll', () => {
        if (scrollTick) return;
        scrollTick = true;
        requestAnimationFrame(() => {
          revealEls.forEach((el) => {
            if (!el.classList.contains('revealed') && el.getBoundingClientRect().top < window.innerHeight * 0.96) {
              showEl(el);
              observer.unobserve(el);
            }
          });
          scrollTick = false;
        });
      }, { passive: true });
    }
  }

  // Metrics Animated Counter (24+, 1,512+, 50+, 100+)
  const counterEls = document.querySelectorAll('[data-countup]');
  if (counterEls.length) {
    const animateCounter = (el) => {
      const raw = (el.getAttribute('data-countup') || el.textContent || '').trim();
      const match = raw.match(/^([\d,]+)(.*)$/);
      if (!match) return;
      const target = Number(match[1].replace(/,/g, ''));
      const suffix = match[2] || '';
      if (!Number.isFinite(target) || target <= 0) return;
      if (motion.matches) {
        el.textContent = target.toLocaleString() + suffix;
        return;
      }
      const duration = 1400;
      const start = performance.now();
      const step = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(target * eased);
        el.textContent = current.toLocaleString() + suffix;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = target.toLocaleString() + suffix;
        }
      };
      requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        });
      }, { threshold: 0.35 });
      counterEls.forEach((el) => counterObserver.observe(el));
    } else {
      counterEls.forEach(animateCounter);
    }
  }

  // Dynamic Right-Side Sector Slider + Interactive Dots (Hero left plays Oishi Video.mp4)
  const slides = Array.isArray(window.__SLIDES__) ? window.__SLIDES__ : [];
  const sectorFrames = Array.from(document.querySelectorAll('.sector'));
  const dots = Array.from(document.querySelectorAll('.slider-dot'));
  if (sectorFrames.length > 0 && slides.length > 0) {
    const intervalMs = Number(window.__SLIDER_INTERVAL__) || 6500;
    let index = 0;
    let timer = null;

    const syncDots = () => {
      dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
    };

    const paintFrame = (frame, slot) => {
      const slide = slides[(index + slot) % slides.length];
      if (!slide) return;
      const layer = document.createElement('div');
      layer.className = 'slide-image';
      layer.style.backgroundImage = `url("${slide.image}")`;
      const previous = frame.querySelector('.slide-image');
      frame.prepend(layer);
      if (previous) {
        if (!motion.matches) {
          layer.animate(
            [
              { opacity: 0, transform: 'translateX(3%) scale(1.06)' },
              { opacity: 1, transform: 'translateX(0) scale(1)' }
            ],
            { duration: 850, easing: 'ease-out' }
          );
        }
        previous.style.zIndex = '-1';
        setTimeout(() => previous.remove(), 900);
      }
      const span = frame.querySelector('span');
      if (span) span.textContent = slide.title;
      if (slide.link_url) frame.setAttribute('href', slide.link_url);
    };

    const heroCopy = document.querySelector('.hero-copy');
    const heroKickerEl = heroCopy?.querySelector('.kicker.light');
    const heroTitleMainEl = heroCopy?.querySelector('.hero-title-main');
    const heroAccentEl = heroCopy?.querySelector('h1 em');
    const heroIntroEl = heroCopy?.querySelector('p.intro');
    let slideTypeTimer = null;

    const updateHeroText = (slide) => {
      if (!heroCopy || !slide) return;
      if (slideTypeTimer) {
        clearTimeout(slideTypeTimer);
        slideTypeTimer = null;
      }
      const applyText = () => {
        if (heroKickerEl && slide.hero_kicker) heroKickerEl.textContent = slide.hero_kicker;
        if (heroTitleMainEl && slide.hero_headline) {
          heroTitleMainEl.textContent = '';
          String(slide.hero_headline).split(/\r?\n/).forEach((line, i) => {
            if (i > 0) heroTitleMainEl.appendChild(document.createElement('br'));
            heroTitleMainEl.appendChild(document.createTextNode(line));
          });
        }
        if (heroAccentEl && slide.hero_accent) {
          if (heroCopy.classList.contains('hero-style-5')) {
            const full = String(slide.hero_accent);
            heroAccentEl.setAttribute('data-hero-typing', full);
            heroAccentEl.textContent = '';
            let ci = 0;
            const typeStep = () => {
              if (ci < full.length) {
                heroAccentEl.textContent += full.charAt(ci);
                ci++;
                slideTypeTimer = setTimeout(typeStep, 38);
              }
            };
            slideTypeTimer = setTimeout(typeStep, 80);
          } else {
            heroAccentEl.textContent = slide.hero_accent;
          }
        }
        if (heroIntroEl && slide.hero_intro) heroIntroEl.textContent = slide.hero_intro;
      };

      if (!motion.matches) {
        heroCopy.animate(
          [
            { opacity: 0.35, transform: 'translateY(6px)' },
            { opacity: 1, transform: 'translateY(0)' }
          ],
          { duration: 420, easing: 'ease-out' }
        );
      }
      applyText();
    };

    const goToSlide = (newIndex) => {
      index = ((newIndex % slides.length) + slides.length) % slides.length;
      sectorFrames.forEach(paintFrame);
      syncDots();
      updateHeroText(slides[index]);

      const heroMode = window.__HERO_MODE__ || 'split_slider';
      const backdropImg = document.querySelector('.hero-backdrop-img');
      if (heroMode === 'still_slider' && backdropImg && slides[index]) {
        backdropImg.style.opacity = '0.28';
        backdropImg.style.transform = 'scale(1.03)';
        setTimeout(() => {
          backdropImg.src = slides[index].image;
          backdropImg.style.opacity = '1';
          backdropImg.style.transform = 'scale(1)';
        }, 220);
      }
    };

    const advance = () => goToSlide(index + 1);

    const schedule = () => {
      clearInterval(timer);
      if (!motion.matches && !document.hidden && slides.length > 1) {
        timer = setInterval(advance, intervalMs);
      }
    };

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        goToSlide(i);
        schedule();
      });
    });

    motion.addEventListener('change', schedule);
    document.addEventListener('visibilitychange', schedule);
    sectorFrames.forEach(paintFrame);
    syncDots();
    schedule();
  }

  // Project Filter Tabs (on /projects page)
  const filterTabs = document.querySelectorAll('[data-filter]');
  const projectCards = document.querySelectorAll('[data-project-status]');
  if (filterTabs.length && projectCards.length) {
    filterTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const filter = tab.getAttribute('data-filter');
        filterTabs.forEach((t) => t.classList.toggle('active', t === tab));
        projectCards.forEach((card) => {
          const status = card.getAttribute('data-project-status');
          card.style.display = (filter === 'all' || status === filter) ? '' : 'none';
        });
      });
    });
  }

  // Team Department Filter Tabs (on /about page)
  const teamTabs = document.querySelectorAll('.team-tab[data-dept]');
  const teamCards = document.querySelectorAll('.team-card[data-dept]');
  if (teamTabs.length && teamCards.length) {
    teamTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const dept = tab.getAttribute('data-dept');
        teamTabs.forEach((t) => t.classList.toggle('active', t === tab));
        teamCards.forEach((card) => {
          const match = dept === 'all' || card.getAttribute('data-dept') === dept;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Service Category Group Filter Tabs (on /services page)
  const svcTabs = document.querySelectorAll('.svc-tab[data-svc-filter]');
  const svcCards = document.querySelectorAll('.svc-card[data-svc-group]');
  if (svcTabs.length && svcCards.length) {
    svcTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const group = tab.getAttribute('data-svc-filter');
        svcTabs.forEach((t) => t.classList.toggle('active', t === tab));
        svcCards.forEach((card) => {
          const match = group === 'all' || card.getAttribute('data-svc-group') === group;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Projects Multi-Filter & Search (on /projects page)
  const projItems = Array.from(document.querySelectorAll('.proj-item'));
  if (projItems.length) {
    const statusBtns = document.querySelectorAll('[data-proj-status]');
    const searchEl = document.getElementById('proj-search');
    const catEl = document.getElementById('proj-cat');
    const yearEl = document.getElementById('proj-year');
    const locEl = document.getElementById('proj-loc');
    const countEl = document.getElementById('proj-visible-count');
    const emptyEl = document.getElementById('proj-empty');
    let activeStatus = 'all';

    const applyProjFilters = () => {
      const q = (searchEl?.value || '').trim().toLowerCase();
      const cat = catEl?.value || 'all';
      const yr = yearEl?.value || 'all';
      const loc = locEl?.value || 'all';
      let visible = 0;

      projItems.forEach((card) => {
        const okStatus = activeStatus === 'all' || card.getAttribute('data-status') === activeStatus;
        const okCat = cat === 'all' || card.getAttribute('data-category') === cat;
        const okYear = yr === 'all' || card.getAttribute('data-year') === yr;
        const okLoc = loc === 'all' || card.getAttribute('data-location') === loc;
        const okSearch = !q || (card.getAttribute('data-search') || '').includes(q);
        const show = okStatus && okCat && okYear && okLoc && okSearch;
        card.style.display = show ? '' : 'none';
        if (show) {
          card.classList.add('revealed');
          visible++;
        }
      });

      if (countEl) countEl.textContent = String(visible);
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
    };

    const resetProjFilters = () => {
      activeStatus = 'all';
      statusBtns.forEach((b) => b.classList.toggle('active', b.getAttribute('data-proj-status') === 'all'));
      if (searchEl) searchEl.value = '';
      if (catEl) catEl.value = 'all';
      if (yearEl) yearEl.value = 'all';
      if (locEl) locEl.value = 'all';
      applyProjFilters();
    };

    statusBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeStatus = btn.getAttribute('data-proj-status') || 'all';
        statusBtns.forEach((b) => b.classList.toggle('active', b === btn));
        applyProjFilters();
      });
    });

    [searchEl, catEl, yearEl, locEl].forEach((el) => {
      if (!el) return;
      el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', applyProjFilters);
    });

    document.getElementById('proj-reset')?.addEventListener('click', resetProjFilters);
    document.getElementById('proj-empty-reset')?.addEventListener('click', resetProjFilters);
  }

// Ongoing Projects Spotlight Slider (on /projects)
  const spotSlider = document.getElementById('projSpotlightSlider');
  if (spotSlider) {
    const slides = Array.from(spotSlider.querySelectorAll('.proj-spotlight-slide'));
    const dots = Array.from(spotSlider.querySelectorAll('.proj-spot-dot'));
    const prevBtns = spotSlider.querySelectorAll('.proj-spot-btn.prev');
    const nextBtns = spotSlider.querySelectorAll('.proj-spot-btn.next');
    const progressBar = spotSlider.querySelector('#projSpotProgressBar');
    let currentIndex = 0;
    let timer = null;
    const intervalMs = 4600;

    const resetProgressBar = () => {
      if (!progressBar) return;
      progressBar.style.transition = 'none';
      progressBar.style.width = '0%';
      void progressBar.offsetWidth; // Force CSS reflow
      progressBar.style.transition = `width ${intervalMs}ms linear`;
      progressBar.style.width = '100%';
    };

    const showSlide = (idx) => {
      if (!slides.length) return;
      currentIndex = (idx + slides.length) % slides.length;

      slides.forEach((slide, i) => {
        const isActive = i === currentIndex;
        slide.classList.toggle('is-active', isActive);
        slide.setAttribute('aria-hidden', String(!isActive));
      });

      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
      });

      resetProgressBar();
    };

    const next = () => showSlide(currentIndex + 1);
    const prev = () => showSlide(currentIndex - 1);

    const startTimer = () => {
      stopTimer();
      if (slides.length > 1) {
        timer = setInterval(next, intervalMs);
      }
    };

    const stopTimer = () => {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    };

    prevBtns.forEach((btn) => btn.addEventListener('click', (e) => {
      e.preventDefault();
      prev();
      startTimer();
    }));

    nextBtns.forEach((btn) => btn.addEventListener('click', (e) => {
      e.preventDefault();
      next();
      startTimer();
    }));

    dots.forEach((dot, i) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        showSlide(i);
        startTimer();
      });
    });

    // Touch swipe support
    let touchStartX = 0;
    spotSlider.addEventListener('touchstart', (e) => {
      if (e.changedTouches && e.changedTouches[0]) {
        touchStartX = e.changedTouches[0].screenX;
      }
    }, { passive: true });

    spotSlider.addEventListener('touchend', (e) => {
      if (e.changedTouches && e.changedTouches[0]) {
        const touchEndX = e.changedTouches[0].screenX;
        const diff = touchEndX - touchStartX;
        if (Math.abs(diff) > 40) {
          if (diff < 0) next();
          else prev();
          startTimer();
        }
      }
    }, { passive: true });

    // Initialize first slide progress and auto-play
    showSlide(0);
    startTimer();
  }

  // ==========================================================================
  // Projects Portfolio — "EXPLORE" 3D Coverflow Showcase Carousel
  // ==========================================================================
  const exploreStage = document.getElementById('projExploreStage');
  if (exploreStage) {
    const cards = Array.from(exploreStage.querySelectorAll('.proj-explore-card'));
    const dots = Array.from(exploreStage.querySelectorAll('.proj-explore-dot'));
    const prevBtn = document.getElementById('explorePrevBtn');
    const nextBtn = document.getElementById('exploreNextBtn');
    const currentNumEl = document.getElementById('exploreCurrentIndex');
    const total = cards.length;
    let currentIndex = 0;
    let timer = null;
    const intervalMs = 4800;

    const isMobile = () => window.innerWidth < 768;

    const updateCoverflow = () => {
      if (!total) return;

      const mobile = isMobile();
      const sideTranslate = mobile ? 78 : 68;
      const sideScale = mobile ? 0.78 : 0.82;
      const sideZ = mobile ? -40 : -60;

      cards.forEach((card, i) => {
        let d = i - currentIndex;
        if (d > total / 2) d -= total;
        if (d < -total / 2) d += total;

        card.classList.remove('is-active', 'is-prev', 'is-next', 'is-hidden');

        if (d === 0) {
          card.classList.add('is-active');
          card.setAttribute('aria-hidden', 'false');
          card.style.transform = 'translate3d(0, 0, 0) scale(1)';
          card.style.zIndex = '10';
          card.style.opacity = '1';
          card.style.filter = 'brightness(1)';
          card.style.pointerEvents = 'auto';
        } else if (d === -1) {
          card.classList.add('is-prev');
          card.setAttribute('aria-hidden', 'false');
          card.style.transform = `translate3d(-${sideTranslate}%, 0, ${sideZ}px) scale(${sideScale})`;
          card.style.zIndex = '5';
          card.style.opacity = '0.76';
          card.style.filter = 'brightness(0.85)';
          card.style.pointerEvents = 'auto';
        } else if (d === 1) {
          card.classList.add('is-next');
          card.setAttribute('aria-hidden', 'false');
          card.style.transform = `translate3d(${sideTranslate}%, 0, ${sideZ}px) scale(${sideScale})`;
          card.style.zIndex = '5';
          card.style.opacity = '0.76';
          card.style.filter = 'brightness(0.85)';
          card.style.pointerEvents = 'auto';
        } else {
          card.classList.add('is-hidden');
          card.setAttribute('aria-hidden', 'true');
          const offscreenX = d < 0 ? -120 : 120;
          card.style.transform = `translate3d(${offscreenX}%, 0, -120px) scale(0.65)`;
          card.style.zIndex = '1';
          card.style.opacity = '0';
          card.style.filter = 'brightness(0.6)';
          card.style.pointerEvents = 'none';
        }
      });

      // Update Dots
      dots.forEach((dot, i) => {
        const isActive = i === currentIndex;
        dot.classList.toggle('active', isActive);
        dot.setAttribute('aria-selected', String(isActive));
      });

      // Update Numeric Counter
      if (currentNumEl) {
        currentNumEl.textContent = String(currentIndex + 1).padStart(2, '0');
      }
    };

    const goToSlide = (idx) => {
      currentIndex = (idx % total + total) % total;
      updateCoverflow();
    };

    const nextSlide = () => goToSlide(currentIndex + 1);
    const prevSlide = () => goToSlide(currentIndex - 1);

    const startTimer = () => {
      stopTimer();
      if (total > 1) {
        timer = setInterval(nextSlide, intervalMs);
      }
    };

    const stopTimer = () => {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    };

    // Card click behavior: Side card click centers it, active card click opens case study
    cards.forEach((card, idx) => {
      card.addEventListener('click', (e) => {
        if (idx !== currentIndex) {
          e.preventDefault();
          e.stopPropagation();
          goToSlide(idx);
          startTimer();
        }
      });
    });

    // Navigation buttons
    prevBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      prevSlide();
      startTimer();
    });

    nextBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      nextSlide();
      startTimer();
    });

    // Dots pagination
    dots.forEach((dot, i) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        goToSlide(i);
        startTimer();
      });
    });

    // Pause auto-rotation on hover
    exploreStage.addEventListener('mouseenter', stopTimer);
    exploreStage.addEventListener('mouseleave', startTimer);

    // Touch & Swipe gesture handling
    let touchStartX = 0;
    let touchStartY = 0;
    let isSwiping = false;

    exploreStage.addEventListener('touchstart', (e) => {
      if (e.touches && e.touches[0]) {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        isSwiping = true;
      }
    }, { passive: true });

    exploreStage.addEventListener('touchend', (e) => {
      if (!isSwiping || !e.changedTouches || !e.changedTouches[0]) return;
      isSwiping = false;
      const touchEndX = e.changedTouches[0].clientX;
      const touchEndY = e.changedTouches[0].clientY;
      const diffX = touchEndX - touchStartX;
      const diffY = touchEndY - touchStartY;

      if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
        if (diffX < 0) {
          nextSlide();
        } else {
          prevSlide();
        }
        startTimer();
      }
    }, { passive: true });

    // Keyboard navigation when stage is in view
    document.addEventListener('keydown', (e) => {
      const rect = exploreStage.getBoundingClientRect();
      const inView = rect.top < window.innerHeight && rect.bottom > 0;
      if (!inView) return;

      if (e.key === 'ArrowLeft') {
        prevSlide();
        startTimer();
      } else if (e.key === 'ArrowRight') {
        nextSlide();
        startTimer();
      }
    });

    // Handle window resize dynamically for responsive spacing
    window.addEventListener('resize', () => {
      updateCoverflow();
    }, { passive: true });

    // Initialize Coverflow
    updateCoverflow();
    startTimer();
  }

    // Project Gallery Lightbox with Prev / Next (on /projects/{slug} and /gallery)
  const lb = document.getElementById('proj-lightbox');
  if (lb) {
    const lbImg = document.getElementById('lb-img');
    const lbCap = document.getElementById('lb-cap');
    const triggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));
    let currentIdx = 0;

    const showAt = (idx) => {
      if (!triggers.length) return;
      currentIdx = (idx + triggers.length) % triggers.length;
      const btn = triggers[currentIdx];
      if (lbImg) lbImg.src = btn.getAttribute('data-lightbox-src') || '';
      if (lbCap) lbCap.textContent = btn.getAttribute('data-lightbox-caption') || '';
      lb.hidden = false;
    };

    triggers.forEach((btn, idx) => {
      btn.addEventListener('click', () => showAt(idx));
    });
    const closeLb = () => { lb.hidden = true; };
    lb.querySelector('.lb-close')?.addEventListener('click', closeLb);
    lb.querySelector('.lb-prev')?.addEventListener('click', () => showAt(currentIdx - 1));
    lb.querySelector('.lb-next')?.addEventListener('click', () => showAt(currentIdx + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', (e) => {
      if (lb.hidden) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') showAt(currentIdx - 1);
      if (e.key === 'ArrowRight') showAt(currentIdx + 1);
    });
  }

  // Project Gallery Category Filter Pills (on /gallery)
  const galCatTabs = document.querySelectorAll('[data-gal-cat]');
  const galPhotoCards = document.querySelectorAll('[data-gal-pcat]');
  if (galCatTabs.length && galPhotoCards.length) {
    galCatTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.getAttribute('data-gal-cat');
        galCatTabs.forEach((t) => t.classList.toggle('active', t === tab));
        galPhotoCards.forEach((card) => {
          const match = cat === 'all' || card.getAttribute('data-gal-pcat') === cat;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Resources Filter Tabs (on /resources)
  const resTabs = document.querySelectorAll('[data-res-filter]');
  const resCards = document.querySelectorAll('[data-res-type]');
  if (resTabs.length && resCards.length) {
    resTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const type = tab.getAttribute('data-res-filter');
        resTabs.forEach((t) => t.classList.toggle('active', t === tab));
        resCards.forEach((card) => {
          const match = type === 'all' || card.getAttribute('data-res-type') === type;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Gallery Mode & Equipment Category Filters (on /gallery)
  const galTabs = document.querySelectorAll('[data-gal-mode]');
  const galSections = document.querySelectorAll('[data-gal-section]');
  if (galTabs.length && galSections.length) {
    galTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const mode = tab.getAttribute('data-gal-mode');
        galTabs.forEach((t) => t.classList.toggle('active', t === tab));
        galSections.forEach((sec) => {
          const show = mode === 'all' || sec.getAttribute('data-gal-section') === mode;
          sec.style.display = show ? '' : 'none';
        });
      });
    });
  }

  const eqTabs = document.querySelectorAll('[data-eq-filter]');
  const eqCards = document.querySelectorAll('[data-eq-cat]');
  if (eqTabs.length && eqCards.length) {
    eqTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.getAttribute('data-eq-filter');
        eqTabs.forEach((t) => t.classList.toggle('active', t === tab));
        eqCards.forEach((card) => {
          const match = cat === 'all' || card.getAttribute('data-eq-cat') === cat;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Clients Sector Filter Tabs (on /clients)
  const cliTabs = document.querySelectorAll('[data-cli-filter]');
  const cliCards = document.querySelectorAll('[data-cli-sector]');
  if (cliTabs.length && cliCards.length) {
    cliTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const sec = tab.getAttribute('data-cli-filter');
        cliTabs.forEach((t) => t.classList.toggle('active', t === tab));
        cliCards.forEach((card) => {
          const match = sec === 'all' || card.getAttribute('data-cli-sector') === sec;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // News Category Filter Tabs (on /news)
  const newsTabs = document.querySelectorAll('[data-news-filter]');
  const newsCards = document.querySelectorAll('[data-news-cat]');
  if (newsTabs.length && newsCards.length) {
    newsTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.getAttribute('data-news-filter');
        newsTabs.forEach((t) => t.classList.toggle('active', t === tab));
        newsCards.forEach((card) => {
          const match = cat === 'all' || card.getAttribute('data-news-cat') === cat;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }

  // Interactive FAQ Accordion (on /contact and /faq)
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (!item) return;
      const open = item.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(open));
    });
  });

  // Interactive Google Maps & Authentic Place Profile Card (on /contact)
  const mapCard = document.querySelector('.contact-map-card');
  if (mapCard) {
    const mapIframe = document.getElementById('contact-map-iframe');
    const locTabs = mapCard.querySelectorAll('.map-tab');
    const searchInput = document.getElementById('map-search-input');
    const placeCard = document.getElementById('gmap-place-card');
    const collapseBtn = document.getElementById('gmap-card-collapse-btn');
    const reopenPill = document.getElementById('gmap-reopen-pill');
    const togglePanelBtn = document.getElementById('map-toggle-panel-btn');
    const cardImg = document.getElementById('gmap-card-img');
    const branchTag = document.getElementById('gmap-place-branch');
    const actDirections = document.getElementById('gmap-act-directions');
    const actNearby = document.getElementById('gmap-act-nearby');
    const actSave = document.getElementById('gmap-act-save');
    const actShare = document.getElementById('gmap-act-share');
    const copyAddrBtn = document.getElementById('gmap-copy-addr-btn');
    const detailAddress = document.getElementById('gmap-detail-address');
    const detailCode = document.getElementById('gmap-detail-code');
    const floatingAddress = document.getElementById('map-floating-address');
    const dirBtn = document.getElementById('map-dir-btn');
    const viewBtn = document.getElementById('map-view-btn');
    const toastEl = document.getElementById('gmap-toast');

    const showToast = (msg) => {
      if (!toastEl) return;
      toastEl.textContent = msg;
      toastEl.classList.add('show');
      clearTimeout(toastEl._timer);
      toastEl._timer = setTimeout(() => {
        toastEl.classList.remove('show');
      }, 2600);
    };

    // Collapse / Expand Place Card Panel
    const setPanelCollapsed = (collapsed) => {
      if (!placeCard) return;
      placeCard.classList.toggle('is-collapsed', collapsed);
      if (reopenPill) {
        reopenPill.style.display = collapsed ? 'inline-flex' : 'none';
      }
      if (togglePanelBtn) {
        const textSpan = togglePanelBtn.querySelector('.btn-text');
        if (textSpan) textSpan.textContent = collapsed ? 'Show Details' : 'Hide Details';
      }
    };

    collapseBtn?.addEventListener('click', () => setPanelCollapsed(true));
    reopenPill?.addEventListener('click', () => setPanelCollapsed(false));
    togglePanelBtn?.addEventListener('click', () => {
      const isCurrentlyCollapsed = placeCard ? placeCard.classList.contains('is-collapsed') : false;
      setPanelCollapsed(!isCurrentlyCollapsed);
    });

    // Save Place Action
    let isSaved = false;
    actSave?.addEventListener('click', () => {
      isSaved = !isSaved;
      actSave.classList.toggle('is-saved', isSaved);
      const circle = actSave.querySelector('.gmap-btn-circle');
      if (circle) {
        circle.style.background = isSaved ? '#1a73e8' : '#ffffff';
        circle.style.color = isSaved ? '#ffffff' : '#1a73e8';
      }
      showToast(isSaved ? 'Office saved to your places!' : 'Office removed from saved places.');
    });

    // Share Location Action
    actShare?.addEventListener('click', () => {
      const shareUrl = window.location.href;
      if (navigator.clipboard) {
        navigator.clipboard.writeText(shareUrl).then(() => {
          showToast('Location link copied to clipboard!');
        }).catch(() => {
          showToast('Share link: ' + shareUrl);
        });
      } else {
        showToast('Share link: ' + shareUrl);
      }
    });

    // Copy Address Button
    copyAddrBtn?.addEventListener('click', () => {
      const addr = detailAddress ? detailAddress.textContent.trim() : '';
      if (navigator.clipboard && addr) {
        navigator.clipboard.writeText(addr).then(() => {
          showToast('Address copied to clipboard!');
        });
      }
    });

    // Sub-tabs inside place card (Overview / Services / Enlistments)
    const pillTabs = mapCard.querySelectorAll('.gmap-pill-tab');
    pillTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        pillTabs.forEach((t) => t.classList.toggle('active', t === tab));
      });
    });

    // Map Data per office location
    const basePath = (window.__ASSET_URL || '').replace(/\/+$/, '');
    const placeName = document.getElementById('gmap-place-name');
    const mapData = {
      head: {
        search: 'M/S Oishi Enterprise • Wasi Tower, ECB Chattar',
        name: 'M/S Oishi Enterprise • Wasi Tower',
        branch: 'Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206',
        img: basePath + '/assets/images/wasi-tower.jpg',
        address: 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka Cantonment, Dhaka-1206, Bangladesh.',
        floating: 'Wasi Tower, Flat 9-A, ECB Chattar, Dhaka-1206',
        code: 'M/S Oishi Enterprise • Wasi Tower • 23.82257° N, 90.39343° E',
        embed: 'https://maps.google.com/maps?q=23.82257,90.39343+(M%2FS+Oishi+Enterprise+-+Wasi+Tower)&hl=en&z=17&output=embed',
        directions: 'https://www.google.com/maps/dir/?api=1&destination=23.82257,90.39343',
        view: 'https://www.google.com/maps/place/23.82257,90.39343/@23.82257,90.39343,17z/',
        nearby: 'https://www.google.com/maps/search/nearby+ECB+Chattar+Dhaka'
      },
      reg: {
        search: 'M/S Oishi Enterprise • Road 05, Dhaka Cantonment',
        name: 'M/S Oishi Enterprise • Reg. Office',
        branch: 'Road No. 05, House 36, Flat 7-B, Dhaka Cantonment',
        img: basePath + '/assets/images/highway.jpg',
        address: 'Road No. 05, House No: 36, Flat No: 7-B, Dhaka Cantonment, Dhaka-1206, Bangladesh.',
        floating: 'Road No. 05, Dhaka Cantonment',
        code: '7MMGR9FV+12 Dhaka • 23.8223° N, 90.3934° E',
        embed: 'https://maps.google.com/maps?q=Road%20No.%2005,%20House%20No:%2036,%20Dhaka%20Cantonment,%20Dhaka-1206&hl=en&z=16&output=embed',
        directions: 'https://www.google.com/maps/dir/?api=1&destination=Road+No.+05,+House+No:+36,+Dhaka+Cantonment,+Dhaka-1206',
        view: 'https://www.google.com/maps/search/Road+No.+05,+House+No:+36,+Dhaka+Cantonment,+Dhaka-1206',
        nearby: 'https://www.google.com/maps/search/nearby+Dhaka+Cantonment'
      }
    };

    locTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const key = tab.getAttribute('data-map-key');
        const data = mapData[key];
        if (!data) return;

        locTabs.forEach((t) => {
          const isActive = t === tab;
          t.classList.toggle('active', isActive);
          t.setAttribute('aria-selected', String(isActive));
        });

        if (mapIframe) mapIframe.src = data.embed;
        if (searchInput) searchInput.value = data.search;
        if (placeName && data.name) placeName.textContent = data.name;
        if (branchTag) branchTag.textContent = data.branch;
        if (cardImg && data.img) cardImg.src = data.img;
        if (detailAddress) detailAddress.textContent = data.address;
        if (detailCode) detailCode.textContent = data.code;
        if (floatingAddress) floatingAddress.textContent = data.floating;
        if (actDirections) actDirections.href = data.directions;
        if (actNearby) actNearby.href = data.nearby;
        if (dirBtn) dirBtn.href = data.directions;
        if (viewBtn) viewBtn.href = data.view;

        // Auto open panel if collapsed
        setPanelCollapsed(false);
      });
    });
  }

  // Floating Right-Edge Theme Color Palette Switcher
  const dock = document.getElementById('palette-dock');
  if (dock) {
    const toggleBtn = document.getElementById('palette-toggle');
    const popover = document.getElementById('palette-popover');
    const customInput = document.getElementById('palette-custom-input');
    const resetBtn = document.getElementById('palette-reset');
    const swatches = Array.from(dock.querySelectorAll('.palette-swatch'));
    const defaultHex = (dock.getAttribute('data-default-hex') || '#82132d').toLowerCase();

    const syncActiveUI = (hex) => {
      const target = (hex || defaultHex).toLowerCase();
      swatches.forEach((s) => s.classList.toggle('active', (s.getAttribute('data-hex') || '').toLowerCase() === target));
      if (customInput && /^#[0-9a-f]{6}$/i.test(target)) {
        customInput.value = target;
      }
    };

    try {
      syncActiveUI(localStorage.getItem('oishi_theme_hex') || defaultHex);
    } catch (e) {
      syncActiveUI(defaultHex);
    }

    const setOpen = (open) => {
      if (!popover || !toggleBtn) return;
      popover.hidden = !open;
      toggleBtn.setAttribute('aria-expanded', String(open));
    };

    toggleBtn?.addEventListener('click', (e) => {
      e.stopPropagation();
      setOpen(popover?.hidden ?? true);
    });

    swatches.forEach((sw) => {
      sw.addEventListener('click', () => {
        const hex = sw.getAttribute('data-hex');
        const acc = sw.getAttribute('data-accent') || '';
        if (!hex) return;
        window.applyOishiTheme?.(hex, acc);
        try {
          localStorage.setItem('oishi_theme_hex', hex);
          if (acc) localStorage.setItem('oishi_theme_accent', acc);
        } catch (e) {}
        syncActiveUI(hex);
      });
    });

    customInput?.addEventListener('input', () => {
      const hex = customInput.value;
      window.applyOishiTheme?.(hex, '');
      try {
        localStorage.setItem('oishi_theme_hex', hex);
        localStorage.removeItem('oishi_theme_accent');
      } catch (e) {}
      syncActiveUI(hex);
    });

    // Per-Section Color Switcher inside Floating Palette
    const secBox = document.getElementById('palette-section-box');
    const secSelect = document.getElementById('palette-section-select');
    const secInput = document.getElementById('palette-section-input');
    const secReset = document.getElementById('palette-section-reset');
    const secLabels = window.__SECTION_LABELS__ && typeof window.__SECTION_LABELS__ === 'object' ? window.__SECTION_LABELS__ : {};
    const secEls = Array.from(document.querySelectorAll('[data-page-section]'));
    const secOrig = new Map();
    secEls.forEach((el) => {
      secOrig.set(el.getAttribute('data-page-section'), {
        bg: el.style.backgroundColor || '',
        varBg: el.style.getPropertyValue('--section-bg') || '',
        custom: el.getAttribute('data-custom-bg'),
        tone: el.getAttribute('data-section-tone')
      });
    });

    const isDarkHex = (hex) => {
      if (!/^#[0-9a-f]{6}$/i.test(hex)) return false;
      const r = parseInt(hex.slice(1, 3), 16);
      const g = parseInt(hex.slice(3, 5), 16);
      const b = parseInt(hex.slice(5, 7), 16);
      return (0.299 * r + 0.587 * g + 0.114 * b) / 255 < 0.54;
    };

    const loadSecMap = () => {
      try {
        const raw = localStorage.getItem('oishi_section_colors');
        const parsed = raw ? JSON.parse(raw) : {};
        return parsed && typeof parsed === 'object' ? parsed : {};
      } catch (e) {
        return {};
      }
    };

    const saveSecMap = (map) => {
      try {
        if (Object.keys(map).length === 0) {
          localStorage.removeItem('oishi_section_colors');
        } else {
          localStorage.setItem('oishi_section_colors', JSON.stringify(map));
        }
      } catch (e) {}
    };

    const applySecColor = (key, hex) => {
      const el = document.querySelector(`[data-page-section="${CSS.escape(key)}"]`);
      if (!el) return;
      if (!hex || !/^#[0-9a-f]{6}$/i.test(hex)) {
        const orig = secOrig.get(key);
        if (orig) {
          el.style.backgroundColor = orig.bg;
          if (orig.varBg) el.style.setProperty('--section-bg', orig.varBg);
          else el.style.removeProperty('--section-bg');
          if (orig.custom) el.setAttribute('data-custom-bg', orig.custom);
          else el.removeAttribute('data-custom-bg');
          if (orig.tone) el.setAttribute('data-section-tone', orig.tone);
          else el.removeAttribute('data-section-tone');
        }
        return;
      }
      el.style.backgroundColor = hex;
      el.style.setProperty('--section-bg', hex);
      el.setAttribute('data-custom-bg', '1');
      el.setAttribute('data-section-tone', isDarkHex(hex) ? 'dark' : 'light');
    };

    const syncSecInput = () => {
      if (!secSelect || !secInput) return;
      const key = secSelect.value;
      const map = loadSecMap();
      const meta = secLabels[key] || {};
      const el = document.querySelector(`[data-page-section="${CSS.escape(key)}"]`);
      const serverBg = el?.style?.getPropertyValue('--section-bg')?.trim();
      const current = map[key] || (serverBg && /^#[0-9a-f]{6}$/i.test(serverBg) ? serverBg : '') || meta.default || '#ffffff';
      if (/^#[0-9a-f]{6}$/i.test(current)) secInput.value = current.toLowerCase();
    };

    if (secBox && secSelect && secEls.length > 0) {
      secBox.hidden = false;
      const seen = new Set();
      secEls.forEach((el) => {
        const key = el.getAttribute('data-page-section');
        if (!key || seen.has(key)) return;
        seen.add(key);
        const opt = document.createElement('option');
        opt.value = key;
        opt.textContent = (secLabels[key] && secLabels[key].label) ? secLabels[key].label : key;
        secSelect.appendChild(opt);
      });

      const savedMap = loadSecMap();
      Object.keys(savedMap).forEach((k) => applySecColor(k, savedMap[k]));
      syncSecInput();

      secSelect.addEventListener('change', syncSecInput);
      secInput?.addEventListener('input', () => {
        const key = secSelect.value;
        const hex = secInput.value;
        if (!key || !/^#[0-9a-f]{6}$/i.test(hex)) return;
        const map = loadSecMap();
        map[key] = hex.toLowerCase();
        saveSecMap(map);
        applySecColor(key, hex.toLowerCase());
      });
      secReset?.addEventListener('click', () => {
        const key = secSelect.value;
        if (!key) return;
        const map = loadSecMap();
        delete map[key];
        saveSecMap(map);
        applySecColor(key, null);
        syncSecInput();
      });
    }

    resetBtn?.addEventListener('click', () => {
      try {
        localStorage.removeItem('oishi_theme_hex');
        localStorage.removeItem('oishi_theme_accent');
        localStorage.removeItem('oishi_section_colors');
      } catch (e) {}
      window.location.reload();
    });

    document.addEventListener('click', (e) => {
      if (!popover || popover.hidden) return;
      if (!dock.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && popover && !popover.hidden) setOpen(false);
    });
  }

  // Homepage Portfolio Filter & Search (on /)
  const hpCards = Array.from(document.querySelectorAll('.home-proj-card'));
  if (hpCards.length) {
    const hpTabs = document.querySelectorAll('[data-hp-filter]');
    const hpSearch = document.getElementById('hp-search');
    let hpStatus = 'all';

    const filterHp = () => {
      const q = (hpSearch?.value || '').trim().toLowerCase();
      let shown = 0;
      hpCards.forEach((card) => {
        const okStatus = hpStatus === 'all' || card.getAttribute('data-hp-status') === hpStatus;
        const okSearch = !q || (card.getAttribute('data-hp-search') || '').includes(q);
        const show = okStatus && okSearch && shown < 6;
        card.style.display = show ? '' : 'none';
        if (show) {
          card.classList.add('revealed');
          shown++;
        }
      });
    };

    hpTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        hpStatus = tab.getAttribute('data-hp-filter') || 'all';
        hpTabs.forEach((t) => t.classList.toggle('active', t === tab));
        filterHp();
      });
    });

    hpSearch?.addEventListener('input', filterHp);
  }

  // Homepage Scope of Works Filter Pills (on /)
  const hsPills = document.querySelectorAll('.hs-pill[data-hs-filter]');
  const hsCards = document.querySelectorAll('#service-list .service[data-hs-group]');
  if (hsPills.length && hsCards.length) {
    hsPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const grp = pill.getAttribute('data-hs-filter');
        hsPills.forEach((p) => p.classList.toggle('active', p === pill));
        hsCards.forEach((card) => {
          const match = grp === 'all' || card.getAttribute('data-hs-group') === grp;
          card.style.display = match ? '' : 'none';
          if (match) card.classList.add('revealed');
        });
      });
    });
  }
  // Hero Option 5 Typing Accent Reveal
  const heroTypingEl = document.querySelector('.hero-style-5 h1 em[data-hero-typing]');
  if (heroTypingEl) {
    const fullText = heroTypingEl.getAttribute('data-hero-typing') || '';
    if (fullText) {
      heroTypingEl.textContent = '';
      let idx = 0;
      const stepType = () => {
        if (idx < fullText.length) {
          heroTypingEl.textContent += fullText.charAt(idx);
          idx++;
          setTimeout(stepType, 48);
        }
      };
      setTimeout(stepType, 280);
    }
  }
})();
