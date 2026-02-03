document.addEventListener('DOMContentLoaded', function() {
    console.log("Real Estate Platform JS Loaded.");
    
    // --- 1. DARK MODE LOGIC ---
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    const setTheme = (theme) => {
        if (theme === 'dark') {
            body.classList.add('dark-mode');
            if(darkModeToggle) darkModeToggle.textContent = '☀️';
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove('dark-mode');
            if(darkModeToggle) darkModeToggle.textContent = '🌙';
            localStorage.setItem('theme', 'light');
        }
    };

    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) setTheme(savedTheme);

    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            body.classList.contains('dark-mode') ? setTheme('light') : setTheme('dark');
        });
    }

    // --- 2. SCROLL TO HIDE HEADER LOGIC ---
    // We define these INSIDE the DOMContentLoaded so the 'header' exists first!
    let lastScrollTop = 0;
    const navbar = document.querySelector("header");

    if (navbar) {
        window.addEventListener("scroll", function() {
            let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

            if (currentScroll > lastScrollTop && currentScroll > 70) {
                // Scrolling Down - Add class to hide
                navbar.classList.add("nav-up");
            } else {
                // Scrolling Up - Remove class to show
                navbar.classList.remove("nav-up");
            }
            lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        }, { passive: true });
    } else {
        console.warn("Header tag not found. Ensure your HTML has a <header> element.");
    }
});