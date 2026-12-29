// ETF UNSA - Rotating lead news story
// Additive enhancement for the opt-in News layout 210.

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.spark-news-lead').forEach((root) => {
        const slides = Array.from(root.querySelectorAll('.spark-news-lead-slide'));
        const items = Array.from(root.querySelectorAll('.spark-news-lead-item'));
        if (slides.length < 2) {
            return;
        }

        const dots = Array.from(root.querySelectorAll('[data-spark-news-dot]'));
        const prevButton = root.querySelector('[data-spark-news-prev]');
        const nextButton = root.querySelector('[data-spark-news-next]');
        const toggleButton = root.querySelector('[data-spark-news-toggle]');
        const interval = Math.max(3000, parseInt(root.dataset.sparkNewsInterval || '7000', 10) || 7000);
        const reduceMotion = window.matchMedia
            ? window.matchMedia('(prefers-reduced-motion: reduce)').matches
            : false;

        let current = 0;
        let timer = null;
        let userPaused = false;
        let hovered = false;
        let focused = false;

        root.classList.add('spark-news-lead--enhanced');

        function render(index) {
            current = index;
            slides.forEach((slide, i) => {
                slide.classList.toggle('is-active', i === index);
            });
            items.forEach((item, i) => {
                item.classList.toggle('spark-news-lead-item--current', i === index);
            });
            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
        }

        function stopTimer() {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        function shouldPause() {
            return userPaused || hovered || focused || document.hidden;
        }

        function startTimer() {
            stopTimer();
            if (reduceMotion || shouldPause()) {
                return;
            }
            timer = window.setInterval(() => {
                render((current + 1) % slides.length);
            }, interval);
        }

        function goTo(index) {
            render((index + slides.length) % slides.length);
            startTimer();
        }

        function updateToggle() {
            if (!toggleButton) {
                return;
            }
            const label = userPaused
                ? toggleButton.dataset.labelPlay
                : toggleButton.dataset.labelPause;
            if (label) {
                toggleButton.setAttribute('aria-label', label);
                toggleButton.setAttribute('title', label);
            }
            toggleButton.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
            const pauseIcon = toggleButton.querySelector('[data-spark-news-icon-pause]');
            const playIcon = toggleButton.querySelector('[data-spark-news-icon-play]');
            if (pauseIcon) {
                pauseIcon.classList.toggle('d-none', userPaused);
            }
            if (playIcon) {
                playIcon.classList.toggle('d-none', !userPaused);
            }
        }

        prevButton?.addEventListener('click', () => goTo(current - 1));
        nextButton?.addEventListener('click', () => goTo(current + 1));
        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const index = parseInt(dot.dataset.sparkNewsDot || '0', 10);
                if (!Number.isNaN(index)) {
                    goTo(index);
                }
            });
        });

        if (reduceMotion && toggleButton) {
            toggleButton.classList.add('d-none');
        }

        toggleButton?.addEventListener('click', () => {
            userPaused = !userPaused;
            updateToggle();
            if (userPaused) {
                stopTimer();
            } else {
                startTimer();
            }
        });

        root.addEventListener('mouseenter', () => {
            hovered = true;
            stopTimer();
        });
        root.addEventListener('mouseleave', () => {
            hovered = false;
            startTimer();
        });
        root.addEventListener('focusin', () => {
            focused = true;
            stopTimer();
        });
        root.addEventListener('focusout', (event) => {
            if (!root.contains(event.relatedTarget)) {
                focused = false;
                startTimer();
            }
        });
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopTimer();
            } else {
                startTimer();
            }
        });

        updateToggle();
        startTimer();
    });
});
