<?php
include "config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanggar Seni Lentera - Halaman Utama</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Sesuaikan path CSS Bootstrap 5 kamu jika berbeda, misal: assets/css/bootstrap.min.css -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        :root {
            --primary: #8B5A2B;
            /* Warna cokelat khas Lentera */
            --secondary: #E6C280;
            --dark: #2C1E11;
            --light: #FDFBF7;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 82px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
        }

        /* Navbar */
        .navbar-lentera {
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand-lentera {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary) !important;
            letter-spacing: 1px;
        }

        .nav-link-lentera {
            color: var(--dark) !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link-lentera:hover,
        .nav-link-lentera.active-nav {
            color: var(--primary) !important;
            font-weight: 600;
            position: relative;
        }

        @media (min-width: 992px) {
            .nav-link-lentera.active-nav::after {
                content: "";
                position: absolute;
                left: 8px;
                right: 8px;
                bottom: 2px;
                height: 2px;
                background-color: var(--primary);
                border-radius: 2px;
            }
        }

        .btn-login-bs {
            background-color: var(--primary);
            color: #ffffff !important;
            padding: 8px 20px !important;
            border-radius: 20px;
        }

        /* Hero Section */
        .hero-lentera {
            padding: 72px 0;
            background: linear-gradient(135deg, #FFFDF9 0%, #F5EDE0 100%);
        }

        .hero-lentera h1 {
            font-size: clamp(2rem, 4vw, 3rem);
            color: var(--dark);
            line-height: 1.2;
        }

        .hero-lentera h1 span {
            color: var(--primary);
        }

        .btn-jelajah-bs {
            background-color: var(--primary);
            color: #ffffff;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(139, 90, 43, 0.3);
            transition: 0.3s;
            border: none;
        }

        .btn-jelajah-bs:hover {
            background-color: #744920;
            color: #ffffff;
            transform: translateY(-3px);
        }

        .hero-img-bs {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Footer & Kontak */
        .footer-lentera {
            background-color: var(--dark);
            color: #b5a494;
            font-size: 0.9rem;
            border-top: 5px solid var(--primary);
        }

        .kontak-section {
            padding: 72px 0;
            background-color: #ffffff;
            color: var(--dark);
        }

        /* Floating WhatsApp */
        .wa-float-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25D366;
            color: #ffffff;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 2px 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            text-decoration: none;
            transition: 0.3s;
        }

        .wa-float-btn:hover {
            color: #ffffff;
            transform: scale(1.1);
        }
    </style>
</head>

<body id="beranda">

    <nav class="navbar navbar-expand-lg navbar-lentera sticky-top py-3" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand navbar-brand-lentera" href="#beranda">
                <i class="fa-solid fa-lightbulb"></i> LENTERA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLentera" aria-controls="navbarLentera" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarLentera">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2" id="navMenuList">
                    <li class="nav-item">
                        <a class="nav-link nav-link-lentera px-2 active-nav" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lentera px-2" href="#profil">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lentera px-2" href="#galeri-event">Event Tari</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lentera px-2" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0 ms-lg-2">
                        <a href="login.php" class="nav-link btn-login-bs d-inline-block">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-lentera" id="profil">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="fw-bold mb-3">Ciptakan Kreativitas Tanpa Batas di Sanggar <span>Lentera</span></h1>
                    <p class="fs-6 text-secondary mb-4" style="line-height: 1.6;">
                        Wadah terbaik untuk mengasah bakat seni, kreativitas, dan rasa percaya diri anak bangsa bersama instruktur berpengalaman.
                    </p>
                    <a href="#galeri-event" class="btn btn-jelajah-bs">Lihat Kegiatan Tari</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="assets/img/aktivitas_sanggar.jpg" alt="Aktivitas Sanggar" class="hero-img-bs">
                </div>
            </div>
        </div>
    </section>

    <!-- Slide 7 Foto Event Tari (Rasio 3:4) -->
    <section class="py-5" id="galeri-event">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">Dokumentasi Event &amp; Kegiatan Tari</h2>
                <p class="text-muted mb-0">Momen pentas, latihan, dan kegiatan seni Sanggar Lentera</p>
            </div>

            <div class="mx-auto" style="max-width: 420px;">
                <div id="eventTariCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden border" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
                        <button type="button" data-bs-target="#eventTariCarousel" data-bs-slide-to="6" aria-label="Slide 7"></button>
                    </div>

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/img/event-tari-1.jpg" class="d-block w-100" alt="Event Tari 1" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Pentas Seni Tahunan Sanggar Lentera</h5>
                                <p class="mb-0 small">Penampilan utama siswa di panggung pertunjukan.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-2.jpg" class="d-block w-100" alt="Event Tari 2" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Latihan Rutin &amp; Pembinaan Gerak</h5>
                                <p class="mb-0 small">Sesi latihan bersama instruktur berpengalaman.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-3.jpg" class="d-block w-100" alt="Event Tari 3" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Festival &amp; Kompetisi Tari</h5>
                                <p class="mb-0 small">Perwakilan Sanggar Lentera dalam ajang kompetisi tari.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-4.jpg" class="d-block w-100" alt="Event Tari 4" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Parade Kostum &amp; Budaya</h5>
                                <p class="mb-0 small">Koleksi busana tari sanggar dalam acara budaya.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-5.jpg" class="d-block w-100" alt="Event Tari 5" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Workshop Koreografi &amp; Ekspresi</h5>
                                <p class="mb-0 small">Mengasah kepercayaan diri dan penghayatan gerak siswa.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-6.jpg" class="d-block w-100" alt="Event Tari 6" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Kolaborasi Pertunjukan Seni</h5>
                                <p class="mb-0 small">Kebersamaan antar kelas tari dalam satu panggung.</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img src="assets/img/event-tari-7.jpg" class="d-block w-100" alt="Event Tari 7" style="aspect-ratio: 3 / 4; object-fit: cover; object-position: top center;">
                            <div class="carousel-caption rounded-3 px-3 py-2" style="background: rgba(44, 30, 17, 0.72);">
                                <h5 class="fw-semibold fs-6 mb-1">Momen Wisuda &amp; Kenaikan Tingkat</h5>
                                <p class="mb-0 small">Apresiasi pencapaian siswa bersama pelatih dan orang tua.</p>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#eventTariCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#eventTariCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-lentera">
        <section class="kontak-section" id="kontak">
            <div class="container">
                <h2 class="text-center fw-bold mb-2" style="font-size: 2.2rem;">Hubungi Kami</h2>
                <p class="text-center text-muted mb-5">Punya pertanyaan seputar kelas atau pendaftaran? Silakan hubungi kami</p>

                <div class="row g-4 align-items-stretch text-start">
                    <div class="col-lg-6">
                        <h3 class="mb-4 fw-bold" style="color: #8B5A2B; font-size: 1.4rem;">Informasi Kontak</h3>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-solid fa-location-dot fs-5" style="color: #8B5A2B; width: 25px;"></i>
                            <p class="text-secondary mb-0" style="line-height: 1.5;">Dilem, Kertosari, Kec. Singorojo, Kabupaten Kendal, Jawa Tengah 51382</p>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-brands fa-whatsapp fs-5" style="color: #8B5A2B; width: 25px;"></i>
                            <p class="text-secondary mb-0">0882-1671-2557 (Admin Sanggar)</p>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-solid fa-envelope fs-5" style="color: #8B5A2B; width: 25px;"></i>
                            <p class="text-secondary mb-0">sanggarlentera@gmail.com</p>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-brands fa-instagram fs-5" style="color: #8B5A2B; width: 25px;"></i>
                            <p class="text-secondary mb-0">@sanggar_lentera</p>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="rounded-4 overflow-hidden shadow-sm h-100" style="min-height: 250px;">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.544139976722!2d110.2185542!3d-7.062725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70776b2bfb73cb%3A0x600ef2a2977461c3!2sDilem%2C%20Kertosari%2C%20Kec.%20Singorojo%2C%20Kabupaten%20Kendal%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1717845600000!5m2!1sid!2sid"
                                width="100%"
                                height="100%"
                                style="border:0; min-height: 250px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="py-4">
            <p class="mb-0">&copy; 2026 Sanggar Seni Lentera. RPL Project. All Rights Reserved.</p>
        </div>
    </footer>

    <a href="https://wa.me/6288216712557?text=Halo%20Admin%20Sanggar%20Lentera,%20saya%20ingin%20tanya%20seputar%20pendaftaran%20kelas%20seni."
        target="_blank"
        class="wa-float-btn"
        aria-label="Chat WhatsApp Admin Sanggar Lentera">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Sesuaikan path JS Bootstrap 5 kamu jika berbeda, misal: assets/js/bootstrap.bundle.min.js -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const navCollapseEl = document.getElementById("navbarLentera");
            const navLinks = document.querySelectorAll("#navMenuList .nav-link-lentera");

            navLinks.forEach((link) => {
                link.addEventListener("click", () => {
                    if (window.innerWidth < 992 && navCollapseEl && navCollapseEl.classList.contains("show")) {
                        const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapseEl);
                        bsCollapse.hide();
                    }
                });
            });

            const sections = ["beranda", "profil", "galeri-event", "kontak"]
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            function setActiveLink() {
                const scrollPos = window.scrollY + 130;
                let currentId = "beranda";

                sections.forEach((sec) => {
                    if (scrollPos >= sec.offsetTop) {
                        currentId = sec.id;
                    }
                });

                navLinks.forEach((link) => {
                    const targetId = link.getAttribute("href").replace("#", "");
                    link.classList.toggle("active-nav", targetId === currentId);
                });
            }

            window.addEventListener("scroll", setActiveLink, {
                passive: true
            });
            setActiveLink();
        });
    </script>
</body>

</html>