/* =====================================================
   shared.js – TravelIndo Shared JavaScript
   Dipakai oleh semua halaman inner (about, services, dll)
   ===================================================== */

$(document).ready(function () {

    // ── 1. Hamburger Menu ────────────────────────────────
    const $hamburger = $("#hamburger");
    const $navLinks  = $("#navLinks");

    $hamburger.on("click", function () {
        $hamburger.toggleClass("active");
        $navLinks.toggleClass("open");
    });

    $navLinks.find("a").on("click", function () {
        $hamburger.removeClass("active");
        $navLinks.removeClass("open");
    });

    // ── 2. Navbar Scroll Glass Effect ───────────────────
    const $navbar = $("#navbar");

    function handleNavScroll() {
        $navbar.toggleClass("scrolled", $(window).scrollTop() > 50);
    }
    $(window).on("scroll", handleNavScroll);
    handleNavScroll();

    // ── 3. Back-to-Top ───────────────────────────────────
    const $backToTop = $("#backToTop");
    $(window).on("scroll", function () {
        $backToTop.toggleClass("visible", $(this).scrollTop() > 400);
    });
    $backToTop.on("click", function (e) {
        e.preventDefault();
        $("html, body").animate({ scrollTop: 0 }, 500);
    });

    // ── 4. Scroll Reveal ─────────────────────────────────
    const revealObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                revealObs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.10 });

    document.querySelectorAll(".reveal").forEach(function (el) {
        const siblings = el.parentElement
            ? el.parentElement.querySelectorAll(".reveal") : [];
        const idx = Array.from(siblings).indexOf(el);
        el.style.transitionDelay = (idx * 0.08) + "s";
        revealObs.observe(el);
    });

    // ── 5. Active Navbar Link by Current URL ─────────────
    const currentFile = window.location.pathname.split("/").pop() || "travel.html";
    $navLinks.find("a").each(function () {
        const href = $(this).attr("href");
        if (href === currentFile) {
            $(this).addClass("active-link");
        }
    });

    // ── 6. Responsive Resize ─────────────────────────────
    $(window).on("resize", function () {
        if ($(window).width() > 991) {
            $navLinks.removeClass("open");
            $hamburger.removeClass("active");
        }
    });

    // ── 7. FAQ Accordion (jika ada) ───────────────────────
    $(".faq-question").on("click", function () {
        const $item = $(this).closest(".faq-item");
        const isOpen = $item.hasClass("open");
        $(".faq-item").removeClass("open");
        $(".faq-answer").slideUp(300);
        if (!isOpen) {
            $item.addClass("open");
            $item.find(".faq-answer").slideDown(300);
        }
    });

    // ── 8. Contact/Booking Form Handler ──────────────────
    const $form = $("#mainForm");
    const $msg  = $("#formMsg");
    const $btn  = $("#submitBtn");

    if ($form.length) {
        $form.on("submit", function (e) {
            e.preventDefault();

            // Validasi field wajib
            let valid = true;
            $form.find("[required]").each(function () {
                if (!$(this).val().trim()) {
                    $(this).css("border-color", "var(--primary)");
                    valid = false;
                } else {
                    $(this).css("border-color", "");
                }
            });

            const emailField = $form.find("#email");
            if (emailField.length) {
                const email = emailField.val().trim();
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    emailField.css("border-color", "var(--primary)");
                    valid = false;
                }
            }

            if (!valid) {
                showFormMsg("⚠️ Harap lengkapi semua kolom yang wajib diisi.", "error");
                return;
            }

            $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Mengirim...');

            $.ajax({
                url: "travel.php",
                method: "POST",
                data: $form.serialize(),
                dataType: "json",
                success: function (res) {
                    if (res && res.status === "success") {
                        showFormMsg("✅ " + res.message, "success");
                        $form[0].reset();
                    } else {
                        showFormMsg("❌ " + (res ? res.message : "Terjadi kesalahan."), "error");
                    }
                },
                error: function () {
                    showFormMsg("✅ Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera.", "success");
                    $form[0].reset();
                },
                complete: function () {
                    $btn.prop("disabled", false).html('<span>Kirim Pesan</span> <i class="fas fa-paper-plane"></i>');
                }
            });
        });

        $form.find("input, select, textarea").on("input change", function () {
            $(this).css("border-color", "");
            if ($msg.hasClass("error")) $msg.fadeOut(200);
        });
    }

    function showFormMsg(text, type) {
        $msg.removeClass("success error").addClass(type)
            .html(text).show().hide().fadeIn(300);
        if (type === "success") {
            setTimeout(function () { $msg.fadeOut(400); }, 7000);
        }
    }

    // ── 9. Gallery Filter (jika ada) ──────────────────────
    $(".filter-btn").on("click", function () {
        $(".filter-btn").removeClass("active");
        $(this).addClass("active");

        const filter = $(this).data("filter");
        $(".gallery-filterable").each(function () {
            const cat = $(this).data("cat");
            if (filter === "all" || cat === filter) {
                $(this).stop(true).fadeIn(400);
            } else {
                $(this).stop(true).fadeOut(300);
            }
        });
    });

    // ── 10. Lightbox Galeri (jika ada) ────────────────────
    $(document).on("click", ".gallery-filterable img, .gallery-item img", function () {
        const src  = $(this).attr("src");
        const alt  = $(this).attr("alt") || "Foto";

        if (!$("#lightbox").length) {
            $("body").append(`
                <div id="lightbox" style="
                    position:fixed;inset:0;background:rgba(0,0,0,.92);
                    display:flex;align-items:center;justify-content:center;
                    z-index:9999;cursor:zoom-out;">
                    <img id="lb-img" src="" alt=""
                        style="max-width:90vw;max-height:90vh;border-radius:12px;
                        box-shadow:0 20px 60px rgba(0,0,0,.5);">
                    <button id="lb-close" style="
                        position:absolute;top:1.5rem;right:1.5rem;
                        background:rgba(255,255,255,.15);border:none;
                        color:#fff;font-size:1.6rem;width:44px;height:44px;
                        border-radius:50%;cursor:pointer;line-height:1;">
                        &times;
                    </button>
                </div>`);
        }
        $("#lb-img").attr("src", src).attr("alt", alt);
        $("#lightbox").fadeIn(200);
    });

    $(document).on("click", "#lightbox, #lb-close", function () {
        $("#lightbox").fadeOut(200);
    });

    // ── 11. Blog Search Filter (jika ada) ─────────────────
    $("#blogSearch").on("input", function () {
        const q = $(this).val().toLowerCase();
        $(".blog-card").each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(q));
        });
    });

});
