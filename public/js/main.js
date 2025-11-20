// main.js - navbar + helpers
document.addEventListener('DOMContentLoaded', function() {
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');

  if (hamburger && navLinks) {
    hamburger.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      hamburger.classList.toggle('open');
    });

    // close when clicking a link
    navLinks.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        navLinks.classList.remove('active');
        hamburger.classList.remove('open');
      });
    });

    // ensure correct state on resize
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 768) {
        navLinks.classList.remove('active');
        hamburger.classList.remove('open');
      }
    });
  }

  // inject year in footers
  document.querySelectorAll('[id^="year"]').forEach(el => el.textContent = new Date().getFullYear());
});
