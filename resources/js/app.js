const initDropdownAnimations = () => {
    document.querySelectorAll('details').forEach((details) => {
        if (details.dataset.dropdownAnimated === 'true') {
            return;
        }

        const summary = details.querySelector(':scope > summary');
        const panel = summary ? summary.nextElementSibling : null;

        if (!summary || !panel) {
            return;
        }

        details.dataset.dropdownAnimated = 'true';

        summary.addEventListener('click', (event) => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            event.preventDefault();

            if (details.dataset.dropdownAnimating === 'true') {
                return;
            }

            if (details.open) {
                closeDropdown(details, panel);
            } else {
                openDropdown(details, panel);
            }
        });
    });
};

const openDropdown = (details, panel) => {
    const isAbsolute = getComputedStyle(panel).position === 'absolute';

    details.open = true;
    details.dataset.dropdownAnimating = 'true';
    panel.style.overflow = 'hidden';

    if (isAbsolute) {
        const animation = panel.animate(
            [
                { opacity: 0, transform: 'translateX(-50%) translateY(-8px) scale(0.98)' },
                { opacity: 1, transform: 'translateX(-50%) translateY(0) scale(1)' },
            ],
            { duration: 180, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'both' },
        );

        animation.onfinish = () => {
            animation.cancel();
            panel.style.overflow = '';
            details.dataset.dropdownAnimating = 'false';
        };

        return;
    }

    const height = panel.scrollHeight;
    const animation = panel.animate(
        [
            { height: '0px', opacity: 0 },
            { height: `${height}px`, opacity: 1 },
        ],
        { duration: 220, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'both' },
    );

    animation.onfinish = () => {
        animation.cancel();
        panel.style.height = '';
        panel.style.overflow = '';
        details.dataset.dropdownAnimating = 'false';
    };
};

const closeDropdown = (details, panel) => {
    const isAbsolute = getComputedStyle(panel).position === 'absolute';

    details.dataset.dropdownAnimating = 'true';
    panel.style.overflow = 'hidden';

    if (isAbsolute) {
        const animation = panel.animate(
            [
                { opacity: 1, transform: 'translateX(-50%) translateY(0) scale(1)' },
                { opacity: 0, transform: 'translateX(-50%) translateY(-8px) scale(0.98)' },
            ],
            { duration: 150, easing: 'cubic-bezier(0.4, 0, 1, 1)', fill: 'both' },
        );

        animation.onfinish = () => {
            animation.cancel();
            details.open = false;
            panel.style.overflow = '';
            details.dataset.dropdownAnimating = 'false';
        };

        return;
    }

    const height = panel.scrollHeight;
    panel.style.height = `${height}px`;

    const animation = panel.animate(
        [
            { height: `${height}px`, opacity: 1 },
            { height: '0px', opacity: 0 },
        ],
        { duration: 180, easing: 'cubic-bezier(0.4, 0, 1, 1)', fill: 'both' },
    );

    animation.onfinish = () => {
        animation.cancel();
        details.open = false;
        panel.style.height = '';
        panel.style.overflow = '';
        details.dataset.dropdownAnimating = 'false';
    };
};

document.addEventListener('DOMContentLoaded', initDropdownAnimations);

const closeInvestmentAmountPanel = (panel) => {
    const sheet = panel.querySelector('[data-invest-sheet]');

    if (!sheet || panel.classList.contains('hidden')) {
        return;
    }

    const timer = Number(panel.dataset.investCloseTimer || 0);

    if (timer) {
        window.clearTimeout(timer);
    }

    sheet.classList.add('-translate-y-full', 'opacity-0');
    panel.setAttribute('aria-hidden', 'true');
    panel.dataset.investCloseTimer = String(window.setTimeout(() => {
        panel.classList.add('hidden');
        panel.dataset.investCloseTimer = '';

        if (!document.querySelector('[data-invest-panel]:not(.hidden)')) {
            document.body.classList.remove('overflow-hidden');
        }
    }, 300));
};

const openInvestmentAmountPanel = (panel) => {
    const sheet = panel.querySelector('[data-invest-sheet]');

    if (!sheet || !panel.classList.contains('hidden')) {
        return;
    }

    const timer = Number(panel.dataset.investCloseTimer || 0);

    if (timer) {
        window.clearTimeout(timer);
        panel.dataset.investCloseTimer = '';
    }

    document.querySelectorAll('[data-invest-panel]').forEach((item) => {
        if (item !== panel) {
            closeInvestmentAmountPanel(item);
        }
    });

    panel.classList.remove('hidden');
    panel.setAttribute('aria-hidden', 'false');
    document.body.classList.add('overflow-hidden');

    window.requestAnimationFrame(() => {
        sheet.classList.remove('-translate-y-full', 'opacity-0');
        panel.querySelector('input[name="amount"]')?.focus({ preventScroll: true });
    });
};

const initInvestmentAmountPanels = () => {
    document.querySelectorAll('[data-invest-balance]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const panel = document.getElementById(trigger.dataset.investBalance);

            if (panel) {
                openInvestmentAmountPanel(panel);
            }
        });
    });

    document.querySelectorAll('[data-invest-panel]').forEach((panel) => {
        panel.querySelectorAll('[data-invest-close]').forEach((button) => {
            button.addEventListener('click', () => closeInvestmentAmountPanel(panel));
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-invest-panel]:not(.hidden)').forEach((panel) => closeInvestmentAmountPanel(panel));
        }
    });

    document.querySelectorAll('[data-invest-auto-open]').forEach((panel) => openInvestmentAmountPanel(panel));
};

document.addEventListener('DOMContentLoaded', initInvestmentAmountPanels);
