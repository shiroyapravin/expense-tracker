// script.js - Shared JavaScript for the Expense Manager

document.addEventListener('DOMContentLoaded', () => {
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');

    if (menuIcon && navLinks) {
        // Toggle mobile menu
        menuIcon.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Auto-close menu after clicking any link
        const navItems = navLinks.querySelectorAll('a');
        navItems.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });
    }
});
