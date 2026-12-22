@extends('layouts.persuratan')

@section('title', 'Tambah Pegawai')
@section('page-heading', 'Tambah Data Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                {{-- Header Kartu Formal --}}
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-2 p-2">
                            <i class="bi bi-person-plus fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Formulir Tambah Pegawai Baru</h6>
                            <small class="text-muted">Lengkapi identitas, jabatan struktural, dan kontak pegawai resmi</small>
                        </div>
                    </div>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('pegawai.store') }}" method="POST">
                        @csrf

                        {{-- Bagian 1: Identitas & Jabatan --}}
                        <p class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: 0.05em;">
                            1. Identitas & Jabatan Struktural
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">NIP <span class="text-danger">*</span></label>
                                <input type="text"
                                    name="nip"
                                    class="form-control @error('nip') is-invalid @enderror"
                                    value="{{ old('nip') }}"
                                    placeholder="Masukkan NIP"
                                    required>
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                                <select name="jabatan_id"
                                    class="form-select @error('jabatan_id') is-invalid @enderror"
                                    required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($jabatan as $item)
                                        <option value="{{ $item->id }}"
                                            @selected(old('jabatan_id') == $item->id)>
                                            {{ $item->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Akun Pegawai (Nama Lengkap) <span class="text-danger">*</span></label>
                                <select name="users_id"
                                    id="users_id"
                                    class="form-select @error('users_id') is-invalid @enderror"
                                    required>
                                    <option value="">-- Pilih Nama Pegawai --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            @selected(old('users_id') == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('users_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Nama diambil dari akun yang sudah terdaftar.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Terdaftar</label>
                                <input type="text"
                                    id="email"
                                    class="form-control bg-light"
                                    placeholder="Email akan mengikuti akun yang dipilih"
                                    readonly>
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- Bagian 2: Data Pribadi & Kontak --}}
                        <p class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: 0.05em;">
                            2. Data Pribadi & Kontak
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="j_kel"
                                    class="form-select @error('j_kel') is-invalid @enderror"
                                    required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L" @selected(old('j_kel') == 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('j_kel') == 'P')>Perempuan</option>
                                </select>
                                @error('j_kel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text"
                                    name="no_telp"
                                    class="form-control @error('no_telp') is-invalid @enderror"
                                    value="{{ old('no_telp') }}"
                                    placeholder="Masukkan nomor telepon"
                                    required>
                                @error('no_telp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    rows="2"
                                    placeholder="Masukkan alamat domisili lengkap"
                                    required>{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Footer Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('pegawai.index') }}" class="btn btn-light border px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Data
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
    const users = @json($users->keyBy('id')->map(fn($user) => $user->email));
    const selectUser = document.getElementById('users_id');
    const inputEmail = document.getElementById('email');

    function tampilkanEmail() {
        inputEmail.value = users[selectUser.value] || '';
    }

    selectUser.addEventListener('change', tampilkanEmail);
    tampilkanEmail();
</script>
@endsection