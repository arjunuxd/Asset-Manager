// ============================================
// script.js — Asset Management System
// ============================================

// ---- Confirm dialogs ----
function confirmDelete() {
    return confirm("Delete this asset? This cannot be undone.");
}
function confirmReturn() {
    return confirm("Mark this asset as returned?");
}

document.addEventListener("DOMContentLoaded", function () {

    // =============================================
    // HAMBURGER MENU (mobile nav toggle)
    // =============================================
    var toggle = document.getElementById("navToggle");
    var mobileMenu = document.getElementById("mobileMenu");

    if (toggle && mobileMenu) {
        toggle.addEventListener("click", function () {
            var isOpen = mobileMenu.classList.toggle("open");
            // Animate the 3 bars into an X when open
            var bars = toggle.querySelectorAll("span");
            if (isOpen) {
                bars[0].style.transform = "translateY(7px) rotate(45deg)";
                bars[1].style.opacity   = "0";
                bars[2].style.transform = "translateY(-7px) rotate(-45deg)";
            } else {
                bars[0].style.transform = "";
                bars[1].style.opacity   = "";
                bars[2].style.transform = "";
            }
        });

        // Close mobile menu when any link inside it is clicked
        mobileMenu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                mobileMenu.classList.remove("open");
                toggle.querySelectorAll("span").forEach(function (b) {
                    b.style.transform = "";
                    b.style.opacity   = "";
                });
            });
        });

        // Close menu when clicking outside
        document.addEventListener("click", function (e) {
            if (!toggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.remove("open");
                toggle.querySelectorAll("span").forEach(function (b) {
                    b.style.transform = "";
                    b.style.opacity   = "";
                });
            }
        });
    }

    // =============================================
    // AUTO-DISMISS ALERTS after 4s
    // =============================================
    document.querySelectorAll(".alert").forEach(function (el) {
        setTimeout(function () {
            el.style.transition = "opacity 0.5s ease, transform 0.5s ease";
            el.style.opacity    = "0";
            el.style.transform  = "translateY(-6px)";
            setTimeout(function () { el.style.display = "none"; }, 520);
        }, 4000);
    });

    // =============================================
    // STAT CARD COUNT-UP ANIMATION
    // =============================================
    document.querySelectorAll(".stat-value").forEach(function (el) {
        var target = parseInt(el.textContent, 10);
        if (isNaN(target) || target === 0) return;
        var current  = 0;
        var duration = 700;
        var step     = Math.ceil(target / (duration / 16));
        el.textContent = "0";
        var timer = setInterval(function () {
            current += step;
            if (current >= target) {
                el.textContent = target;
                clearInterval(timer);
            } else {
                el.textContent = current;
            }
        }, 16);
    });

    // =============================================
    // STAGGERED TABLE ROW ENTRANCE
    // =============================================
    document.querySelectorAll("tbody tr").forEach(function (row, i) {
        row.style.opacity   = "0";
        row.style.transform = "translateX(-6px)";
        row.style.transition = "opacity 0.28s ease, transform 0.28s ease";
        setTimeout(function () {
            row.style.opacity   = "1";
            row.style.transform = "translateX(0)";
        }, 60 + i * 35);
    });

});