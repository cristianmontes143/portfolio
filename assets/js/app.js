/**
 * Cristian D. Montes — Portfolio Interactive Script
 * Handles theme toggling, preloader, scroll progress, scrollspy, reveal animations,
 * typewriter hero roles, spotlight/tilt micro-interactions, counters, skill/project/service
 * filters & search, project modal, copy-to-clipboard toasts, command palette (Ctrl+K),
 * and AJAX contact form submission.
 */

(function () {
    'use strict';

    const docEl = document.documentElement;
    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let openProjectModalById = null;
    let triggerServiceInquiryByName = null;

    /* ------------------------------------------------------------------
     * 1. Preloader
     * ------------------------------------------------------------------ */
    function dismissPreloader() {
        const loader = document.getElementById('page-preloader');
        if (!loader) return;
        loader.classList.add('is-hidden');
        window.setTimeout(() => {
            if (loader.parentNode) loader.remove();
        }, 450);
    }

    if (document.readyState === 'complete') {
        dismissPreloader();
    } else {
        window.addEventListener('load', () => window.setTimeout(dismissPreloader, 160));
        window.setTimeout(dismissPreloader, 1400);
    }

    document.addEventListener('DOMContentLoaded', () => {
        initThemeToggle();
        initScrollProgress();
        initNavbarAndMobileMenu();
        initScrollSpy();
        initRevealAndSkillBars();
        initAnimatedCounters();
        initSpotlightAndTilt();
        initSkillFilters();
        initProjectFilters();
        initProjectModal();
        initServiceFilters();
        initServiceInquiries();
        initCopyButtons();
        initContactForm();
        initCommandPalette();
        initBackToTop();
        initRoleRotator();
    });

    /* ------------------------------------------------------------------
     * Shared Toast Notification Helper
     * ------------------------------------------------------------------ */
    function showToast(message) {
        const container = document.getElementById('toast-container');
        if (!container || !message) return;

        const toast = document.createElement('div');
        toast.className =
            'toast-item pointer-events-auto flex items-center gap-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/95 dark:bg-navy-900/95 backdrop-blur-md px-4 py-3 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-100 shadow-xl';

        const dot = document.createElement('span');
        dot.className = 'h-2 w-2 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400';

        const label = document.createElement('span');
        label.textContent = message;

        toast.appendChild(dot);
        toast.appendChild(label);
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            toast.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
            window.setTimeout(() => toast.remove(), 240);
        }, 2600);
    }

    async function copyToClipboard(text, label) {
        if (!text) return false;
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            showToast(`${label || 'Text'} copied to clipboard`);
            return true;
        } catch (_) {
            showToast('Unable to copy automatically — please copy manually.');
            return false;
        }
    }

    /* ------------------------------------------------------------------
     * 2. Light / Dark Mode Toggle
     * ------------------------------------------------------------------ */
    function toggleTheme(announce) {
        const nowDark = docEl.classList.toggle('dark');
        try {
            localStorage.setItem('cdm-theme', nowDark ? 'dark' : 'light');
        } catch (_) {
            // Ignore storage restrictions
        }
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', String(nowDark));
            btn.setAttribute('title', nowDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        });
        if (announce) {
            showToast(nowDark ? 'Switched to Dark Mode' : 'Switched to Light Mode');
        }
    }

    function initThemeToggle() {
        const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
        if (!toggleButtons.length) return;

        const isDark = docEl.classList.contains('dark');
        toggleButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            btn.addEventListener('click', () => toggleTheme(true));
        });
    }

    /* ------------------------------------------------------------------
     * 2b. Top Reading / Scroll Progress Bar
     * ------------------------------------------------------------------ */
    function initScrollProgress() {
        const bar = document.getElementById('scroll-progress-bar');
        if (!bar) return;

        let ticking = false;
        const update = () => {
            const scrollTop = window.scrollY || docEl.scrollTop;
            const maxScroll = Math.max(1, docEl.scrollHeight - window.innerHeight);
            const pct = Math.min(100, Math.max(0, (scrollTop / maxScroll) * 100));
            bar.style.width = `${pct.toFixed(2)}%`;
            ticking = false;
        };

        update();
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            },
            { passive: true }
        );
    }

    /* ------------------------------------------------------------------
     * 3. Sticky Navbar & Mobile Navigation Drawer
     * ------------------------------------------------------------------ */
    function initNavbarAndMobileMenu() {
        const header = document.getElementById('site-header');
        const menuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('menu-icon-open');
        const iconClose = document.getElementById('menu-icon-close');

        const handleScrollHeader = () => {
            if (!header) return;
            if (window.scrollY > 20) {
                header.classList.add(
                    'navbar-scrolled',
                    'bg-white/85',
                    'dark:bg-navy-950/85',
                    'border-slate-200/80',
                    'dark:border-slate-800/80'
                );
                header.classList.remove('border-transparent');
            } else {
                header.classList.remove(
                    'navbar-scrolled',
                    'bg-white/85',
                    'dark:bg-navy-950/85',
                    'border-slate-200/80',
                    'dark:border-slate-800/80'
                );
                header.classList.add('border-transparent');
            }
        };

        handleScrollHeader();
        window.addEventListener('scroll', handleScrollHeader, { passive: true });

        if (!menuToggle || !mobileMenu) return;

        const closeMobileMenu = () => {
            mobileMenu.classList.add('hidden');
            menuToggle.setAttribute('aria-expanded', 'false');
            if (iconOpen) iconOpen.classList.remove('hidden');
            if (iconClose) iconClose.classList.add('hidden');
        };

        menuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(!isHidden));
            if (iconOpen) iconOpen.classList.toggle('hidden', !isHidden);
            if (iconClose) iconClose.classList.toggle('hidden', isHidden);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) closeMobileMenu();
        });
    }

    /* ------------------------------------------------------------------
     * 4. Active Section Indicator (ScrollSpy)
     * ------------------------------------------------------------------ */
    function initScrollSpy() {
        const sections = Array.from(document.querySelectorAll('main section[id]'));
        const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
        if (!sections.length || !navLinks.length) return;

        const setActive = (id) => {
            navLinks.forEach((link) => {
                const matches = link.getAttribute('data-nav-link') === id;
                link.classList.toggle('is-active', matches);
                if (matches) {
                    link.setAttribute('aria-current', 'location');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        };

        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                if (visible.length) {
                    setActive(visible[0].target.id);
                }
            },
            {
                rootMargin: '-28% 0px -55% 0px',
                threshold: [0.1, 0.25, 0.5],
            }
        );

        sections.forEach((sec) => observer.observe(sec));
        setActive('home');
    }

    /* ------------------------------------------------------------------
     * 5. Scroll Reveal & Animated Skill Progress Bars
     * ------------------------------------------------------------------ */
    function initRevealAndSkillBars() {
        const revealEls = document.querySelectorAll('[data-reveal]');
        const skillBars = document.querySelectorAll('[data-skill-level]');

        if (!('IntersectionObserver' in window)) {
            revealEls.forEach((el) => el.classList.add('is-visible'));
            skillBars.forEach((bar) => {
                bar.style.width = `${bar.getAttribute('data-skill-level')}%`;
            });
            return;
        }

        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const delay = entry.target.getAttribute('data-reveal-delay');
                    if (delay) {
                        entry.target.style.transitionDelay = `${delay}ms`;
                    }
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
        );

        revealEls.forEach((el) => revealObserver.observe(el));

        const skillObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const level = entry.target.getAttribute('data-skill-level') || '0';
                    entry.target.style.width = `${level}%`;
                    obs.unobserve(entry.target);
                });
            },
            { threshold: 0.2 }
        );

        skillBars.forEach((bar) => skillObserver.observe(bar));
    }

    /* ------------------------------------------------------------------
     * 5b. Animated Counters (real counts derived from live portfolio data)
     * ------------------------------------------------------------------ */
    function initAnimatedCounters() {
        const counters = document.querySelectorAll('[data-counter-target]');
        if (!counters.length) return;

        const animateValue = (el) => {
            const target = parseInt(el.getAttribute('data-counter-target') || '0', 10);
            if (!target || prefersReducedMotion()) {
                el.textContent = String(target);
                return;
            }
            const duration = 700;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = String(Math.round(eased * target));
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = String(target);
                }
            };
            window.requestAnimationFrame(step);
        };

        if (!('IntersectionObserver' in window)) {
            counters.forEach(animateValue);
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    animateValue(entry.target);
                    obs.unobserve(entry.target);
                });
            },
            { threshold: 0.4 }
        );

        counters.forEach((el) => observer.observe(el));
    }

    /* ------------------------------------------------------------------
     * 5c. Interactive Card Spotlight & Subtle 3D Tilt
     * ------------------------------------------------------------------ */
    function initSpotlightAndTilt() {
        if (prefersReducedMotion()) return;
        const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
        if (!finePointer) return;

        document.querySelectorAll('.spotlight-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
                card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
            });
        });

        document.querySelectorAll('[data-tilt-card]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                const rotateY = (x * 8).toFixed(2);
                const rotateX = (-y * 8).toFixed(2);
                card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.01, 1.01, 1.01)`;
            });

            card.addEventListener('pointerleave', () => {
                card.style.transform = '';
            });
        });
    }

    /* ------------------------------------------------------------------
     * 6. Skills Category Filter
     * ------------------------------------------------------------------ */
    function initSkillFilters() {
        const filterBtns = document.querySelectorAll('[data-skill-filter]');
        const cards = document.querySelectorAll('[data-skill-card]');
        if (!filterBtns.length || !cards.length) return;

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-skill-filter');

                filterBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', String(active));
                });

                cards.forEach((card) => {
                    const category = card.getAttribute('data-skill-category');
                    const show = selected === 'all' || category === selected;
                    card.classList.toggle('hidden', !show);
                    if (show) {
                        const bar = card.querySelector('[data-skill-level]');
                        if (bar) {
                            bar.style.width = `${bar.getAttribute('data-skill-level')}%`;
                        }
                    }
                });
            });
        });
    }

    /* ------------------------------------------------------------------
     * 7. Projects Category Filter, Instant Search & Clickable Tech Pills
     * ------------------------------------------------------------------ */
    function initProjectFilters() {
        const filterBtns = document.querySelectorAll('[data-project-filter]');
        const cards = Array.from(document.querySelectorAll('[data-project-card]'));
        const searchInput = document.getElementById('project-search');
        const countLabel = document.getElementById('projects-count-label');
        const emptyState = document.getElementById('projects-empty-state');
        const resetBtn = document.getElementById('reset-project-filters');
        const techPills = document.querySelectorAll('[data-tech-pill]');

        if (!cards.length) return;

        let activeCategory = 'all';

        const applyFilters = () => {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const category = card.getAttribute('data-project-category') || '';
                const haystack = (card.getAttribute('data-project-search') || '').toLowerCase();
                const matchesCat = activeCategory === 'all' || category === activeCategory;
                const matchesQuery = !query || haystack.includes(query);
                const show = matchesCat && matchesQuery;
                card.classList.toggle('hidden', !show);
                if (show) visibleCount += 1;
            });

            if (countLabel) {
                countLabel.textContent = `Showing ${visibleCount} of ${cards.length} projects`;
            }
            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        const setCategory = (cat) => {
            activeCategory = cat;
            filterBtns.forEach((b) => {
                const active = b.getAttribute('data-project-filter') === cat;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', String(active));
            });
            applyFilters();
        };

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                setCategory(btn.getAttribute('data-project-filter') || 'all');
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        techPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const tech = pill.getAttribute('data-tech-pill') || '';
                if (!searchInput || !tech) return;
                setCategory('all');
                searchInput.value = tech;
                applyFilters();
                showToast(`Filtered projects by "${tech}"`);
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                setCategory('all');
            });
        }
    }

    /* ------------------------------------------------------------------
     * 8. Interactive Project Details & Live Preview Modal
     * ------------------------------------------------------------------ */
    function initProjectModal() {
        const modal = document.getElementById('project-modal');
        const dataScript = document.getElementById('projects-json-data');
        if (!modal || !dataScript) return;

        let projects = [];
        try {
            projects = JSON.parse(dataScript.textContent || '[]');
        } catch (_) {
            projects = [];
        }

        const projectMap = new Map(projects.map((p) => [p.id, p]));
        const triggers = document.querySelectorAll('[data-open-project]');
        const closeButtons = modal.querySelectorAll('[data-close-modal]');

        const elImg = document.getElementById('modal-project-image');
        const elCategory = document.getElementById('modal-project-category');
        const elTitle = document.getElementById('modal-project-title');
        const elSubtitle = document.getElementById('modal-project-subtitle');
        const elDesc = document.getElementById('modal-project-description');
        const elHighlights = document.getElementById('modal-project-highlights');
        const elTech = document.getElementById('modal-project-tech');
        const elDemoLink = document.getElementById('modal-project-demo');
        const elSourceLink = document.getElementById('modal-project-source');
        const elNote = document.getElementById('modal-project-note');

        let lastFocused = null;

        const openModal = (projectId) => {
            const project = projectMap.get(projectId);
            if (!project) return;

            lastFocused = document.activeElement;

            if (elImg) {
                elImg.src = project.image;
                elImg.alt = `${project.title} preview`;
            }
            if (elCategory) elCategory.textContent = project.category_label || 'Project';
            if (elTitle) elTitle.textContent = project.title;
            if (elSubtitle) elSubtitle.textContent = project.subtitle || '';
            if (elDesc) elDesc.textContent = project.description || project.summary || '';

            if (elHighlights) {
                elHighlights.innerHTML = '';
                (project.highlights || []).forEach((item) => {
                    const li = document.createElement('li');
                    li.className = 'flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300';
                    li.innerHTML =
                        '<span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"></span>';
                    const textSpan = document.createElement('span');
                    textSpan.textContent = item;
                    li.appendChild(textSpan);
                    elHighlights.appendChild(li);
                });
            }

            if (elTech) {
                elTech.innerHTML = '';
                (project.technologies || []).forEach((tech) => {
                    const badge = document.createElement('span');
                    badge.className =
                        'px-2.5 py-1 text-xs font-medium rounded-md bg-blue-50 text-blue-700 border border-blue-100 dark:bg-blue-500/10 dark:text-blue-300 dark:border-blue-500/20';
                    badge.textContent = tech;
                    elTech.appendChild(badge);
                });
            }

            if (elDemoLink) {
                if (project.demo_url) {
                    elDemoLink.href = project.demo_url;
                    elDemoLink.target = '_blank';
                    elDemoLink.rel = 'noopener noreferrer';
                    elDemoLink.classList.remove('hidden');
                } else {
                    elDemoLink.classList.add('hidden');
                }
            }

            if (elSourceLink) {
                elSourceLink.href = project.source_url || 'https://github.com/cristianmontes143';
            }

            if (elNote) {
                const showNote = !project.demo_url || project.source_is_placeholder;
                elNote.classList.toggle('hidden', !showNote);
            }

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');

            const firstClose = modal.querySelector('[data-close-modal]');
            if (firstClose) firstClose.focus();
        };

        const closeModal = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            if (lastFocused && typeof lastFocused.focus === 'function') {
                lastFocused.focus();
            }
        };

        openProjectModalById = openModal;

        triggers.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openModal(btn.getAttribute('data-open-project'));
            });
        });

        closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    }

    /* ------------------------------------------------------------------
     * 8a. Services Industry Filter
     * ------------------------------------------------------------------ */
    function initServiceFilters() {
        const filterBtns = document.querySelectorAll('[data-service-filter]');
        const cards = document.querySelectorAll('[data-service-card]');
        if (!filterBtns.length || !cards.length) return;

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-service-filter');

                filterBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', String(active));
                });

                cards.forEach((card) => {
                    const category = card.getAttribute('data-service-category');
                    const show = selected === 'all' || category === selected;
                    card.classList.toggle('hidden', !show);
                });
            });
        });
    }

    /* ------------------------------------------------------------------
     * 8b. Service Inquiry CTA -> Pre-fill Contact Form & Scroll
     * ------------------------------------------------------------------ */
    function initServiceInquiries() {
        const triggers = document.querySelectorAll('[data-service-inquiry]');
        const contactSection = document.getElementById('contact');
        const contactForm = document.getElementById('contact-form');
        const subjectInput = document.getElementById('contact-subject');
        const messageInput = document.getElementById('contact-message');
        const nameInput = document.getElementById('contact-name');
        const charCounter = document.getElementById('message-char-count');
        const banner = document.getElementById('selected-service-banner');
        const bannerName = document.getElementById('selected-service-name');
        const clearBtn = document.getElementById('clear-selected-service');

        if (!contactSection) return;

        const clearSelection = () => {
            if (banner) banner.classList.add('hidden');
            if (bannerName) bannerName.textContent = '';
        };

        const selectService = (serviceName) => {
            if (!serviceName) return;

            if (banner && bannerName) {
                bannerName.textContent = serviceName;
                banner.classList.remove('hidden');
            }

            if (subjectInput) {
                subjectInput.value = `Project Inquiry: ${serviceName}`;
                subjectInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (messageInput && (!messageInput.value.trim() || messageInput.dataset.prefilled === 'true')) {
                messageInput.value = `Hi Cristian, I'm interested in having a ${serviceName} developed. Here are a few details about what I need:\n\n`;
                messageInput.dataset.prefilled = 'true';
                messageInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            contactSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

            if (contactForm) {
                contactForm.classList.add('ring-2', 'ring-blue-500/60');
                window.setTimeout(() => {
                    contactForm.classList.remove('ring-2', 'ring-blue-500/60');
                }, 1600);
            }

            if (nameInput) {
                window.setTimeout(() => nameInput.focus({ preventScroll: true }), 450);
            }

            showToast(`Selected "${serviceName}" — fill in your details below`);
        };

        triggerServiceInquiryByName = selectService;

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                clearSelection();
                if (subjectInput) subjectInput.value = '';
                if (messageInput && messageInput.dataset.prefilled === 'true') {
                    messageInput.value = '';
                    messageInput.dataset.prefilled = 'false';
                    if (charCounter) charCounter.textContent = '0 / 2000';
                }
            });
        }

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                selectService((trigger.getAttribute('data-service-inquiry') || '').trim());
            });
        });

        if (messageInput) {
            messageInput.addEventListener('keydown', () => {
                messageInput.dataset.prefilled = 'false';
            });
        }

        if (contactForm) {
            contactForm.addEventListener('reset', clearSelection);
        }
    }

    /* ------------------------------------------------------------------
     * 8c. One-Click Copy Buttons (Email & Phone)
     * ------------------------------------------------------------------ */
    function initCopyButtons() {
        const buttons = document.querySelectorAll('[data-copy-text]');
        if (!buttons.length) return;

        buttons.forEach((btn) => {
            btn.addEventListener('click', async () => {
                const text = btn.getAttribute('data-copy-text') || '';
                const label = btn.getAttribute('data-copy-label') || 'Text';
                const copied = await copyToClipboard(text, label);
                if (!copied) return;

                const copyIcon = btn.querySelector('[data-copy-icon]');
                const copiedIcon = btn.querySelector('[data-copied-icon]');
                if (copyIcon && copiedIcon) {
                    copyIcon.classList.add('hidden');
                    copiedIcon.classList.remove('hidden');
                    window.setTimeout(() => {
                        copyIcon.classList.remove('hidden');
                        copiedIcon.classList.add('hidden');
                    }, 1800);
                }
            });
        });
    }

    /* ------------------------------------------------------------------
     * 9. Contact Form Validation & AJAX Backend Submission
     * ------------------------------------------------------------------ */
    function initContactForm() {
        const form = document.getElementById('contact-form');
        if (!form) return;

        const submitBtn = document.getElementById('contact-submit-btn');
        const submitLabel = document.getElementById('contact-submit-label');
        const submitSpinner = document.getElementById('contact-submit-spinner');
        const feedbackBox = document.getElementById('contact-feedback');
        const messageInput = document.getElementById('contact-message');
        const charCounter = document.getElementById('message-char-count');

        if (messageInput && charCounter) {
            const updateCount = () => {
                charCounter.textContent = `${messageInput.value.length} / 2000`;
            };
            updateCount();
            messageInput.addEventListener('input', updateCount);
        }

        const setFieldError = (fieldName, message) => {
            const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);
            const inputEl = form.querySelector(`[name="${fieldName}"]`);
            if (errorEl) {
                errorEl.textContent = message || '';
                errorEl.classList.toggle('hidden', !message);
            }
            if (inputEl) {
                inputEl.classList.toggle('border-red-500', Boolean(message));
                inputEl.classList.toggle('dark:border-red-500', Boolean(message));
                inputEl.setAttribute('aria-invalid', message ? 'true' : 'false');
            }
        };

        const clearAllErrors = () => {
            ['name', 'email', 'subject', 'message'].forEach((f) => setFieldError(f, ''));
            if (feedbackBox) {
                feedbackBox.classList.add('hidden');
                feedbackBox.textContent = '';
            }
        };

        const showBanner = (type, message) => {
            if (!feedbackBox) return;
            feedbackBox.classList.remove(
                'hidden',
                'bg-emerald-50',
                'text-emerald-800',
                'border-emerald-200',
                'dark:bg-emerald-500/10',
                'dark:text-emerald-300',
                'dark:border-emerald-500/30',
                'bg-red-50',
                'text-red-800',
                'border-red-200',
                'dark:bg-red-500/10',
                'dark:text-red-300',
                'dark:border-red-500/30'
            );

            if (type === 'success') {
                feedbackBox.classList.add(
                    'bg-emerald-50',
                    'text-emerald-800',
                    'border-emerald-200',
                    'dark:bg-emerald-500/10',
                    'dark:text-emerald-300',
                    'dark:border-emerald-500/30'
                );
            } else {
                feedbackBox.classList.add(
                    'bg-red-50',
                    'text-red-800',
                    'border-red-200',
                    'dark:bg-red-500/10',
                    'dark:text-red-300',
                    'dark:border-red-500/30'
                );
            }
            feedbackBox.textContent = message;
        };

        const validateClient = (formData) => {
            const errors = {};
            const name = String(formData.get('name') || '').trim();
            const email = String(formData.get('email') || '').trim();
            const subject = String(formData.get('subject') || '').trim();
            const message = String(formData.get('message') || '').trim();

            if (name.length < 2) errors.name = 'Please enter your name (at least 2 characters).';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errors.email = 'Please enter a valid email address.';
            }
            if (subject.length < 3) errors.subject = 'Please provide a brief subject (at least 3 characters).';
            if (message.length < 10) errors.message = 'Please enter a message of at least 10 characters.';
            if (message.length > 2000) errors.message = 'Message must be 2,000 characters or fewer.';

            return errors;
        };

        ['name', 'email', 'subject', 'message'].forEach((fieldName) => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (input) {
                input.addEventListener('input', () => setFieldError(fieldName, ''));
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearAllErrors();

            const formData = new FormData(form);
            const clientErrors = validateClient(formData);
            if (Object.keys(clientErrors).length > 0) {
                Object.entries(clientErrors).forEach(([field, msg]) => setFieldError(field, msg));
                showBanner('error', 'Please review the highlighted fields and try again.');
                return;
            }

            if (submitBtn) submitBtn.disabled = true;
            if (submitLabel) submitLabel.textContent = 'Sending Message...';
            if (submitSpinner) submitSpinner.classList.remove('hidden');

            try {
                const response = await fetch(form.getAttribute('action') || 'api/contact.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    showBanner('success', result.message || 'Thank you! Your message has been sent successfully.');
                    showToast('Message sent successfully!');
                    form.reset();
                    if (charCounter) charCounter.textContent = '0 / 2000';
                } else {
                    if (result.errors && typeof result.errors === 'object') {
                        Object.entries(result.errors).forEach(([field, msg]) => setFieldError(field, String(msg)));
                    }
                    showBanner(
                        'error',
                        result.message || 'Unable to submit your message right now. Please try again.'
                    );
                }
            } catch (_) {
                showBanner(
                    'error',
                    'Network error while sending your message. Please verify the local PHP server is running and try again.'
                );
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (submitLabel) submitLabel.textContent = 'Send Message';
                if (submitSpinner) submitSpinner.classList.add('hidden');
            }
        });
    }

    /* ------------------------------------------------------------------
     * 10. Interactive Quick Command Palette (Ctrl+K / Cmd+K)
     * ------------------------------------------------------------------ */
    function initCommandPalette() {
        const modal = document.getElementById('command-palette');
        const input = document.getElementById('command-palette-input');
        const list = document.getElementById('command-palette-list');
        const dataEl = document.getElementById('command-palette-data');
        const openers = document.querySelectorAll('[data-open-palette]');
        const closers = document.querySelectorAll('[data-close-palette]');

        if (!modal || !input || !list || !dataEl) return;

        let actions = [];
        try {
            actions = JSON.parse(dataEl.textContent || '[]');
        } catch (_) {
            actions = [];
        }

        let filtered = actions.slice();
        let selectedIndex = 0;

        const closePalette = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        };

        const runAction = (action) => {
            if (!action) return;
            closePalette();

            if (action.type === 'section') {
                const sec = document.getElementById(action.target);
                if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else if (action.type === 'project' && typeof openProjectModalById === 'function') {
                openProjectModalById(action.target);
            } else if (action.type === 'service' && typeof triggerServiceInquiryByName === 'function') {
                triggerServiceInquiryByName(action.target);
            } else if (action.type === 'copy') {
                copyToClipboard(action.target, action.copyLabel || 'Info');
            } else if (action.type === 'theme') {
                toggleTheme(true);
            } else if (action.type === 'url') {
                window.location.href = action.target;
            }
        };

        const renderList = () => {
            list.innerHTML = '';
            if (!filtered.length) {
                const empty = document.createElement('p');
                empty.className = 'px-4 py-8 text-center text-sm text-slate-500 dark:text-slate-400';
                empty.textContent = 'No matching sections, projects, or actions found.';
                list.appendChild(empty);
                return;
            }

            let lastGroup = '';
            filtered.forEach((item, idx) => {
                if (item.group !== lastGroup) {
                    lastGroup = item.group;
                    const heading = document.createElement('div');
                    heading.className =
                        'px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500';
                    heading.textContent = item.group;
                    list.appendChild(heading);
                }

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `palette-item ${idx === selectedIndex ? 'is-selected' : ''} w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-left text-sm text-slate-700 dark:text-slate-200 hover:bg-blue-50 dark:hover:bg-navy-800 transition-colors`;

                const labelSpan = document.createElement('span');
                labelSpan.className = 'font-medium truncate';
                labelSpan.textContent = item.label;

                const hintSpan = document.createElement('span');
                hintSpan.className =
                    'font-mono-code text-[11px] text-slate-400 dark:text-slate-500 shrink-0';
                hintSpan.textContent = item.hint || '';

                btn.appendChild(labelSpan);
                btn.appendChild(hintSpan);

                btn.addEventListener('mouseenter', () => {
                    selectedIndex = idx;
                    list.querySelectorAll('.palette-item').forEach((el, i) => {
                        el.classList.toggle('is-selected', i === selectedIndex);
                    });
                });

                btn.addEventListener('click', () => runAction(item));
                list.appendChild(btn);
            });
        };

        const openPalette = () => {
            input.value = '';
            filtered = actions.slice();
            selectedIndex = 0;
            renderList();
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
            window.setTimeout(() => input.focus(), 40);
        };

        openers.forEach((btn) => btn.addEventListener('click', openPalette));
        closers.forEach((btn) => btn.addEventListener('click', closePalette));

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closePalette();
        });

        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            filtered = !q
                ? actions.slice()
                : actions.filter(
                      (a) =>
                          a.label.toLowerCase().includes(q) ||
                          a.group.toLowerCase().includes(q) ||
                          (a.hint || '').toLowerCase().includes(q)
                  );
            selectedIndex = 0;
            renderList();
        });

        document.addEventListener('keydown', (e) => {
            const isPaletteOpen = modal.classList.contains('is-open');

            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (isPaletteOpen) {
                    closePalette();
                } else {
                    openPalette();
                }
                return;
            }

            if (!isPaletteOpen) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                closePalette();
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (filtered.length) {
                    selectedIndex = (selectedIndex + 1) % filtered.length;
                    renderList();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (filtered.length) {
                    selectedIndex = (selectedIndex - 1 + filtered.length) % filtered.length;
                    renderList();
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (filtered[selectedIndex]) {
                    runAction(filtered[selectedIndex]);
                }
            }
        });
    }

    /* ------------------------------------------------------------------
     * 11. Back-to-Top Floating Button
     * ------------------------------------------------------------------ */
    function initBackToTop() {
        const btn = document.getElementById('back-to-top');
        if (!btn) return;

        const toggleVisibility = () => {
            const visible = window.scrollY > 420;
            btn.classList.toggle('opacity-0', !visible);
            btn.classList.toggle('pointer-events-none', !visible);
            btn.classList.toggle('translate-y-3', !visible);
        };

        toggleVisibility();
        window.addEventListener('scroll', toggleVisibility, { passive: true });

        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ------------------------------------------------------------------
     * 12. Interactive Typewriter Role Animation in Hero
     * ------------------------------------------------------------------ */
    function initRoleRotator() {
        const target = document.getElementById('hero-role-rotator');
        if (!target) return;

        const raw = target.getAttribute('data-roles');
        if (!raw) return;

        let roles = [];
        try {
            roles = JSON.parse(raw);
        } catch (_) {
            return;
        }
        if (roles.length < 2 || prefersReducedMotion()) return;

        let roleIdx = 0;
        let charIdx = roles[0].length;
        let deleting = true;

        const tick = () => {
            const current = roles[roleIdx];
            if (deleting) {
                charIdx -= 1;
                target.textContent = current.slice(0, Math.max(0, charIdx));
                if (charIdx <= 0) {
                    deleting = false;
                    roleIdx = (roleIdx + 1) % roles.length;
                    window.setTimeout(tick, 320);
                } else {
                    window.setTimeout(tick, 36);
                }
            } else {
                charIdx += 1;
                target.textContent = current.slice(0, charIdx);
                if (charIdx >= current.length) {
                    deleting = true;
                    window.setTimeout(tick, 2200);
                } else {
                    window.setTimeout(tick, 62);
                }
            }
        };

        window.setTimeout(tick, 2200);
    }
})();
