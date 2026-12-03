const themeToggle = document.querySelector('.theme-controller');

if (themeToggle) {
    themeToggle.checked = localStorage.getItem('theme') === 'light';

    themeToggle.addEventListener('change', () => {
        localStorage.setItem('theme', themeToggle.checked ? 'light' : 'night');
    });
}
