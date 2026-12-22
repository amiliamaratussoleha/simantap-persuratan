@extends('layouts.persuratan')

@section('title', 'Data Pegawai')
@section('page-heading', 'Data Pegawai')
@section('page-subheading', 'Kelola direktori kepegawaian, NIP, dan jabatan struktural PSDKU Pamekasan')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $listPegawai = $pegawai ?? ($pgw ?? collect());
        $totalPegawai = $listPegawai->count();
        $totalLaki = $listPegawai->where('j_kel', 'L')->count();
        $totalPerempuan = $listPegawai->where('j_kel', 'P')->count();
    @endphp

    {{-- 1. Ringkasan Statistik Pegawai --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3 px-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 50px; height: 50px; background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-person-badge-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Total Pegawai</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalPegawai }} <span class="fs-6 fw-normal text-muted">Pegawai</span></h4>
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
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Pegawai Laki-laki</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalLaki }} <span class="fs-6 fw-normal text-muted">Orang</span></h4>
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
                        <div class="text-muted fw-medium" style="font-size: 0.85rem;">Pegawai Perempuan</div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalPerempuan }} <span class="fs-6 fw-normal text-muted">Orang</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Utama Direktori & Tabel Pegawai --}}
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-lg-7 d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchPegawai" class="form-control bg-light border-start-0 ps-0"
                            placeholder="Cari nama, NIP, atau jabatan...">
                    </div>

                    <select id="filterGenderPegawai" class="form-select bg-light" style="max-width: 175px;">
                        <option value="">Semua Gender</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="{{ route('pegawai.create') }}" class="btn btn-primary px-3 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Pegawai
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPegawai">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-secondary" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-4 py-3" style="width: 55px;">No</th>
                            <th class="py-3">Identitas Pegawai</th>
                            <th class="py-3">Jabatan Struktural</th>
                            <th class="py-3">Gender</th>
                            <th class="py-3">Kontak & Email</th>
                            <th class="py-3">Alamat</th>
                            <th class="pe-4 py-3 text-end" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody style="font-size: 0.94rem;">
                        @forelse ($listPegawai as $data)
                            @php
                                $namaPegawai = $data->nama_lengkap ?? ($data->nama ?? ($data->user->name ?? '-'));
                                $emailPegawai = $data->email ?? ($data->user->email ?? '-');
                                $namaJabatan = $data->jabatan->nama_jabatan ?? '-';
                                $genderText = $data->j_kel === 'P' ? 'Perempuan' : ($data->j_kel === 'L' ? 'Laki-laki' : '-');
                            @endphp
                            <tr class="baris-pegawai" data-gender="{{ $genderText }}">
                                <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                            style="width: 44px; height: 44px; background: #dbeafe; color: #1e40af; font-size: 15px;">
                                            {{ strtoupper(substr($namaPegawai, 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="fw-semibold text-dark mb-1" style="font-size: 0.96rem;">
                                                {{ $namaPegawai }}
                                            </div>
                                            <div class="text-secondary font-monospace" style="font-size: 0.82rem;">
                                                NIP: {{ $data->nip ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge rounded-2 px-2.5 py-1.5 fw-semibold"
                                        style="background: #f1f5f9; color: #0f294a; border: 1px solid #cbd5e1; font-size: 0.82rem;">
                                        <i class="bi bi-briefcase me-1 text-primary"></i>{{ $namaJabatan }}
                                    </span>
                                </td>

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

                                <td>
                                    <div class="text-dark fw-medium">{{ $data->no_telp ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.82rem;">{{ $emailPegawai }}</div>
                                </td>

                                <td class="text-truncate" style="max-width: 170px;" title="{{ $data->alamat }}">
                                    {{ $data->alamat ?? '-' }}
                                </td>

                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('pegawai.edit', $data->id) }}"
                                            class="btn btn-sm px-2.5 py-1.5"
                                            style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a;"
                                            title="Edit Pegawai">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('pegawai.destroy', $data->id) }}" method="POST"
                                            class="d-inline form-hapus-pegawai"
                                            data-nama="{{ $namaPegawai }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm px-2.5 py-1.5"
                                                style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                                title="Hapus Pegawai">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-badge fs-1 d-block mb-2 opacity-25"></i>
                                    <div class="fw-semibold">Belum ada data pegawai</div>
                                    <small>Klik tombol "+ Tambah Pegawai" di kanan atas untuk menambahkan data baru.</small>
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
        // Konfirmasi Hapus SweetAlert2 (Aman dari tanda kutip)
        document.querySelectorAll('.form-hapus-pegawai').forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const namaPegawai = this.getAttribute('data-nama') || 'Pegawai';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Data Pegawai?',
                        html: `Data pegawai <strong>"${namaPegawai}"</strong> beserta akun login terkait akan dihapus secara permanen!`,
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
                } else if (confirm(`Yakin ingin menghapus data pegawai "${namaPegawai}"?`)) {
                    form.submit();
                }
            });
        });

        // Pencarian & Filter Gender
        const searchInput = document.getElementById('searchPegawai');
        const filterGender = document.getElementById('filterGenderPegawai');
        const rows = document.querySelectorAll('.baris-pegawai');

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