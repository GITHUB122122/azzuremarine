// Azzure Marine Associates: progressive enhancement only (no frameworks).

// Mobile navigation toggle
const toggle = document.querySelector('[data-nav-toggle]');
const nav = document.querySelector('[data-nav]');
if (toggle && nav) {
    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        document.querySelector('[data-header]')?.classList.toggle('is-menu-open', open);
    };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
    });
    window.matchMedia('(min-width: 992px)').addEventListener('change', () => setOpen(false));
}

// Solid header once the page scrolls past 40px. A 1px sentinel watched by an
// IntersectionObserver replaces a scroll listener: reading window.scrollY while
// the module runs forced a full style and layout pass before the first paint.
const header = document.querySelector('[data-header]');
if (header && 'IntersectionObserver' in window) {
    const sentinel = document.createElement('div');
    sentinel.setAttribute('aria-hidden', 'true');
    sentinel.style.cssText = 'position:absolute;top:40px;left:0;width:1px;height:1px;pointer-events:none';
    document.body.prepend(sentinel);
    new IntersectionObserver(([entry]) => {
        header.classList.toggle('is-scrolled', !entry.isIntersecting);
    }).observe(sentinel);
}

// Reveal on scroll: content is visible by default. Elements reported below the
// fold on the observer's first pass are hidden, then revealed as they enter.
// (IntersectionObserver supplies geometry, so no forced layout on load.)
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const seen = new WeakSet();
    const io = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting, boundingClientRect, rootBounds }) => {
            if (!seen.has(target)) {
                seen.add(target);
                if (!isIntersecting && rootBounds && boundingClientRect.top > rootBounds.bottom) {
                    target.classList.add('is-pending');
                    return;
                }
            }
            if (isIntersecting) {
                target.classList.remove('is-pending');
                io.unobserve(target);
            }
        });
    }, { rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach((el) => io.observe(el));
}

// Enquiry form
const form = document.querySelector('[data-enquiry-form]');
if (form) {
    const status = form.querySelector('[data-enquiry-status]');
    const serviceSelect = form.querySelector('select[name="service"]');
    form.querySelectorAll('[data-enable-with-js]').forEach((btn) => { btn.disabled = false; });

    // Service cards preselect the matching service
    document.querySelectorAll('[data-service-select]').forEach((link) => {
        link.addEventListener('click', () => { if (serviceSelect) serviceSelect.value = link.dataset.serviceSelect; });
    });

    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }
        // BACKEND INTEGRATION POINT: until the enquiries route exists nothing is sent.
        if (form.hasAttribute('data-backend-pending')) {
            event.preventDefault();
            status.hidden = false;
            status.textContent = form.dataset.pendingMessage;
        }
    });
}
