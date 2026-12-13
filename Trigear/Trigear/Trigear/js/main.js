// Add to cart: increase the navbar cart badge
const cartBadge = document.querySelector(".navbar-trigear .badge");

document.querySelectorAll(".add-to-cart").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    cartBadge.textContent = Number(cartBadge.textContent) + 1;
  });
});

// Filter products by category
const filterBtns = document.querySelectorAll(".filter-btn");
const productCols = document.querySelectorAll(".product-col");

function filterProducts(category) {
  filterBtns.forEach((btn) => btn.classList.toggle("active", btn.dataset.filter === category));
  productCols.forEach((col) => {
    col.classList.toggle("d-none", category !== "all" && col.dataset.category !== category);
  });
}

filterBtns.forEach((btn) => {
  btn.addEventListener("click", () => filterProducts(btn.dataset.filter));
});

// shop.html?category=running opens the running category directly
const category = new URLSearchParams(location.search).get("category");
if (category && document.querySelector(`.filter-btn[data-filter="${category}"]`)) {
  filterProducts(category);
}
