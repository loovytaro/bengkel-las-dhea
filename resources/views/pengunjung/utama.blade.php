<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda | Bengkel Las Dhea</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .hero {
            position: relative;
            min-height: 100vh;
            background:
                linear-gradient(90deg,
                    rgba(0, 0, 0, 0.18)),
                url('/image/bengkel-hero.jpeg') center / cover no-repeat;
            color: white;
        }

        /* NAVBAR */
.navbar {
    width: 100%;
    padding: 15px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;

    /* NAVBAR TETAP DI ATAS */
    position: fixed;
    top: 0;
    left: 0;
    z-index: 9999;

    transition: background 0.3s ease,
                box-shadow 0.3s ease;
}

.brand {
    display: flex;
    align-items: center;
    gap: 18px;
    text-decoration: none;
    color: white;
    flex-shrink: 0;
}

.brand img {
    width: 100px;
    height: 100px;
    object-fit: contain;
}

.brand span {
    font-size: 20px;
    font-weight: 700;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 42px;
}

.nav-menu a {
    position: relative;
    text-decoration: none;
    color: white;
    font-size: 18px;
    font-weight: 600;
    padding: 8px 0;
    transition: color 0.2s;
}

.nav-menu a:hover,
.nav-menu a.active {
    color: #ff7900;
}

