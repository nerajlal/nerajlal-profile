document.addEventListener('DOMContentLoaded', function () {
    // 1. Scroll progress bar & sticky navbar
    const progressBar = document.getElementById('scroll-progress');
    const nav = document.getElementById('main-nav');

    const onScroll = () => {
        if (progressBar) {
            const docH = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docH > 0 ? (window.scrollY / docH) * 100 : 0;
            progressBar.style.width = `${Math.min(100, Math.max(0, pct))}%`;
        }
        if (nav) {
            nav.classList.toggle('is-scrolled', window.scrollY > 20);
        }
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // 2. Live IST clock
    const istEl = document.getElementById('live-ist-time');
    if (istEl) {
        const updateClock = () => {
            try {
                const fmt = new Intl.DateTimeFormat('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });
                istEl.textContent = `Kollam, IN · ${fmt.format(new Date())} IST`;
            } catch (_) {
                istEl.textContent = 'Kollam, Kerala · IST';
            }
        };
        updateClock();
        setInterval(updateClock, 1000);
    }

    // 3. Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileBtn = document.getElementById('mobile-menu-button');
            if (mobileMenu && mobileMenu.classList.contains('is-open')) {
                mobileMenu.classList.remove('is-open');
                if (mobileBtn) mobileBtn.textContent = 'Menu';
            }
        });
    });

    // 4. Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            const isOpen = mobileMenu.classList.toggle('is-open');
            mobileMenuButton.textContent = isOpen ? 'Close' : 'Menu';
        });
    }

    // 5. Back to top
    const backToTopButton = document.getElementById('back-to-top');
    if (backToTopButton) {
        backToTopButton.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // 6. Cursor spotlight tracking on interactive cards
    document.querySelectorAll('.card-interactive').forEach(card => {
        card.addEventListener('mousemove', function (e) {
            const rect = this.getBoundingClientRect();
            this.style.setProperty('--mx', `${e.clientX - rect.left}px`);
            this.style.setProperty('--my', `${e.clientY - rect.top}px`);
        });
    });

    // 7. Interactive Hero Typing Role & Live API Playground
    const typedEl = document.getElementById('hero-typed-role');
    if (typedEl) {
        const roles = [
            'Python Backend & Applied AI Engineer',
            'Django · FastAPI · React Builder',
            'Claude & Gemini LLM Specialist',
            'Shopify & Multi-Tenant SaaS Architect'
        ];
        let rIdx = 0, cIdx = roles[0].length, deleting = true;

        const typeTick = () => {
            const word = roles[rIdx];
            if (deleting) {
                cIdx--;
                typedEl.textContent = word.slice(0, cIdx);
                if (cIdx === 0) {
                    deleting = false;
                    rIdx = (rIdx + 1) % roles.length;
                    setTimeout(typeTick, 350);
                    return;
                }
                setTimeout(typeTick, 32);
            } else {
                cIdx++;
                typedEl.textContent = word.slice(0, cIdx);
                if (cIdx === word.length) {
                    deleting = true;
                    setTimeout(typeTick, 1800);
                    return;
                }
                setTimeout(typeTick, 55);
            }
        };
        setTimeout(typeTick, 1600);
    }

    const playgroundOut = document.getElementById('playground-output');
    const endpointBtns = document.querySelectorAll('[data-endpoint]');
    const payloads = {
        profile: `{
  "name": "Neraj Lal S",
  "title": "Python Backend & Applied AI Engineer",
  "experience": "3+ years",
  "location": "Kollam, Kerala (Open to Bengaluru)",
  "stack": ["Python", "Django", "FastAPI", "React", "Claude/Gemini"]
}`,
        writepost: `{
  "product": "WritePost (writepost.app)",
  "edition": "shopify.writepost.app",
  "ai_engine": "Claude API",
  "capabilities": [
    "Brand-voice blog generation & SEO auditor",
    "Editorial approval, scheduling & version recovery",
    "WordPress, Shopify & REST API publishing"
  ]
}`,
        impact: `{
  "merchant_effort_saved": "-80% (Gemini API)",
  "api_overhead_reduction": "-40% (Caching & Indexing)",
  "server_traffic_reduction": "-25%",
  "onboarding_and_sync_errors": "-35%",
  "uptime_sla": "99.9% (DigitalOcean + Docker/Nginx)"
}`,
        ai: `{
  "status": "200 OK",
  "llms": ["Claude API", "Gemini API", "OpenAI API"],
  "patterns": ["Function Calling", "Prompt Evaluation", "Agentic Workflows"],
  "desktop_agent": "Macoo (Voice -> Deterministic macOS Automation)"
}`
    };

    if (playgroundOut && endpointBtns.length > 0) {
        playgroundOut.textContent = payloads.profile;
        endpointBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const key = this.getAttribute('data-endpoint');
                endpointBtns.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                playgroundOut.style.animation = 'none';
                void playgroundOut.offsetWidth;
                playgroundOut.style.animation = 'fadeSlideUp 0.25s var(--ease)';
                playgroundOut.textContent = payloads[key] || '';
            });
        });
    }

    // 3D parallax tilt on hero stage
    const heroStage = document.getElementById('hero-stage');
    const heroConsole = document.getElementById('hero-console');
    if (heroStage && heroConsole) {
        heroStage.addEventListener('mousemove', function (e) {
            const rect = this.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            heroConsole.style.transform = `rotateY(${x * 7}deg) rotateX(${-y * 7}deg) translateY(-3px)`;
        });
        heroStage.addEventListener('mouseleave', function () {
            heroConsole.style.transform = 'rotateY(0deg) rotateX(0deg) translateY(0px)';
        });
    }

    // 8. Project category filter
    const filterButtons = document.querySelectorAll('[data-filter]');
    const projectCards = document.querySelectorAll('.project-card[data-category]');
    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const filter = this.getAttribute('data-filter');
                filterButtons.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');

                projectCards.forEach(card => {
                    const cats = (card.getAttribute('data-category') || '').split(',');
                    if (filter === 'all' || cats.includes(filter)) {
                        card.classList.remove('is-hidden');
                    } else {
                        card.classList.add('is-hidden');
                    }
                });
            });
        });
    }

    // 9. Interactive Case Study Drawer
    const drawer = document.getElementById('case-drawer');
    const backdrop = document.getElementById('drawer-backdrop');
    const drawerClose = document.getElementById('drawer-close');

    const openDrawer = (data) => {
        if (!drawer || !backdrop) return;
        document.getElementById('drawer-kicker').textContent = data.category || '';
        document.getElementById('drawer-title').textContent = data.title || '';
        document.getElementById('drawer-summary').textContent = data.summary || '';
        document.getElementById('drawer-arch').textContent = data.architecture || '';
        document.getElementById('drawer-stack').textContent = data.stack || '';

        const featuresList = document.getElementById('drawer-features');
        featuresList.innerHTML = '';
        (data.features || []).forEach(feat => {
            const li = document.createElement('li');
            li.textContent = feat;
            featuresList.appendChild(li);
        });

        const primaryLink = document.getElementById('drawer-primary-link');
        const secondaryLink = document.getElementById('drawer-secondary-link');

        if (data.primaryUrl) {
            primaryLink.href = data.primaryUrl;
            primaryLink.textContent = `${data.primaryLabel || 'Open'} ↗`;
            primaryLink.style.display = 'inline-flex';
        } else {
            primaryLink.style.display = 'none';
        }

        if (data.secondaryUrl) {
            secondaryLink.href = data.secondaryUrl;
            secondaryLink.textContent = `${data.secondaryLabel || 'Details'} →`;
            secondaryLink.style.display = 'inline-flex';
        } else {
            secondaryLink.style.display = 'none';
        }

        drawer.classList.add('is-open');
        backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    const closeDrawer = () => {
        if (!drawer || !backdrop) return;
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-case]').forEach(trigger => {
        trigger.addEventListener('click', function (e) {
            if (e.target.closest('a[data-external="true"]')) return;
            e.preventDefault();
            try {
                openDrawer(JSON.parse(this.getAttribute('data-case')));
            } catch (_) {}
        });
    });

    if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
    if (backdrop) backdrop.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });

    // 10. Interactive Stack Explorer
    const stackTabs = document.querySelectorAll('[data-stack-tab]');
    const stackPanels = document.querySelectorAll('[data-stack-panel]');
    stackTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const id = this.getAttribute('data-stack-tab');
            stackTabs.forEach(t => t.classList.remove('is-active'));
            this.classList.add('is-active');
            stackPanels.forEach(p => {
                p.style.display = p.getAttribute('data-stack-panel') === id ? 'block' : 'none';
            });
        });
    });

    // 10b. Shopify Apps Slider
    const appsSlider = document.getElementById('apps-slider');
    const appsPrev = document.getElementById('apps-prev');
    const appsNext = document.getElementById('apps-next');
    const appsDots = document.getElementById('apps-dots');

    if (appsSlider && appsPrev && appsNext && appsDots) {
        const slides = Array.from(appsSlider.querySelectorAll('.slider-slide'));
        const getStep = () => {
            if (!slides[0]) return 340;
            return slides[0].getBoundingClientRect().width + 24;
        };

        slides.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.className = 'slider-dot' + (idx === 0 ? ' is-active' : '');
            dot.setAttribute('aria-label', `Go to slide ${idx + 1}`);
            dot.addEventListener('click', () => {
                appsSlider.scrollTo({ left: idx * getStep(), behavior: 'smooth' });
            });
            appsDots.appendChild(dot);
        });

        const updateControls = () => {
            const maxScroll = appsSlider.scrollWidth - appsSlider.clientWidth;
            appsPrev.disabled = appsSlider.scrollLeft <= 4;
            appsNext.disabled = appsSlider.scrollLeft >= maxScroll - 4;
            const activeIdx = Math.min(slides.length - 1, Math.round(appsSlider.scrollLeft / getStep()));
            appsDots.querySelectorAll('.slider-dot').forEach((d, i) => {
                d.classList.toggle('is-active', i === activeIdx);
            });
        };

        appsPrev.addEventListener('click', () => {
            appsSlider.scrollBy({ left: -getStep(), behavior: 'smooth' });
        });
        appsNext.addEventListener('click', () => {
            appsSlider.scrollBy({ left: getStep(), behavior: 'smooth' });
        });
        appsSlider.addEventListener('scroll', updateControls, { passive: true });
        window.addEventListener('resize', updateControls);
        updateControls();
    }

    // 11. Interactive Experience Switcher
    const expTabs = document.querySelectorAll('[data-exp-tab]');
    const expPanels = document.querySelectorAll('[data-exp-panel]');
    expTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const id = this.getAttribute('data-exp-tab');
            expTabs.forEach(t => t.classList.remove('is-active'));
            this.classList.add('is-active');
            expPanels.forEach(p => {
                p.style.display = p.getAttribute('data-exp-panel') === id ? 'block' : 'none';
            });
        });
    });

    // 12. Copy to clipboard
    document.querySelectorAll('[data-copy]').forEach(btn => {
        btn.addEventListener('click', function () {
            const text = this.getAttribute('data-copy');
            if (!text || !navigator.clipboard) return;
            navigator.clipboard.writeText(text).then(() => {
                const orig = this.textContent;
                this.textContent = 'Copied ✓';
                setTimeout(() => { this.textContent = orig; }, 1600);
            });
        });
    });

    // 13. Contact form & live WhatsApp preview
    const contactForm = document.getElementById('contact-form');
    const nameInput = document.getElementById('name');
    const msgInput = document.getElementById('message');
    const previewEl = document.getElementById('msg-preview-text');

    const updatePreview = () => {
        if (!previewEl) return;
        const n = (nameInput && nameInput.value.trim()) || 'Your Name';
        const m = (msgInput && msgInput.value.trim()) || 'Your message will appear here...';
        previewEl.textContent = `"Hi, I'm ${n}. ${m}"`;
    };

    if (nameInput) nameInput.addEventListener('input', updatePreview);
    if (msgInput) msgInput.addEventListener('input', updatePreview);

    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = nameInput ? nameInput.value : '';
            const message = msgInput ? msgInput.value : '';
            const phoneNumber = '918547470675';
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(`Hi, I'm ${name}. ${message}`)}`;
            window.open(whatsappUrl, '_blank');
        });
    }

    // 14. Scroll reveal + Animated counters
    const animateCounter = (el) => {
        const target = parseFloat(el.getAttribute('data-count'));
        const suffix = el.getAttribute('data-suffix') || '';
        const decimals = el.getAttribute('data-decimals') ? parseInt(el.getAttribute('data-decimals'), 10) : 0;
        const duration = 1100;
        const start = performance.now();

        const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = (target * eased).toFixed(decimals);
            el.textContent = `${val}${suffix}`;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    entry.target.querySelectorAll('.card, .stat-tile').forEach((child, idx) => {
                        child.style.transitionDelay = `${Math.min(idx * 70, 280)}ms`;
                    });
                    entry.target.querySelectorAll('[data-count]').forEach(animateCounter);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }
});
