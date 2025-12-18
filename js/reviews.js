function loadReviews() {
  fetch("api/reviews.php")
    .then((res) => res.json())
    .then((reviews) => {
      const container = document.querySelector(".reviews-container");
      container.innerHTML = "";

      reviews.forEach((r) => {
        const div = document.createElement("div");
        div.classList.add("review");

        div.innerHTML = `
                <p>"${r.text}"</p>
                <div class="stars">${"★".repeat(r.stars)}</div>
                <span class="client-name">${r.name}</span>
                `;

        container.appendChild(div);
      });
    });
}

loadReviews();
