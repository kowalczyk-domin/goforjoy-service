function loadHero() {
  fetch("api/hero.php")
    .then((res) => res.json())
    .then((data) => {
      document.querySelector(".hero-img-1").src =
        "dynamic-content/hero/" + data.image1;

      document.querySelector(".hero-img-2").src =
        "dynamic-content/hero/" + data.image2;

      document.querySelector("#hero p").textContent = data.text;
    });
}

loadHero();
