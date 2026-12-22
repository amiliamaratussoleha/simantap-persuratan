<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIMANTAP - Sistem Informasi Manajemen Administrasi dan Tata Persuratan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-dark: #0b2559;
            --primary-main: #1d4ed8;
            --primary-light: #3b82f6;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* JARAK AMAN SAAT MENU DIKLIK AGAR TIDAK TERTUTUP NAVBAR */
        section[id] {
            scroll-margin-top: 74px;
        }

        /* NAVBAR MODERN */
        .navbar {
            background: rgba(11, 37, 89, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 14px 0;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: 1.25rem;
            color: #ffffff !important;
        }

        .nav-link {
            position: relative;
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            transition: all 0.25s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        /* PEMBEDA MENU AKTIF (WARNA BIRU TERANG + GARIS BAWAH) */
        .nav-link.active {
            color: #0dcaf0 !important;
            font-weight: 700;
        }

        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 0;
            height: 3px;
            background-color: #0dcaf0;
            border-radius: 999px;
        }

        .btn-nav-login {
            background: #ffffff;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.25s ease;
        }

        .btn-nav-login:hover {
            background: #e2e8f0;
            color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-nav-register {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.35);
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.25s ease;
        }

        .btn-nav-register:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        /* HERO SECTION DENGAN GAMBAR KAMPUS TRANSPARAN */
        .hero {
            min-height: calc(100vh - 74px);
            background:
                linear-gradient(135deg,
                    rgba(11, 37, 89, 0.88) 0%,
                    rgba(29, 78, 216, 0.72) 55%,
                    rgba(37, 99, 235, 0.55) 100%),
                url("{{ asset('images/kampus-pamekasan.png') }}") center center / cover no-repeat;
            display: flex;
            align-items: center;
            position: relative;
        }

        /* AGAR TIAP BAGIAN TAMPIL 1 LAYAR PENUH DAN RAPI */
       #tentang,
        #fitur {
            min-height: calc(100vh - 74px);
            display: flex;
            align-items: center;
        }

        #alur {
            padding-top: 80px !important;
            padding-bottom: 60px !important;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.32);
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: clamp(2.3rem, 4.5vw, 3.65rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.2);
        }

        .hero h1 span {
            color: #93c5fd;
        }

        .hero p {
            font-size: 1.1rem;
            line-height: 1.75;
            color: rgba(255, 255, 255, 0.92);
            max-width: 610px;
            font-weight: 400;
        }

        .btn-hero-primary {
            background: #ffffff;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 1rem;
            padding: 14px 30px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
            transition: all 0.25s ease;
        }

        .btn-hero-primary:hover {
            background: #f8fafc;
            color: var(--primary-main);
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.28);
        }

        .btn-hero-outline {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            padding: 14px 30px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.5);
            transition: all 0.25s ease;
        }

        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
            border-color: #ffffff;
            transform: translateY(-2px);
        }

        /* SECTION & CARDS */
        .section-eyebrow {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--primary-main);
            margin-bottom: 8px;
            display: block;
        }

        .section-title {
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .about-section {
            background-color: #ffffff;
        }

        .about-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
        }

        .feature-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: #ffffff;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: #bfdbfe;
            box-shadow: 0 16px 32px rgba(29, 78, 216, 0.1);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: var(--primary-main);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }

        .workflow-number {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-main) 100%);
            color: #ffffff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.25rem;
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.25);
        }

        .cta-card {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-main) 100%);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        footer {
            background-color: #081b42;
            color: rgba(255, 255, 255, 0.85);
        }

        @media (min-width: 1200px) {

            .navbar .container,
            .hero .container {
                max-width: 92%;
                padding-left: 24px;
                padding-right: 24px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="#beranda">
                <i class="bi bi-envelope-paper-fill text-info"></i>
                <span>SIMANTAP</span>
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                    <li class="nav-item">
                        <a class="nav-link active" href="#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#alur">Alur Persuratan</a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="{{ url('/login') }}" class="btn btn-nav-login d-inline-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Login</span>
                        </a>
                    </li>

                    @if (Route::has('register'))
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a href="{{ route('register') }}"
                                class="btn btn-nav-register d-inline-flex align-items-center gap-2">
                                <i class="bi bi-person-plus"></i>
                                <span>Register</span>
                            </a>
                        </li>
                    @endif

                </ul>

            </div>
        </div>
    </nav>


    <!-- HERO -->
    <section class="hero text-white" id="beranda">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">

                    <div class="hero-badge">
                        <i class="bi bi-building-check"></i>
                        <span>Politeknik Negeri Malang • PSDKU Pamekasan</span>
                    </div>

                    <h1>
                        SIMANTAP <br>
                        <span>Polinema PSDKU Pamekasan</span>
                    </h1>

                    <p class="mt-3">
                        Sistem Informasi Manajemen Administrasi dan Tata Persuratan berbasis web untuk mengelola
                        pengajuan surat keluar, persetujuan resmi oleh petugas, distribusi surat masuk antar pengguna,
                        hingga riwayat persuratan internal secara terstruktur sesuai hak akses di PSDKU Pamekasan.
                    </p>

                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="{{ url('/login') }}"
                            class="btn btn-hero-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-right fs-5"></i>
                            <span>Masuk Sistem</span>
                        </a>

                        <a href="#tentang" class="btn btn-hero-outline d-inline-flex align-items-center gap-2">
                            <span>Pelajari Lebih Lanjut</span>
                            <i class="bi bi-arrow-down-circle"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- TENTANG -->
    <section class="about-section py-5" id="tentang">
        <div class="container py-4">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <span class="section-eyebrow">Tentang Aplikasi</span>
                    <h2 class="section-title mb-3">
                        Digitalisasi Administrasi Persuratan Kampus
                    </h2>

                    <p class="text-muted lh-lg">
                        Sistem Informasi Manajemen Administrasi dan Tata Persuratan PSDKU Pamekasan merupakan aplikasi
                        berbasis web yang dirancang untuk
                        membantu proses pengelolaan administrasi persuratan secara lebih terstruktur, akurat, dan
                        terdokumentasi.
                    </p>

                    <p class="text-muted lh-lg mb-0">
                        Dengan sistem ini, proses pengajuan surat, verifikasi persetujuan, hingga penyimpanan
                        arsip resmi dapat dilakukan secara digital sehingga memudahkan civitas akademika dalam layanan
                        administrasi.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="p-4 p-md-5 about-box">

                        <div class="d-flex mb-4">
                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Pengelolaan Surat Terstruktur</h5>
                                <p class="text-muted mb-0 small lh-base">
                                    Mengelola pengajuan surat masuk dan surat keluar dengan penomoran otomatis dan
                                    format resmi kampus.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-archive"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Arsip Digital Terpusat</h5>
                                <p class="text-muted mb-0 small lh-base">
                                    Menyimpan dokumen persuratan dalam bentuk digital yang aman dan mudah diakses kapan
                                    saja.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="feature-icon flex-shrink-0 me-3 mb-0">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Riwayat & Pelacakan Status</h5>
                                <p class="text-muted mb-0 small lh-base">
                                    Memudahkan pemantauan status persetujuan dan riwayat surat secara real-time.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- FITUR -->
    <section class="py-5" id="fitur">
        <div class="container py-4">

            <div class="text-center mb-5">
                <span class="section-eyebrow">Layanan Sistem</span>
                <h2 class="section-title">Fitur Utama</h2>
                <p class="text-muted mx-auto" style="max-width: 550px;">
                    Berbagai fitur modern yang tersedia untuk mendukung kelancaran tata kelola persuratan di PSDKU
                    Pamekasan.
                </p>
            </div>

            <div class="row g-4">

                <!-- Surat Masuk -->
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4 text-center">
                        <div class="feature-icon">
                            <i class="bi bi-envelope-arrow-down"></i>
                        </div>
                        <h5 class="fw-bold">Surat Masuk</h5>
                        <p class="text-muted small lh-base mb-0">
                            Mencatat dan mengelola surat yang diterima oleh PSDKU Pamekasan secara rapi.
                        </p>
                    </div>
                </div>

                <!-- Surat Keluar -->
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4 text-center">
                        <div class="feature-icon">
                            <i class="bi bi-envelope-arrow-up"></i>
                        </div>
                        <h5 class="fw-bold">Surat Keluar</h5>
                        <p class="text-muted small lh-base mb-0">
                            Mengelola pengajuan, persetujuan, dan pencetakan PDF surat resmi yang diterbitkan.
                        </p>
                    </div>
                </div>

                <!-- Persetujuan Surat -->
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4 text-center">
                        <div class="feature-icon">
                            <i class="bi bi-clipboard2-check"></i>
                        </div>
                        <h5 class="fw-bold">Persetujuan Surat</h5>
                        <p class="text-muted small lh-base mb-0">
                            Proses verifikasi dan persetujuan surat keluar oleh petugas berwenang sebelum diteruskan ke
                            penerima.
                        </p>
                    </div>
                </div>

                <!-- Arsip -->
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4 text-center">
                        <div class="feature-icon">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                        <h5 class="fw-bold">Arsip Digital</h5>
                        <p class="text-muted small lh-base mb-0">
                            Menyimpan dan mencari dokumen surat resmi dengan lebih praktis dan terorganisir.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- ALUR PERSURATAN -->
    <section class="py-5 bg-white" id="alur">
        <div class="container py-4">

            <div class="text-center mb-5">
                <span class="section-eyebrow">Cara Kerja</span>
                <h2 class="section-title">Alur Persuratan</h2>
                <p class="text-muted mx-auto" style="max-width: 550px;">
                    Tahapan sistematis proses pengelolaan dan persetujuan surat di dalam sistem.
                </p>
            </div>

            <div class="row g-4 text-center">

                <div class="col-md-3">
                    <div class="workflow-number mx-auto mb-3">1</div>
                    <h5 class="fw-bold">Pengajuan Surat</h5>
                    <p class="text-muted small lh-base">
                        Surat diajukan atau dicatat ke dalam sistem lengkap dengan lampiran pendukung.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="workflow-number mx-auto mb-3">2</div>
                    <h5 class="fw-bold">Verifikasi</h5>
                    <p class="text-muted small lh-base">
                        Data dan isi dokumen surat diperiksa oleh pihak berwenang sebelum diproses.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="workflow-number mx-auto mb-3">3</div>
                    <h5 class="fw-bold">Persetujuan</h5>
                    <p class="text-muted small lh-base">
                        Surat disetujui dengan nomor resmi atau diteruskan kepada pihak terkait.
                    </p>
                </div>

                <div class="col-md-3">
                    <div class="workflow-number mx-auto mb-3">4</div>
                    <h5 class="fw-bold">Cetak & Arsip</h5>
                    <p class="text-muted small lh-base">
                        Surat siap dicetak dalam format PDF resmi dan tersimpan otomatis sebagai arsip digital.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="py-5 bg-white">
        <div class="container py-2">
            <div class="cta-card text-center text-white p-4 p-md-5 rounded-4 shadow-lg">
                <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill mb-3 fw-semibold">
                    Mulai Sekarang
                </span>
                <h2 class="fw-bold mb-3">
                    Siap Menggunakan SIMANTAP?
                </h2>
                <p class="mb-4 mx-auto" style="max-width: 600px; color: rgba(255,255,255,0.88); line-height: 1.7;">
                    Masuk ke akun Anda untuk mulai mengajukan surat keluar, memproses persetujuan,
                    memantau surat masuk internal, serta mencetak dokumen resmi PDF di Polinema PSDKU Pamekasan.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ url('/login') }}" class="btn btn-hero-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span>Masuk ke Sistem</span>
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="btn btn-hero-outline d-inline-flex align-items-center gap-2">
                            <i class="bi bi-person-plus"></i>
                            <span>Daftar Akun</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="py-4">
        <div class="container text-center">
            <h6 class="fw-bold text-white mb-1">
                SIMANTAP - Sistem Informasi Manajemen Administrasi dan Tata Persuratan
            </h6>
            <p class="small mb-2" style="color: rgba(255,255,255,0.75);">
                Politeknik Negeri Malang • Program Studi Diluar Kampus Utama Kabupaten Pamekasan
            </p>
            <small style="color: rgba(255,255,255,0.6);">
                &copy; {{ date('Y') }} PSDKU Pamekasan. All Rights Reserved.
            </small>
        </div>
    </footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Penanda Menu Aktif Saat Diklik & Di-scroll -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const navLinks = document.querySelectorAll('.navbar .nav-link[href^="#"]');
            const sections = document.querySelectorAll('section[id]');

            function setActiveLink() {
                let currentId = "beranda";

                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 120;
                    const sectionHeight = section.offsetHeight;
                    if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                        currentId = section.getAttribute("id");
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove("active");
                    if (link.getAttribute("href") === "#" + currentId) {
                        link.classList.add("active");
                    }
                });
            }

            window.addEventListener("scroll", setActiveLink);

            navLinks.forEach(link => {
                link.addEventListener("click", function() {
                    navLinks.forEach(l => l.classList.remove("active"));
                    this.classList.add("active");
                });
            });

            setActiveLink();
        });
    </script>

</body>

</html>