.nav-menu a.active::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 4px;
    background: #ff7900;
}

        /* HERO CONTENT */
        .hero-content {
            position: relative;
            z-index: 1;
            padding: 130px 6% 90px;
            max-width: 950px;
            transform: translateY(50px);
        }

        .hero-content h1 {
            font-size: clamp(40px, 4.6vw, 76px);
            line-height: 1.12;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: -1.5px;
            margin-bottom: 52px;
        }

        .btn-layanan {
            display: inline-block;
            padding: 23px 52px;
            border-radius: 50px;
            background: #ff7900;
            color: white;
            text-decoration: none;
            font-size: 18px;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-layanan:hover {
            background: #e66d00;
            transform: translateY(-2px);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                padding: 20px 5%;
                flex-wrap: wrap;
            }

            .brand img {
                width: 70px;
                height: 70px;
            }

            .brand span {
                font-size: 19px;
            }

            .nav-menu {
                width: 100%;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
            }

            .nav-menu a {
                font-size: 10px;
            }

            .hero-content {
                padding: 110px 5% 70px;
            }

            .hero-content h1 {
                max-width: 700px;
            }
        }

        @media (max-width: 480px) {
            .nav-menu {
                justify-content: flex-start;
                column-gap: 22px;
                row-gap: 8px;
            }

            .hero-content {
                padding-top: 90px;
            }

            .hero-content h1 {
                font-size: 30px;
                letter-spacing: -0.8px;
                margin-bottom: 35px;
            }

            .btn-layanan {
                padding: 17px 32px;
                font-size: 16px;
            }
        }

        /* TENTANG */
        .about-section {
            padding: 90px 6%;
            background: #fff;
            color: #171717;
            font-family: Arial, Helvetica, sans-serif;
            scroll-margin-top: 30px;
        }

        .about-container {
            max-width: 1440px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 0.9fr 1.3fr;
            align-items: center;
            gap: 9%;
        }

        /* FOTO BERTUMPUK */
        .about-images {
            position: relative;
            width: 100%;
            max-width: 480px;
            height: 560px;
        }

        .about-image-main {
            display: block;
            width: 88%;
            height: 100%;
            object-fit: cover;
        }

        .about-image-overlay {
            position: absolute;
            top: 22%;
            right: 0;
            width: 58%;
            height: 62%;
            object-fit: cover;
            border: 8px solid #fff;
        }

        /* DESKRIPSI */
        .about-label {
            display: inline-block;
            margin-bottom: 12px;
            color: #ff7900;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .about-content h2 {
            margin-bottom: 22px;
            font-size: clamp(20px, 2.0vw, 33px);
            line-height: 1.4;
            font-weight: 800;
            text-transform: uppercase;
        }

        .about-description,
        .about-intro {
            color: #606060;
            font-size: 17px;
            line-height: 1.9;
        }

        .about-description {
            margin-bottom: 30px;
        }

        .about-intro {
            margin-bottom: 16px;
        }

        /* TIGA PRINSIP */
        .about-principles {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .about-principle {
            display: grid;
            grid-template-columns: 48px 1fr;
            align-items: start;
            gap: 20px;
        }

        .about-number {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 38px;
            height: 46px;
            border: 2px solid #ff7900;
            color: #ff7900;
            font-size: 22px;
            font-weight: 600;
        }

        .about-principle h3 {
            margin: 0 0 3px;
            font-size: 17px;
            font-weight: 800;
        }

        .about-principle p {
            margin: 0;
            color: #606060;
            font-size: 15px;
            line-height: 1.7;
        }

        /* STATISTIK */
        .about-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1440px;
            margin: 65px auto 0;
            text-align: center;
        }

        .about-stat strong {
            display: block;
            margin-bottom: 10px;
            font-size: clamp(25px, 3vw, 40px);
            font-weight: 800;
        }

        .about-stat span {
            color: #606060;
            font-size: 17px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .about-container {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .about-images {
                max-width: 520px;
                height: 480px;
                margin: 0 auto;
            }

            .about-stats {
                margin-top: 50px;
            }
        }

        @media (max-width: 550px) {
            .about-section {
                padding: 60px 5%;
            }

            .about-images {
                height: 360px;
            }

            .about-image-overlay {
                border-width: 5px;
            }

            .about-description,
            .about-intro {
                font-size: 15px;
            }

            .about-principle {
                grid-template-columns: 38px 1fr;
                gap: 12px;
            }

            .about-number {
                width: 34px;
                height: 42px;
            }

            .about-stats {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .about-stat strong {
                font-size: 32px;
            }

            .about-stat span {
                font-size: 15px;
            }
        }

        
/* =========================
   LAYANAN KAMI
========================= */

.layanan-section {
    background: #eef1f6;
    padding: 38px 7% 70px;
    font-family: 'Poppins', sans-serif;
}

.layanan-heading {
    text-align: center;
    margin-bottom: 105px;
}

.layanan-heading h2 {
    color: #111;
    font-size: 35px;
    font-weight: 800;
    margin: 0 0 17px;
    letter-spacing: 0.5px;
}

.layanan-heading p {
    color: #606060;
    font-size: 20px;
    line-height: 1.9;
    margin: 0;
    font-weight: 400;
}

.layanan-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 28px 27px;
    max-width: 1380px;
    margin: 0 auto;
}

.layanan-card {
    background: #fff;
    min-height: 296px;
    padding: 36px 32px 30px;
    position: relative;
    box-sizing: border-box;
}

/* Titik kecil di setiap sudut kartu */

.layanan-card::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        radial-gradient(circle, #808080 3px, transparent 3.5px)
        left 12px top 12px / 12px 12px no-repeat,

        radial-gradient(circle, #808080 3px, transparent 3.5px)
        right 8px top 12px / 12px 12px no-repeat,

        radial-gradient(circle, #808080 3px, transparent 3.5px)
        left 12px bottom 7px / 12px 12px no-repeat,

        radial-gradient(circle, #808080 3px, transparent 3.5px)
        right 8px bottom 7px / 12px 12px no-repeat;
}

.layanan-icon {
    width: 30px;
    height: 30px;
    margin-bottom: 35px;
    color: #ff6900;
}

.layanan-icon svg {
    width: 100%;
    height: 100%;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.layanan-card h3 {
    color: #151515;
    font-size: 25px;
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 8px;
}

.layanan-card p {
    color: #626262;
    font-size: 16px;
    line-height: 1.35;
    margin: 0;
}

.layanan-label {
    display: inline-block;
    color: #ff6900;
    font-family: 'Oswald', sans-serif;
    font-size: 13px;
    font-weight: 600;
    margin-top: 37px;
}

.layanan-empty {
    grid-column: 1 / -1;
    text-align: center;
    color: #666;
    padding: 40px 0;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1000px) {
    .layanan-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .layanan-heading {
        margin-bottom: 65px;
    }
}

@media (max-width: 600px) {
    .layanan-section {
        padding: 55px 20px;
    }

    .layanan-heading {
        margin-bottom: 45px;
    }

    .layanan-heading h2 {
        font-size: 29px;
    }

    .layanan-heading p {
        font-size: 14px;
        line-height: 1.7;
    }

    .desktop-break {
        display: none;
    }

    .layanan-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .layanan-card {
        min-height: 260px;
        padding: 32px 25px;
    }

    .layanan-card h3 {
        font-size: 22px;
    }

    .layanan-card p {
        font-size: 14px;
    }
}

/* =========================
   GALERI PEKERJAAN
========================= */

.galeri-section {
    padding: 90px 6%;
    background: #fff;
    font-family: Arial, Helvetica, sans-serif;
}

.galeri-container {
    max-width: 1500px;
    margin: 0 auto;
}

.galeri-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
    margin-bottom: 70px;
}

.galeri-heading h2 {
    color: #151515;
    font-size: 35px;
    font-weight: 800;
    margin-bottom: 18px;
}

.galeri-heading p {
    color: #606060;
    font-size: 20px;
    line-height: 1.6;
}

.btn-semua-galeri {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 170px;
    padding: 20px 35px;
    border-radius: 5px;
    background: #ff6900;
    color: #fff;
    text-decoration: none;
    font-size: 17px;
    font-weight: 700;
    flex-shrink: 0;
    transition: background 0.2s, transform 0.2s;
}

.btn-semua-galeri:hover {
    background: #e65e00;
    transform: translateY(-2px);
}

.galeri-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 45px;
}

.galeri-card {
    height: 440px;
    overflow: hidden;
    border-radius: 55px;
    background: #eee;
}

.galeri-card img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s;
}

.galeri-card:hover img {
    transform: scale(1.05);
}

.galeri-empty {
    grid-column: 1 / -1;
    text-align: center;
    color: #666;
    padding: 50px 0;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .galeri-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .galeri-card {
        height: 380px;
    }
}

@media (max-width: 600px) {
    .galeri-section {
        padding: 60px 5%;
    }

    .galeri-heading {
        align-items: flex-start;
        flex-direction: column;
        margin-bottom: 40px;
    }

    .galeri-heading h2 {
        font-size: 29px;
    }

    .galeri-heading p {
        font-size: 15px;
    }

    .btn-semua-galeri {
        min-width: 150px;
        padding: 15px 25px;
        font-size: 15px;
    }

    .galeri-grid {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .galeri-card {
        height: 380px;
        border-radius: 35px;
    }
}

/* =========================
   KONTAK KAMI
========================= */

.kontak-section {
    padding: 90px 6%;
    background: #eef1f6;
    font-family: Arial, Helvetica, sans-serif;
}

.kontak-container {
    max-width: 1450px;
    margin: 0 auto;
}

.kontak-heading {
    text-align: center;
    margin-bottom: 55px;
}

.kontak-heading h2 {
    font-size: 35px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #151515;
}

.kontak-heading p {
    color: #606060;
    font-size: 20px;
    line-height: 1.7;
}

.kontak-content {
    display: grid;
    grid-template-columns: 0.85fr 1.15fr;
    gap: 35px;
    align-items: stretch;
}

.kontak-info {
    background: #fff;
    padding: 42px;
    border-radius: 12px;
}

.kontak-item {
    display: flex;
    gap: 20px;
    margin-bottom: 32px;
}

.kontak-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff0e4;
    color: #ff7900;
    border-radius: 50%;
    font-size: 22px;
}

.kontak-item h3 {
    font-size: 17px;
    margin-bottom: 9px;
    color: #151515;
}

.kontak-item p {
    color: #606060;
    font-size: 15px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.btn-kontak-wa {
    display: block;
    width: 100%;
    margin-top: 15px;
    padding: 18px 25px;
    background: #ff7900;
    color: #fff;
    text-decoration: none;
    text-align: center;
    font-size: 16px;
    font-weight: 700;
    border-radius: 6px;
    transition: background 0.2s, transform 0.2s;
}

.btn-kontak-wa:hover {
    background: #e66d00;
    transform: translateY(-2px);
}

.kontak-map {
    min-height: 480px;
    overflow: hidden;
    border-radius: 12px;
    background: #ddd;
}

.kontak-map iframe {
    width: 100%;
    height: 100%;
    min-height: 480px;
    border: 0;
    display: block;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .kontak-content {
        grid-template-columns: 1fr;
    }

    .kontak-map {
        min-height: 380px;
    }

    .kontak-map iframe {
        min-height: 380px;
    }
}

@media (max-width: 600px) {
    .kontak-section {
        padding: 60px 5%;
    }

    .kontak-heading h2 {
        font-size: 29px;
    }

    .kontak-heading p {
        font-size: 14px;
    }

    .kontak-info {
        padding: 28px 22px;
    }

    .kontak-item {
        gap: 14px;
    }

    .kontak-map,
    .kontak-map iframe {
        min-height: 300px;
    }
}



/* ================= FOOTER ================= */

.footer {
    width: 100%;
    background-color: #111 !important;
    color: #fff;
    padding: 60px 8% 22px;
    box-sizing: border-box;
}

/* FOOTER CONTAINER */

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.5fr 0.7fr 1.2fr;
    gap: 70px;
    padding-bottom: 45px;
}

/* BRAND */

.footer-brand h2 {
    color: #fff;
    font-family: 'Oswald', sans-serif;
    font-size: 28px;
    font-weight: 600;
    letter-spacing: 1px;
    margin: 0 0 18px;
}

.footer-brand h2 span {
    color: #ff7900;
}

.footer-brand p {
    max-width: 390px;
    color: #aaa;
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* NAVIGATION */

.footer-nav h3,
.footer-contact h3 {
    color: #ff7900;
    font-size: 17px;
    font-weight: 600;
    margin: 0 0 20px;
}

.footer-nav {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 13px;
}

.footer-nav a {
    color: #aaa;
    font-size: 14px;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-nav a:hover {
    color: #ff7900;
}

/* CONTACT */

.footer-contact p {
    color: #aaa;
    font-size: 14px;
    line-height: 1.8;
    margin: 0 0 12px;
}

/* COPYRIGHT */

.footer-bottom {
    max-width: 1200px;
    margin: 0 auto;
    padding-top: 22px;
    border-top: 1px solid #333;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.footer-bottom p,
.footer-bottom a {
    color: #888;
    font-size: 13px;
    margin: 0;
}

.footer-bottom a {
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-bottom a:hover {
    color: #ff7900;
}

/* RESPONSIVE TABLET */

@media (max-width: 768px) {

    .footer {
        padding: 45px 6% 20px;
    }

    .footer-container {
        grid-template-columns: 1fr 1fr;
        gap: 35px;
    }

    .footer-brand {
        grid-column: 1 / -1;
    }

}

/* RESPONSIVE MOBILE */

@media (max-width: 480px) {

    .footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .footer-brand {
        grid-column: auto;
    }

    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

}

/* =============== END FOOTER =============== */

/* NAVBAR DEFAULT */
.navbar {
    width: 100%;
    padding: 1px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    position: fixed;
    top: 0;
    left: 0;
    z-index: 9999;

    transition: background 0.3s ease,
                backdrop-filter 0.3s ease,
                box-shadow 0.3s ease;
}

/* NAVBAR SAAT SCROLL */
.navbar.scrolled {
    background: rgba(15, 15, 15, 0.35) !important;

    backdrop-filter: blur(15px) !important;
    -webkit-backdrop-filter: blur(15px) !important;

    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
}


    </style>
</head>

<body>

    <!-- BERANDA -->

    <section class="hero" id="beranda">

        <!-- NAVBAR -->

        <header class="navbar">

            <a href="#beranda" class="brand">
    @if ($profil && $profil->logo)
        <img
            src="{{ asset('storage/' . $profil->logo) }}"
            alt="Logo {{ $profil->nama_perusahaan }}"
        >
    @else
        <img
            src="{{ asset('image/logobengkel-removebg.png') }}"
            alt="Logo Bengkel Las Dhea"
        >
    @endif

    <span>{{ $profil->nama_perusahaan ?? 'BENGKEL LAS DHEA' }}</span>
</a>

            <nav class="nav-menu">
                <a href="#beranda" class="nav-link active">Beranda</a>
                <a href="#tentang" class="nav-link">Tentang</a>
                <a href="#layanan" class="nav-link">Layanan</a>
                <a href="#galeri" class="nav-link">Galeri</a>
                <a href="#kontak" class="nav-link">Kontak</a>
            </nav>

        </header>

        <div class="hero-content">
            <h1>
                Sambungan<br>
                Sempurna untuk<br>
                Masa Depan.
            </h1>

            <a href="#layanan" class="btn-layanan">
                Lihat Layanan
            </a>
        </div>

    </section>

    <!-- TENTANG -->

    <section class="about-section" id="tentang">
        <div class="about-container">

            <div class="about-images">
                <img src="{{ asset('image/tentang-bg.jpeg') }}" alt="Area kerja Bengkel Las Dhea"
                    class="about-image-main">

                <img src="{{ asset('image/tentang.jpeg') }}" alt="Proses pengerjaan di Bengkel Las Dhea"
                    class="about-image-overlay">
            </div>

            <div class="about-content">
                <h2>
                    Dari Bengkel Kecil di Pinggir Jalan,
                    Jadi Rekan Terpercaya.
                </h2>

                <p class="about-description">
    {{ $profil->tentang_perusahaan ?? 'Deskripsi perusahaan belum tersedia.' }}
</p>

                <p class="about-intro">
                    Setiap proyek kami kerjakan dengan tiga prinsip:
                </p>

                <div class="about-principles">

                    <div class="about-principle">
                        <span class="about-number">1</span>
                        <div>
                            <h3>Kualitas</h3>
                            <p>
                                Mengutamakan hasil pengerjaan yang kuat,
                                rapi, dan sesuai kebutuhan pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="about-principle">
                        <span class="about-number">2</span>
                        <div>
                            <h3>Ketelitian</h3>
                            <p>
                                Memperhatikan setiap bagian agar hasil
                                pengerjaan sesuai harapan.
                            </p>
                        </div>
                    </div>

                    <div class="about-principle">
                        <span class="about-number">3</span>
                        <div>
                            <h3>Kepercayaan</h3>
                            <p>
                                Menjaga kepercayaan pelanggan melalui
                                komunikasi dan pelayanan yang baik.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <div class="about-stats">
            <div class="about-stat">
                <strong>20+</strong>
                <span>Tahun Pengalaman</span>
            </div>

            <div class="about-stat">
                <strong>50+</strong>
                <span>Proyek Selesai</span>
            </div>

            <div class="about-stat">
                <strong>99%</strong>
                <span>Klien Puas</span>
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    

<section id="layanan" class="layanan-section">

    <div class="layanan-heading">
        <h2>LAYANAN KAMI</h2>
        <p>
            Enam layanan utama yang paling sering kami kerjakan.
            Kombinasi atau ukuran khusus? Konsultasikan
            <br class="desktop-break">
            langsung dengan tim kami.
        </p>
    </div>

    <div class="layanan-grid">

        @forelse ($layanan as $item)

            <div class="layanan-card">

                <div class="layanan-icon">
                    @switch($loop->index)
                        @case(0)
                            <!-- Konstruksi baja: kunci pas -->
                            <svg viewBox="0 0 32 32">
                                <path d="M19 5a9 9 0 0 0-10.5 11.7L3.5 21.7a3 3 0 0 0 4.2 4.2l5-5A9 9 0 0 0 25 10l-5 5-4-1-1-4z"/>
                            </svg>
                            @break

                        @case(1)
                            <!-- Kanopi: palu -->
                            <svg viewBox="0 0 32 32">
                                <path d="m17 4 11 11-4 4L13 8zM13 8l-3 3 4 4-8 8a2 2 0 0 0 3 3l8-8 4 4 3-3"/>
                            </svg>
                            @break

                        @case(2)
                            <!-- Tangga besi: alat bor -->
                            <svg viewBox="0 0 32 32">
                                <path d="M5 5h13v10H5zM18 8h8v4h-8M8 15l-2 11h10l2-11M10 20h7M22 8V5h4v3"/>
                            </svg>
                            @break

                        @case(3)
                            <!-- Tralis: bangunan -->
                            <svg viewBox="0 0 32 32">
                                <path d="M4 12 16 5l12 7v15H4zM9 16h14v11H9zM13 16v11M19 16v11M9 20h14"/>
                            </svg>
                            @break

                        @case(4)
                            <!-- Pagar dan railing -->
                            <svg viewBox="0 0 32 32">
                                <path d="M5 8v18M11 8v18M17 8v18M23 8v18M27 8v18M3 12h26M3 23h26"/>
                            </svg>
                            @break

                        @default
                            <!-- Pintu dan pagar gerbang -->
                            <svg viewBox="0 0 32 32">
                                <path d="M6 27V5h19v22M3 27h26M10 9h11v18M17 17h1"/>
                            </svg>
                    @endswitch
                </div>

                <h3>{{ $item->nama_layanan }}</h3>

                <p>{{ $item->deskripsi_layanan }}</p>

                <span class="layanan-label">CUSTOM DESAIN</span>

            </div>

        @empty

            <p class="layanan-empty">
                Layanan belum tersedia.
            </p>

        @endforelse

    </div>

</section>

<!-- GALERI PEKERJAAN -->

<section class="galeri-section" id="galeri">

    <div class="galeri-container">

        <div class="galeri-heading">

            <div>
                <h2>HASIL PENGERJAAN KAMI</h2>

                <p>
                    Sebagian dokumentasi proyek yang sudah kami
                    selesaikan bersama pelanggan.
                </p>
            </div>

            <a href="{{ route('galeri.publik') }}" class="btn-semua-galeri">
                SEMUA
            </a>

        </div>

        <div class="galeri-grid">

            @forelse ($galeri as $item)

                <div class="galeri-card">
                    <img
                        src="{{ asset('storage/' . $item->foto) }}"
                        alt="{{ $item->nama_galeri }}"
                        loading="lazy"
                    >
                </div>

            @empty

                <p class="galeri-empty">
                    Belum ada dokumentasi pekerjaan.
                </p>

            @endforelse

        </div>

    </div>

</section>

<!-- KONTAK KAMI -->

<section class="kontak-section" id="kontak">

    <div class="kontak-container">

        <div class="kontak-heading">
            <h2>HUBUNGI KAMI</h2>

            <p>
                Punya kebutuhan pengerjaan las?
                Silakan hubungi atau kunjungi bengkel kami.
            </p>
        </div>

        @if ($profil)

            @php
                $nomorWa = preg_replace('/\D/', '', $profil->telepon);

                if (str_starts_with($nomorWa, '0')) {
                    $nomorWa = '62' . substr($nomorWa, 1);
                } elseif (!str_starts_with($nomorWa, '62')) {
                    $nomorWa = '62' . $nomorWa;
                }
            @endphp

            <div class="kontak-content">

                <!-- INFORMASI BENGKEL -->

                <div class="kontak-info">

                    <div class="kontak-item">
                        <div class="kontak-icon">⌖</div>

                        <div>
                            <h3>Alamat Bengkel</h3>
                            <p>{{ $profil->alamat }}</p>
                        </div>
                    </div>

                    <div class="kontak-item">
                        <div class="kontak-icon">☎</div>

                        <div>
                            <h3>Telepon / WhatsApp</h3>
                            <p>{{ $profil->telepon }}</p>
                        </div>
                    </div>

                    <div class="kontak-item">
                        <div class="kontak-icon">◷</div>

                        <div>
                            <h3>Jam Operasional</h3>
                            <p>{{ $profil->jam_operasional }}</p>
                        </div>
                    </div>

                    <a
                        href="https://wa.me/{{ $nomorWa }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-kontak-wa"
                    >
                        HUBUNGI KAMI VIA WHATSAPP
                    </a>

                </div>

                <!-- GOOGLE MAPS -->

                <div class="kontak-map">

                    @if ($profil && $profil->maps_embed)
    <iframe
        src="{{ $profil->maps_embed }}"
        width="100%"
        height="100%"
        style="border: 0;"
        allowfullscreen
        loading="lazy">
    </iframe>
@endif

            </div>

        @else

            <p>Informasi perusahaan belum tersedia.</p>

        @endif

    </div>

</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">

    <div class="footer-container">

        <!-- IDENTITAS BENGKEL -->
        <div class="footer-brand">
            <h2>BENGKEL LAS <span>DHEA.</span></h2>

            <p>
                Bengkel Las Dhea menyediakan jasa pembuatan
                dan pengerjaan berbagai kebutuhan konstruksi
                besi dengan mengutamakan kualitas dan ketelitian.
            </p>
        </div>

        <!-- NAVIGASI -->
        <div class="footer-nav">
            <h3>Navigasi</h3>

            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#layanan">Layanan</a>
            <a href="#galeri">Galeri</a>
            <a href="#kontak">Kontak</a>
        </div>

        <!-- KONTAK -->
        <div class="footer-contact">
            <h3>Hubungi Kami</h3>

            @if ($profil)
                <p>{{ $profil->alamat }}</p>
                <p>{{ $profil->telepon }}</p>
                <p>{{ $profil->jam_operasional }}</p>
            @else
                <p>Informasi kontak belum tersedia.</p>
            @endif
        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} Bengkel Las Dhea.
            All Rights Reserved.
        </p>

        <a href="#beranda">Kembali ke atas ↑</a>
    </div>

</footer>
<!-- =============== END FOOTER =============== -->


<script>
    const navbar = document.querySelector('.navbar');
const navLinks = document.querySelectorAll('.nav-menu a');

const sections = document.querySelectorAll(
    '#beranda, #tentang, #layanan, #galeri, #kontak'
);

function updateNavbar() {
    // Efek background navbar
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }

    // Menentukan section yang sedang terlihat
    let currentSection = 'beranda';

    sections.forEach(section => {
        const sectionTop = section.offsetTop;

        if (window.scrollY >= sectionTop - 180) {
            currentSection = section.id;
        }
    });

    // Memindahkan warna oranye ke menu aktif
    navLinks.forEach(link => {
        link.classList.remove('active');

        if (link.getAttribute('href') === `#${currentSection}`) {
            link.classList.add('active');
        }
    });
}

window.addEventListener('scroll', updateNavbar);
window.addEventListener('load', updateNavbar);

updateNavbar();

    
</script>

</body>

</html>