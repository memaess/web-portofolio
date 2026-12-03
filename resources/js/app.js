const root = document.documentElement;
const themeToggle = document.querySelector('.theme-controller');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (themeToggle) {
    let currentTheme = localStorage.getItem('theme') === 'night' ? 'night' : 'light';
    themeToggle.checked = currentTheme === 'night';

    let themeTransitioning = false;

    themeToggle.addEventListener('click', (event) => {
        event.preventDefault();

        if (themeTransitioning) {
            return;
        }

        const nextTheme = currentTheme === 'night' ? 'light' : 'night';

        const applyTheme = () => {
            currentTheme = nextTheme;
            themeToggle.checked = nextTheme === 'night';
            localStorage.setItem('theme', nextTheme);
        };

        if (!document.startViewTransition || prefersReducedMotion) {
            applyTheme();
            return;
        }

        const button = themeToggle.closest('label') ?? themeToggle;
        const rect = button.getBoundingClientRect();
        const x = rect.left + rect.width / 2;
        const y = rect.top + rect.height / 2;
        const radius = Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y),
        );

        const transition = document.startViewTransition(applyTheme);
        themeTransitioning = true;
        transition.finished.finally(() => {
            themeTransitioning = false;
        });

        transition.ready
            .then(() => {
                root.animate(
                    {
                        clipPath: [
                            `circle(0px at ${x}px ${y}px)`,
                            `circle(${radius}px at ${x}px ${y}px)`,
                        ],
                    },
                    {
                        duration: 650,
                        easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)',
                        pseudoElement: '::view-transition-new(root)',
                    },
                );
            })
            .catch(() => {});
    });
}

const mobileMenu = document.querySelector('header details.dropdown');

if (mobileMenu) {
    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => mobileMenu.removeAttribute('open'));
    });
}

const revealElements = document.querySelectorAll('[data-reveal]');

if (revealElements.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('reveal-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -8% 0px' },
    );

    revealElements.forEach((element) => observer.observe(element));
}
