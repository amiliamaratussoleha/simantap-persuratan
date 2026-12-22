@extends('layouts.persuratan')

@section('title', 'Data Mahasiswa')
@section('page-heading', 'Data Mahasiswa')
@section('page-subheading', 'Kelola direktori, biodata, dan arsip identitas mahasiswa aktif PSDKU Pamekasan')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 1. Ringkasan Statistik Mahasiswa --}}
    @php
        $totalMhs = $mhs->count();
        $totalLaki = $mhs->where('j_kel', 'L')->count();
        $totalPerempuan = $mhs->where('j_kel', 'P')->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Total Mahasiswa</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalMhs }} <span
                                class="fs-6 fw-normal text-muted">Mahasiswa</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #f0f9ff; color: #0284c7;">
                        <i class="bi bi-gender-male fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Laki-laki</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalLaki }} <span
                                class="fs-6 fw-normal text-muted">Orang</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #fdf2f8; color: #db2777;">
                        <i class="bi bi-gender-female fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Perempuan</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalPerempuan }} <span
                                class="fs-6 fw-normal text-muted">Orang</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Utama Direktori & Tabel Mahasiswa --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        {{-- Toolbar Pencarian, Filter & Tombol Aksi --}}
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                {{-- Kiri: Search & Filter --}}
                <div class="col-lg-6 d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchMahasiswa" class="form-control bg-light border-start-0 ps-0"
                            placeholder="Cari nama, NIM, atau kota...">
                    </div>

                    <select id="filterGender" class="form-select bg-light" style="max-width: 180px;">
                        <option value="">Semua Gender</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                {{-- Kanan: Export & Tambah Mahasiswa --}}
                <div class="col-lg-6 d-flex flex-wrap justify-content-lg-end gap-2">
                    <div class="btn-group">
                        <button type="button" class="btn btn-light border px-3 dropdown-toggle fw-medium"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-cloud-download me-1 text-secondary"></i> Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('mahasiswa.export') }}">
                                    <i class="bi bi-file-earmark-excel text-success me-2"></i> Export Excel (.xlsx)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('mhs.pdf') }}" target="_blank">
                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i> Download PDF
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a href="/mhs/create" class="btn btn-primary px-3 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
                    </a>
                </div>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelMahasiswa">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-secondary"
                            style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-4 py-3" style="width: 55px;">No</th>
                            <th class="py-3">Mahasiswa</th>
                            <th class="py-3">Tempat, Tgl Lahir</th>
                            <th class="py-3">Gender</th>
                            <th class="py-3">No. Telepon</th>
                            <th class="py-3">Domisili</th>
                            <th class="pe-4 py-3 text-end" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody style="font-size: 0.94rem;">
                        @forelse ($mhs as $data)
                            @php
                                $genderText =
                                    $data->j_kel === 'P' ? 'Perempuan' : ($data->j_kel === 'L' ? 'Laki-laki' : '-');
                            @endphp
                            <tr class="baris-mahasiswa" data-gender="{{ $genderText }}">
                                <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                {{-- Identitas: Foto + Nama + NIM --}}
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($data->foto)
                                            <button type="button" class="btn p-0 border-0 bg-transparent flex-shrink-0"
                                                data-bs-toggle="modal" data-bs-target="#fotoModal"
                                                data-foto="{{ asset('storage/' . $data->foto) }}"
                                                data-nama="{{ $data->nama ?? 'Mahasiswa' }}"
                                                title="Klik untuk memperbesar foto">
                                                <img src="{{ asset('storage/' . $data->foto) }}" width="46"
                                                    height="46" class="rounded-circle border object-fit-cover">
                                            </button>
                                        @else
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                                style="width: 46px; height: 46px; background: #e0e7ff; color: #3730a3; font-size: 16px;">
                                                {{ strtoupper(substr($data->nama ?? 'M', 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold text-dark mb-1" style="font-size: 0.96rem;">
                                                {{ $data->nama ?? '-' }}
                                            </div>
                                            <div class="text-secondary font-monospace" style="font-size: 0.82rem;">
                                                NIM: {{ $data->nim }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Tempat & Tanggal Lahir --}}
                                <td>
                                    <div class="text-dark fw-medium">{{ $data->tempat_lahir ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.83rem;">
                                        {{ $data->tgl_lahir ? \Carbon\Carbon::parse($data->tgl_lahir)->translatedFormat('d M Y') : '-' }}
                                    </div>
                                </td>

                                {{-- Gender --}}
                                <td>
                                    @if ($data->j_kel === 'P')
                                        <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                            style="background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; font-size: 0.8rem;">
                                            Perempuan
                                        </span>
                                    @elseif ($data->j_kel === 'L')
                                        <span class="badge rounded-pill px-3 py-1.5 fw-medium"
                                            style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.8rem;">
                                            Laki-laki
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Kontak --}}
                                <td class="text-dark">
                                    {{ $data->no_telp ?? '-' }}
                                </td>

                                {{-- Domisili --}}
                                <td class="text-truncate" style="max-width: 180px;" title="{{ $data->alamat }}">
                                    {{ $data->alamat ?? '-' }}
                                </td>

                                {{-- Tombol Aksi Soft-Badge --}}
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('mahasiswa.edit', $data->id) }}"
                                            class="btn btn-sm px-2.5 py-1.5"
                                            style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a;"
                                            title="Edit Mahasiswa">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('mahasiswa.destroy', $data->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="konfirmasiHapusMahasiswa(event, this, '{{ addslashes($data->nama ?? 'Mahasiswa') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm px-2.5 py-1.5"
                                                style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                                title="Hapus Mahasiswa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                                    <div class="fw-semibold">Belum ada data mahasiswa</div>
                                    <small>Klik tombol "+ Tambah Mahasiswa" di kanan atas untuk menambahkan data
                                        baru.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Preview Foto --}}
    <div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-2 px-3">
                    <h6 class="modal-title fw-bold" id="fotoModalLabel">Foto Mahasiswa</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-3">
                    <img id="gambarPreview" src="" alt="Foto Mahasiswa" class="img-fluid rounded-3"
                        style="max-height: 360px; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function konfirmasiHapusMahasiswa(event, formElement, namaMahasiswa) {
            event.preventDefault();

            Swal.fire({
                title: 'Hapus Data Mahasiswa?',
                html: `Data mahasiswa <strong>"${namaMahasiswa}"</strong> beserta akun login terkait akan dihapus secara permanen!`,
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
                    formElement.submit();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const fotoModal = document.getElementById('fotoModal');
            if (fotoModal) {
                fotoModal.addEventListener('show.bs.modal', function(event) {
                    const tombol = event.relatedTarget;
                    document.getElementById('gambarPreview').src = tombol.getAttribute('data-foto');
                    document.getElementById('fotoModalLabel').textContent = 'Foto ' + tombol.getAttribute(
                        'data-nama');
                });
            }

            const searchInput = document.getElementById('searchMahasiswa');
            const filterGender = document.getElementById('filterGender');
            const rows = document.querySelectorAll('.baris-mahasiswa');

            function filterTabel() {
                const keyword = searchInput.value.toLowerCase();
                const gender = filterGender.value;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const rowGender = row.getAttribute('data-gender');
                    const cocokText = text.includes(keyword);
                    const cocokGender = gender === '' || rowGender === gender;

                    row.style.display = (cocokText && cocokGender) ? '' : 'none';
                });
            }

            searchInput?.addEventListener('input', filterTabel);
            filterGender?.addEventListener('change', filterTabel);
        });
    </script>
@endsection