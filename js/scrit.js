// Toggle class active untuk hamburger menu
const navbarNav = document.querySelector('.navbar-nav');
const hamburgerMenu = document.querySelector('#hamburger-menu');

// Ketika hamburger menu di klik
hamburgerMenu.onclick = (e) => {
    navbarNav.classList.toggle('active');
    e.preventDefault();
}

// Klik di luar sidebar untuk menghilangkan nav
document.addEventListener('click', function(e) {
    if (!hamburgerMenu.contains(e.target) && !navbarNav.contains(e.target)) {
        navbarNav.classList.remove('active');
    }
});