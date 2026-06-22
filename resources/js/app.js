import './bootstrap';
import htmx from 'htmx.org';

window.htmx = htmx;

const crudModalPaths = [
    /\/customers\/create$/,
    /\/customers\/\d+(?:\/edit)?$/,
    /\/invoices\/create$/,
    /\/invoices\/\d+(?:\/edit)?$/,
    /\/liabilities\/\d+\/payment$/,
    /\/expenses\/create$/,
    /\/expenses\/\d+\/edit$/,
    /\/expense-categories\/create$/,
    /\/expense-categories\/\d+\/edit$/,
    /\/users\/create$/,
    /\/users\/\d+\/edit$/,
];

let crudModalCloseTimer;

const decorateCrudModal = () => {
    const modal = document.getElementById('crud-modal');
    const content = document.getElementById('crud-modal-content');
    const fragment = content?.querySelector('#crud-fragment');
    if (!modal || !fragment) return;

    const heading = fragment.querySelector('h2');
    const sourceHeader = heading?.closest('.mb-6');
    const subtitle = sourceHeader?.querySelector('p');
    document.getElementById('crud-modal-title').textContent = heading?.textContent.trim() || modal.dataset.defaultTitle;
    document.getElementById('crud-modal-subtitle').textContent = subtitle?.textContent.trim() || modal.dataset.defaultSubtitle;

    if (fragment.dataset.indexUrl && sourceHeader) sourceHeader.classList.add('modal-source-header');
    fragment.querySelector(':scope > .mx-auto')?.classList.add('modal-fluid-container');

    const form = fragment.querySelector('form');
    form?.classList.add('modal-form');
    if (form?.classList.contains('card')) form.classList.add('modal-form-surface');
    form?.querySelectorAll(':scope > .card').forEach(section => section.classList.add('modal-form-section'));
    const actionBar = form?.lastElementChild;
    if (actionBar?.classList.contains('flex') && actionBar?.classList.contains('justify-end')) {
        actionBar.classList.add('modal-action-bar');
        actionBar.querySelector(':scope > .btn-secondary')?.remove();
    }
};

const openCrudModal = (loading = false) => {
    const modal = document.getElementById('crud-modal');
    const content = document.getElementById('crud-modal-content');
    if (!modal || !content) return;
    clearTimeout(crudModalCloseTimer);
    if (loading) {
        document.getElementById('crud-modal-title').textContent = modal.dataset.defaultTitle;
        document.getElementById('crud-modal-subtitle').textContent = modal.dataset.defaultSubtitle;
        content.innerHTML = '<div class="space-y-4 py-2"><div class="grid gap-3 sm:grid-cols-3"><div class="h-20 animate-pulse rounded-xl bg-slate-100"></div><div class="h-20 animate-pulse rounded-xl bg-slate-100"></div><div class="h-20 animate-pulse rounded-xl bg-slate-100"></div></div><div class="h-44 animate-pulse rounded-xl bg-slate-100"></div></div>';
    }
    modal.classList.remove('hidden');
    modal.setAttribute('aria-hidden', 'false');
    modal.scrollTop = 0;
    document.body.classList.add('overflow-hidden');
    requestAnimationFrame(() => modal.classList.add('is-open'));
};

const closeCrudModal = () => {
    const modal = document.getElementById('crud-modal');
    if (!modal || modal.getAttribute('aria-hidden') === 'true') return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('overflow-hidden');
    const content = document.getElementById('crud-modal-content');
    htmx.trigger(content, 'htmx:abort');
    crudModalCloseTimer = setTimeout(() => {
        if (modal.getAttribute('aria-hidden') === 'false') return;
        modal.classList.add('hidden');
        content.innerHTML = '';
    }, 260);
};

