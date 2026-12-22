@extends('layouts.persuratan')

@section('title', 'Buat Surat Keluar')
@section('page-heading', 'Buat Surat Keluar')
@section('page-subheading', 'Susun naskah surat resmi dan kirimkan kepada civitas akademika terdaftar')

@section('content')
    <div class="container-fluid">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                {{-- KOLOM KIRI: LEMBAR UTAMA PENYUSUNAN SURAT --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 14px;">

                        {{-- Header Compose --}}
                        <div
                            class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-2 p-2">
                                    <i class="bi bi-envelope-paper-fill fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">Naskah Surat Keluar Baru</h6>
                                    <small class="text-muted">Lengkapi tujuan, perihal, isi surat, dan lampiran
                                        pendukung</small>
                                </div>
                            </div>

                            <a href="{{ route('riwayat-keluar.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-clock-history me-1"></i> Riwayat Surat
                            </a>
                        </div>

                        <div class="card-body p-4">

                            {{-- 1. Kepada (Penerima dengan Tampilan Chips/Tags) --}}
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0">
                                        Kepada (Penerima) <span class="text-danger">*</span>
                                    </label>
                                    <span class="text-muted small" id="badgeJumlahUtama">0 penerima dipilih</span>
                                </div>

                                <div class="border rounded-3 p-2 bg-light d-flex flex-wrap align-items-center justify-content-between gap-2"
                                    style="min-height: 48px;">
                                    {{-- Container Chips Penerima --}}
                                    <div id="chipsContainer" class="d-flex flex-wrap gap-1 flex-grow-1 ps-1">
                                        <span class="text-muted small fst-italic" id="placeholderPenerima">
                                            Belum ada penerima dipilih...
                                        </span>
                                    </div>

                                    <button type="button" class="btn btn-primary btn-sm px-3 flex-shrink-0"
                                        data-bs-toggle="modal" data-bs-target="#modalPenerima">
                                        <i class="bi bi-person-plus-fill me-1"></i> Pilih Penerima
                                    </button>
                                </div>

                                @error('kepada')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                @error('kepada.*')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Kategori Surat & Perihal --}}
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label for="jenis_surat" class="form-label">Kategori Surat</label>
                                    <select id="jenis_surat" class="form-select">
                                        <option value="" data-kode="KM">-- Umum / Kemahasiswaan --</option>
                                        <option value="Undangan " data-kode="UND">Undangan (UND)</option>
                                        <option value="Permohonan " data-kode="PRM">Permohonan / Izin (PRM)</option>
                                        <option value="Peminjaman " data-kode="PMJ">Peminjaman Ruang/Alat (PMJ)</option>
                                        <option value="Laporan " data-kode="LAP">Laporan Kegiatan (LAP)</option>
                                        <option value="Pemberitahuan " data-kode="EDR">Pemberitahuan / Edaran (EDR)</option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <label for="perihal" class="form-label">
                                        Perihal / Subjek Surat <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="perihal" name="perihal" value="{{ old('perihal') }}"
                                        class="form-control @error('perihal') is-invalid @enderror"
                                        placeholder="Contoh: Undangan Rapat Koordinasi Persiapan Semester Genap"
                                        maxlength="255" required>
                                    @error('perihal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- 3. Isi Surat dengan Rich Text Editor & Pilihan Template Sesuai Kategori --}}
                            <div class="mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <label for="isi_surat" class="form-label mb-0">
                                        Isi Naskah Surat <span class="text-danger">*</span>
                                    </label>

                                    {{-- Dropdown Pilihan Template Surat Resmi --}}
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary btn-sm dropdown-toggle fw-medium"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-file-earmark-richtext me-1"></i> Gunakan Template Surat
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                                                style="font-size: 0.875rem;">
                                                <li>
                                                    <h6 class="dropdown-header text-uppercase small">Pilih Kerangka Naskah
                                                    </h6>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 pilih-template"
                                                        data-jenis="undangan">
                                                        <i class="bi bi-calendar-event text-primary me-2"></i> Surat
                                                        Undangan Rapat / Kegiatan
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 pilih-template"
                                                        data-jenis="permohonan">
                                                        <i class="bi bi-file-earmark-check text-success me-2"></i> Surat
                                                        Permohonan / Izin
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 pilih-template"
                                                        data-jenis="peminjaman">
                                                        <i class="bi bi-building text-warning me-2"></i> Surat Peminjaman
                                                        Ruang / Alat
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 pilih-template"
                                                        data-jenis="edaran">
                                                        <i class="bi bi-megaphone text-info me-2"></i> Surat Pemberitahuan
                                                        / Edaran
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>

                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            id="btnBersihkanIsi" title="Kosongkan isi surat">
                                            <i class="bi bi-eraser"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Container Editor Quill (Tampilan Bersih ala Lembar Dokumen) --}}
                                <div
                                    class="border rounded-3 overflow-hidden bg-white @error('isi_surat') border-danger @enderror">
                                    <div id="editor-isi-surat"
                                        style="min-height: 270px; font-family: 'Inter', sans-serif; font-size: 0.95rem; line-height: 1.7;">
                                        {!! old('isi_surat') !!}
                                    </div>
                                </div>

                                {{-- Input tersembunyi yang dikirim ke Controller --}}
                                <textarea id="isi_surat" name="isi_surat" class="d-none" required>{{ old('isi_surat') }}</textarea>

                                @error('isi_surat')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mt-1">
                                    Gunakan toolbar di atas untuk menebalkan teks, membuat daftar poin, atau mengatur
                                    perataan paragraf.
                                </small>
                            </div>

                            {{-- 4. Lampiran Dokumen --}}
                            <div>
                                <label for="lampiran" class="form-label">Lampiran Dokumen (Opsional)</label>

                                <div class="border border-2 border-dashed rounded-3 p-3 bg-light text-center position-relative"
                                    style="border-color: #cbd5e1 !important;">
                                    <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-1"></i>
                                    <div class="fw-semibold text-dark small mb-1">
                                        Klik tombol di bawah untuk memilih file lampiran
                                    </div>
                                    <small class="text-muted d-block mb-3" style="font-size: 12px;">
                                        Maksimal 5 file (masing-masing maks. 5 MB) • Format: PDF, DOC, DOCX, XLS, XLSX, JPG,
                                        PNG, ZIP
                                    </small>

                                    <input type="file" id="lampiran" name="lampiran[]" multiple
                                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                                        class="form-control form-control-sm mx-auto @error('lampiran') is-invalid @enderror @error('lampiran.*') is-invalid @enderror"
                                        style="max-width: 420px;">

                                    {{-- Daftar Pratinjau File Terpilih --}}
                                    <div id="daftarFileLampiran" class="mt-3 text-start d-none"></div>
                                </div>

                                @error('lampiran')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                @foreach ($errors->get('lampiran.*') as $messages)
                                    @foreach ($messages as $message)
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @endforeach
                                @endforeach
                            </div>

                        </div>

                        {{-- Footer Tombol Kirim --}}
                        <div class="card-footer bg-white border-top py-3 px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Pastikan data sudah benar sebelum diajukan.
                                </small>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('riwayat-keluar.index') }}" class="btn btn-light border px-4">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                        <i class="bi bi-send-fill me-1"></i> Ajukan & Kirim Surat
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN PENGIRIM & ALUR PERSURATAN --}}
                <div class="col-lg-4">
                    {{-- Kartu Info Pengirim --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                        <div class="card-header bg-white border-bottom py-3 px-4">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-person-check text-primary me-2"></i>Identitas Pengirim
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width: 44px; height: 44px; background: #eff6ff; color: #1d4ed8;">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-dark text-truncate">{{ auth()->user()->name ?? 'Pengguna' }}
                                    </div>
                                    <small
                                        class="text-muted d-block text-truncate">{{ auth()->user()->email ?? '-' }}</small>
                                </div>
                            </div>

                            <div class="small">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tanggal Pengajuan:</span>
                                    <span
                                        class="fw-semibold text-dark">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Kode Klasifikasi:</span>
                                    <span class="badge bg-primary-subtle text-primary font-monospace"
                                        id="previewKodeSurat">KM</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Unit Kampus:</span>
                                    <span class="fw-semibold text-dark">PSDKU Pamekasan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Panduan Alur Persuratan --}}
                    <div class="card border-0 shadow-sm" style="border-radius: 14px; background: #f8fafc;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="bi bi-diagram-3 text-primary me-2"></i>Alur Pengiriman Surat
                            </h6>
                            <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-3">
                                <li class="d-flex gap-2">
                                    <span
                                        class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 22px; height: 22px;">1</span>
                                    <span><strong>Pengajuan Naskah:</strong> Pengirim memilih tujuan dan mengisi perihal
                                        beserta isi surat.</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <span
                                        class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 22px; height: 22px;">2</span>
                                    <span><strong>Verifikasi Petugas:</strong> Petugas persuratan memeriksa kelengkapan dan
                                        menerbitkan nomor surat resmi.</span>
                                </li>
                                <li class="d-flex gap-2">
                                    <span
                                        class="badge bg-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 22px; height: 22px;">3</span>
                                    <span><strong>Distribusi Otomatis:</strong> Surat langsung masuk ke kotak masuk penerima
                                        beserta dokumen PDF ber-kop resmi.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL PILIH PENERIMA --}}
            <div class="modal fade" id="modalPenerima" tabindex="-1" aria-labelledby="judulModalPenerima"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow" style="border-radius: 14px;">

                        <div class="modal-header border-bottom py-3 px-4">
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="judulModalPenerima">Pilih Penerima Surat</h5>
                                <small class="text-muted">Centang satu atau beberapa pengguna tujuan surat</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">
                            {{-- Search + Tombol Pilih Semua --}}
                            <div class="d-flex gap-2 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" id="cariPenerima"
                                        class="form-control bg-light border-start-0 ps-0"
                                        placeholder="Cari nama atau email...">
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm px-3 flex-shrink-0"
                                    id="btnPilihSemua">
                                    Pilih Semua
                                </button>
                            </div>

                            <div class="list-group" id="daftarPenerima" style="max-height: 320px; overflow-y: auto;">
                                @foreach ($users as $user)
                                    <label
                                        class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-2.5 penerima-item"
                                        style="cursor: pointer;">
                                        <input class="form-check-input pilihan-penerima mt-0" type="checkbox"
                                            name="kepada[]" value="{{ $user->id }}" data-nama="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            {{ in_array($user->id, old('kepada', [])) ? 'checked' : '' }}>

                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                            style="width: 36px; height: 36px; background: #e2e8f0; color: #334155; font-size: 13px;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-semibold text-dark text-truncate">{{ $user->name }}</div>
                                            <small class="text-muted d-block text-truncate">{{ $user->email }}</small>
                                        </div>
                                    </label>
                                @endforeach

                                @if ($users->isEmpty())
                                    <div class="text-center text-muted py-4">
                                        Belum ada pengguna lain yang terdaftar.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="modal-footer border-top py-2.5 px-4">
                            <span class="text-muted small fw-medium me-auto" id="jumlahPenerima">
                                0 penerima dipilih
                            </span>
                            <button type="button" class="btn btn-light border btn-sm px-3" id="btnResetPenerima">
                                Reset
                            </button>
                            <button type="button" class="btn btn-primary btn-sm px-4 fw-semibold"
                                data-bs-dismiss="modal">
                                Selesai
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    {{-- CDN Quill Rich Text Editor (Gratis & Ringan) --}}
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <style>
        .ql-toolbar.ql-snow {
            border: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background-color: #f8fafc;
            padding: 10px 14px;
        }

        .ql-container.ql-snow {
            border: none !important;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
        }

        .ql-editor {
            padding: 18px 20px;
            min-height: 270px;
        }

        .ql-editor p {
            margin-bottom: 0.65rem;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi Rich Text Editor
            const quill = new Quill('#editor-isi-surat', {
                theme: 'snow',
                placeholder: 'Tuliskan naskah isi surat di sini, atau pilih kerangka melalui tombol "Gunakan Template Surat"...',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }],
                        [{
                            'align': []
                        }],
                        ['clean']
                    ]
                }
            });

            const hiddenTextarea = document.getElementById('isi_surat');

            // Sinkronkan isi editor ke textarea setiap kali user mengetik
            quill.on('text-change', function() {
                const html = quill.root.innerHTML;
                hiddenTextarea.value = (quill.getText().trim().length === 0) ? '' : html;
            });

            // Kumpulan Template Surat Resmi yang Rapi & Terstruktur
            const templates = {
                undangan: `
        <p>Dengan hormat,</p>
        <p>Sehubungan dengan akan dilaksanakannya kegiatan koordinasi di lingkungan <strong>Politeknik Negeri Malang PSDKU Pamekasan</strong>, bersama ini kami mengharap kehadiran Bapak/Ibu/Saudara pada:</p>
        <p class="ql-indent-1"><strong>Hari / Tanggal :</strong> [Isi Hari & Tanggal]</p>
        <p class="ql-indent-1"><strong>Waktu :</strong> [Isi Waktu, misal: 09.00 WIB - Selesai]</p>
        <p class="ql-indent-1"><strong>Tempat :</strong> [Isi Ruangan / Lokasi]</p>
        <p class="ql-indent-1"><strong>Agenda :</strong> [Isi Agenda Rapat / Kegiatan]</p>
        <p>Mengingat pentingnya acara tersebut, dimohon kehadiran Bapak/Ibu/Saudara tepat pada waktunya. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.</p>
    `,
                permohonan: `
        <p>Dengan hormat,</p>
        <p>Dalam rangka mendukung kelancaran pelaksanaan kegiatan akademik/kemahasiswaan di <strong>Politeknik Negeri Malang PSDKU Pamekasan</strong>, bersama ini kami mengajukan permohonan izin untuk:</p>
        <p class="ql-indent-1"><strong>Nama Kegiatan :</strong> [Isi Nama Kegiatan]</p>
        <p class="ql-indent-1"><strong>Hari / Tanggal :</strong> [Isi Hari & Tanggal]</p>
        <p class="ql-indent-1"><strong>Waktu :</strong> [Isi Waktu Pelaksanaan]</p>
        <p class="ql-indent-1"><strong>Keterangan :</strong> [Isi Rincian Permohonan]</p>
        <p>Demikian surat permohonan ini kami sampaikan. Besar harapan kami agar permohonan ini dapat disetujui. Atas perhatian dan perkenannya, kami ucapkan terima kasih.</p>
    `,
                peminjaman: `
        <p>Dengan hormat,</p>
        <p>Sehubungan dengan akan diselenggarakannya kegiatan di lingkungan kampus <strong>Politeknik Negeri Malang PSDKU Pamekasan</strong>, bersama ini kami mengajukan permohonan peminjaman sarana/prasarana dengan rincian sebagai berikut:</p>
        <p class="ql-indent-1"><strong>Ruang / Peralatan :</strong> [Isi Nama Ruang atau Alat]</p>
        <p class="ql-indent-1"><strong>Hari / Tanggal :</strong> [Isi Hari & Tanggal]</p>
        <p class="ql-indent-1"><strong>Waktu Pemakaian :</strong> [Isi Jam Mulai - Selesai]</p>
        <p class="ql-indent-1"><strong>Keperluan :</strong> [Isi Tujuan Penggunaan]</p>
        <p>Kami berkomitmen menjaga ketertiban, kebersihan, serta keutuhan fasilitas selama digunakan. Atas perhatian dan bantuannya, kami ucapkan terima kasih.</p>
    `,
                edaran: `
        <p>Dengan hormat,</p>
        <p>Berdasarkan hasil koordinasi pimpinan <strong>Politeknik Negeri Malang PSDKU Pamekasan</strong>, dengan ini kami sampaikan pemberitahuan kepada seluruh civitas akademika bahwa:</p>
        <p class="ql-indent-1">1. [Tuliskan poin pemberitahuan pertama secara jelas]</p>
        <p class="ql-indent-1">2. [Tuliskan poin pemberitahuan kedua apabila ada]</p>
        <p>Demikian pemberitahuan ini disampaikan untuk menjadi perhatian dan dilaksanakan sebagaimana mestinya. Atas kerja samanya, kami ucapkan terima kasih.</p>
    `
            };

            // Event klik pilihan template
            document.querySelectorAll('.pilih-template').forEach(btn => {
                btn.addEventListener('click', function() {
                    const jenis = this.getAttribute('data-jenis');
                    if (quill.getText().trim() === '' || confirm(
                            'Ganti isi naskah saat ini dengan template yang dipilih?')) {
                        quill.clipboard.dangerouslyPasteHTML(templates[jenis]);
                        hiddenTextarea.value = quill.root.innerHTML;
                    }
                });
            });

            document.getElementById('btnBersihkanIsi')?.addEventListener('click', function() {
                if (quill.getText().trim() !== '' && confirm('Kosongkan seluruh isi naskah surat?')) {
                    quill.setText('');
                    hiddenTextarea.value = '';
                }
            });

            // --- Script Penerima, Kategori & Lampiran (Tetap sama seperti sebelumnya) ---
            const checkboxes = document.querySelectorAll('.pilihan-penerima');
            const chipsContainer = document.getElementById('chipsContainer');
            const placeholderPenerima = document.getElementById('placeholderPenerima');
            const jumlahPenerima = document.getElementById('jumlahPenerima');
            const badgeJumlahUtama = document.getElementById('badgeJumlahUtama');
            const cariPenerima = document.getElementById('cariPenerima');
            const jenisSurat = document.getElementById('jenis_surat');
            const inputPerihal = document.getElementById('perihal');
            const previewKodeSurat = document.getElementById('previewKodeSurat');
            const inputLampiran = document.getElementById('lampiran');
            const daftarFileLampiran = document.getElementById('daftarFileLampiran');

            jenisSurat.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                previewKodeSurat.textContent = selectedOption.getAttribute('data-kode') || 'KM';
                if (this.value !== '') {
                    inputPerihal.value = this.value;
                    inputPerihal.focus();
                }
            });

            function perbaruiPenerima() {
                const terpilih = Array.from(checkboxes).filter(item => item.checked);
                chipsContainer.querySelectorAll('.chip-penerima').forEach(el => el.remove());

                if (terpilih.length === 0) {
                    placeholderPenerima.classList.remove('d-none');
                } else {
                    placeholderPenerima.classList.add('d-none');
                    terpilih.forEach(item => {
                        const chip = document.createElement('span');
                        chip.className =
                            'chip-penerima badge bg-white text-dark border d-inline-flex align-items-center gap-2 px-2.5 py-1.5 fw-medium shadow-xs';
                        chip.style.fontSize = '0.82rem';
                        chip.innerHTML = `
                        <i class="bi bi-person-fill text-primary"></i>
                        <span>${item.dataset.nama}</span>
                        <button type="button" class="btn-close" style="font-size: 0.6rem;" aria-label="Hapus"></button>
                    `;
                        chip.querySelector('.btn-close').addEventListener('click', function() {
                            item.checked = false;
                            perbaruiPenerima();
                        });
                        chipsContainer.appendChild(chip);
                    });
                }

                jumlahPenerima.textContent = terpilih.length + ' penerima dipilih';
                badgeJumlahUtama.textContent = terpilih.length + ' penerima dipilih';
            }

            checkboxes.forEach(item => item.addEventListener('change', perbaruiPenerima));

            cariPenerima.addEventListener('input', function() {
                const kata = this.value.toLowerCase();
                document.querySelectorAll('.penerima-item').forEach(item => {
                    item.style.display = item.textContent.toLowerCase().includes(kata) ? '' :
                        'none';
                });
            });

            document.getElementById('btnPilihSemua')?.addEventListener('click', function() {
                document.querySelectorAll('.penerima-item').forEach(item => {
                    if (item.style.display !== 'none') {
                        item.querySelector('.pilihan-penerima').checked = true;
                    }
                });
                perbaruiPenerima();
            });

            document.getElementById('btnResetPenerima')?.addEventListener('click', function() {
                checkboxes.forEach(cb => cb.checked = false);
                perbaruiPenerima();
            });

            inputLampiran?.addEventListener('change', function() {
                daftarFileLampiran.innerHTML = '';
                if (this.files.length > 0) {
                    daftarFileLampiran.classList.remove('d-none');
                    Array.from(this.files).forEach(file => {
                        const ukuranKB = (file.size / 1024).toFixed(1);
                        const item = document.createElement('div');
                        item.className =
                            'd-flex align-items-center justify-content-between bg-white border rounded-2 px-3 py-2 mb-1 small';
                        item.innerHTML = `
                        <span class="text-truncate fw-medium text-dark">
                            <i class="bi bi-file-earmark-text text-primary me-2"></i>${file.name}
                        </span>
                        <span class="badge bg-light text-secondary border ms-2">${ukuranKB} KB</span>
                    `;
                        daftarFileLampiran.appendChild(item);
                    });
                } else {
                    daftarFileLampiran.classList.add('d-none');
                }
            });

            perbaruiPenerima();
        });
    </script>
@endsection
