@extends('layouts.persuratan')

@section('title', 'Persetujuan Surat')
@section('page-heading', 'Persetujuan Surat')
@section('page-subheading', 'Verifikasi dan tindak lanjuti pengajuan naskah surat sebelum didistribusikan ke penerima')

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

    {{-- 1. Ringkasan Antrean Verifikasi --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #fffbeb; color: #d97706;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Antrean Menunggu Persetujuan</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $surat->count() }} <span class="fs-6 fw-normal text-muted">Surat</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; background: #f8fafc;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 46px; height: 46px; background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <div class="small text-secondary">
                        <strong class="text-dark d-block mb-0.5">Panduan Verifikasi Petugas:</strong>
                        Klik <strong>Detail</strong> untuk memeriksa isi surat & lampiran. Jika disetujui, sistem otomatis menerbitkan surat resmi dan mengirim notifikasi email ke seluruh penerima.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Utama Daftar Pengajuan Surat --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        {{-- Header Toolbar --}}
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-md-7 d-flex flex-wrap align-items-center gap-3">
                    <div class="input-group" style="max-width: 330px;">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchPersetujuan" class="form-control bg-light border-start-0 ps-0"
                            placeholder="Cari pengirim, perihal, atau penerima...">
                    </div>
                </div>

                <div class="col-md-5 d-flex justify-content-md-end">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold"
                        style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-size: 0.82rem;">
                        <i class="bi bi-clock-history me-1"></i> Perlu Tinjauan Segera
                    </span>
                </div>
            </div>
        </div>

        {{-- Tabel Antrean Surat --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPersetujuan">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-secondary" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-4 py-3" style="width: 55px;">No</th>
                            <th class="py-3">Pengirim</th>
                            <th class="py-3">Perihal & Lampiran</th>
                            <th class="py-3">Tujuan Penerima</th>
                            <th class="py-3">Waktu Pengajuan</th>
                            <th class="pe-4 py-3 text-end" style="width: 240px;">Tindakan Verifikasi</th>
                        </tr>
                    </thead>

                    <tbody style="font-size: 0.93rem;">
                        @forelse ($surat as $item)
                            @php
                                $namaPengirim = $item->pengirim->name ?? '-';
                                $jumlahLampiran = $item->lampiran ? $item->lampiran->count() : 0;
                            @endphp
                            <tr class="baris-persetujuan">
                                <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                {{-- Pengirim --}}
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                            style="width: 38px; height: 38px; background: #e0e7ff; color: #3730a3; font-size: 14px;">
                                            {{ strtoupper(substr($namaPengirim, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark lh-sm">{{ $namaPengirim }}</div>
                                            <small class="text-muted" style="font-size: 0.8rem;">
                                                {{ $item->pengirim->email ?? '-' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Perihal & Info Lampiran --}}
                                <td style="max-width: 270px;">
                                    <div class="fw-semibold text-dark mb-1" style="font-size: 0.95rem;">
                                        {{ $item->perihal }}
                                    </div>
                                    @if ($jumlahLampiran > 0)
                                        <span class="badge bg-light text-secondary border fw-normal" style="font-size: 0.76rem;">
                                            <i class="bi bi-paperclip text-primary me-1"></i>{{ $jumlahLampiran }} File Lampiran
                                        </span>
                                    @else
                                        <small class="text-muted" style="font-size: 0.78rem;">Tanpa lampiran</small>
                                    @endif
                                </td>

                                {{-- Tujuan Penerima --}}
                                <td>
                                    <div class="d-flex flex-wrap gap-1" style="max-width: 240px;">
                                        @foreach ($item->kepada as $penerima)
                                            <span class="badge bg-light text-dark border fw-medium px-2 py-1" style="font-size: 0.78rem;">
                                                <i class="bi bi-person text-primary me-1"></i>{{ $penerima->penerima->name ?? '-' }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>

                                {{-- Tanggal Pengajuan --}}
                                <td class="text-nowrap">
                                    <div class="text-dark fw-medium" style="font-size: 0.88rem;">
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </div>
                                    <small class="text-muted" style="font-size: 0.8rem;">
                                        Pukul {{ $item->created_at->format('H:i') }} WIB
                                    </small>
                                </td>

                                {{-- Kolom Aksi Verifikasi --}}
                                <td class="pe-4 text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1.5">
                                        {{-- Detail --}}
                                        <a href="{{ route('riwayat-keluar.detail', $item->id) }}"
                                            class="btn btn-sm px-2.5 py-1.5 fw-medium"
                                            style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;"
                                            title="Periksa Isi Surat">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>

                                        {{-- Setujui --}}
                                        <form action="{{ route('persetujuan-surat.setujui', $item->id) }}"
                                            method="POST" class="m-0"
                                            onsubmit="konfirmasiSetujui(event, this, '{{ addslashes($item->perihal) }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-2.5 py-1.5 fw-medium"
                                                title="Setujui & Kirim Surat">
                                                <i class="bi bi-check-lg me-1"></i> Setujui
                                            </button>
                                        </form>

                                        {{-- Tolak --}}
                                        <button type="button"
                                            class="btn btn-sm px-2.5 py-1.5 fw-medium"
                                            style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTolak{{ $item->id }}"
                                            title="Tolak Pengajuan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle fs-1 d-block mb-2 text-success opacity-50"></i>
                                    <div class="fw-semibold text-dark">Semua surat telah diverifikasi</div>
                                    <small>Belum ada pengajuan surat baru yang menunggu persetujuan saat ini.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Alasan Penolakan (Diletakkan di luar tabel agar rapi & tidak mengganggu layout) --}}
    @foreach ($surat as $item)
        <div class="modal fade" id="modalTolak{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                    <form action="{{ route('persetujuan-surat.tolak', $item->id) }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom py-3 px-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-danger bg-opacity-10 text-danger rounded-2 p-2">
                                    <i class="bi bi-x-circle-fill fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="modal-title fw-bold mb-0">Tolak Pengajuan Surat</h6>
                                    <small class="text-muted">Berikan catatan perbaikan kepada pengirim</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="p-3 rounded-3 bg-light border mb-3 small">
                                <div class="text-muted mb-1">Perihal Surat:</div>
                                <div class="fw-bold text-dark">{{ $item->perihal }}</div>
                                <div class="text-muted mt-1">Pengirim: {{ $item->pengirim->name ?? '-' }}</div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold">
                                    Alasan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea id="catatanTolak{{ $item->id }}" name="catatan_persetujuan"
                                    class="form-control" rows="4"
                                    placeholder="Tuliskan alasan penolakan atau bagian yang perlu direvisi..."
                                    maxlength="1000" required></textarea>
                            </div>

                            {{-- Pilihan Alasan Cepat --}}
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <button type="button" class="btn btn-light border btn-sm text-muted alasan-cepat"
                                    style="font-size: 0.76rem;"
                                    data-target="catatanTolak{{ $item->id }}"
                                    data-teks="Format penulisan naskah surat belum sesuai tata naskah resmi kampus.">
                                    + Format belum sesuai
                                </button>
                                <button type="button" class="btn btn-light border btn-sm text-muted alasan-cepat"
                                    style="font-size: 0.76rem;"
                                    data-target="catatanTolak{{ $item->id }}"
                                    data-teks="Dokumen lampiran pendukung belum lengkap atau tidak dapat dibuka.">
                                    + Lampiran kurang lengkap
                                </button>
                                <button type="button" class="btn btn-light border btn-sm text-muted alasan-cepat"
                                    style="font-size: 0.76rem;"
                                    data-target="catatanTolak{{ $item->id }}"
                                    data-teks="Tujuan penerima surat kurang tepat, silakan sesuaikan kembali.">
                                    + Penerima kurang tepat
                                </button>
                            </div>
                        </div>

                        <div class="modal-footer border-top py-2.5 px-4">
                            <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">
                                <i class="bi bi-x-circle me-1"></i> Konfirmasi Tolak Surat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Live Search Antrean Persetujuan
        const searchInput = document.getElementById('searchPersetujuan');
        const rows = document.querySelectorAll('.baris-persetujuan');

        searchInput?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });

        // 2. Isi Alasan Penolakan Cepat
        document.querySelectorAll('.alasan-cepat').forEach(btn => {
            btn.addEventListener('click', function () {
                const target = document.getElementById(this.getAttribute('data-target'));
                if (target) {
                    target.value = this.getAttribute('data-teks');
                    target.focus();
                }
            });
        });
    });

    function konfirmasiSetujui(event, formElement, perihal = '') {
        event.preventDefault();

        Swal.fire({
            title: 'Setujui & Kirim Surat?',
            html: perihal
                ? `Surat <strong>"${perihal}"</strong> akan disetujui, diberi nomor resmi, dan langsung dikirim ke penerima.`
                : 'Surat ini akan disetujui dan langsung dikirim ke penerima.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Setujui & Kirim!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                formElement.submit();
            }
        });
    }
</script>

@if (session('success'))
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            timer: 2200,
            showConfirmButton: false
        });
    </script>
@endif
@endsection