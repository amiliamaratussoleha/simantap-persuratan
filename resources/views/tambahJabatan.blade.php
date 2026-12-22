@extends('layouts.persuratan')

@section('title', 'Tambah Jabatan')
@section('page-heading', 'Tambah Jabatan')
@section('page-subheading', 'Tambahkan jabatan struktural atau unit administrasi baru PSDKU Pamekasan')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                {{-- Header Kartu Formal --}}
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-2 p-2">
                            <i class="bi bi-briefcase fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Formulir Tambah Jabatan Baru</h6>
                            <small class="text-muted">Masukkan nama jabatan struktural sesuai tata kelola akademik kampus</small>
                        </div>
                    </div>
                    <a href="{{ route('jabatan.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('jabatan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_jabatan" class="form-label">
                                Nama Jabatan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nama_jabatan"
                                id="nama_jabatan"
                                class="form-control @error('nama_jabatan') is-invalid @enderror"
                                value="{{ old('nama_jabatan') }}"
                                placeholder="Contoh: KPS D3 Manajemen Informatika, Koordinator PSDKU"
                                required>

                            @error('nama_jabatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted d-block mt-1">
                                Gunakan penulisan nama jabatan yang resmi dan konsisten.
                            </small>
                        </div>

                        {{-- Footer Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('jabatan.index') }}" class="btn btn-light border px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Jabatan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection