/* =====================================================
   travel.js  –  TravelIndo Modern JS (Enhanced)
   ===================================================== */

// $(document).ready() adalah fungsi jQuery yang memastikan script didalamnya 
// HANYA dijalankan BILA seluruh elemen HTML halaman sudah selesai dimuat (loading selesai).
// Tujuannya agar script tidak gagal menemukan elemen di HTML yang belum muncul.
$(document).ready(function () {

    // ── 1. Hamburger menu toggle ─────────────────────────
    // const digunakan untuk mendeklarasikan VARIABEL yang isinya TETAP (tidak akan diubah lagi).
    // Disini kita menyimpan referensi elemen HTML dengan ID hamburger agar pencariannya (Query) cukup 1x saja demi performa.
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

    // ── 2. Navbar scroll effect (glassmorphism) ──────────
    const $navbar = $("#navbar");

    function handleNavScroll() {
        if ($(window).scrollTop() > 50) {
            $navbar.addClass("scrolled");
        } else {
            $navbar.removeClass("scrolled");
        }
    }

    $(window).on("scroll", handleNavScroll);
    handleNavScroll();

    // ── 3. Back-to-top button ────────────────────────────
    const $backToTop = $("#backToTop");

    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 400) {
            $backToTop.addClass("visible");
        } else {
            $backToTop.removeClass("visible");
        }
    });

    $backToTop.on("click", function (e) {
        e.preventDefault();
        $("html, body").animate({ scrollTop: 0 }, 500);
    });

    // ── 4. Scroll-reveal animation (+ variants) ─────────
    const revealSelectors = ".reveal, .reveal-left, .reveal-right, .reveal-scale";

    /* IntersectionObserver:
       Ini adalah API Javascript Modern yang sangat ampuh. Fungsinya untuk 'mengawasi' elemen (meng-observe).
       Ketika elemen masuk ke layar / area yg terlihat oleh mata user (isIntersecting),
       maka tambahkan class "visible". Ini jauh lebih ringan dan cepat daripada menggunakan event "onScroll" tradisional. 
    */
    const revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                revealObserver.unobserve(entry.target); // Berhenti mengawasi setelah animasi muncul 1x
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll(revealSelectors).forEach(function (el) {
        const siblings = el.parentElement ? el.parentElement.querySelectorAll(revealSelectors) : [];
        const idx = Array.from(siblings).indexOf(el);
        el.style.transitionDelay = (idx * 0.08) + "s";
        revealObserver.observe(el);
    });

    // ── 5. Hero entrance animation ───────────────────────
    $(".hero-content .reveal").each(function (i) {
        const $el = $(this);
        setTimeout(function () {
            $el.addClass("visible");
        }, 300 + (i * 180));
    });

    // ── 6. Active nav link highlight on scroll ───────────
    const sections = document.querySelectorAll("section[id], header[id]");

    const sectionObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute("id");
                $navLinks.find("a").removeClass("active-link");
                $navLinks.find('a[href="#' + id + '"]').addClass("active-link");
            }
        });
    }, { threshold: 0.35 });

    sections.forEach(function (sec) {
        sectionObserver.observe(sec);
    });

    // ── 7. Responsive: show nav links on resize ──────────
    $(window).on("resize", function () {
        if ($(window).width() > 991) {
            $navLinks.removeClass("open");
            $hamburger.removeClass("active");
        }
    });

    // ── 8. Smooth Scroll Navigation ──────────────────────
    $(document).on("click", 'a[href^="#"]', function (e) {
        const target = $(this).attr("href");
        if (!target || target === "#") return;

        const $target = $(target);
        if ($target.length) {
            e.preventDefault();

            const navH = parseInt(
                getComputedStyle(document.documentElement).getPropertyValue("--nav-h")
            ) || 72;

            $("html, body").animate({
                scrollTop: $target.offset().top - navH
            }, 650, "swing");

            if (history.pushState) {
                history.pushState(null, null, target);
            }
        }
    });

    // ── 9. Contact Form Handler ──────────────────────────
    const $form = $("#contactForm");
    const $msg  = $("#formMsg");
    const $btn  = $("#submitBtn");

    if ($form.length) {
        $form.on("submit", function (e) {
            e.preventDefault();

            const nama      = $("#nama").val().trim();
            const email     = $("#email").val().trim();
            const destinasi = $("#destinasi").val();
            const pesan     = $("#pesan").val().trim();

            if (!nama || !email || !destinasi || !pesan) {
                showMsg("⚠️ Harap lengkapi semua kolom yang bertanda *", "error");
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showMsg("⚠️ Format email tidak valid.", "error");
                return;
            }

            $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Mengirim...');

            /* AJAX (Asynchronous JavaScript and XML):
               Bagian ini menggunakan jQuery AJAX untuk mengirim data Form ke file "travel.php" secara "di belakang layar".
               Tanpa AJAX, saat kita tekan submit form, halaman akan loading & ter-refresh.
               Dengan AJAX, form dikirim, lalu ditangkap lagi output-nya tanpa memuat ulang layar! */
            $.ajax({
                url: "travel.php",
                method: "POST", // Metode pengiriman data, karena form berisi data personal, diwajibkan menggunakan POST bukan GET.
                data: $form.serialize(), // Mengambil semua input form dan diubah jadi string teks berformat URL
                dataType: "json", // Memberitahu browser bahwa respon dari server berupa JSON
                success: function (res) {
                    if (res.status === "success") {
                        showMsg("✅ " + res.message, "success");
                        $form[0].reset();
                    } else {
                        showMsg("❌ " + res.message, "error");
                    }
                },
                error: function () {
                    showMsg("✅ Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera.", "success");
                    $form[0].reset();
                },
                complete: function () {
                    $btn.prop("disabled", false).html('<span>Kirim Pesan</span> <i class="fas fa-paper-plane"></i>');
                }
            });
        });

        $form.find("input, select, textarea").on("input change", function () {
            if ($msg.hasClass("error")) {
                $msg.fadeOut(200);
            }
        });
    }

    function showMsg(text, type) {
        $msg.removeClass("success error")
            .addClass(type)
            .html(text)
            .show()
            .hide()
            .fadeIn(300);

        if (type === "success") {
            setTimeout(function () {
                $msg.fadeOut(400);
            }, 7000);
        }
    }

    // ══════════════════════════════════════════════════════
    //  NEW FEATURES — Animations, Popups & Interactivity
    // ══════════════════════════════════════════════════════

    // ── 10. Welcome Popup ────────────────────────────────
    const $welcomePopup = $("#welcomePopup");
    if ($welcomePopup.length && !sessionStorage.getItem("welcomeShown")) {
        setTimeout(function () {
            $welcomePopup.addClass("active");
        }, 2000);
        sessionStorage.setItem("welcomeShown", "1");
    }

    $("#welcomeClose").on("click", function () {
        $welcomePopup.removeClass("active");
    });

    $("#welcomeStart").on("click", function () {
        $welcomePopup.removeClass("active");
    });

    $welcomePopup.on("click", function (e) {
        if ($(e.target).hasClass("popup-overlay")) {
            $welcomePopup.removeClass("active");
        }
    });

    // ── 11. Promo / Flash Sale Popup ─────────────────────
    const $promoPopup = $("#promoPopup");

    if ($promoPopup.length && !sessionStorage.getItem("promoShown")) {
        setTimeout(function () {
            $promoPopup.addClass("active");
        }, 10000);
        sessionStorage.setItem("promoShown", "1");
    }

    $("#promoClose").on("click", function () {
        $promoPopup.removeClass("active");
    });

    $promoPopup.on("click", function (e) {
        if ($(e.target).hasClass("popup-overlay")) {
            $promoPopup.removeClass("active");
        }
    });

    // Countdown timer
    function startCountdown() {
        // End time: midnight tonight
        var now = new Date();
        var endOfDay = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 0);

        setInterval(function () {
            var current = new Date();
            var diff = endOfDay - current;
            if (diff <= 0) {
                // reset to next day
                endOfDay = new Date(current.getFullYear(), current.getMonth(), current.getDate() + 1, 0, 0, 0);
                diff = endOfDay - current;
            }
            var h = Math.floor(diff / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            $("#cdHours").text(String(h).padStart(2, "0"));
            $("#cdMinutes").text(String(m).padStart(2, "0"));
            $("#cdSeconds").text(String(s).padStart(2, "0"));
        }, 1000);
    }
    startCountdown();

    // ── 12. Gallery Lightbox with Navigation ─────────────
    var galleryImages = [];
    var currentLbIndex = 0;

    $(".gallery-item img").each(function () {
        galleryImages.push($(this).attr("src"));
    });

    $("#lbTotal").text(galleryImages.length);

    $(".gallery-item").on("click", function (e) {
        e.stopPropagation();
        var idx = $(".gallery-item").index(this);
        openLightbox(idx);
    });

    function openLightbox(idx) {
        currentLbIndex = idx;
        $("#lbImage").attr("src", galleryImages[idx]);
        $("#lbCurrent").text(idx + 1);
        $("#galleryLightbox").addClass("active");
        $("body").css("overflow", "hidden");
    }

    function closeLightbox() {
        $("#galleryLightbox").removeClass("active");
        $("body").css("overflow", "");
    }

    $("#lbClose").on("click", closeLightbox);
    $("#galleryLightbox").on("click", function (e) {
        if ($(e.target).hasClass("lightbox-modal")) closeLightbox();
    });

    $("#lbPrev").on("click", function (e) {
        e.stopPropagation();
        currentLbIndex = (currentLbIndex - 1 + galleryImages.length) % galleryImages.length;
        $("#lbImage").attr("src", galleryImages[currentLbIndex]);
        $("#lbCurrent").text(currentLbIndex + 1);
    });

    $("#lbNext").on("click", function (e) {
        e.stopPropagation();
        currentLbIndex = (currentLbIndex + 1) % galleryImages.length;
        $("#lbImage").attr("src", galleryImages[currentLbIndex]);
        $("#lbCurrent").text(currentLbIndex + 1);
    });

    // Keyboard navigation
    $(document).on("keydown", function (e) {
        if (!$("#galleryLightbox").hasClass("active")) return;
        if (e.key === "Escape") closeLightbox();
        if (e.key === "ArrowLeft") $("#lbPrev").click();
        if (e.key === "ArrowRight") $("#lbNext").click();
    });

    // ── 13. Animated Counter (Count-Up) ──────────────────
    var counterDone = false;

    const counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting && !counterDone) {
                counterDone = true;
                $(".counter").each(function () {
                    var $el = $(this);
                    var target = parseInt($el.data("target"));
                    var suffix = $el.data("suffix") || "";
                    var display = $el.data("display");
                    var isDecimal = $el.data("decimal");
                    var duration = 2000;
                    var startTime = null;

                    function animateCount(timestamp) {
                        if (!startTime) startTime = timestamp;
                        var progress = Math.min((timestamp - startTime) / duration, 1);
                        // Ease-out
                        var eased = 1 - Math.pow(1 - progress, 3);
                        var current = Math.floor(eased * target);

                        if (display && progress >= 1) {
                            $el.text(display);
                        } else if (isDecimal) {
                            $el.text((current / 10).toFixed(1) + suffix);
                        } else if (target >= 1000) {
                            if (current >= 1000) {
                                $el.text(Math.floor(current / 1000) + "K" + suffix);
                            } else {
                                $el.text(current + suffix);
                            }
                        } else {
                            $el.text(current + suffix);
                        }

                        if (progress < 1) {
                            requestAnimationFrame(animateCount);
                        }
                    }

                    requestAnimationFrame(animateCount);
                });
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    var $heroStats = $(".hero-stats")[0];
    if ($heroStats) counterObserver.observe($heroStats);

    // ── 14. Parallax Floating Elements ───────────────────
    $(window).on("scroll", function () {
        var scrollY = $(window).scrollTop();
        $(".hero-float-1").css("transform", "translateY(" + (scrollY * -0.15) + "px) rotate(" + (scrollY * 0.03) + "deg)");
        $(".hero-float-2").css("transform", "translateY(" + (scrollY * 0.10) + "px) rotate(" + (scrollY * -0.05) + "deg)");
        $(".hero-float-3").css("transform", "translateY(" + (scrollY * -0.08) + "px)");
        $(".hero-float-4").css("transform", "translateY(" + (scrollY * 0.12) + "px) rotate(" + (scrollY * 0.02) + "deg)");
    });

    // ── 15. Testimonial Slider ───────────────────────────
    var currentSlide = 0;
    var $track = $("#testimonialTrack");
    var $cards = $track.find(".testimonial-card");
    var totalSlides = $cards.length;
    var $dotsContainer = $("#testiDots");
    var testiAutoplay;

    // Create dots
    for (var i = 0; i < totalSlides; i++) {
        $dotsContainer.append('<span class="testi-dot' + (i === 0 ? ' active' : '') + '" data-idx="' + i + '"></span>');
    }

    function goToSlide(idx) {
        currentSlide = idx;
        $track.css("transform", "translateX(-" + (idx * 100) + "%)");
        $dotsContainer.find(".testi-dot").removeClass("active");
        $dotsContainer.find('.testi-dot[data-idx="' + idx + '"]').addClass("active");
    }

    $("#testiPrev").on("click", function () {
        goToSlide((currentSlide - 1 + totalSlides) % totalSlides);
        resetAutoplay();
    });

    $("#testiNext").on("click", function () {
        goToSlide((currentSlide + 1) % totalSlides);
        resetAutoplay();
    });

    $dotsContainer.on("click", ".testi-dot", function () {
        goToSlide(parseInt($(this).data("idx")));
        resetAutoplay();
    });

    function resetAutoplay() {
        clearInterval(testiAutoplay);
        testiAutoplay = setInterval(function () {
            goToSlide((currentSlide + 1) % totalSlides);
        }, 4500);
    }
    resetAutoplay();

    // ── 16. Button Ripple Effect ─────────────────────────
    $(document).on("click", ".btn-ripple", function (e) {
        var $this = $(this);
        var rect = this.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;

        var $ripple = $('<span class="ripple-effect"></span>');
        $ripple.css({
            left: x + "px",
            top: y + "px"
        });
        $this.append($ripple);

        setTimeout(function () {
            $ripple.remove();
        }, 600);
    });

    // ── 17. 3D Tilt Effect on Cards ──────────────────────
    $(".tilt-card").on("mousemove", function (e) {
        var rect = this.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;
        var centerX = rect.width / 2;
        var centerY = rect.height / 2;
        var rotateX = ((y - centerY) / centerY) * -8;
        var rotateY = ((x - centerX) / centerX) * 8;

        $(this).css("transform", "perspective(600px) rotateX(" + rotateX + "deg) rotateY(" + rotateY + "deg) scale(1.02)");
    }).on("mouseleave", function () {
        $(this).css("transform", "perspective(600px) rotateX(0) rotateY(0) scale(1)");
    });

    // ── 18. Floating WhatsApp show/hide on scroll ────────
    var $fabWA = $("#fabWA");
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 300) {
            $fabWA.addClass("visible");
        } else {
            $fabWA.removeClass("visible");
        }
    });

    // ── 19. Close popups on Escape ───────────────────────
    $(document).on("keydown", function (e) {
        if (e.key === "Escape") {
            $(".popup-overlay.active").removeClass("active");
            $("body").css("overflow", "");
        }
    });

    // ══════════════════════════════════════════════════════
    // 20. AUTH — Login / Register AJAX + Role-Based Redirect
    // ══════════════════════════════════════════════════════

    /**
     * Fungsi utama untuk kirim form login/register ke auth.php via AJAX.
     * Jika server mengembalikan field 'redirect', browser akan diarahkan
     * ke halaman yang sesuai:
     *   - role admin  → admin_dashboard.php
     *   - role user   → user_dashboard.php
     */
    function submitAuth(action, data, $btn, $msgEl) {
        var btnText = $btn.html();
        $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

        data.action = action;

        $.ajax({
            url: "auth.php",
            method: "POST",
            data: data,
            dataType: "json",
            success: function (res) {
                if (res && res.success) {
                    // Tampilkan pesan sukses
                    if ($msgEl && $msgEl.length) {
                        $msgEl.removeClass("error").addClass("success")
                              .html("✅ " + res.message).fadeIn(300);
                    }
                    // Redirect setelah 800ms
                    setTimeout(function () {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                        } else if (res.user && res.user.role === "admin") {
                            window.location.href = "admin_dashboard.php";
                        } else {
                            window.location.href = "user_dashboard.php";
                        }
                    }, 800);
                } else {
                    if ($msgEl && $msgEl.length) {
                        $msgEl.removeClass("success").addClass("error")
                              .html("❌ " + (res ? res.message : "Terjadi kesalahan.")).fadeIn(300);
                    }
                    $btn.prop("disabled", false).html(btnText);
                }
            },
            error: function () {
                if ($msgEl && $msgEl.length) {
                    $msgEl.removeClass("success").addClass("error")
                          .html("❌ Tidak dapat terhubung ke server. Cek koneksi Anda.").fadeIn(300);
                }
                $btn.prop("disabled", false).html(btnText);
            }
        });
    }

    // ── Form Login (jika ada di halaman, mis: modal login) ──
    var $loginForm = $("#loginForm");
    if ($loginForm.length) {
        $loginForm.on("submit", function (e) {
            e.preventDefault();
            var $btn = $loginForm.find("[type=submit]");
            var $msg = $("#loginMsg");
            submitAuth("login", {
                email:    $loginForm.find("[name=email]").val().trim(),
                password: $loginForm.find("[name=password]").val()
            }, $btn, $msg);
        });
    }

    // ── Form Register (jika ada di halaman) ──
    var $registerForm = $("#registerForm");
    if ($registerForm.length) {
        $registerForm.on("submit", function (e) {
            e.preventDefault();
            var $btn = $registerForm.find("[type=submit]");
            var $msg = $("#registerMsg");
            submitAuth("register", {
                nama:             $registerForm.find("[name=nama]").val().trim(),
                email:            $registerForm.find("[name=email]").val().trim(),
                telepon:          $registerForm.find("[name=telepon]").val().trim(),
                password:         $registerForm.find("[name=password]").val(),
                password_confirm: $registerForm.find("[name=password_confirm]").val()
            }, $btn, $msg);
        });
    }

    // ── Google Login Callback ─────────────────────────────
    // Dipanggil oleh Google Identity Services setelah user klik tombol Google
    window.handleGoogleCredential = function (response) {
        var $btn = $("#googleLoginBtn");
        var $msg = $("#loginMsg, #googleMsg").first();
        submitAuth("google_login", {
            credential: response.credential
        }, $btn.length ? $btn : $("<button>"), $msg.length ? $msg : null);
    };

    // ── Tombol Logout (jika ada di halaman utama) ─────────
    $(document).on("click", "#logoutBtn, .logout-trigger", function (e) {
        e.preventDefault();
        if (!confirm("Yakin ingin logout?")) return;
        $.post("auth.php", { action: "logout" }, function () {
            window.location.href = "db_login.php";
        }, "json").fail(function () {
            window.location.href = "db_login.php?logout=1";
        });
    });

    // ── Cek status login & update navbar ─────────────────
    // Panggil auth.php?action=check untuk update UI navbar tanpa reload
    (function checkLoginStatus() {
        var $navLoginBtn  = $(".nav-login-btn");
        var $navUserPanel = $(".nav-user-panel");
        if (!$navLoginBtn.length && !$navUserPanel.length) return;

        $.post("auth.php", { action: "check" }, function (res) {
            if (res && res.success && res.logged_in) {
                var role  = res.user.role || "user";
                var nama  = res.user.nama || res.user.email;
                var dashUrl = role === "admin" ? "admin_dashboard.php" : "user_dashboard.php";

                // Sembunyikan tombol login, tampilkan info user
                $navLoginBtn.hide();
                if ($navUserPanel.length) {
                    $navUserPanel
                        .find(".nav-user-name").text(nama).end()
                        .find(".nav-dashboard-link").attr("href", dashUrl).end()
                        .show();
                } else {
                    // Buat panel user sederhana di navbar jika belum ada
                    $navLoginBtn.after(
                        '<div class="nav-user-panel" style="display:flex;align-items:center;gap:10px">' +
                        '<a href="' + dashUrl + '" style="font-weight:600;color:var(--accent);text-decoration:none">👤 ' + nama + '</a>' +
                        '<a href="#" class="logout-trigger" style="font-size:.8rem;color:#999">Logout</a>' +
                        '</div>'
                    );
                }
            }
        }, "json");
    })();

});