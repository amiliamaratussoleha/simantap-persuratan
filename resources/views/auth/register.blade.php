<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun | SIMANTAP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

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
                url("{{ asset('images/polinema.jpeg') }}") center center / cover no-repeat;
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
            padding: 36px 28px;
            background: linear-gradient(180deg, #f8fafc 0%, #eff6ff 100%);
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 38px 40px;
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
            margin-bottom: 20px;
            transition: all 0.2s ease;
        }

        .back-home:hover {
            color: #1d4ed8;
            transform: translateX(-2px);
        }

        .login-heading {
            margin-bottom: 24px;
        }

        .login-heading h2 {
            margin: 0 0 6px;
            color: #0f172a;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .login-heading p {
            margin: 0;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.6;
        }

        /* FORM INPUT & IKON */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 15px;
            width: 18px;
            height: 18px;
            color: #94a3b8;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-icon-left svg,
        .btn-eye svg {
            width: 18px !important;
            height: 18px !important;
            display: block;
        }

        .form-input {
            width: 100%;
            height: 46px;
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
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-eye:hover {
            color: #0f172a;
            background: #f1f5f9;
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            margin-top: 8px;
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
            margin-top: 22px;
            padding-top: 18px;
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
            margin-top: 5px;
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
                padding: 28px 22px;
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
                    Sistem Informasi Manajemen Administrasi dan Tata Persuratan berbasis web
                    untuk mengelola pengajuan surat keluar, persetujuan resmi oleh petugas,
                    distribusi surat masuk antar pengguna, hingga riwayat persuratan internal.
                </p>
            </div

            <div class="info-footer">
                &copy; {{ date('Y') }} Politeknik Negeri Malang • PSDKU Pamekasan
            </div>
        </section>

        <!-- PANEL KANAN -->
        <section class="login-area">
            <div class="login-card">

                <a href="{{ url('/') }}" class="back-home">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="login-heading">
                    <h2>Buat Akun Baru</h2>
                    <p>
                        Lengkapi data di bawah ini untuk mendaftarkan akun
                        SIMANTAP.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autofocus autocomplete="name" placeholder="Masukkan nama lengkap" class="form-input">
                        </div>
                        @error('name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="username" placeholder="nama@polinema.ac.id" class="form-input">
                        </div>
                        @error('email')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                placeholder="Minimal 8 karakter" class="form-input">
                            <button type="button" onclick="toggleField('password', 'eye-open-1', 'eye-closed-1')"
                                class="btn-eye" aria-label="Tampilkan atau sembunyikan password">
                                <svg id="eye-open-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed-1" style="display: none;" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon-left">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                autocomplete="new-password" placeholder="Ulangi password" class="form-input">
                            <button type="button"
                                onclick="toggleField('password_confirmation', 'eye-open-2', 'eye-closed-2')"
                                class="btn-eye" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                <svg id="eye-open-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed-2" style="display: none;" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol Daftar -->
                    <button type="submit" class="btn-submit">
                        <span>Daftar Sekarang</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </button>

                    <!-- Link Login -->
                    <div class="register-footer">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Masuk di sini</a>
                    </div>
                </form>

            </div>
        </section>

    </main>

    <script>
        function toggleField(inputId, openId, closedId) {
            const input = document.getElementById(inputId);
            const eyeOpen = document.getElementById(openId);
            const eyeClosed = document.getElementById(closedId);

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }
    </script>
</body>

</html>
