<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naskah Surat - {{ $surat->perihal }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e2e8f0;
            color: #1e293b;
        }
        .kertas-surat {
            background: #ffffff;
            max-width: 820px;
            margin: 0 auto;
            padding: 48px 56px;
            border-radius: 6px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000000;
        }
        @media (max-width: 768px) {
            .kertas-surat { padding: 28px 22px; }
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 22px;
        }
        .isi-naskah p { margin-bottom: 10px; text-align: justify; }
        .isi-naskah ol, .isi-naskah ul { list-style-type: none; padding-left: 28px; margin-bottom: 10px; }
        .isi-naskah .ql-indent-1 { padding-left: 28px; margin-bottom: 4px; }
    </style>
</head>
<body>

    @php
        $tanggalSurat = \Carbon\Carbon::parse($surat->tanggal_diproses ?? $surat->created_at)->locale('id');
        $pengirim = $surat->pengirim;

        $perihalLower = strtolower($surat->perihal);
        if (str_contains($perihalLower, 'undangan')) $kodeKlasifikasi = 'UND';
        elseif (str_contains($perihalLower, 'laporan')) $kodeKlasifikasi = 'LAP';
        elseif (str_contains($perihalLower, 'peminjaman')) $kodeKlasifikasi = 'PMJ';
        elseif (str_contains($perihalLower, 'permohonan') || str_contains($perihalLower, 'izin')) $kodeKlasifikasi = 'PRM';
        elseif (str_contains($perihalLower, 'pemberitahuan') || str_contains($perihalLower, 'edaran')) $kodeKlasifikasi = 'EDR';
        else $kodeKlasifikasi = 'KM';

        $nomorUrut = \App\Models\SuratKeluar::where('status_persetujuan', 'disetujui')
            ->whereYear('created_at', $tanggalSurat->format('Y'))
            ->where('id', '<=', $surat->id)
            ->count();

        $nomorSurat = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT) . '/PSDKU.PMK-Adm/' . $kodeKlasifikasi . '/' . $tanggalSurat->format('Y');
    @endphp

    <nav class="bg-white border-bottom shadow-sm py-2.5 mb-4">
        <div class="container d-flex justify-content-between align-items-center" style="max-width: 820px;">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5" style="font-size: 0.78rem;">
                <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi &amp; Tercatat Dibaca
            </span>

            <a href="{{ auth()->check() ? route('surat-masuk.index') : route('login') }}" class="btn btn-primary btn-sm fw-medium px-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Portal
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="kertas-surat">
            <div class="kop-surat d-flex align-items-center gap-3">
                <img src="{{ asset('images/Logo-polinema.png') }}" alt="Logo Polinema" style="width: 85px; height: auto;">
                <div class="text-center flex-grow-1">
                    <div style="font-size: 11pt; text-transform: uppercase; line-height: 1.2;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,<br>DAN TEKNOLOGI</div>
                    <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; line-height: 1.25;">POLITEKNIK NEGERI MALANG</div>
                    <div style="font-size: 11.5pt; font-weight: bold; text-transform: uppercase; line-height: 1.2;">PROGRAM STUDI DILUAR KAMPUS UTAMA<br>KABUPATEN PAMEKASAN</div>
                    <div style="font-size: 9pt; margin-top: 2px; line-height: 1.2;">Jalan Stadion IX Nomor 3 Lawangan Daya, Pademawu, Pamekasan 69323<br>Laman pamekasan.polinema.ac.id</div>
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 18px;">
                <tr>
                    <td style="width: 14%;">Nomor</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 50%;">{{ $nomorSurat }}</td>
                    <td style="width: 34%; text-align: right;">Pamekasan, {{ $tanggalSurat->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td colspan="2">{{ $surat->lampiran->count() > 0 ? $surat->lampiran->count() . ' berkas' : '-' }}</td>
                </tr>
                <tr>
                    <td>Hal</td>
                    <td>:</td>
                    <td colspan="2"><strong>{{ $surat->perihal }}</strong></td>
                </tr>
            </table>

            <div style="margin-bottom: 18px;">
                Yth.<br>
                @foreach ($surat->kepada as $item)
                    <strong>{{ $item->penerima->name ?? '-' }}</strong><br>
                @endforeach
                di Tempat
            </div>

            <div class="isi-naskah">{!! $surat->isi_surat !!}</div>

            <div class="d-flex justify-content-end mt-4 pt-2">
                <div style="min-width: 220px; text-align: left;">
                    Hormat kami,<br>Pengirim Surat,<div style="height: 68px;"></div>
                    <strong><u>{{ $pengirim->name ?? '-' }}</u></strong><br>
                    @if (optional($pengirim->mahasiswa)->nim) NIM. {{ $pengirim->mahasiswa->nim }}
                    @elseif (optional($pengirim->pegawai)->nip) NIP. {{ $pengirim->pegawai->nip }}
                    @endif
                </div>
            </div>
        </div>

        @if ($surat->lampiran->isNotEmpty())
            <div class="card border-0 shadow-sm mt-3 mx-auto" style="max-width: 820px; border-radius: 10px;">
                <div class="card-body p-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="fw-semibold text-dark small">
                        <i class="bi bi-paperclip text-primary me-1"></i> Berkas Lampiran ({{ $surat->lampiran->count() }}):
                    </span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($surat->lampiran as $file)
                            <a href="{{ asset('storage/' . $file->lampiran) }}" target="_blank"
                                class="btn btn-light border btn-sm fw-medium">
                                <i class="bi bi-file-earmark-arrow-down text-primary me-1"></i>
                                {{ basename($file->lampiran) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

</body>
</html>