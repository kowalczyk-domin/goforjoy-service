// ===========================
// KARUZELA COOP
// ===========================

document.querySelectorAll(".dropdown-toggle").forEach((btn) => {
  btn.addEventListener("click", () => {
    const content = btn.nextElementSibling;
    btn.classList.toggle("active");

    if (content.classList.contains("open")) {
      // ZAMYKANIE
      content.style.maxHeight = content.scrollHeight + "px";
      requestAnimationFrame(() => {
        content.style.maxHeight = "0";
      });
      content.classList.remove("open");
    } else {
      // OTWIERANIE
      content.classList.add("open");
      content.style.maxHeight = "0";

      requestAnimationFrame(() => {
        content.style.maxHeight = content.scrollHeight + "px";
      });
    }
  });
});

let coopItems = [];
let coopCurrent = 0;

// DOM
const coopCard = document.querySelector(".coop-carousel .category-card");
const coopTitle = coopCard.querySelector("h3");
const coopText = coopCard.querySelector("p");
const coopImg = coopCard.querySelector("img");

const coopNext = document.querySelector(".coop-carousel .nav-btn-next");
const coopPrev = document.querySelector(".coop-carousel .nav-btn-prev");

// --- Animacja dla treści (NIE dla całego kontenera!) ---
function animateCoop(i) {
  const elements = [coopTitle, coopText, coopImg];

  // Fade-out na elementach (tak jak w recommended)
  elements.forEach((el) => el.classList.add("fade-out"));

  setTimeout(() => {
    updateCoop(i);

    elements.forEach((el) => {
      el.classList.remove("fade-out");
      el.classList.add("fade-in");

      setTimeout(() => el.classList.remove("fade-in"), 400);
    });
  }, 400);
}

// --- Aktualizacja treści ---
function updateCoop(i) {
  coopTitle.textContent = coopItems[i].title;
  coopText.textContent = coopItems[i].text;
  coopImg.src = "dynamic-content/cooperation/" + coopItems[i].image;
}

// --- Pobieranie danych z coop.php ---
function loadCoopPHP() {
  fetch("api/coop-dropdown.php")
    .then((res) => res.json())
    .then((data) => {
      coopItems = data;

      if (coopItems.length > 0) {
        updateCoop(0);
      }
    })
    .catch((err) => console.error("Błąd ładowania COOP:", err));
}

loadCoopPHP();

// --- Przyciski ---
coopNext.addEventListener("click", () => {
  if (coopItems.length === 0) return;
  console.log("klik COOP NEXT");
  coopCurrent = (coopCurrent + 1) % coopItems.length;
  animateCoop(coopCurrent);
});

coopPrev.addEventListener("click", () => {
  if (coopItems.length === 0) return;

  coopCurrent = (coopCurrent - 1 + coopItems.length) % coopItems.length;
  animateCoop(coopCurrent);
});
