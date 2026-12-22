@extends('layouts.persuratan')

@section('title', 'Edit Mahasiswa')
@section('page-heading', 'Edit Data Mahasiswa')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                {{-- Header Kartu Formal --}}
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-2 p-2">
                            <i class="bi bi-pencil-square fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Formulir Perubahan Data Mahasiswa</h6>
                            <small class="text-muted">Perbarui identitas akademik, biodata pribadi, atau ganti pas foto mahasiswa</small>
                        </div>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- Kolom Kiri: Pas Foto Lama & Live Preview Foto Baru --}}
                            <div class="col-lg-3">
                                <div class="border rounded-3 p-3 text-center bg-light h-100 d-flex flex-column justify-content-center align-items-center">
                                    @php
                                        $namaMhs = $mahasiswa->user->name ?? 'Mahasiswa';
                                        $fotoUrl = $mahasiswa->foto
                                            ? asset('storage/' . $mahasiswa->foto)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($namaMhs) . '&background=e2e8f0&color=475569&size=256';
                                    @endphp

                                    <div class="mb-3 position-relative" style="width: 140px; height: 175px;">
                                        <img id="preview-foto"
                                            src="{{ $fotoUrl }}"
                                            alt="Foto Mahasiswa"
                                            class="w-100 h-100 object-fit-cover rounded-3 border shadow-sm">
                                    </div>

                                    <label for="foto" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                        <i class="bi bi-camera me-1"></i> Ganti Pas Foto
                                    </label>
                                    <input type="file" id="foto" name="foto" accept="image/*"
                                        class="d-none @error('foto') is-invalid @enderror"
                                        onchange="previewGambar(event)">

                                    <small class="text-muted" style="font-size: 11px;">
                                        Opsional. Kosongkan jika tidak ingin mengganti foto saat ini.
                                    </small>

                                    @error('foto')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom Kanan: Data Akademik & Pribadi --}}
                            <div class="col-lg-9">
                                {{-- Seksi 1: Identitas Akun & Akademik --}}
                                <p class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: 0.05em;">
                                    1. Identitas Akun & Akademik
                                </p>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="users_id" class="form-label">Akun Pengguna (Nama Mahasiswa) <span class="text-danger">*</span></label>
                                        <select name="users_id" id="users_id"
                                            class="form-select @error('users_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Akun Mahasiswa --</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" @selected(old('users_id', $mahasiswa->users_id) == $user->id)>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('users_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nim" class="form-label">Nomor Induk Mahasiswa (NIM) <span class="text-danger">*</span></label>
                                        <input type="text" id="nim" name="nim"
                                            class="form-control @error('nim') is-invalid @enderror"
                                            value="{{ old('nim', $mahasiswa->nim) }}"
                                            placeholder="Contoh: 2331730001" required>
                                        @error('nim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- Seksi 2: Biodata Pribadi & Kontak --}}
                                <p class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: 0.05em;">
                                    2. Biodata Pribadi & Kontak
                                </p>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                        <input type="text" id="tempat_lahir" name="tempat_lahir"
                                            class="form-control @error('tempat_lahir') is-invalid @enderror"
                                            value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}"
                                            placeholder="Contoh: Pamekasan" required>
                                        @error('tempat_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input type="date" id="tgl_lahir" name="tgl_lahir"
                                            class="form-control @error('tgl_lahir') is-invalid @enderror"
                                            value="{{ old('tgl_lahir', $mahasiswa->tgl_lahir) }}" required>
                                        @error('tgl_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="j_kel" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select id="j_kel" name="j_kel"
                                            class="form-select @error('j_kel') is-invalid @enderror" required>
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="L" @selected(old('j_kel', $mahasiswa->j_kel) == 'L')>Laki-laki</option>
                                            <option value="P" @selected(old('j_kel', $mahasiswa->j_kel) == 'P')>Perempuan</option>
                                        </select>
                                        @error('j_kel')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_telp" class="form-label">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                                        <input type="tel" id="no_telp" name="no_telp"
                                            class="form-control @error('no_telp') is-invalid @enderror"
                                            value="{{ old('no_telp', $mahasiswa->no_telp) }}"
                                            placeholder="Contoh: 081234567890" required>
                                        @error('no_telp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                        <textarea id="alamat" name="alamat" rows="2"
                                            class="form-control @error('alamat') is-invalid @enderror"
                                            placeholder="Masukkan alamat domisili lengkap" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border px-4">
                                Batal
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
</div>
@endsection

@section('scripts')
<script>
    function previewGambar(event) {
        const input = event.target;
        const preview = document.getElementById('preview-foto');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection