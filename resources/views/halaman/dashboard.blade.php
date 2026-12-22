@extends('layouts.persuratan')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

   @php
        $user = auth()->user();
        $rawRole = $user->role instanceof \BackedEnum ? $user->role->value : ($user->role ?? ($user->level ?? 'admin'));
        $userRole = strtolower((string) $rawRole);
        $isMahasiswa = $userRole === 'mahasiswa';
    @endphp
    
    <style>
        /* HERO BANNER GRADASI + FOTO KAMPUS TRANSPARAN */
        .dashboard-hero {
            position: relative;
            background:
                linear-gradient(
                    135deg,
                    rgba(11, 37, 89, 0.92) 0%,
                    rgba(29, 78, 216, 0.82) 58%,
                    rgba(37, 99, 235, 0.72) 100%
                ),
                url("{{ asset('images/polinema.jpeg') }}") center center / cover no-repeat;
            border-radius: 20px;
            padding: 32px 36px;
            color: #ffffff;
            box-shadow: 0 16px 36px rgba(13, 43, 107, 0.16);
            overflow: hidden;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .hero-date-box {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            padding: 16px 20px;
            text-align: left;
        }

        /* KARTU STATISTIK MODERN */
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            position: relative;
            overflow: hidden;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(29, 78, 216, 0.09);
            border-color: #bfdbfe;
        }

        .kpi-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .kpi-blue {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1d4ed8;
        }

        .kpi-indigo {
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #4338ca;
        }

        .kpi-emerald {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            color: #059669;
        }

        .kpi-amber {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            color: #d97706;
        }

        .kpi-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        /* KARTU KONTEN & AKSI CEPAT */
        .modern-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
        }

        .quick-action-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .quick-action-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
            transform: translateX(4px);
        }

        .qa-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #ffffff;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            flex-shrink: 0;
        }
    </style>

    <!-- 1. HERO BANNER SAMBUTAN -->
    <div class="dashboard-hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="hero-pill mb-3">
                    <i class="bi bi-building-check"></i>
                    <span>Politeknik Negeri Malang • PSDKU Pamekasan</span>
                </div>

                <h3 class="fw-bold mb-2" style="letter-spacing: -0.02em;">
                    Selamat Datang, {{ $user->name ?? 'Pengguna' }}!
                </h3>

                <p class="mb-0" style="color: rgba(255, 255, 255, 0.88); max-width: 620px; line-height: 1.6;">
                    @if ($isMahasiswa)
                        Ajukan permohonan surat akademik, pantau status persetujuan secara real-time, dan unduh surat resmi yang telah disetujui.
                    @else
                        Pantau statistik persuratan, tinjau pengajuan surat masuk dan keluar, serta kelola arsip digital kampus dalam satu sistem terpadu.
                    @endif
                </p>
            </div>

            <div class="col-lg-4">
                <div class="hero-date-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small" style="color: rgba(255,255,255,0.8);">Hak Akses</span>
                        <span class="badge bg-light text-primary fw-bold text-uppercase">
                            {{ $userRole }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small" style="color: rgba(255,255,255,0.8);">Tanggal Hari Ini</span>
                        <span class="fw-semibold small">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KARTU STATISTIK (KPI) BERDASARKAN HAK AKSES -->
    <div class="row g-3 mb-4">

        {{-- Kartu Total Mahasiswa HANYA tampil untuk Non-Mahasiswa (Admin/Pegawai/Dosen) --}}
        @if (!$isMahasiswa)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-muted small fw-semibold">Total Mahasiswa</span>
                            <div class="kpi-value mt-1">{{ $jumlahMahasiswa }}</div>
                        </div>
                        <div class="kpi-icon-box kpi-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="text-decoration-none small fw-semibold text-primary d-inline-flex align-items-center gap-1">
                        <span>Kelola data mahasiswa</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @endif

        {{-- Surat Masuk --}}
        <div class="col-12 col-sm-6 {{ $isMahasiswa ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="kpi-card h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-semibold">Surat Masuk</span>
                        <div class="kpi-value mt-1">{{ $jumlahSuratMasuk }}</div>
                    </div>
                    <div class="kpi-icon-box kpi-indigo">
                        <i class="bi bi-envelope-arrow-down-fill"></i>
                    </div>
                </div>
                <span class="text-muted small">
                    <i class="bi bi-dot text-primary"></i> Total surat diterima
                </span>
            </div>
        </div>

        {{-- Surat Keluar --}}
        <div class="col-12 col-sm-6 {{ $isMahasiswa ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="kpi-card h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-semibold">
                            {{ $isMahasiswa ? 'Pengajuan Surat Saya' : 'Surat Keluar' }}
                        </span>
                        <div class="kpi-value mt-1">{{ $jumlahSuratKeluar }}</div>
                    </div>
                    <div class="kpi-icon-box kpi-emerald">
                        <i class="bi bi-send-check-fill"></i>
                    </div>
                </div>
                <span class="text-muted small">
                    <i class="bi bi-dot text-success"></i>
                    {{ $isMahasiswa ? 'Total surat yang diajukan' : 'Total surat diterbitkan' }}
                </span>
            </div>
        </div>

        {{-- Arsip Digital --}}
        <div class="col-12 col-sm-6 {{ $isMahasiswa ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="kpi-card h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted small fw-semibold">Arsip Digital</span>
                        <div class="kpi-value mt-1">{{ $jumlahArsip }}</div>
                    </div>
                    <div class="kpi-icon-box kpi-amber">
                        <i class="bi bi-archive-fill"></i>
                    </div>
                </div>
                <span class="text-muted small">
                    <i class="bi bi-dot text-warning"></i> Dokumen selesai & tersimpan
                </span>
            </div>
        </div>

    </div>

    <!-- 3. AREA ANALITIK & AKSI CEPAT -->
    <div class="row g-3">

        {{-- Kolom Kiri: Grafik Ringkasan Persuratan (Untuk Admin/Pegawai) atau Panduan Pengajuan (Untuk Mahasiswa) --}}
        <div class="col-lg-7">
            @if (!$isMahasiswa)
                <div class="modern-panel h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Statistik Administrasi Persuratan</h5>
                            <p class="text-muted small mb-0">Perbandingan volume surat masuk, surat keluar, dan arsip digital</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            Tahun {{ date('Y') }}
                        </span>
                    </div>

                    <div style="position: relative; height: 270px; width: 100%;">
                        <canvas id="persuratanChart"></canvas>
                    </div>
                </div>
            @else
                <div class="modern-panel h-100">
                    <h5 class="fw-bold mb-1">Alur Layanan Surat Mahasiswa</h5>
                    <p class="text-muted small mb-4">Ikuti 3 langkah mudah berikut untuk mengajukan surat resmi kampus</p>

                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-3 bg-light border d-flex gap-3 align-items-start">
                            <span class="badge bg-primary rounded-circle p-2 px-3 fs-6">1</span>
                            <div>
                                <h6 class="fw-bold mb-1">Buat Pengajuan Surat Keluar</h6>
                                <p class="text-muted small mb-0">Isi tujuan surat, perihal, dan isi permohonan melalui menu <strong>Surat Keluar</strong>.</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 bg-light border d-flex gap-3 align-items-start">
                            <span class="badge bg-primary rounded-circle p-2 px-3 fs-6">2</span>
                            <div>
                                <h6 class="fw-bold mb-1">Proses Verifikasi & Persetujuan</h6>
                                <p class="text-muted small mb-0">Admin/Pimpinan akan memeriksa surat Anda. Pantau statusnya di menu <strong>Riwayat Keluar</strong>.</p>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 bg-light border d-flex gap-3 align-items-start">
                            <span class="badge bg-success rounded-circle p-2 px-3 fs-6">3</span>
                            <div>
                                <h6 class="fw-bold mb-1">Cetak PDF Surat Resmi</h6>
                                <p class="text-muted small mb-0">Setelah berstatus <strong>Disetujui</strong>, surat lengkap dengan kop & tanda tangan siap diunduh dalam format PDF.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Aksi Cepat (Quick Actions) --}}
        <div class="col-lg-5">
            <div class="modern-panel h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold mb-1">Aksi Cepat</h5>
                    <p class="text-muted small mb-4">Pintasan menu utama sesuai hak akses Anda</p>

                    <div class="d-flex flex-column gap-2">
                        @if (Route::has('surat-keluar.index'))
                            <a href="{{ route('surat-keluar.index') }}" class="quick-action-btn">
                                <div class="qa-icon">
                                    <i class="bi bi-plus-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">
                                        {{ $isMahasiswa ? 'Ajukan Surat Baru' : 'Kelola Surat Keluar' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 12px;">
                                        {{ $isMahasiswa ? 'Buat permohonan surat resmi baru' : 'Buat dan terbitkan surat keluar' }}
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if (Route::has('riwayat-keluar.index'))
                            <a href="{{ route('riwayat-keluar.index') }}" class="quick-action-btn">
                                <div class="qa-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Riwayat & Status Surat</div>
                                    <div class="text-muted" style="font-size: 12px;">
                                        Cek status persetujuan & cetak PDF
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if (!$isMahasiswa && Route::has('persetujuan-surat.index'))
                            <a href="{{ route('persetujuan-surat.index') }}" class="quick-action-btn">
                                <div class="qa-icon">
                                    <i class="bi bi-check2-square"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Persetujuan Surat</div>
                                    <div class="text-muted" style="font-size: 12px;">
                                        Tinjau dan setujui pengajuan surat masuk
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if (!$isMahasiswa && Route::has('mahasiswa.index'))
                            <a href="{{ route('mahasiswa.index') }}" class="quick-action-btn">
                                <div class="qa-icon">
                                    <i class="bi bi-person-lines-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Database Mahasiswa</div>
                                    <div class="text-muted" style="font-size: 12px;">
                                        Lihat dan kelola data mahasiswa aktif
                                    </div>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Status Sesi</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">
                        <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i> Aktif ({{ $user->email ?? '-' }})
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- Script Chart.js untuk Grafik Statistik (Hanya dimuat untuk Non-Mahasiswa) --}}
    @if (!$isMahasiswa)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('persuratanChart');
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Surat Masuk', 'Surat Keluar', 'Arsip Digital'],
                        datasets: [{
                            label: 'Jumlah Dokumen',
                            data: [
                                {{ (int) $jumlahSuratMasuk }},
                                {{ (int) $jumlahSuratKeluar }},
                                {{ (int) $jumlahArsip }}
                            ],
                            backgroundColor: [
                                'rgba(67, 56, 202, 0.85)',
                                'rgba(16, 185, 129, 0.85)',
                                'rgba(245, 158, 11, 0.85)'
                            ],
                            borderColor: [
                                'rgb(67, 56, 202)',
                                'rgb(16, 185, 129)',
                                'rgb(245, 158, 11)'
                            ],
                            borderWidth: 1.5,
                            borderRadius: 10,
                            barThickness: 54
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    color: '#64748b'
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#1e293b',
                                    font: {
                                        weight: '600'
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif

@endsection