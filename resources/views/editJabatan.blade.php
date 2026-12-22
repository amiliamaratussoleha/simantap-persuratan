@extends('layouts.persuratan')

@section('title', 'Edit Jabatan')
@section('page-heading', 'Edit Jabatan')
@section('page-subheading', 'Perbarui nama jabatan struktural sesuai tata kelola akademik kampus')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                {{-- Header Kartu Formulir --}}
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 42px; height: 42px; background: #fef3c7; color: #b45309;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Formulir Edit Jabatan</h6>
                        <small class="text-muted">Perbarui informasi jabatan struktural yang sudah terdaftar</small>
                    </div>
                </div>

                {{-- Body Formulir --}}
                <div class="card-body p-4">
                    <form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama_jabatan" class="form-label fw-semibold text-dark">
                                Nama Jabatan <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bi bi-briefcase"></i>
                                </span>
                                <input type="text"
                                    name="nama_jabatan"
                                    id="nama_jabatan"
                                    class="form-control @error('nama_jabatan') is-invalid @enderror"
                                    value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}"
                                    placeholder="Contoh: Koordinator Program Studi"
                                    required
                                    autofocus>

                                @error('nama_jabatan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text text-muted mt-1" style="font-size: 0.82rem;">
                                Gunakan penulisan nama jabatan yang resmi dan konsisten.
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('jabatan.index') }}" class="btn btn-light border px-4 fw-medium">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>

                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection