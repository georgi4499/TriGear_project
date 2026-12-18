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

// Back to top button: show after scrolling, click to go to the top
const backToTop = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
  backToTop.classList.toggle("show", window.scrollY > 300);
});

backToTop.addEventListener("click", (e) => {
  e.preventDefault();
  window.scrollTo({ top: 0, behavior: "smooth" });
});

// Preloader: hide it 1.5 seconds after the page has fully loaded
window.addEventListener("load", () => {
  setTimeout(() => {
    document.getElementById("preloader").classList.add("hide");
  }, 1500);
});
