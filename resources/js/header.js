document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu");
    const overlay = document.getElementById("navOverlay");
    let scrollY = 0;

    function lockScroll() {
        scrollY = window.scrollY;
        document.body.style.top = `-${scrollY}px`;
        document.body.classList.add("sidebar-open");
    }

    function unlockScroll() {
        document.body.classList.remove("sidebar-open");
        document.body.style.top = "";
        window.scrollTo(0, scrollY);
    }

    if (toggle && menu && overlay) {
        toggle.addEventListener("click", () => {
            const isOpen = menu.classList.toggle("show");
            overlay.classList.toggle("show");
            toggle.classList.toggle("open");
            if (isOpen) {
                lockScroll();
            } else {
                unlockScroll();
            }
        });

        // Close menu if overlay is clicked
        overlay.addEventListener("click", () => {
            menu.classList.remove("show");
            overlay.classList.remove("show");
            toggle.classList.remove("open");
            unlockScroll();
        });
    }
});
