@extends('layouts.persuratan')

@section('title', 'Surat Masuk')
@section('page-heading', 'Surat Masuk')
@section('page-subheading', 'Daftar surat yang ditujukan kepada Anda dan telah disetujui oleh petugas persuratan')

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
        $totalSurat = $suratMasuk->count();
        $belumDibaca = $suratMasuk->where('sudah_dibaca', false)->count();
        $sudahDibaca = $suratMasuk->where('sudah_dibaca', true)->count();
    @endphp

    {{-- 1. Ringkasan Statistik Surat Masuk --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-inboxes-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Total Surat Masuk</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalSurat }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #fffbeb; color: #d97706;">
                        <i class="bi bi-envelope-exclamation-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Belum Dibaca</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $belumDibaca }} <span class="fs-6 fw-normal text-muted">Surat Baru</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #f0fdf4; color: #16a34a;">
                        <i class="bi bi-envelope-check-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Sudah Dibaca</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $sudahDibaca }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Utama Kotak Masuk --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        {{-- Toolbar Pencarian & Filter Status --}}
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-lg-8 d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 320px;">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchSuratMasuk" class="form-control bg-light border-start-0 ps-0"
                            placeholder="Cari perihal atau nama pengirim...">
                    </div>

                    <select id="filterStatusBaca" class="form-select bg-light" style="max-width: 200px;">
                        <option value="">Semua Status Baca</option>
                        <option value="Belum Dibaca">Belum Dibaca</option>
                        <option value="Sudah Dibaca">Sudah Dibaca</option>
                    </select>
                </div>

                <div class="col-lg-4 d-flex justify-content-lg-end">
                    <span class="badge bg-light text-secondary border px-3 py-2 fw-medium" style="font-size: 0.82rem;">
                        <i class="bi bi-shield-check text-primary me-1"></i> Terverifikasi Petugas
                    </span>
                </div>
            </div>
        </div>

        {{-- Tabel Surat Masuk --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSuratMasuk">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-secondary" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-4 py-3" style="width: 55px;">No</th>
                            <th class="py-3">Perihal Surat</th>
                            <th class="py-3">Pengirim</th>
                            <th class="py-3">Tanggal Masuk</th>
                            <th class="py-3">Status Baca</th>
                            <th class="pe-4 py-3 text-end" style="width: 190px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody style="font-size: 0.94rem;">
                        @forelse ($suratMasuk as $item)
                            @php
                                $statusText = $item->sudah_dibaca ? 'Sudah Dibaca' : 'Belum Dibaca';
                                $namaPengirim = $item->surat->pengirim->name ?? '-';
                                $tanggalMasuk = $item->surat->tanggal_diproses
                                    ? \Carbon\Carbon::parse($item->surat->tanggal_diproses)->translatedFormat('d M Y, H:i')
                                    : ($item->created_at?->translatedFormat('d M Y, H:i') ?? '-');
                            @endphp
                            <tr class="baris-surat-masuk {{ !$item->sudah_dibaca ? 'bg-primary bg-opacity-10' : '' }}"
                                style="{{ !$item->sudah_dibaca ? '--bs-bg-opacity: .03;' : '' }}"
                                data-status="{{ $statusText }}">
                                <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                {{-- Perihal Surat --}}
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        @if (!$item->sudah_dibaca)
                                            <span class="rounded-circle bg-primary flex-shrink-0" style="width: 8px; height: 8px;" title="Surat Baru"></span>
                                        @endif
                                        <span class="{{ !$item->sudah_dibaca ? 'fw-bold text-dark' : 'fw-semibold text-dark' }}" style="font-size: 0.96rem;">
                                            {{ $item->surat->perihal ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Pengirim --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                            style="width: 36px; height: 36px; background: #e2e8f0; color: #334155; font-size: 13px;">
                                            {{ strtoupper(substr($namaPengirim, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark lh-sm">{{ $namaPengirim }}</div>
                                            <small class="text-muted" style="font-size: 0.8rem;">
                                                {{ $item->surat->pengirim->email ?? '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Tanggal Masuk --}}
                                <td>
                                    <div class="text-dark fw-medium" style="font-size: 0.88rem;">
                                        <i class="bi bi-calendar3 text-muted me-1"></i>{{ $tanggalMasuk }}
                                    </div>
                                </td>

                                {{-- Status Baca --}}
                                <td>
                                    @if ($item->sudah_dibaca)
                                        <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                            style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 0.8rem;">
                                            <i class="bi bi-check2-all me-1"></i> Sudah Dibaca
                                        </span>
                                        <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                            {{ $item->dibaca_pada ? \Carbon\Carbon::parse($item->dibaca_pada)->translatedFormat('d M Y, H:i') : '-' }}
                                        </div>
                                    @else
                                        <span class="badge rounded-pill px-3 py-1.5 fw-semibold"
                                            style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-size: 0.8rem;">
                                            <i class="bi bi-envelope-exclamation me-1"></i> Baru / Belum Dibaca
                                        </span>
                                    @endif
                                </td>

                                {{-- Kolom Aksi --}}
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('surat.baca', $item->token) }}"
                                            class="btn btn-sm btn-primary px-3 fw-medium">
                                            <i class="bi bi-envelope-open me-1"></i> Baca
                                        </a>

                                        <a href="{{ route('surat.cetak-pdf', $item->surat->id) }}"
                                            target="_blank"
                                            class="btn btn-sm px-2.5 fw-medium"
                                            style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                            title="Unduh / Cetak PDF">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                    <div class="fw-semibold">Belum ada surat masuk</div>
                                    <small>Surat yang ditujukan kepada Anda akan muncul di sini setelah disetujui petugas.</small>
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
        const searchInput = document.getElementById('searchSuratMasuk');
        const filterStatus = document.getElementById('filterStatusBaca');
        const rows = document.querySelectorAll('.baris-surat-masuk');

        function filterTabel() {
            const keyword = searchInput.value.toLowerCase();
            const status = filterStatus.value;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const rowStatus = row.getAttribute('data-status');
                const cocokText = text.includes(keyword);
                const cocokStatus = status === '' || rowStatus === status;

                row.style.display = (cocokText && cocokStatus) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', filterTabel);
        filterStatus?.addEventListener('change', filterTabel);
    });
</script>
@endsection