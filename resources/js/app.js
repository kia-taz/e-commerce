//
import "../css/storefront.css";
import "../css/admin.css";

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-toggle]").forEach((b) =>
        b.addEventListener("click", () => {
            const el = document.getElementById(b.dataset.toggle);
            if (el) {
                el.classList.toggle("open");
                b.setAttribute(
                    "aria-expanded",
                    el.classList.contains("open") ? "true" : "false",
                );
            }
        }),
    );
    document
        .querySelectorAll("[data-sidebar-toggle]")
        .forEach((b) =>
            b.addEventListener("click", () =>
                document.getElementById("sidebar")?.classList.toggle("open"),
            ),
        );
});
