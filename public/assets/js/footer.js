document.addEventListener("DOMContentLoaded", function () {
    /* ========== MOUSE SCROLL ICON ========== */
    const scrollMouse = document.querySelector(".scroll-mouse");
    const nextSection = document.querySelector("#next-section");

    if (scrollMouse && nextSection) {
        scrollMouse.addEventListener("click", () => {
            nextSection.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });
    }

    /* ========== GUEST DROPDOWN LOGIC ========== */
    const guestDropdown = document.querySelector(".guest-dropdown");
    const guestSelect = guestDropdown ? guestDropdown.querySelector(".guest-select") : null;
    const guestOptions = guestDropdown ? guestDropdown.querySelectorAll(".guest-options li") : [];

    if (guestDropdown && guestSelect && guestOptions.length) {
        // open / close on button click
        guestSelect.addEventListener("click", (e) => {
            e.stopPropagation();
            guestDropdown.classList.toggle("open");
        });

        // option click
        guestOptions.forEach((option) => {
            option.addEventListener("click", (e) => {
                e.stopPropagation();

                const textSpan = option.querySelector("span");
                if (!textSpan) return;

                const label = textSpan.textContent.trim();

                // update label text
                const mainSpan = guestSelect.querySelector("span");
                if (mainSpan) {
                    mainSpan.textContent = label;
                }

                // active style
                guestOptions.forEach((o) => o.classList.remove("active-option"));
                option.classList.add("active-option");

                // close dropdown
                guestDropdown.classList.remove("open");
            });
        });

        // close when clicking outside
        document.addEventListener("click", (e) => {
            if (!guestDropdown.contains(e.target)) {
                guestDropdown.classList.remove("open");
            }
        });
    }

    /* ========== STAR RATING (5 stars, 35px) ========== */
    document.querySelectorAll(".villa-stars").forEach((block) => {
        const rating = Number(block.dataset.rating || 5); // default 5
        const stars = block.querySelectorAll("img");

        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.add("active");
            }
        });
    });
});
