// Minimal replacement of Bootstrap JS for the data-bs-toggle attributes still present in SyliusAdminBundle templates.
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-bs-toggle]');

    if (!toggle) {
        document.querySelectorAll('.dropdown-menu.show').forEach((menu) => {
            if (!menu.contains(event.target)) menu.classList.remove('show');
        });

        return;
    }

    const type = toggle.dataset.bsToggle;

    if (type === 'dropdown') {
        event.preventDefault();
        const menu = toggle.parentElement.querySelector('.dropdown-menu');
        document.querySelectorAll('.dropdown-menu.show').forEach((open) => open !== menu && open.classList.remove('show'));
        menu?.classList.toggle('show');

        // {"strategy":"fixed"} (taxon tree): the menu escapes the scrolling container of the tree.
        if (menu?.classList.contains('show') && (toggle.dataset.bsPopperConfig || '').includes('fixed')) {
            const rect = toggle.getBoundingClientRect();
            Object.assign(menu.style, { position: 'fixed', top: `${rect.bottom + 4}px`, insetInlineEnd: 'auto', zIndex: 50 });
            menu.style.left = `${Math.max(8, rect.right - menu.offsetWidth)}px`;
        }
    }

    if (type === 'tab' || type === 'pill') {
        event.preventDefault();
        const target = document.querySelector(toggle.dataset.bsTarget || toggle.getAttribute('href'));
        if (!target) return;
        toggle.closest('.nav, [role="tablist"]')?.querySelectorAll('[data-bs-toggle]').forEach((link) => link.classList.remove('active'));
        target.parentElement.querySelectorAll(':scope > .tab-pane').forEach((pane) => pane.classList.remove('active', 'show'));
        toggle.classList.add('active');
        target.classList.add('active', 'show');
    }

    if (type === 'collapse') {
        event.preventDefault();
        document.querySelector(toggle.dataset.bsTarget || toggle.getAttribute('href'))?.classList.toggle('show');
    }
});

// Fixed menus do not follow their toggle: close them on scroll.
document.addEventListener('scroll', () => {
    document.querySelectorAll('.dropdown-menu.show[style*="fixed"]').forEach((menu) => menu.classList.remove('show'));
}, true);

// Minimal window.bootstrap.Modal, used by the SyliusAdminBundle controllers (delete-taxon...).
class Modal {
    constructor(element) {
        this.element = element;
        this.onKeydown = (event) => event.key === 'Escape' && this.hide();
    }

    show() {
        document.querySelectorAll('.dropdown-menu.show').forEach((menu) => menu.classList.remove('show'));
        this.backdrop = Object.assign(document.createElement('div'), { className: 'modal-backdrop' });
        this.backdrop.addEventListener('click', () => this.hide());
        document.body.appendChild(this.backdrop);
        // Out of the tree rows (overflow, stacking contexts); controllers put it back on "hidden.bs.modal".
        document.body.appendChild(this.element);
        this.element.classList.add('show');
        this.element.setAttribute('aria-modal', 'true');
        this.element.removeAttribute('aria-hidden');
        this.element.bridgeModal = this;
        document.addEventListener('keydown', this.onKeydown);
        this.element.querySelector('button, [href], input:not([type="hidden"])')?.focus();
    }

    hide() {
        this.backdrop?.remove();
        this.element.classList.remove('show');
        this.element.setAttribute('aria-hidden', 'true');
        document.removeEventListener('keydown', this.onKeydown);
        this.element.dispatchEvent(new Event('hidden.bs.modal'));
    }
}

window.bootstrap = { ...(window.bootstrap || {}), Modal };

document.addEventListener('click', (event) => {
    const dismiss = event.target.closest('[data-bs-dismiss="modal"]');
    if (dismiss) {
        event.preventDefault();
        dismiss.closest('.modal')?.bridgeModal?.hide();
    }
});
