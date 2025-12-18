document.addEventListener("DOMContentLoaded", () => {
  const banner = document.getElementById("cookie-banner");
  const choice = localStorage.getItem("cookieChoice");

  if (!choice) {
    banner.style.display = "flex";
  }

  document.getElementById("cookie-accept").onclick = () => {
    localStorage.setItem("cookieChoice", "accepted");
    banner.style.display = "none";
    enableGA4();
  };

  document.getElementById("cookie-decline").onclick = () => {
    localStorage.setItem("cookieChoice", "declined");
    banner.style.display = "none";

    gtag("consent", "update", {
      analytics_storage: "denied",
    });
  };

  if (choice === "accepted") {
    enableGA4();
  }
});

/* =======================
   GA4 – WŁĄCZENIE
======================= */
function enableGA4() {
  gtag("consent", "update", {
    analytics_storage: "granted",
  });

  if (window.gaLoaded) return;
  window.gaLoaded = true;

  const id = document
    .getElementById("ga4-script")
    .getAttribute("data-id");

  const s = document.createElement("script");
  s.src = `https://www.googletagmanager.com/gtag/js?id=${id}`;
  s.async = true;
  document.head.appendChild(s);

  gtag("js", new Date());
  gtag("config", id, {
    anonymize_ip: true,
  });
}

/* =======================
   COFNIĘCIE ZGODY (RESET)
======================= */
function revokeGAConsent() {
  gtag("consent", "update", {
    analytics_storage: "denied",
  });

  // usuń cookies GA
  document.cookie.split(";").forEach((c) => {
    const name = c.split("=")[0].trim();
    if (name.startsWith("_ga")) {
      document.cookie =
        name + "=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/";
    }
  });

  window.gaLoaded = false;
}

/* =======================
   RESET COOKIES (FOOTER)
======================= */
document.getElementById("reset-cookies").onclick = () => {
  localStorage.removeItem("cookieChoice");
  revokeGAConsent();

  document.getElementById("cookie-banner").style.display = "flex";
};
