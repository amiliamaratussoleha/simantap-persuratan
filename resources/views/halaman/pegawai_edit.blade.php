@extends('layouts.persuratan')

@section('title', 'Edit Pegawai')
@section('page-heading', 'Edit Data Pegawai')

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Form Edit Pegawai</h5>
                        <small class="text-muted">Perbarui informasi data pegawai dan jabatan struktural</small>
                    </div>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="users_id" class="form-label fw-semibold">Akun Pengguna (User)</label>
                            <select name="users_id" id="users_id" class="form-select" required>
                                <option value="">-- Pilih Akun User --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('users_id', $pegawai->users_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="nip" class="form-label fw-semibold">NIP</label>
                            <input type="text" name="nip" id="nip" class="form-control"
                                value="{{ old('nip', $pegawai->nip) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                                value="{{ old('nama_lengkap', $pegawai->nama_lengkap ?? ($pegawai->nama ?? ($pegawai->user->name ?? ''))) }}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="jabatan_id" class="form-label fw-semibold">Jabatan</label>
                            <select name="jabatan_id" id="jabatan_id" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach ($jabatan as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('jabatan_id', $pegawai->jabatan_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_jabatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email', $pegawai->email ?? ($pegawai->user->email ?? '')) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="no_telp" class="form-label fw-semibold">No. Telepon</label>
                            <input type="text" name="no_telp" id="no_telp" class="form-control"
                                value="{{ old('no_telp', $pegawai->no_telp) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="j_kel" class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="j_kel" id="j_kel" class="form-select" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('j_kel', $pegawai->j_kel) == 'L' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="P" {{ old('j_kel', $pegawai->j_kel) == 'P' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="alamat" class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="2" class="form-control" required>{{ old('alamat', $pegawai->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('pegawai.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('users_id')?.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const text = selectedOption.text;
            const match = text.match(/^(.*)\s\((.*)\)$/);

            if (match) {
                document.getElementById('nama_lengkap').value = match[1].trim();
                document.getElementById('email').value = match[2].trim();
            }
        });
    </script>
@endsection
