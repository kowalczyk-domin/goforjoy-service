const navHeight = document.querySelector("header").offsetHeight;

function smoothScroll(targetSelector) {
  const target = document.querySelector(targetSelector);
  if (!target) return;

  const topOffset =
    target.getBoundingClientRect().top + window.pageYOffset - navHeight - 10;

  window.scrollTo({
    top: topOffset,
    behavior: "smooth",
  });
}

// MOBILE MENU
document.querySelectorAll('#mobile-menu a[href^="#"]').forEach((link) => {
  link.addEventListener("click", function (e) {
    e.preventDefault();
    smoothScroll(this.getAttribute("href"));
    closeMenu();
  });
});

// DESKTOP MENU
document.querySelectorAll('.nav-links a[href^="#"]').forEach((link) => {
  link.addEventListener("click", function (e) {
    e.preventDefault();
    smoothScroll(this.getAttribute("href"));
  });
});
