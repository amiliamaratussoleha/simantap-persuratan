<style>
    .sidebar {
        width: 265px;
        min-height: 100vh;
        background: linear-gradient(180deg, #0b2447 0%, #0f2e5a 60%, #13396e 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        padding: 1.25rem 0.9rem;
        box-shadow: 4px 0 20px rgba(11, 36, 71, 0.12);
        transition: all 0.25s ease;
        z-index: 1030;
    }

    /* Brand Header */
    .sidebar .brand {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.65rem 0.75rem;
        margin-bottom: 1.25rem;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
    }

    .sidebar .brand-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
    }

    .sidebar .brand-text h6 {
        font-weight: 700;
        font-size: 0.98rem;
        letter-spacing: 0.01em;
        color: #ffffff;
    }

    .sidebar .brand-text small {
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.25;
    }

    /* Label Kategori Menu */
    .sidebar .menu-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.48);
        padding: 0.85rem 0.85rem 0.35rem;
    }

    /* Item Navigasi */
    .sidebar .nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: rgba(255, 255, 255, 0.8);
        padding: 0.62rem 0.85rem;
        margin-bottom: 0.2rem;
        border-radius: 10px;
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
    }

    .sidebar .nav-link-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .sidebar .nav-link i {
        font-size: 1.05rem;
        width: 20px;
        text-align: center;
        color: rgba(255, 255, 255, 0.65);
        transition: color 0.2s ease;
    }

    .sidebar .nav-link:hover {
        background: rgba(255, 255, 255, 0.09);
        color: #ffffff;
        transform: translateX(2px);
    }

    .sidebar .nav-link:hover i {
        color: #93c5fd;
    }

    /* Menu Aktif */
    .sidebar .nav-link.active {
        background: linear-gradient(90deg, rgba(59, 130, 246, 0.28) 0%, rgba(37, 99, 235, 0.14) 100%);
        color: #ffffff;
        font-weight: 600;
        box-shadow: inset 3px 0 0 #60a5fa;
    }

    .sidebar .nav-link.active i {
        color: #60a5fa;
    }

    /* Tombol Logout */
    .sidebar .btn-logout {
        color: #fca5a5 !important;
        transition: all 0.2s ease;
    }

    .sidebar .btn-logout i {
        color: #f87171 !important;
    }

    .sidebar .btn-logout:hover {
        background: rgba(239, 68, 68, 0.15) !important;
        color: #fecaca !important;
        transform: translateX(2px);
    }

    /* Footer Sidebar */
    .sidebar-footer {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>

@php
    $userAuth = auth()->user();
    $roleUser = $userAuth ? ($userAuth->role->value ?? $userAuth->role) : null;

    // Hitung jumlah surat masuk yang belum dibaca oleh user saat ini
    $jumlahBelumDibaca = $userAuth
        ? \App\Models\SuratKeluarKepada::where('users_id', $userAuth->id)
            ->where('sudah_dibaca', false)
            ->whereHas('surat', fn($q) => $q->where('status_persetujuan', 'disetujui'))
            ->count()
        : 0;

    // Hitung jumlah surat pending khusus jika user adalah petugas
    $jumlahPendingPersetujuan = ($roleUser === 'petugas')
        ? \App\Models\SuratKeluar::where('status_persetujuan', 'pending')->count()
        : 0;
@endphp

<aside class="sidebar">

    {{-- Header Identitas Sistem --}}
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-envelope-paper-fill"></i>
        </div>

        <div class="brand-text">
            <h6 class="mb-0">SIMANTAP</h6>
            <small class="d-block">Polinema</small>
            <small class="d-block text-info fw-semibold" style="font-size: 0.7rem;">PSDKU Pamekasan</small>
        </div>
    </div>

    {{-- Grup 1: Menu Utama --}}
    <div class="menu-label">MENU UTAMA</div>

    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-link-content">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="nav-text">Dashboard</span>
            </span>
        </a>

        @can('kelolaAdmin')
            <div class="menu-label">MASTER DATA</div>

            <a href="{{ route('mahasiswa.index') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                <span class="nav-link-content">
                    <i class="bi bi-people-fill"></i>
                    <span class="nav-text">Mahasiswa</span>
                </span>
            </a>

            <a href="{{ route('jabatan.index') }}"
                class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">
                <span class="nav-link-content">
                    <i class="bi bi-briefcase-fill"></i>
                    <span class="nav-text">Jabatan</span>
                </span>
            </a>

            <a href="{{ route('pegawai.index') }}"
                class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                <span class="nav-link-content">
                    <i class="bi bi-person-badge-fill"></i>
                    <span class="nav-text">Pegawai</span>
                </span>
            </a>
        @endcan

        {{-- Grup 2: Layanan Persuratan --}}
        <div class="menu-label">PERSURATAN</div>

        <a href="{{ route('surat-masuk.index') }}"
            class="nav-link {{ request()->routeIs('surat-masuk.*') || request()->routeIs('surat.baca') ? 'active' : '' }}">
            <span class="nav-link-content">
                <i class="bi bi-envelope-arrow-down-fill"></i>
                <span class="nav-text">Surat Masuk</span>
            </span>
            @if ($jumlahBelumDibaca > 0)
                <span class="badge rounded-pill bg-primary px-2 py-0.5" style="font-size: 0.72rem;">
                    {{ $jumlahBelumDibaca }}
                </span>
            @endif
        </a>

        <a href="{{ route('surat-keluar.create') }}"
            class="nav-link {{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}">
            <span class="nav-link-content">
                <i class="bi bi-envelope-plus-fill"></i>
                <span class="nav-text">Buat Surat Keluar</span>
            </span>
        </a>

        <a href="{{ route('riwayat-keluar.index') }}"
            class="nav-link {{ request()->routeIs('riwayat-keluar.*') ? 'active' : '' }}">
            <span class="nav-link-content">
                <i class="bi bi-clock-history"></i>
                <span class="nav-text">Riwayat Keluar</span>
            </span>
        </a>

        @auth
            @if ($roleUser === 'petugas')
                <a href="{{ route('persetujuan-surat.index') }}"
                    class="nav-link {{ request()->routeIs('persetujuan-surat.*') ? 'active' : '' }}">
                    <span class="nav-link-content">
                        <i class="bi bi-clipboard2-check-fill"></i>
                        <span class="nav-text">Persetujuan Surat</span>
                    </span>
                    @if ($jumlahPendingPersetujuan > 0)
                        <span class="badge rounded-pill bg-warning text-dark fw-bold px-2 py-0.5" style="font-size: 0.72rem;">
                            {{ $jumlahPendingPersetujuan }}
                        </span>
                    @endif
                </a>
            @endif
        @endauth
    </nav>

    {{-- Grup 3: Akun & Keluar --}}
    <div class="menu-label">AKUN</div>

    <nav class="nav flex-column">
        <form id="formLogoutSidebar" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="button" onclick="konfirmasiLogout()"
                class="nav-link btn-logout border-0 bg-transparent w-100 text-start">
                <span class="nav-link-content">
                    <i class="bi bi-box-arrow-left"></i>
                    <span class="nav-text">Logout</span>
                </span>
            </button>
        </form>
    </nav>

    {{-- Footer Copyright --}}
    {{-- Footer Copyright --}}
    <div class="sidebar-footer px-2">
        <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.72rem; line-height: 1.35;">
            <i class="bi bi-shield-lock text-info fs-6"></i>
            <div>
                <div class="text-white-50 fw-medium">SIMANTAP</div>
                <div>&copy; {{ date('Y') }} PSDKU Pamekasan</div>
            </div>
        </div>
    </div>

</aside>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiLogout() {
        Swal.fire({
            title: 'Keluar dari Sistem?',
            text: 'Sesi Anda saat ini akan diakhiri dan Anda harus login kembali untuk mengakses portal.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="bi bi-box-arrow-left me-1"></i> Ya, Logout',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-4 shadow'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formLogoutSidebar').submit();
            }
        });
    }
</script>