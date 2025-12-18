function loadAbout() {
  fetch("api/about.php")
    .then((res) => res.json())
    .then((data) => {
      document.querySelector(".about-image").src =
        "dynamic-content/about/" + data.image;

      const boxes = document.querySelectorAll(".about-text .text-box");

      data.paragraphs.forEach((item, i) => {
        const box = boxes[i];
        box.querySelector(".about-icon").src =
          "dynamic-content/about/" + item.icon;
        box.querySelector(".line1").textContent = item.line1;
        box.querySelector(".line2").textContent = item.line2;
      });
    });
}

loadAbout();