const initializeReactiveVisuals = (root = document) => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.querySelectorAll?.('[data-reactive-scene]').forEach(scene => {
        if (scene.dataset.reactiveReady || reducedMotion) return;

        let frame;
        const updatePosition = event => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                const bounds = scene.getBoundingClientRect();
                const x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
                const y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));
                scene.style.setProperty('--pointer-x', `${x * 100}%`);
                scene.style.setProperty('--pointer-y', `${y * 100}%`);
                scene.style.setProperty('--parallax-front-x', `${(x - .5) * 10}px`);
                scene.style.setProperty('--parallax-front-y', `${(y - .5) * 7}px`);
                scene.style.setProperty('--parallax-back-x', `${(x - .5) * -6}px`);
                scene.style.setProperty('--parallax-back-y', `${(y - .5) * -4}px`);
            });
        };
        const resetPosition = () => {
            scene.style.setProperty('--pointer-x', '50%');
            scene.style.setProperty('--pointer-y', '50%');
            scene.style.setProperty('--parallax-front-x', '0px');
            scene.style.setProperty('--parallax-front-y', '0px');
            scene.style.setProperty('--parallax-back-x', '0px');
            scene.style.setProperty('--parallax-back-y', '0px');
        };

        scene.addEventListener('pointermove', updatePosition, { passive: true });
        scene.addEventListener('pointerleave', resetPosition);
        scene.dataset.reactiveReady = 'true';
    });

    const precisePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    root.querySelectorAll?.('.dashboard-reveal').forEach(element => {
        if (element.dataset.revealReady) return;
        element.dataset.revealReady = 'true';

        if (reducedMotion || !('IntersectionObserver' in window)) {
            element.classList.add('is-visible');
            return;
        }

        element.classList.add('motion-observed');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: .12, rootMargin: '0px 0px -4% 0px' });
        observer.observe(element);
    });

    root.querySelectorAll?.('[data-dashboard-canvas]').forEach(canvas => {
        if (canvas.dataset.canvasReady || reducedMotion || !precisePointer) return;

        const updateCanvas = event => {
            const bounds = canvas.getBoundingClientRect();
            canvas.style.setProperty('--canvas-x', `${event.clientX - bounds.left}px`);
            canvas.style.setProperty('--canvas-y', `${event.clientY - bounds.top}px`);
        };
        canvas.addEventListener('pointermove', updateCanvas, { passive: true });
        canvas.dataset.canvasReady = 'true';
    });

    root.querySelectorAll?.('[data-reactive-panel]').forEach(panel => {
        if (panel.dataset.reactivePanelReady || reducedMotion || !precisePointer) return;

        let frame;
        const updatePanel = event => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                const bounds = panel.getBoundingClientRect();
                panel.style.setProperty('--panel-x', `${event.clientX - bounds.left}px`);
                panel.style.setProperty('--panel-y', `${event.clientY - bounds.top}px`);
            });
        };
        panel.addEventListener('pointermove', updatePanel, { passive: true });
        panel.dataset.reactivePanelReady = 'true';
    });

    root.querySelectorAll?.('[data-reactive-card]').forEach(card => {
        if (card.dataset.reactiveCardReady || reducedMotion || !precisePointer) return;

        let frame;
        const updateCard = event => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                const bounds = card.getBoundingClientRect();
                const x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
                const y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));
                card.style.setProperty('--card-x', `${x * 100}%`);
                card.style.setProperty('--card-y', `${y * 100}%`);
                card.style.setProperty('--card-rotate-x', `${(.5 - y) * 4}deg`);
                card.style.setProperty('--card-rotate-y', `${(x - .5) * 5}deg`);
            });
        };
        const resetCard = () => {
            card.style.setProperty('--card-x', '50%');
            card.style.setProperty('--card-y', '50%');
            card.style.setProperty('--card-rotate-x', '0deg');
            card.style.setProperty('--card-rotate-y', '0deg');
        };

        card.addEventListener('pointermove', updateCard, { passive: true });
        card.addEventListener('pointerleave', resetCard);
        card.dataset.reactiveCardReady = 'true';
    });

    root.querySelectorAll?.('[data-magnetic]').forEach(element => {
        if (element.dataset.magneticReady || reducedMotion || !precisePointer) return;

        const updateMagnet = event => {
            const bounds = element.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width - .5;
            const y = (event.clientY - bounds.top) / bounds.height - .5;
            element.style.setProperty('--magnetic-x', `${x * 7}px`);
            element.style.setProperty('--magnetic-y', `${y * 5}px`);
        };
        const resetMagnet = () => {
            element.style.setProperty('--magnetic-x', '0px');
            element.style.setProperty('--magnetic-y', '0px');
        };

        element.addEventListener('pointermove', updateMagnet, { passive: true });
        element.addEventListener('pointerleave', resetMagnet);
        element.dataset.magneticReady = 'true';
    });

    root.querySelectorAll?.('[data-ripple]').forEach(element => {
        if (element.dataset.rippleReady || reducedMotion) return;

        element.addEventListener('pointerdown', event => {
            const bounds = element.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(bounds.width, bounds.height) * 1.4;
            ripple.className = 'interaction-ripple';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${event.clientX - bounds.left - size / 2}px`;
            ripple.style.top = `${event.clientY - bounds.top - size / 2}px`;
            element.appendChild(ripple);
            ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
        });
        element.dataset.rippleReady = 'true';
    });

    root.querySelectorAll?.('[data-count]').forEach(counter => {
        if (counter.dataset.countReady) return;
        counter.dataset.countReady = 'true';

        const target = Number(counter.dataset.count);
        const decimals = Number(counter.dataset.decimals || 0);
        if (!Number.isFinite(target) || reducedMotion) return;

        const formatter = new Intl.NumberFormat(document.documentElement.lang || 'en', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
        const startedAt = performance.now();
        const duration = 950;
        const render = now => {
            const progress = Math.min(1, (now - startedAt) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = formatter.format(target * eased);
            if (progress < 1) requestAnimationFrame(render);
        };
        requestAnimationFrame(render);
    });
};

document.addEventListener('htmx:beforeProcessNode', event => {
    const link = event.detail.elt;
    if (!(link instanceof HTMLAnchorElement)) return;
    const path = new URL(link.href, window.location.origin).pathname;
    if (link.target === '_blank' || link.hasAttribute('download') || path.includes('/reports/export') || /\/backups\/[^/]+$/.test(path) || path.startsWith('/storage/')) {
        link.setAttribute('hx-boost', 'false');
        return;
    }

    const fragment = link.closest('#crud-fragment[data-index-url]');
    if (fragment && path === new URL(fragment.dataset.indexUrl, window.location.origin).pathname) {
        link.setAttribute('hx-boost', 'false');
        link.setAttribute('data-close-modal', '');
        return;
    }

    if (crudModalPaths.some(pattern => pattern.test(path))) {
        link.setAttribute('hx-get', link.href);
        link.setAttribute('hx-target', '#crud-modal-content');
        link.setAttribute('hx-select', '#crud-fragment');
        link.setAttribute('hx-swap', 'innerHTML ignoreTitle:true');
        link.setAttribute('hx-push-url', 'false');
        link.setAttribute('data-crud-modal', '');
    }
});

const initializePage = (root = document) => {
    const quantity = root.querySelector?.('#quantity');
    const unitPrice = root.querySelector?.('#unit_price');
    const discount = root.querySelector?.('#discount');
    const total = root.querySelector?.('#calculated-total');

    if (quantity && unitPrice && discount && total && !total.dataset.ready) {
        const calculate = () => {
            total.firstChild.textContent = `${Math.max(0, (parseFloat(quantity.value) || 0) * (parseFloat(unitPrice.value) || 0) - (parseFloat(discount.value) || 0)).toFixed(2)} `;
        };
        [quantity, unitPrice, discount].forEach(input => input.addEventListener('input', calculate));
        total.dataset.ready = 'true';
        calculate();
    }

    const customer = root.querySelector?.('#customer_id');
    const invoice = root.querySelector?.('#invoice_id');
    if (customer && invoice && !invoice.dataset.ready) {
        const filterInvoices = () => {
            [...invoice.options].forEach((option, index) => {
                if (index) option.hidden = Boolean(customer.value) && option.dataset.customer !== customer.value;
            });
            if (invoice.selectedOptions[0]?.hidden) invoice.value = '';
        };
        customer.addEventListener('change', filterInvoices);
        invoice.dataset.ready = 'true';
        filterInvoices();
    }

    initializeReactiveVisuals(root);
};

document.addEventListener('click', event => {
    const liabilityToggle = event.target.closest('[data-liability-toggle]');
    if (liabilityToggle) {
        const details = document.getElementById(liabilityToggle.dataset.liabilityToggle);
        const isOpen = details?.classList.toggle('is-open') ?? false;
        liabilityToggle.classList.toggle('is-open', isOpen);
        liabilityToggle.setAttribute('aria-expanded', String(isOpen));
        return;
    }

    const closeButton = event.target.closest('[data-close-modal]');
    if (closeButton && document.getElementById('crud-modal')?.getAttribute('aria-hidden') === 'false') {
        event.preventDefault();
        closeCrudModal();
        return;
    }

    const button = event.target.closest('[data-toggle]');
    if (!button) return;
    document.getElementById(button.dataset.toggle)?.classList.toggle('hidden');
    if (button.dataset.toggle === 'sidebar') document.getElementById('mobile-overlay')?.classList.toggle('hidden');
});

document.addEventListener('htmx:beforeRequest', event => {
    if (event.detail.elt.matches?.('[data-crud-modal]')) openCrudModal(true);

    const submitter = event.detail.requestConfig?.triggeringEvent?.submitter;
    if (submitter) {
        submitter.disabled = true;
        submitter.dataset.originalText = submitter.innerHTML;
        submitter.innerHTML = '<span class="ajax-spinner"></span>';
    }
});

document.addEventListener('htmx:confirm', event => {
    const form = event.detail.elt.closest('[data-confirm]');
    if (!form) return;
    event.preventDefault();
    if (window.confirm(form.dataset.confirm)) event.detail.issueRequest(true);
});

document.addEventListener('htmx:afterRequest', event => {
    const submitter = event.detail.requestConfig?.triggeringEvent?.submitter;
    if (submitter?.dataset.originalText) {
        submitter.disabled = false;
        submitter.innerHTML = submitter.dataset.originalText;
        delete submitter.dataset.originalText;
    }
});

document.addEventListener('htmx:afterSwap', event => {
    if (event.detail.target?.id === 'crud-modal-content') {
        decorateCrudModal();
        openCrudModal();
    }

    const shell = document.getElementById('app-shell');
    if (shell) {
        document.documentElement.lang = shell.dataset.locale;
        document.documentElement.dir = shell.dataset.direction;
    }
});

document.addEventListener('crudSaved', () => {
    closeCrudModal();
    htmx.ajax('GET', window.location.href, { target: '#app-shell', swap: 'outerHTML', select: '#app-shell' });
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeCrudModal();
});

document.addEventListener('htmx:responseError', event => {
    if (event.detail.target?.id === 'crud-modal-content') closeCrudModal();
    window.alert(document.documentElement.lang === 'en' ? 'The request could not be completed. Please try again.' : 'غوښتنه بشپړه نشوه. بیا هڅه وکړئ.');
});

document.addEventListener('htmx:sendError', event => {
    if (event.detail.target?.id === 'crud-modal-content') closeCrudModal();
    window.alert(document.documentElement.lang === 'en' ? 'Network connection failed. Please try again.' : 'د شبکې اړیکه ناکامه شوه. بیا هڅه وکړئ.');
});

htmx.onLoad(content => {
    initializePage(content);
    content.querySelector?.('[autofocus]')?.focus();
});

initializePage();
