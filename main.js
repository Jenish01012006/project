// Main JavaScript for EcoSmart Waste Management System

document.addEventListener('DOMContentLoaded', () => {
    // Smooth Scrolling for Navigation Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Statistics Counter Animation
    const stats = [
        { id: 'stat-waste', end: 1245, suffix: '' },
        { id: 'stat-users', end: 5670, suffix: '' },
        { id: 'stat-resolved', end: 98, suffix: '%' },
        { id: 'stat-workers', end: 120, suffix: '' }
    ];

    const animateCounters = () => {
        stats.forEach(stat => {
            const element = document.getElementById(stat.id);
            if (!element) return;

            let start = 0;
            const duration = 2000;
            const increment = stat.end / (duration / 16);

            const updateCount = () => {
                start += increment;
                if (start < stat.end) {
                    element.innerHTML = Math.floor(start) + stat.suffix;
                    requestAnimationFrame(updateCount);
                } else {
                    element.innerHTML = stat.end + stat.suffix;
                }
            };
            updateCount();
        });
    };

    // Trigger animation when stats section is in view
    const statsSection = document.getElementById('stats');
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            animateCounters();
            observer.unobserve(statsSection);
        }
    }, { threshold: 0.5 });

    if (statsSection) {
        observer.observe(statsSection);
    }

    // Navbar transparency on scroll
    const nav = document.querySelector('nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.style.background = 'rgba(255, 255, 255, 0.95)';
            nav.style.padding = '10px 5%';
        } else {
            nav.style.background = 'rgba(255, 255, 255, 0.9)';
            nav.style.padding = '0 5%';
        }
    });
});
