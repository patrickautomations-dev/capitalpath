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
