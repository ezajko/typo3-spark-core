// ETF UNSA - Mobile Menu Logic
// Extracted from HeaderMobile.astro

document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const navbarToggler = document.querySelector('.navbar-toggler'); // This is in HeaderBrand.astro
    const menuLevels = document.querySelectorAll('.mobile-menu-level');

    function setTogglerState(isOpen) {
        if (navbarToggler) {
            navbarToggler.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }

    function openMenu() {
        mobileMenuOverlay?.classList.add('active');
        document.body.classList.add('mobile-menu-open');
        setTogglerState(true);
    }

    // Close Menu
    function closeMenu() {
        mobileMenuOverlay?.classList.remove('active');
        document.body.classList.remove('mobile-menu-open');
        setTogglerState(false);

        // Reset to level 1
        setTimeout(() => {
            menuLevels.forEach((level) => {
                level.classList.remove('active');
                if (level.dataset.level === '1') {
                    level.classList.add('active');
                }
            });
            document.querySelectorAll('.mobile-menu-toggle').forEach((toggle) => {
                toggle.setAttribute('aria-expanded', 'false');
            });
        }, 300);
    }

    // Open Menu
    if (navbarToggler) {
        navbarToggler.addEventListener('click', openMenu);
    }

    if (mobileMenuClose) {
        mobileMenuClose.addEventListener('click', closeMenu);
    }

    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', function (e) {
            if (e.target === mobileMenuOverlay) {
                closeMenu();
            }
        });
    }

    // Submenu toggles
    document.querySelectorAll('.mobile-menu-toggle').forEach((toggle) => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const parentLi = this.closest('li.has-children');
            const subMenu = parentLi?.querySelector(':scope > .mobile-menu-level');
            if (subMenu) {
                subMenu.classList.add('active');
                this.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Back navigation
    document.querySelectorAll('.back-item a').forEach((link) => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const currentLevel = this.closest('.mobile-menu-level');
            const parentLi = currentLevel?.closest('li.has-children');
            currentLevel?.classList.remove('active');
            parentLi?.querySelector(':scope > .mobile-menu-row > .mobile-menu-toggle')?.setAttribute('aria-expanded', 'false');
        });
    });

    // Keyboard Support (Escape Key)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            // Close Mobile Menu
            if (mobileMenuOverlay && mobileMenuOverlay.classList.contains('active')) {
                closeMenu();
                navbarToggler?.focus(); // Return focus to toggler
            }
        }
    });

    // Focus Trap for Mobile Menu
    if (mobileMenuOverlay) {
        const focusableElementsString =
            'a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, object, embed, [tabindex="0"], [contenteditable]';

        mobileMenuOverlay.addEventListener('keydown', function (e) {
            if (!mobileMenuOverlay.classList.contains('active')) return;

            const focusableContent = mobileMenuOverlay.querySelectorAll(focusableElementsString);
            const firstFocusableElement = focusableContent[0];
            const lastFocusableElement = focusableContent[focusableContent.length - 1];

            if (e.key === 'Tab') {
                if (e.shiftKey) {
                    // Shift + Tab
                    if (document.activeElement === firstFocusableElement) {
                        lastFocusableElement.focus();
                        e.preventDefault();
                    }
                } else {
                    // Tab
                    if (document.activeElement === lastFocusableElement) {
                        firstFocusableElement.focus();
                        e.preventDefault();
                    }
                }
            }
        });
    }
});
