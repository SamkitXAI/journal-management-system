// Function to handle the sticky navigation bar on scroll
function handleStickyNavbar() {
    const navbar = document.querySelector('.navbar-custom');
    if (!navbar) return;

    const scrollThreshold = 50; 

    const toggleStickyClass = () => {
        if (window.scrollY > scrollThreshold) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    };

    window.addEventListener('scroll', toggleStickyClass);
    toggleStickyClass();
}


// Function to handle the theme toggle
function handleThemeToggle() {
    const themeToggleCheckbox = document.getElementById('theme-toggle-checkbox');
    if (!themeToggleCheckbox) return;

    const htmlElement = document.documentElement;
    const logoImg = document.getElementById('logo-img');

    const lightLogo = '/assets/img/logos/PPHlogo.png';
    const darkLogo = '/assets/img/logos/PPHlogo_dark.png';

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            if (logoImg) logoImg.src = darkLogo;
            themeToggleCheckbox.checked = true;
        } else {
            htmlElement.setAttribute('data-theme', 'light');
            if (logoImg) logoImg.src = lightLogo;
            themeToggleCheckbox.checked = false;
        }
        localStorage.setItem('theme', theme);
    };

    const savedTheme = localStorage.getItem('theme') || 'light';
    applyTheme(savedTheme);

    themeToggleCheckbox.addEventListener('change', () => {
        const newTheme = themeToggleCheckbox.checked ? 'dark' : 'light';
        applyTheme(newTheme);
    });
}


// Function to initialize all Owl Carousels
function initializeCarousels() {
    // Hero Carousel
    $(".hero-carousel").owlCarousel({
        items: 1,
        loop: true,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 7000,
        smartSpeed: 1000,
        autoplayHoverPause: true,
        navText: ["<i class='bi bi-arrow-left'></i>", "<i class='bi bi-arrow-right'></i>"]
    });

    // USP (Advantages) Carousel
    $(".usp-carousel").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 3
            }
        }
    });
}

// Run functions when the document is ready
$(document).ready(function() {
    initializeCarousels();
});

document.addEventListener('DOMContentLoaded', function() {
    handleThemeToggle();
    handleStickyNavbar();
});
