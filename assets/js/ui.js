// UI interactions (nav, toggles, etc.)
document.addEventListener("DOMContentLoaded", function() {

    // Mobile nav toggle
    const navToggle = document.querySelector(".navbar-toggler");
    const navCollapse = document.querySelector("#navbarNav");
    if(navToggle && navCollapse) {
        navToggle.addEventListener("click", () => {
            navCollapse.classList.toggle("show");
        });
    }

    // Form section toggles (optional future feature)
    document.querySelectorAll("[data-toggle-section]").forEach(button => {
        button.addEventListener("click", () => {
            const target = document.querySelector(button.dataset.toggleSection);
            if(target) {
                target.classList.toggle("hidden");
            }
        });
    });

});
