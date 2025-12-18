let products = [];
let currentIndex = 0;

const productImg = document.querySelector(".product-img");
const productName = document.querySelector(".product-info h3");
const productPrice = document.querySelector(".product-info .price");
const productDesc = document.querySelector(".product-info p");

function updateProduct(i) {
  if (!products.length) return;

  [productImg, productName, productPrice, productDesc].forEach((el) =>
    el.classList.add("fade-out")
  );

  setTimeout(() => {
    productImg.src = "dynamic-content/products/" + products[i].image;
    productName.textContent = products[i].name;
    productPrice.textContent = products[i].price;
    productDesc.textContent = products[i].description;

    [productImg, productName, productPrice, productDesc].forEach((el) =>
      el.classList.remove("fade-out")
    );
  }, 300);
}

fetch("api/products.php")
  .then((res) => res.json())
  .then((data) => {
    products = data;
    updateProduct(0);
  });

document.querySelector(".next-product").addEventListener("click", () => {
  currentIndex = (currentIndex + 1) % products.length;
  updateProduct(currentIndex);
});

document.querySelector(".prev-product").addEventListener("click", () => {
  currentIndex = (currentIndex - 1 + products.length) % products.length;
  updateProduct(currentIndex);
});
