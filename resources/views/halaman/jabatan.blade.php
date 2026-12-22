@extends('layouts.persuratan')

@section('title', 'Data Jabatan')
@section('page-heading', 'Data Jabatan')
@section('page-subheading', 'Kelola daftar jabatan struktural dan unit administrasi PSDKU Pamekasan')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-11">

            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <div class="row g-3 align-items-center justify-content-between">
                        <div class="col-md-7 d-flex flex-wrap align-items-center gap-3">
                            <div class="input-group" style="max-width: 320px;">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" id="searchJabatan" class="form-control bg-light border-start-0 ps-0"
                                    placeholder="Cari nama jabatan...">
                            </div>

                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.82rem;">
                                <i class="bi bi-briefcase me-1"></i> Total: {{ $jabatan->count() }} Jabatan
                            </span>
                        </div>

                        <div class="col-md-5 d-flex justify-content-md-end">
                            <a href="{{ route('jabatan.create') }}" class="btn btn-primary px-3 fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Jabatan
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelJabatan">
                            <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <tr class="text-secondary" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                                    <th class="ps-4 py-3" style="width: 70px;">No</th>
                                    <th class="py-3">Nama Jabatan Struktural</th>
                                    <th class="pe-4 py-3 text-end" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody style="font-size: 0.95rem;">
                                @forelse ($jabatan as $item)
                                    <tr class="baris-jabatan">
                                        <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                        <td class="py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                                    style="width: 38px; height: 38px; background: #eff6ff; color: #2563eb;">
                                                    <i class="bi bi-award fs-5"></i>
                                                </div>
                                                <span class="fw-semibold text-dark">{{ $item->nama_jabatan }}</span>
                                            </div>
                                        </td>

                                        <td class="pe-4 text-end">
                                            <div class="d-inline-flex gap-2">
                                                <a href="{{ route('jabatan.edit', $item->id) }}"
                                                    class="btn btn-sm px-2.5 py-1.5"
                                                    style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a;"
                                                    title="Edit Jabatan">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('jabatan.destroy', $item->id) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="konfirmasiHapusJabatan(event, this, '{{ addslashes($item->nama_jabatan) }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm px-2.5 py-1.5"
                                                        style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;"
                                                        title="Hapus Jabatan">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i class="bi bi-briefcase fs-1 d-block mb-2 opacity-25"></i>
                                            <div class="fw-semibold">Belum ada data jabatan</div>
                                            <small>Klik tombol "+ Tambah Jabatan" untuk menambahkan jabatan struktural baru.</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('scripts')
<script>
    function konfirmasiHapusJabatan(event, formElement, namaJabatan) {
        event.preventDefault();

        Swal.fire({
            title: 'Hapus Data Jabatan?',
            html: `Jabatan <strong>"${namaJabatan}"</strong> akan dihapus secara permanen dari sistem!`,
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

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchJabatan');
        const rows = document.querySelectorAll('.baris-jabatan');

        searchInput?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    });
</script>
@endsection