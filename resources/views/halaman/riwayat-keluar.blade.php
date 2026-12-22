@extends('layouts.persuratan')

@section('title', 'Riwayat Surat Keluar')
@section('page-heading', 'Riwayat Surat Keluar')
@section('page-subheading', 'Pantau status verifikasi petugas, pengiriman, dan tanda terima baca surat keluar Anda')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $totalKeluar = $surat->count();
        $totalDisetujui = $surat->where('status_persetujuan', 'disetujui')->count();
        $totalMenunggu = $surat->whereNotIn('status_persetujuan', ['disetujui', 'ditolak'])->count();
        $totalDitolak = $surat->where('status_persetujuan', 'ditolak')->count();
    @endphp

    {{-- 1. Ringkasan Statistik Surat Keluar --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 48px; height: 48px; background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-send-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.83rem;">Total Pengajuan</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalKeluar }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 48px; height: 48px; background: #f0fdf4; color: #16a34a;">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.83rem;">Disetujui & Terkirim</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalDisetujui }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 48px; height: 48px; background: #fffbeb; color: #d97706;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.83rem;">Menunggu Verifikasi</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalMenunggu }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 48px; height: 48px; background: #fef2f2; color: #dc2626;">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.83rem;">Ditolak</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalDitolak }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Utama Tabel Riwayat Surat Keluar --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        {{-- Toolbar Pencarian, Filter & Tombol Buat Surat --}}
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                {{-- Kiri: Search & Filter Persetujuan --}}
                <div class="col-lg-7 d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 310px;">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchRiwayatKeluar" class="form-control bg-light border-start-0 ps-0"
                            placeholder="Cari perihal atau nama penerima...">
                    </div>

                    <select id="filterPersetujuan" class="form-select bg-light" style="max-width: 195px;">
                        <option value="">Semua Status</option>
                        <option value="Disetujui">Disetujui</option>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>

                {{-- Kanan: Tombol Buat Surat Baru --}}
                <div class="col-lg-5 d-flex justify-content-lg-end">
                    <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary px-3 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Buat Surat Keluar
                    </a>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat Pengiriman --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayatKeluar">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-secondary" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-4 py-3" style="width: 55px;">No</th>
                            <th class="py-3">Perihal & Waktu Pengajuan</th>
                            <th class="py-3">Penerima & Status Baca</th>
                            <th class="py-3">Verifikasi & Pengiriman</th>
                            <th class="pe-4 py-3 text-end" style="width: 175px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody style="font-size: 0.93rem;">
                        @forelse ($surat as $item)
                            @php
                                $statusFilterText = $item->status_persetujuan === 'disetujui'
                                    ? 'Disetujui'
                                    : ($item->status_persetujuan === 'ditolak' ? 'Ditolak' : 'Menunggu');
                            @endphp
                            <tr class="baris-riwayat-keluar" data-persetujuan="{{ $statusFilterText }}">
                                <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                {{-- Perihal & Tanggal Pengajuan --}}
                                <td class="py-3" style="max-width: 290px;">
                                    <div class="fw-semibold text-dark mb-1" style="font-size: 0.96rem;">
                                        {{ $item->perihal }}
                                    </div>

                                    <div class="text-muted" style="font-size: 0.82rem;">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Diajukan: {{ $item->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </div>

                                    @if ($item->status_persetujuan === 'ditolak' && $item->catatan_persetujuan)
                                        <div class="mt-2 px-2.5 py-1.5 rounded-2 small"
                                            style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">
                                            <i class="bi bi-info-circle-fill me-1"></i>
                                            <strong>Alasan Ditolak:</strong> {{ $item->catatan_persetujuan }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Gabungan Penerima & Status Baca per Penerima --}}
                                <td class="py-3">
                                    <div class="d-flex flex-column gap-2">
                                        @forelse ($item->kepada as $penerima)
                                            <div class="d-flex align-items-center justify-content-between gap-2 bg-light border rounded-2 px-2.5 py-1.5"
                                                style="max-width: 310px;">
                                                <div class="overflow-hidden">
                                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 0.85rem;">
                                                        {{ $penerima->penerima->name ?? 'Penerima' }}
                                                    </div>
                                                    <div class="text-muted text-truncate" style="font-size: 0.76rem;">
                                                        {{ $penerima->penerima->email ?? '-' }}
                                                    </div>
                                                </div>

                                                <div class="text-end flex-shrink-0">
                                                    @if ($penerima->sudah_dibaca)
                                                        <span class="badge rounded-pill px-2 py-1 fw-medium"
                                                            style="background: #dcfce7; color: #15803d; font-size: 0.72rem;"
                                                            title="Dibaca pada {{ $penerima->dibaca_pada ? \Carbon\Carbon::parse($penerima->dibaca_pada)->translatedFormat('d M Y, H:i') : '-' }}">
                                                            <i class="bi bi-check2-all"></i> Dibaca
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill px-2 py-1 fw-medium"
                                                            style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; font-size: 0.72rem;">
                                                            <i class="bi bi-clock"></i> Belum
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                            <span class="text-muted small">Tidak ada penerima</span>
                                        @endforelse
                                    </div>
                                </td>

                                {{-- Gabungan Status Persetujuan & Status Pengiriman --}}
                                <td>
                                    <div class="d-flex flex-column align-items-start gap-1">
                                        {{-- Badge Persetujuan --}}
                                        @if ($item->status_persetujuan === 'disetujui')
                                            <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                                style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 0.8rem;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Disetujui
                                            </span>
                                        @elseif ($item->status_persetujuan === 'ditolak')
                                            <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                                style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-size: 0.8rem;">
                                                <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-1.5 fw-semibold"
                                                style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-size: 0.8rem;">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi
                                            </span>
                                        @endif

                                        {{-- Info Pengiriman & Waktu Diproses --}}
                                        <div class="d-flex align-items-center gap-2 mt-1" style="font-size: 0.78rem;">
                                            @if ($item->status === 'terkirim')
                                                <span class="text-success fw-medium">
                                                    <i class="bi bi-send-check me-1"></i>Terkirim
                                                </span>
                                            @elseif ($item->status === 'gagal')
                                                <span class="text-danger fw-medium">
                                                    <i class="bi bi-exclamation-circle me-1"></i>Gagal Kirim
                                                </span>
                                            @else
                                                <span class="text-muted">
                                                    <i class="bi bi-file-earmark me-1"></i>Draft
                                                </span>
                                            @endif

                                            @if ($item->tanggal_diproses)
                                                <span class="text-muted">• {{ \Carbon\Carbon::parse($item->tanggal_diproses)->translatedFormat('d M Y') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Tombol Aksi Ringkas Soft-Badge --}}
                                <td class="pe-4 text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1.5">
                                        <a href="{{ route('riwayat-keluar.detail', $item->id) }}"
                                            class="btn btn-sm px-2.5 py-1.5 fw-medium"
                                            style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;"
                                            title="Lihat Detail Surat">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if ($item->status_persetujuan === 'disetujui')
                                            <a href="{{ route('surat.cetak-pdf', $item->id) }}" target="_blank"
                                                class="btn btn-sm px-2.5 py-1.5 fw-medium"
                                                style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;"
                                                title="Unduh / Cetak PDF Resmi">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        @endif

                                        <form action="{{ route('riwayat-keluar.destroy', $item->id) }}" method="POST"
                                            class="m-0 form-hapus-surat-keluar"
                                            data-perihal="{{ $item->perihal }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm px-2.5 py-1.5 fw-medium"
                                                style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                                title="Hapus Surat">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-send-x fs-1 d-block mb-2 opacity-25"></i>
                                    <div class="fw-semibold">Belum ada riwayat surat keluar</div>
                                    <small>Klik tombol "+ Buat Surat Keluar" untuk mulai mengajukan surat baru.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Konfirmasi Hapus Surat Keluar dengan SweetAlert2
        document.querySelectorAll('.form-hapus-surat-keluar').forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const perihalSurat = this.getAttribute('data-perihal') || 'Surat ini';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Riwayat Surat?',
                        html: `Surat dengan perihal <strong>"${perihalSurat}"</strong> beserta berkas lampirannya akan dihapus secara permanen!`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-4 shadow'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else if (confirm(`Yakin ingin menghapus surat "${perihalSurat}"? Data dan lampiran akan terhapus permanen.`)) {
                    form.submit();
                }
            });
        });

        // Pencarian & Filter Status Persetujuan
        const searchInput = document.getElementById('searchRiwayatKeluar');
        const filterPersetujuan = document.getElementById('filterPersetujuan');
        const rows = document.querySelectorAll('.baris-riwayat-keluar');

        function filterTabel() {
            const keyword = searchInput.value.toLowerCase();
            const status = filterPersetujuan.value;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const rowStatus = row.getAttribute('data-persetujuan');
                const cocokText = text.includes(keyword);
                const cocokStatus = status === '' || rowStatus === status;

                row.style.display = (cocokText && cocokStatus) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', filterTabel);
        filterPersetujuan?.addEventListener('change', filterTabel);
    });
</script>
@endsection