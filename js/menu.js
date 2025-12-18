const hamburger = document.querySelector(".hamburger");
const mobileMenu = document.querySelector("#mobile-menu");
const overlay = document.querySelector("#mobile-overlay");

function closeMenu() {
  hamburger.classList.remove("active");
  mobileMenu.classList.remove("active");
  overlay.classList.remove("active");
  document.body.style.overflow = "";
}

hamburger.addEventListener("click", () => {
  const opening = !mobileMenu.classList.contains("active");

  hamburger.classList.toggle("active");
  mobileMenu.classList.toggle("active");
  overlay.classList.toggle("active");

  document.body.style.overflow = opening ? "hidden" : "";
});

overlay.addEventListener("click", closeMenu);
