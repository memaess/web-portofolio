const themeToggle = document.querySelector('.theme-controller');

if (themeToggle) {
    themeToggle.checked = localStorage.getItem('theme') === 'night';

    themeToggle.addEventListener('change', () => {
        localStorage.setItem('theme', themeToggle.checked ? 'night' : 'light');
    });
}
