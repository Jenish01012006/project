document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.createElement('button');
    toggleBtn.id = 'theme-toggle';
    toggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
    toggleBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.2rem;
        transition: transform 0.3s;
    `;
    document.body.appendChild(toggleBtn);

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            document.documentElement.style.setProperty('--bg-light', '#121212');
            document.documentElement.style.setProperty('--text-dark', '#ffffff');
            document.documentElement.style.setProperty('--text-muted', '#b0b0b0');
            document.documentElement.style.setProperty('--white', '#1e1e1e');
            document.documentElement.style.setProperty('--glass', 'rgba(30, 30, 30, 0.9)');
            document.documentElement.style.setProperty('--section-alt', '#181818');
            toggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            document.documentElement.style.setProperty('--bg-light', '#f4f7f6');
            document.documentElement.style.setProperty('--text-dark', '#2c3e50');
            document.documentElement.style.setProperty('--text-muted', '#666666');
            document.documentElement.style.setProperty('--white', '#ffffff');
            document.documentElement.style.setProperty('--glass', 'rgba(255, 255, 255, 0.9)');
            document.documentElement.style.setProperty('--section-alt', '#f9f9f9');
            toggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
        }
    }

    let currentTheme = localStorage.getItem('theme') || 'light';
    applyTheme(currentTheme);

    toggleBtn.addEventListener('click', () => {
        currentTheme = currentTheme === 'light' ? 'dark' : 'light';
        localStorage.setItem('theme', currentTheme);
        applyTheme(currentTheme);
        toggleBtn.style.transform = 'scale(0.9)';
        setTimeout(() => toggleBtn.style.transform = 'scale(1)', 100);
    });
});
