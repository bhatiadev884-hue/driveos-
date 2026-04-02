// DriveOS Theme Management System
// Controls Light (Crystal Pearl) and Dark (Obsidian) modes

function applyTheme(theme) {
    const root = document.documentElement;
    const icon = document.getElementById('theme-icon');
    
    if (theme === 'light') {
        root.setAttribute('data-theme', 'light');
        if (icon) icon.className = 'fas fa-moon fs-5 text-primary';
    } else {
        root.removeAttribute('data-theme');
        if (icon) icon.className = 'fas fa-sun fs-5 text-warning';
    }
    
    localStorage.setItem('driveos-theme', theme);
}

function toggleTheme() {
    const currentTheme = localStorage.getItem('driveos-theme') || 'dark';
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    applyTheme(newTheme);
}

// Initialize on load
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('driveos-theme') || 'dark';
    applyTheme(savedTheme);
});
