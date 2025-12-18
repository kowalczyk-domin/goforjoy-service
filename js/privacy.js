document.addEventListener("DOMContentLoaded", () => {
  const openPrivacyButtons = document.querySelectorAll(".open-privacy");
  const closePrivacy = document.getElementById("close-privacy");
  const privacyModal = document.getElementById("privacy-modal");
  const privacyOverlay = document.getElementById("privacy-overlay");

  function openModal() {
    privacyModal.classList.add("active");
    privacyOverlay.classList.add("active");
    document.body.style.overflow = "hidden";
  }

  function closeModal() {
    privacyModal.classList.remove("active");
    privacyOverlay.classList.remove("active");
    document.body.style.overflow = "";
  }

  // Otwieranie — DLA WIELU ELEMENTÓW
  openPrivacyButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      openModal();
    });
  });

  // Zamknięcie przyciskiem X
  closePrivacy.addEventListener("click", (e) => {
    e.stopPropagation(); // wymagane na mobile
    closeModal();
  });

  // Klik w tło (overlay)
  privacyOverlay.addEventListener("click", closeModal);
});
