(function () {
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!isOpen));
            navLinks.classList.toggle('is-open', !isOpen);
        });
    }

    const modal = document.querySelector('[data-modal]');
    const openButtons = document.querySelectorAll('[data-open-modal]');
    const closeButtons = document.querySelectorAll('[data-close-modal]');
    const closeModal = () => {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('modal-open');
    };
    const openModal = () => {
        if (!modal) return;
        modal.hidden = false;
        document.body.classList.add('modal-open');
        const firstInput = modal.querySelector('input[name="name"]');
        if (firstInput) firstInput.focus();
    };
    openButtons.forEach((button) => button.addEventListener('click', openModal));
    closeButtons.forEach((button) => button.addEventListener('click', closeModal));
    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });

    // Cookie banner (DPDP): GA + Meta Pixel load only after Accept; the choice is kept in localStorage.
    const banner = document.querySelector('[data-cookie-banner]');
    const readConsent = () => {
        try { return localStorage.getItem('mt_consent'); } catch (error) { return null; }
    };
    const clearTrackingCookies = () => {
        const host = location.hostname.replace(/^www\./, '');
        document.cookie.split(';').map((part) => part.split('=')[0].trim())
            .filter((name) => /^(_ga|_gid|_gat|_fbp|_fbc)/.test(name))
            .forEach((name) => {
                [location.hostname, '.' + host, ''].forEach((domain) => {
                    document.cookie = name + '=; Max-Age=0; path=/' + (domain ? '; domain=' + domain : '');
                });
            });
    };
    if (banner) {
        if (!readConsent()) banner.hidden = false;
        banner.querySelectorAll('[data-cookie-choice]').forEach((button) => {
            button.addEventListener('click', () => {
                const choice = button.getAttribute('data-cookie-choice');
                const before = readConsent();
                try { localStorage.setItem('mt_consent', choice); } catch (error) {}
                banner.hidden = true;
                if (choice === 'granted' && typeof window.mtLoadTracking === 'function') {
                    window.mtLoadTracking();
                } else if (choice === 'denied') {
                    clearTrackingCookies();
                    if (before === 'granted' || window.mtTrackingLoaded) location.reload();
                }
            });
        });
        document.querySelectorAll('[data-cookie-settings]').forEach((button) => {
            button.addEventListener('click', () => { banner.hidden = false; });
        });
    }

    const revealElements = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12 });
        revealElements.forEach((element) => revealObserver.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-revealed'));
    }

    document.querySelectorAll('[data-lead-form]').forEach((form) => {
        const status = form.querySelector('[data-form-status]');
        const humanCheck = form.querySelector('[data-human-check]');
        const markHuman = () => {
            if (humanCheck) humanCheck.value = 'mt-' + form.querySelector('input[name="csrf_token"]')?.value.slice(0, 12);
        };
        ['pointerdown', 'keydown', 'touchstart', 'focusin'].forEach((eventName) => {
            form.addEventListener(eventName, markHuman, { once: true, passive: true });
        });
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                if (status) {
                    status.textContent = 'Please complete the required fields and select a service.';
                    status.classList.remove('is-success', 'is-pending');
                    status.classList.add('is-error');
                }
                return;
            }
            if (status) {
                status.textContent = 'Sending your enquiry...';
                status.classList.remove('is-success', 'is-error');
                status.classList.add('is-pending');
            }
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'Accept': 'application/json' },
                });
                const contentType = response.headers.get('content-type') || '';
                const data = contentType.includes('application/json') ? await response.json() : {};
                if (!response.ok || !data.ok) {
                    throw new Error(data.message || 'Please check the form and try again.');
                }
                const formContext = form.querySelector('input[name="form_context"]')?.value || 'Website enquiry';
                const selectedService = form.querySelector('select[name="service"]')?.value || 'Not selected';
                form.reset();
                if (status) {
                    status.textContent = data.message;
                    status.classList.add('is-success');
                    status.classList.remove('is-pending', 'is-error');
                }
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'generate_lead', {
                        form_context: formContext,
                        service_name: selectedService,
                    });
                }
                if (typeof window.fbq === 'function') {
                    window.fbq('track', 'Lead', {
                        content_name: formContext,
                        content_category: selectedService,
                    });
                }
            } catch (error) {
                if (status) {
                    status.textContent = error.message || 'Something went wrong. Please try again.';
                    status.classList.remove('is-success', 'is-pending');
                    status.classList.add('is-error');
                }
            } finally {
                const widget = form.querySelector('.cf-turnstile');
                if (widget && window.turnstile) {
                    try { window.turnstile.reset(widget); } catch (error) {}
                }
                if (button) {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                }
            }
        });
    });
})();
