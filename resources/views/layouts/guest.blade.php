<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @if (request()->routeIs('register'))
            Daftar Akun | SIMANTAP
        @elseif (request()->routeIs('password.request'))
            Lupa Password | SIMANTAP
        @else
            Login | SIMANTAP
        @endif
    </title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons (untuk ikon yang tajam & proporsional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* PANEL KIRI: FOTO KAMPUS TRANSPARAN + OVERLAY BIRU */
        .login-info {
            width: 50%;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            background:
                linear-gradient(155deg,
                    rgba(11, 37, 89, 0.88) 0%,
                    rgba(29, 78, 216, 0.72) 55%,
                    rgba(15, 23, 42, 0.78) 100%),
                url("{{ asset('images/kampus-pamekasan.png') }}") center center / cover no-repeat;
            position: relative;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            background: #ffffff;
            padding: 5px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .campus-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .campus-subtitle {
            margin-top: 2px;
            font-size: 13px;
            font-weight: 500;
            color: #dbeafe;
        }

        .info-content {
            max-width: 490px;
            margin: 36px 0;
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 15px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 999px;
            font-size: 11px;
            letter-spacing: 1.4px;
            font-weight: 700;
            color: #e0f2fe;
        }

        .info-content h1 {
            font-size: clamp(34px, 3.8vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin: 20px 0 16px;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.25);
        }

        .info-content h1 span {
            color: #93c5fd;
        }

        .info-content p {
            font-size: 15.5px;
            line-height: 1.75;
            color: rgba(255, 255, 255, 0.92);
            margin: 0;
        }

        .info-footer {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.85);
        }

        /* PANEL KANAN: AREA FORM */
        .login-area {
            width: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 28px;
            background: linear-gradient(180deg, #f8fafc 0%, #eff6ff 100%);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 42px 40px;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 24px;
            transition: all 0.2s ease;
        }

        .back-home:hover {
            color: #1d4ed8;
            transform: translateX(-2px);
        }

        .login-heading {
            margin-bottom: 28px;
        }

        .login-heading h2 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .login-heading p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        /* STYLING FORM INPUT & TOMBOL (PRESISI TANPA TABRAKAN) */
        .form-group {
            margin-bottom: 20px;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .forgot-link {
            font-size: 12.5px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            font-size: 17px;
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 44px 0 44px;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn-eye {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #64748b;
            font-size: 17px;
            cursor: pointer;
            padding: 4px 6px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: color 0.2s ease;
        }

        .btn-eye:hover {
            color: #0f172a;
            background: #f1f5f9;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 24px;
        }

        .remember-checkbox {
            width: 17px;
            height: 17px;
            accent-color: #1d4ed8;
            cursor: pointer;
        }

        .remember-label {
            font-size: 13.5px;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .btn-submit {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(29, 78, 216, 0.28);
            transition: all 0.25s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(29, 78, 216, 0.36);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .register-footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 13.5px;
            color: #64748b;
        }

        .register-footer a {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .error-text {
            color: #dc2626;
            font-size: 12.5px;
            font-weight: 500;
            margin-top: 6px;
        }

        .status-alert {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .login-page {
                flex-direction: column;
            }

            .login-info,
            .login-area {
                width: 100%;
            }

            .login-info {
                padding: 28px 24px;
            }

            .info-content {
                margin: 24px 0 12px;
            }

            .info-content h1 {
                font-size: 28px;
            }

            .info-footer {
                display: none;
            }

            .login-area {
                padding: 28px 16px;
            }

            .login-card {
                padding: 30px 24px;
                border-radius: 18px;
            }
        }
    </style>
</head>

<body>
    <main class="login-page">
        <!-- PANEL KIRI -->
        <section class="login-info">
            <div class="brand-header">
                <i class="bi bi-envelope-paper-fill" style="color: #0dcaf0; font-size: 2.2rem;"></i>
                <div>
                    <div class="campus-name">SIMANTAP</div>
                    <div class="campus-subtitle">Polinema PSDKU Pamekasan</div>
                </div>
            </div>

            <div class="info-content">
                <div class="info-badge">POLITEKNIK NEGERI MALANG • PSDKU PAMEKASAN</div>

                <h1>SIMANTAP<br><span>Persuratan Digital</span></h1>

                <p>
                    Sistem Informasi Manajemen Administrasi dan Tata Persuratan untuk
                    pengelolaan surat masuk, surat keluar, persetujuan resmi, dan arsip
                    digital secara cepat dan terstruktur.
                </p>
            </div>

            <div class="info-footer">
                &copy; {{ date('Y') }} Politeknik Negeri Malang • PSDKU Pamekasan
            </div>
        </section>

        <!-- PANEL KANAN -->
        <section class="login-area">
            <div class="login-card">

                <a href="{{ url('/') }}" class="back-home">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="login-heading">
                    @if (request()->routeIs('password.request'))
                        <h2>Lupa Password?</h2>
                        <p>
                            Masukkan alamat email yang terdaftar untuk menerima
                            tautan pengaturan ulang password.
                        </p>
                    @elseif (request()->routeIs('password.reset'))
                        <h2>Buat Password Baru</h2>
                        <p>
                            Silakan buat password baru untuk masuk kembali ke
                            SIMANTAP.
                        </p>
                    @elseif (request()->routeIs('register'))
                        <h2>Buat Akun Baru</h2>
                        <p>
                            Lengkapi data di bawah ini untuk mendaftarkan akun
                            SIMANTAP.
                        </p>
                    @else
                        <h2>Selamat datang!</h2>
                        <p>
                            Silakan masuk menggunakan akun yang telah terdaftar
                            untuk melanjutkan.
                        </p>
                    @endif
                </div>

                {{ $slot }}

            </div>
        </section>

    </main>
</body>

</html>
