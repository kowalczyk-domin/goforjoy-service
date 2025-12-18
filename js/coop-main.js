function loadCoopMain() {
  fetch("api/coop-main.php")
    .then((res) => res.json())
    .then((data) => {
      // INTRO
      document.querySelector(".coop-box.intro p").textContent = data.intro;

      // MAIN IMAGE
      document.querySelector(".coop-image img").src =
        "dynamic-content/cooperation/" + data.mainImage;

      // REASONS
      const reasons = document.querySelectorAll(".coop-dropdown .reason");
      data.reasons.forEach((item, i) => {
        const r = reasons[i];
        r.querySelector(".reason-icon").src =
          "dynamic-content/cooperation/" + item.icon;
        r.querySelector(
          "p"
        ).innerHTML = `<strong>${item.strong}</strong> – ${item.text}`;
      });

      // CONTACT BOX
      const box = document.querySelector(".contact-box");
      box.querySelector("h3:not(.ending)").textContent = data.contact.title;
      box.querySelector("p").textContent = data.contact.text;
      box.querySelector(".ending").textContent = data.contact.ending;
    });
}

document.addEventListener("DOMContentLoaded", loadCoopMain);
