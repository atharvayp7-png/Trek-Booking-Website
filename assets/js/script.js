document.documentElement.classList.add('js-ready');

document.addEventListener("DOMContentLoaded", function () {

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const headerEl = document.querySelector('.header');
    const isUserLoggedIn = headerEl ? headerEl.getAttribute('data-user-logged-in') === 'true' : false;

    // =========================
    // 0A. SCROLL PROGRESS BAR & HEADER ELEVATION
    // =========================
    let progressBar = null;
    if (headerEl && !prefersReducedMotion) {
        progressBar = document.createElement('div');
        progressBar.className = 'scroll-progress-bar';
        document.body.appendChild(progressBar);
    }

    function onScrollUI() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        if (headerEl) {
            headerEl.classList.toggle('is-scrolled', scrollTop > 18);
        }
        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
            progressBar.style.width = pct + '%';
        }
    }

    window.addEventListener('scroll', onScrollUI, { passive: true });
    onScrollUI();

    // =========================
    // 0B. SCROLL-REVEAL CHOREOGRAPHY
    // =========================
    const revealSelectors = [
        { selector: '.container5 .box', cls: 'reveal', stagger: 85 },
        { selector: '.container6 .heading7, .container6 .paragraph7, .container6 .section-cta', cls: 'reveal', stagger: 0 },
        { selector: '.container7 .container8', cls: 'reveal', stagger: 95 },
        { selector: '.container11 > div, .container15 > div', cls: 'reveal-scale', stagger: 85 },
        { selector: '.container21 .container22', cls: 'reveal', stagger: 85 },
        { selector: '.container24 > div', cls: 'reveal', stagger: 60 },
        { selector: '.container32 form, .auth-gate-card', cls: 'reveal', stagger: 0 },
        { selector: '.home-cta-inner', cls: 'reveal', stagger: 0 },
        { selector: '.booking-stats-row .booking-stat-card', cls: 'reveal', stagger: 80 },
        { selector: '.my-bookings-grid .my-booking-card', cls: 'reveal', stagger: 85 },
        { selector: '.empty-bookings-card', cls: 'reveal', stagger: 0 },
        { selector: '.lastcontainer > div', cls: 'reveal', stagger: 70 }
    ];

    const revealElements = [];
    revealSelectors.forEach(group => {
        const nodes = document.querySelectorAll(group.selector);
        nodes.forEach((el, idx) => {
            el.classList.add(group.cls);
            if (group.stagger > 0) {
                const cappedIndex = Math.min(idx, 5);
                el.style.setProperty('--reveal-delay', (cappedIndex * group.stagger) + 'ms');
            }
            revealElements.push(el);
        });
    });

    if (revealElements.length > 0) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach(el => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -36px 0px'
            });

            revealElements.forEach(el => observer.observe(el));
        }
    }

    // =========================
    // 0C. ANIMATED HERO STAT COUNTERS
    // =========================
    const statEls = document.querySelectorAll('.hp .heading2');
    if (statEls.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
        const animateCounter = (el) => {
            const original = el.textContent.trim();
            const match = original.match(/^(\d+)(.*)$/);
            if (!match) return;
            const target = parseInt(match[1], 10);
            const suffix = match[2] || '';
            const duration = 1250;
            const start = performance.now();

            function tick(now) {
                const elapsed = now - start;
                const progress = Math.min(1, elapsed / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const value = Math.round(eased * target);
                el.textContent = value + suffix;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = original;
                }
            }
            requestAnimationFrame(tick);
        };

        const statObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        statEls.forEach(el => statObserver.observe(el));
    }

    // =========================
    // 1. MOBILE NAVIGATION TOGGLE
    // =========================
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function () {
            const isOpen = navMenu.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            const icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
            }
        });

        navMenu.querySelectorAll('.nav-links').forEach(link => {
            link.addEventListener('click', function () {
                navMenu.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                const icon = mobileToggle.querySelector('i');
                if (icon) icon.className = 'fas fa-bars';
            });
        });
    }

    // =========================
    // 2. USER DROPDOWN MENU
    // =========================
    const userMenuWrap = document.getElementById('userMenuWrap');
    const userMenuToggle = document.getElementById('userMenuToggle');

    if (userMenuWrap && userMenuToggle) {
        userMenuToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const open = userMenuWrap.classList.toggle('is-open');
            userMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!userMenuWrap.contains(e.target)) {
                userMenuWrap.classList.remove('is-open');
                userMenuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // =========================
    // 3. AUTH MODAL (LOGIN / CREATE ACCOUNT)
    // =========================
    const authOverlay = document.getElementById('authModalOverlay');
    const openAuthBtn = document.getElementById('openAuthBtn');
    const closeAuthBtn = document.getElementById('closeAuthModal');
    const authTabBtns = document.querySelectorAll('[data-auth-tab]');
    const loginForm = document.getElementById('authLoginForm');
    const registerForm = document.getElementById('authRegisterForm');
    const redirectInputs = document.querySelectorAll('.auth-redirect-input');

    function switchAuthTab(tabName) {
        const isRegister = tabName === 'register';
        document.querySelectorAll('.auth-tab').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-auth-tab') === tabName);
        });
        if (loginForm) loginForm.classList.toggle('is-active', !isRegister);
        if (registerForm) registerForm.classList.toggle('is-active', isRegister);
    }

    function openAuthModal(tabName, redirectUrl) {
        if (!authOverlay) return;
        switchAuthTab(tabName || 'login');
        if (redirectUrl) {
            redirectInputs.forEach(input => {
                input.value = redirectUrl;
            });
        }
        authOverlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeAuthModal() {
        if (!authOverlay) return;
        authOverlay.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    if (openAuthBtn) {
        openAuthBtn.addEventListener('click', function () {
            const currentUrl = window.location.pathname.split('/').pop() + window.location.search;
            openAuthModal('login', currentUrl || 'index.php');
        });
    }

    if (closeAuthBtn) {
        closeAuthBtn.addEventListener('click', closeAuthModal);
    }

    if (authOverlay) {
        if (authOverlay.classList.contains('is-open')) {
            document.body.style.overflow = 'hidden';
            switchAuthTab(authOverlay.getAttribute('data-initial-tab') || 'login');
        }

        authOverlay.addEventListener('click', function (e) {
            if (e.target === authOverlay) closeAuthModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && authOverlay.classList.contains('is-open')) {
                closeAuthModal();
            }
        });
    }

    authTabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            switchAuthTab(btn.getAttribute('data-auth-tab'));
        });
    });

    document.querySelectorAll('[data-trigger-auth]').forEach(btn => {
        btn.addEventListener('click', function () {
            const currentUrl = window.location.pathname.split('/').pop() + window.location.search;
            openAuthModal(btn.getAttribute('data-trigger-auth') || 'login', currentUrl || 'book.php');
        });
    });

    const authGateCard = document.querySelector('[data-auto-open-auth="true"]');
    if (authGateCard && !isUserLoggedIn && authOverlay && !authOverlay.classList.contains('is-open')) {
        const currentUrl = window.location.pathname.split('/').pop() + window.location.search;
        openAuthModal('login', currentUrl || 'book.php');
    }

    document.querySelectorAll('.require-auth-link').forEach(link => {
        link.addEventListener('click', function (e) {
            if (!isUserLoggedIn) {
                e.preventDefault();
                const target = link.getAttribute('href') || 'book.php';
                openAuthModal('login', target);
            }
        });
    });

    // =========================
    // 4. SMOOTH FAQ ACCORDION
    // =========================
    const faqs = [
        { heading: 'heading14', paragraph: 'paragraph17' },
        { heading: 'heading15', paragraph: 'paragraph18' },
        { heading: 'heading16', paragraph: 'paragraph19' },
        { heading: 'heading17', paragraph: 'paragraph20' },
        { heading: 'heading18', paragraph: 'paragraph21' },
        { heading: 'heading19', paragraph: 'paragraph22' }
    ];

    faqs.forEach(item => {
        const headingEl = document.getElementById(item.heading);
        const paraEl = document.getElementById(item.paragraph);

        if (!headingEl || !paraEl) return;

        paraEl.classList.add('faq-answer-animate');

        headingEl.addEventListener('click', function () {
            const isOpen = paraEl.classList.contains('is-open');

            faqs.forEach(other => {
                const otherEl = document.getElementById(other.paragraph);
                const otherHeading = document.getElementById(other.heading);
                if (otherEl) otherEl.classList.remove('is-open');
                if (otherHeading) otherHeading.classList.remove('faq-open');
            });

            if (!isOpen) {
                paraEl.classList.add('is-open');
                headingEl.classList.add('faq-open');
            }
        });
    });

    // =========================
    // 5. ADMIN PANEL TAB SWITCH
    // =========================
    const panels = document.querySelectorAll('.panel');

    function showPanel(id) {
        panels.forEach(panel => {
            panel.style.display = 'none';
            panel.classList.remove('panel-enter');
        });
        const panelToShow = document.getElementById(id);
        if (panelToShow) {
            panelToShow.style.display = 'block';
            void panelToShow.offsetWidth;
            panelToShow.classList.add('panel-enter');
        }

        document.querySelectorAll('.menuitem').forEach(item => {
            item.classList.remove('active-menu');
            item.style.backgroundColor = '';
            item.style.color = '';
        });
        const activeLink = document.querySelector(`[onclick*="${id}"], #headinga${id === 'dashboarddata' ? '5' : (id === 'managebookings' ? '2' : (id === 'trekmembers' ? '3' : '4'))}`);
        if (activeLink && activeLink.parentElement.classList.contains('menuitem')) {
            activeLink.parentElement.classList.add('active-menu');
        }
    }

    const headinga5 = document.getElementById('headinga5');
    const headinga2 = document.getElementById('headinga2');
    const headinga3 = document.getElementById('headinga3');
    const headinga4 = document.getElementById('headinga4');

    if (headinga5) headinga5.addEventListener('click', () => showPanel('dashboarddata'));
    if (headinga2) headinga2.addEventListener('click', () => showPanel('managebookings'));
    if (headinga3) headinga3.addEventListener('click', () => showPanel('trekmembers'));
    if (headinga4) headinga4.addEventListener('click', () => showPanel('managetreks'));

    if (panels.length > 0) {
        showPanel('dashboarddata');
    }

    // =========================
    // 6. ADMIN MODAL LOGIC
    // =========================
    const addBtn = document.getElementById('addtrek');
    const modal = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeModal');

    if (addBtn && modal && closeBtn) {
        modal.style.display = 'none';

        addBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
            const adminContainer = document.querySelector('.admincontainer');
            if (adminContainer) adminContainer.classList.add('blur');
        });

        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            const adminContainer = document.querySelector('.admincontainer');
            if (adminContainer) adminContainer.classList.remove('blur');
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
                const adminContainer = document.querySelector('.admincontainer');
                if (adminContainer) adminContainer.classList.remove('blur');
            }
        });
    }

    // =========================
    // 7. BOOK NOW AUTO-FILL & AUTH GATE ON TREK CARDS
    // =========================
    const trekButtons = document.querySelectorAll('.booknowbutton');
    const trekInput = document.getElementById('trekName');

    trekButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const trekName = btn.getAttribute('data-trek');
            if (!trekName) return;

            const bookingUrl = 'book.php?trek=' + encodeURIComponent(trekName);

            if (!isUserLoggedIn) {
                openAuthModal('login', bookingUrl);
                return;
            }

            if (trekInput) {
                trekInput.value = trekName;
                trekInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                trekInput.classList.add('highlight-autofill');
                setTimeout(() => trekInput.classList.remove('highlight-autofill'), 1400);
            } else {
                window.location.href = bookingUrl;
            }
        });
    });

    if (trekInput && trekInput.value.trim() !== '') {
        trekInput.classList.add('highlight-autofill');
        setTimeout(() => trekInput.classList.remove('highlight-autofill'), 1600);
    }

});
