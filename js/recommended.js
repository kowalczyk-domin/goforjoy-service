let recProducts = [];
let recIndex = 0;

const recItems = document.querySelectorAll(".recommended-item");

const recData = {
  0: {
    title: recItems[0].querySelector(".left-content h3"),
    text: recItems[0].querySelector(".left-content p"),
    img: recItems[0].querySelector(".right-image img"),
    bottom: recItems[0].querySelector(".row-bottom p"),
  },
  1: {
    title: recItems[1].querySelector(".right-content h3"),
    text: recItems[1].querySelector(".right-content p"),
    img: recItems[1].querySelector(".left-image img"),
    bottom: recItems[1].querySelector(".row-bottom p"),
  },
};

function updateRecommended(i) {
  const a = i % recProducts.length;
  const b = (i + 1) % recProducts.length;

  recData[0].title.textContent = recProducts[a].title;
  recData[0].text.textContent = recProducts[a].text1;
  recData[0].img.src = "dynamic-content/recommended/" + recProducts[a].image;
  recData[0].bottom.textContent = recProducts[a].text2;

  recData[1].title.textContent = recProducts[b].title;
  recData[1].text.textContent = recProducts[b].text1;
  recData[1].img.src = "dynamic-content/recommended/" + recProducts[b].image;
  recData[1].bottom.textContent = recProducts[b].text2;
}

function animateRecommended(i) {
  recItems.forEach((container) => {
    const elements = container.querySelectorAll(
      "h3, p, img"
    );

    elements.forEach(el => el.classList.add("fade-out"));

    setTimeout(() => {
      updateRecommended(i);

      elements.forEach(el => {
        el.classList.remove("fade-out");
        el.classList.add("fade-in");
        setTimeout(() => el.classList.remove("fade-in"), 400);
      });
    }, 400);
  });
}


fetch("api/recommended.php")
  .then((r) => r.json())
  .then((data) => {
    recProducts = data;
    updateRecommended(0);
  });

setInterval(() => {
  if (!recProducts.length) return;
  recIndex = (recIndex + 1) % recProducts.length;
  animateRecommended(recIndex);
}, 6000);
