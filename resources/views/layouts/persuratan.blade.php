<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SIMANTAP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Inter (Formal & Akademik) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f7fb;
            color: #1e293b;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .form-control,
        .form-select {
            font-size: 0.9rem;
            border-color: #cbd5e1;
            border-radius: 8px;
            padding: 0.55rem 0.85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 255px;
            min-height: 100vh;
            padding: 24px 16px;
            background: linear-gradient(180deg, #0f294a 0%, #0b1f3a 100%);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            border-radius: 12px;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            flex-shrink: 0;
        }

        .brand h6 {
            margin: 0;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .brand small {
            color: #bfdbfe;
            font-size: 11px;
        }

        .menu-label {
            margin: 22px 10px 8px;
            color: #93c5fd;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 4px;
            color: #dbeafe;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar .nav-link i {
            font-size: 17px;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.18) !important;
            color: #fca5a5 !important;
        }

        .main-content {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 30px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .page-content {
            padding: 28px 30px;
        }

        .stat-card,
        .content-card {
            padding: 22px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 12px;
            font-size: 22px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 76px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding-inline: 0;
            }

            .brand-text,
            .menu-label,
            .nav-text {
                display: none;
            }

            .sidebar .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main-content {
                margin-left: 76px;
            }

            .topbar {
                padding: 15px;
            }

            .page-content {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    @includeIf('partials.sidebar')

    <div class="main-content">

        <header class="topbar">
            <div>
                <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; font-size: 1.35rem;">
                    @yield('page-heading', 'Dashboard')
                </h4>
                <small class="text-secondary" style="font-size: 0.85rem;">
                    @yield('page-subheading', 'Sistem Informasi Manajemen Administrasi dan Tata Persuratan')
                </small>
            </div>

            @php
                $rawRole = auth()->user()->role->value ?? (auth()->user()->role ?? 'Pengguna');
            @endphp

            <div class="d-flex align-items-center gap-3">
                @php
                    // Ambil semua user terdaftar untuk pilihan pindah akun
                    $daftarAkun = \App\Models\User::orderBy('name')->get();
                @endphp

                <div class="dropdown">
                    <button class="btn border-0 bg-transparent d-flex align-items-center gap-3 dropdown-toggle p-0"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="text-end">
                            <div class="small fw-bold text-dark">
                                {{ auth()->user()->name ?? 'Pengguna' }}
                            </div>
                            <span class="badge bg-primary-subtle text-primary text-capitalize" style="font-size: 11px;">
                                {{ $rawRole }}
                            </span>
                        </div>
                        <i class="bi bi-person-circle fs-2 text-primary"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 p-0 overflow-hidden"
                        style="min-width: 240px;">
                        {{-- Header tetap diam di atas --}}
                        <li class="px-3 py-2 border-bottom bg-white">
                            <div class="small fw-bold text-dark">Ganti Akun Cepat</div>
                            <div class="text-muted" style="font-size: 11px;">Pilih akun untuk beralih sesi</div>
                        </li>

                        {{-- Daftar akun yang bisa di-scroll (tampil sekitar 3 akun) --}}
                        <div style="max-height: 180px; overflow-y: auto;">
                            @foreach ($daftarAkun as $akun)
                                @php
                                    $roleAkun =
                                        $akun->role instanceof \BackedEnum ? $akun->role->value : $akun->role ?? 'user';
                                    $isAktif = $akun->id === auth()->id();
                                @endphp
                                <li>
                                    <form action="{{ route('switch.akun') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $akun->id }}">
                                        <button type="submit"
                                            class="dropdown-item d-flex justify-content-between align-items-center py-2 {{ $isAktif ? 'active' : '' }}"
                                            {{ $isAktif ? 'disabled' : '' }}>
                                            <div>
                                                <div class="small fw-semibold">{{ $akun->name }}</div>
                                                <div class="text-capitalize {{ $isAktif ? 'text-white-50' : 'text-muted' }}"
                                                    style="font-size: 11px;">
                                                    {{ $roleAkun }}
                                                </div>
                                            </div>
                                            @if ($isAktif)
                                                <i class="bi bi-check-circle-fill"></i>
                                            @endif
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </div>
                    </ul>
                </div>
        </header>

        <main class="page-content">
            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
