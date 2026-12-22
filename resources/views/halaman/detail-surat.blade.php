@extends('layouts.persuratan')

@section('title', 'Detail Surat')
@section('page-heading', 'Detail Pengajuan Surat')
@section('page-subheading', 'Rincian informasi naskah, status verifikasi petugas, daftar penerima, dan lampiran')

@section('content')
    @php
        $userAuth = auth()->user();
        $roleUser = $userAuth ? ($userAuth->role->value ?? $userAuth->role) : null;
        $isPetugas = ($roleUser === 'petugas');
    @endphp

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Toolbar Navigasi Atas --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('riwayat-keluar.index') }}"
            class="btn btn-outline-secondary btn-sm px-3 fw-medium">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>

        <div class="d-flex flex-wrap gap-2">
            {{-- Tombol Cetak PDF (Muncul jika sudah disetujui) --}}
            @if ($surat->status_persetujuan === 'disetujui')
                <a href="{{ route('surat.cetak-pdf', $surat->id) }}" target="_blank"
                    class="btn btn-sm px-3 fw-semibold"
                    style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh / Cetak PDF Resmi
                </a>
            @endif

            {{-- Tombol Verifikasi Langsung Jika Dibuka oleh Petugas & Status Masih Pending --}}
            @if ($isPetugas && $surat->status_persetujuan === 'pending')
                <form action="{{ route('persetujuan-surat.setujui', $surat->id) }}" method="POST" class="m-0"
                    onsubmit="konfirmasiSetujuiDetail(event, this, '{{ addslashes($surat->perihal) }}')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold">
                        <i class="bi bi-check-circle-fill me-1"></i> Setujui Surat
                    </button>
                </form>

                <button type="button" class="btn btn-danger btn-sm px-3 fw-semibold"
                    data-bs-toggle="modal" data-bs-target="#modalTolakDetail">
                    <i class="bi bi-x-circle-fill me-1"></i> Tolak Surat
                </button>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: NASKAH SURAT & DAFTAR PENERIMA --}}
        <div class="col-lg-8">

            {{-- Kartu 1: Lembar Naskah Isi Surat --}}
            <div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                            <i class="bi bi-file-earmark-text-fill me-1"></i> Naskah Surat Keluar
                        </span>

                        @if ($surat->status_persetujuan === 'disetujui')
                            <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 0.8rem;">
                                <i class="bi bi-check-circle-fill me-1"></i> Disetujui
                            </span>
                        @elseif ($surat->status_persetujuan === 'ditolak')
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
                    </div>

                    <h4 class="fw-bold text-dark mb-0">{{ $surat->perihal }}</h4>
                </div>

                {{-- Alert Alasan Penolakan Jika Surat Ditolak --}}
                @if ($surat->status_persetujuan === 'ditolak' && $surat->catatan_persetujuan)
                    <div class="mx-4 mt-4 p-3 rounded-3 d-flex align-items-start gap-2.5"
                        style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
                        <i class="bi bi-exclamation-octagon-fill fs-5 mt-0.5 text-danger"></i>
                        <div class="small">
                            <strong class="d-block mb-0.5">Catatan Penolakan dari Petugas:</strong>
                            {{ $surat->catatan_persetujuan }}
                        </div>
                    </div>
                @endif

                <div class="card-body p-4 p-md-5">
                    <style>
                        .isi-naskah-detail p {
                            margin-bottom: 0.75rem;
                        }
                        .isi-naskah-detail ol,
                        .isi-naskah-detail ul {
                            list-style-type: none;
                            padding-left: 1.75rem;
                            margin-bottom: 0.85rem;
                        }
                        .isi-naskah-detail li {
                            margin-bottom: 0.3rem;
                        }
                        .isi-naskah-detail .ql-indent-1 {
                            padding-left: 1.75rem;
                            margin-bottom: 0.3rem;
                        }
                    </style>

                    <div class="isi-naskah-detail" style="line-height: 1.8; color: #1e293b; font-size: 0.96rem;">
                        {!! $surat->isi_surat !!}
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Daftar Penerima & Tanda Terima Baca --}}
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-people-fill text-primary me-2"></i>Daftar Penerima Surat ({{ $surat->kepada->count() }})
                    </h6>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <tr class="text-secondary" style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase;">
                                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                                    <th class="py-3">Nama Penerima</th>
                                    <th class="py-3">Status Baca</th>
                                    <th class="pe-4 py-3 text-end">Waktu Dibaca</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.9rem;">
                                @forelse ($surat->kepada as $penerima)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                                    style="width: 34px; height: 34px; background: #e2e8f0; color: #334155; font-size: 12px;">
                                                    {{ strtoupper(substr($penerima->penerima->name ?? 'P', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark lh-sm">{{ $penerima->penerima->name ?? '-' }}</div>
                                                    <small class="text-muted" style="font-size: 0.78rem;">{{ $penerima->penerima->email ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($penerima->sudah_dibaca)
                                                <span class="badge rounded-pill px-2.5 py-1 fw-medium"
                                                    style="background: #dcfce7; color: #15803d; font-size: 0.78rem;">
                                                    <i class="bi bi-check2-all me-1"></i> Sudah Dibaca
                                                </span>
                                            @else
                                                <span class="badge rounded-pill px-2.5 py-1 fw-medium"
                                                    style="background: #fef3c7; color: #b45309; font-size: 0.78rem;">
                                                    <i class="bi bi-clock me-1"></i> Belum Dibaca
                                                </span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end text-muted small">
                                            {{ $penerima->dibaca_pada ? \Carbon\Carbon::parse($penerima->dibaca_pada)->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Tidak ada penerima.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: METADATA PENGIRIM, STATUS & LAMPIRAN --}}
        <div class="col-lg-4">

            {{-- Kartu Metadata Surat --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-primary me-2"></i>Informasi Administrasi
                    </h6>
                </div>

                <div class="card-body p-4">
                    {{-- Info Pengirim --}}
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                            style="width: 44px; height: 44px; background: #eff6ff; color: #1d4ed8;">
                            {{ strtoupper(substr($surat->pengirim->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted" style="font-size: 0.76rem;">Diajukan Oleh:</div>
                            <div class="fw-bold text-dark text-truncate">{{ $surat->pengirim->name ?? '-' }}</div>
                            <small class="text-muted d-block text-truncate">{{ $surat->pengirim->email ?? '-' }}</small>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2.5 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Waktu Pengajuan:</span>
                            <span class="fw-semibold text-dark">{{ $surat->created_at?->translatedFormat('d M Y, H:i') }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status Verifikasi:</span>
                            @if ($surat->status_persetujuan === 'disetujui')
                                <span class="badge bg-success-subtle text-success">Disetujui</span>
                            @elseif ($surat->status_persetujuan === 'ditolak')
                                <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status Pengiriman:</span>
                            @if ($surat->status === 'terkirim')
                                <span class="badge bg-success-subtle text-success">Terkirim ke Email</span>
                            @elseif ($surat->status === 'gagal')
                                <span class="badge bg-danger-subtle text-danger">Gagal Kirim</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                            @endif
                        </div>

                        @if ($surat->tanggal_diproses)
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <span class="text-muted">Waktu Diproses:</span>
                                <span class="fw-semibold text-dark">
                                    {{ \Carbon\Carbon::parse($surat->tanggal_diproses)->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kartu Lampiran Dokumen --}}
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-paperclip text-primary me-2"></i>Lampiran Dokumen
                    </h6>
                </div>

                <div class="card-body p-4">
                    @if ($surat->lampiran->isNotEmpty())
                        <div class="d-flex flex-column gap-2">
                            @foreach ($surat->lampiran as $idx => $file)
                                <a href="{{ asset('storage/' . $file->lampiran) }}" target="_blank"
                                    class="d-flex align-items-center justify-content-between p-2.5 rounded-3 border bg-light text-decoration-none text-dark">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <i class="bi bi-file-earmark-arrow-down-fill text-primary fs-5 flex-shrink-0"></i>
                                        <span class="small fw-medium text-truncate">
                                            {{ basename($file->lampiran) }}
                                        </span>
                                    </div>
                                    <span class="badge bg-white text-primary border ms-2">Buka</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3 text-muted small">
                            <i class="bi bi-file-earmark-x fs-3 d-block mb-1 opacity-25"></i>
                            Tidak ada lampiran dokumen pada surat ini.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Modal Tolak Khusus Petugas (Jika status masih pending) --}}
    @if ($isPetugas && $surat->status_persetujuan === 'pending')
        <div class="modal fade" id="modalTolakDetail" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                    <form action="{{ route('persetujuan-surat.tolak', $surat->id) }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom py-3 px-4">
                            <h6 class="modal-title fw-bold mb-0">Tolak Pengajuan Surat</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <label class="form-label fw-semibold">
                                Alasan Penolakan <span class="text-danger">*</span>
                            </label>
                            <textarea name="catatan_persetujuan" class="form-control" rows="4"
                                placeholder="Tuliskan alasan penolakan atau bagian yang perlu direvisi..."
                                maxlength="1000" required></textarea>
                        </div>
                        <div class="modal-footer border-top py-2.5 px-4">
                            <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">Konfirmasi Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
    function konfirmasiSetujuiDetail(event, formElement, perihal = '') {
        event.preventDefault();
        Swal.fire({
            title: 'Setujui & Kirim Surat?',
            html: `Surat <strong>"${perihal}"</strong> akan disetujui dan langsung dikirim ke penerima.`,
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
@endsection