// Add to cart -> kirim ke server (Laravel).
// js/main.js TIDAK diubah: ia tetap menambah angka badge langsung (efek instan),
// lalu file ini menyamakan angkanya dengan data asli dari database.
const cartBadgeEl = document.querySelector(".navbar-trigear .badge");
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

document.querySelectorAll(".add-to-cart[data-url]").forEach((btn) => {
  btn.addEventListener("click", async (e) => {
    e.preventDefault();

    // main.js sudah menambah badge +1 sebelum handler ini jalan
    const previous = Math.max(0, Number(cartBadgeEl.textContent) - 1);

    try {
      const res = await fetch(btn.dataset.url, {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          "X-Requested-With": "XMLHttpRequest",
          Accept: "application/json",
        },
        credentials: "same-origin",
      });

      if (res.status === 401 || res.status === 419) {
        // belum login -> arahkan ke halaman login
        cartBadgeEl.textContent = previous;
        window.location.href = btn.dataset.loginUrl;
        return;
      }

      const data = await res.json();

      if (!res.ok) {
        cartBadgeEl.textContent = previous;
        alert(data.message || "Could not add the item to your cart.");
        return;
      }

      cartBadgeEl.textContent = data.count;
    } catch (err) {
      cartBadgeEl.textContent = previous;
      alert("Network error. Please try again.");
    }
  });
});
