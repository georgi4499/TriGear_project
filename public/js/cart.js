const cartBadgeEl = document.querySelector(".navbar-trigear .badge");
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

function showToast(message, isError = false) {
    const old = document.getElementById("flash-toast");
    if (old) old.remove();

    const toast = document.createElement("div");
    toast.id = "flash-toast";
    toast.className = "flash-toast " + (isError ? "is-error" : "is-success");
    toast.innerHTML =
        '<span></span><button type="button" aria-label="Tutup">&times;</button>';
    toast.querySelector("span").textContent = message;
    toast.querySelector("button").onclick = () => toast.remove();
    document.body.appendChild(toast);

    setTimeout(() => toast.remove(), 3000);
}

document.querySelectorAll(".add-to-cart[data-url]").forEach((btn) => {
    btn.addEventListener("click", async (e) => {
        e.preventDefault();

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
                cartBadgeEl.textContent = previous;
                window.location.href = btn.dataset.loginUrl;
                return;
            }

            const data = await res.json();

            if (!res.ok) {
                cartBadgeEl.textContent = previous;
                showToast(
                    data.message || "Could not add the item to your cart.",
                    true,
                );
                return;
            }

            cartBadgeEl.textContent = data.count;
            showToast(data.message);
        } catch (err) {
            cartBadgeEl.textContent = previous;
            showToast("Network error. Please try again.", true);
        }
    });
});
