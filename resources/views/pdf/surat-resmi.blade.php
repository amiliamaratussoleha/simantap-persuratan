<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Resmi - {{ $surat->perihal }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm 1.8cm 2.2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000;
        }

        /* KOP SURAT RESMI POLINEMA PSDKU PAMEKASAN */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            margin-bottom: 18px;
        }

        .kop-logo {
            width: 125px;
            text-align: center;
            vertical-align: middle;
            padding-bottom: 8px;
        }

        .kop-text {
            text-align: center;
            vertical-align: middle;
            padding-bottom: 8px;
            padding-right: 15px;
        }

        .kop-baris-1 {
            font-size: 12pt;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.2;
        }

        .kop-baris-2 {
            font-size: 13.5pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
            line-height: 1.2;
        }

        .kop-baris-3 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
            line-height: 1.2;
        }

        .kop-alamat {
            font-size: 9.5pt;
            margin-top: 3px;
            line-height: 1.2;
        }

        /* META NOMOR, LAMPIRAN, HAL & TANGGAL */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .meta-table td {
            vertical-align: top;
            padding: 1.5px 0;
        }

        /* TUJUAN SURAT */
        .tujuan-surat {
            margin-bottom: 16px;
        }

        /* ISI SURAT */
        .isi-surat p {
            margin: 0 0 8px 0;
            text-align: justify;
        }

        .isi-surat ul,
        .isi-surat ol {
            list-style-type: none;
            margin: 6px 0 10px 28px;
            padding: 0;
        }

        .isi-surat li {
            margin-bottom: 4px;
        }

        .ql-indent-1 {
            padding-left: 28px;
            margin-bottom: 4px !important;
        }

        /* TANDA TANGAN PENGIRIM DI POJOK KANAN */
        .ttd-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .ttd-spacer {
            width: 60%;
        }

        .ttd-kanan {
            width: 40%;
            text-align: right;
            vertical-align: top;
        }
    </style>
</head>

<body>

    @php
        $tanggalSurat = \Carbon\Carbon::parse($surat->tanggal_diproses ?? $surat->created_at)->locale('id');
        $pengirim = $surat->pengirim;
        $logoPath = public_path('images/Logo-polinema.png');

        // Tentukan kode klasifikasi otomatis berdasarkan kata kunci Perihal
        $perihalLower = strtolower($surat->perihal);
        if (str_contains($perihalLower, 'undangan')) {
            $kodeKlasifikasi = 'UND';
        } elseif (str_contains($perihalLower, 'laporan')) {
            $kodeKlasifikasi = 'LAP';
        } elseif (str_contains($perihalLower, 'peminjaman')) {
            $kodeKlasifikasi = 'PMJ';
        } elseif (str_contains($perihalLower, 'permohonan') || str_contains($perihalLower, 'izin')) {
            $kodeKlasifikasi = 'PRM';
        } elseif (str_contains($perihalLower, 'pemberitahuan') || str_contains($perihalLower, 'edaran')) {
            $kodeKlasifikasi = 'EDR';
        } else {
            $kodeKlasifikasi = 'KM'; // Default Kemahasiswaan
        }

        // Nomor urut rapi berdasarkan jumlah surat yang disetujui s/d surat ini di tahun yang sama
        $nomorUrut = \App\Models\SuratKeluar::where('status_persetujuan', 'disetujui')
            ->whereYear('created_at', $tanggalSurat->format('Y'))
            ->where('id', '<=', $surat->id)
            ->count();

        $nomorSurat =
            str_pad($nomorUrut, 3, '0', STR_PAD_LEFT) .
            '/PSDKU.PMK-Adm/' .
            $kodeKlasifikasi .
            '/' .
            $tanggalSurat->format('Y');
    @endphp

    <!-- KOP SURAT -->
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if (file_exists($logoPath))
                    <img src="{{ $logoPath }}" style="width: 115px; height: auto;" alt="Logo Polinema">
                @endif
            </td>
            <td class="kop-text">
                <div class="kop-baris-1">
                    KEMENTERIAN PENDIDIKAN TINGGI, SAINS,<br>
                    DAN TEKNOLOGI
                </div>
                <div class="kop-baris-2">
                    POLITEKNIK NEGERI MALANG
                </div>
                <div class="kop-baris-3">
                    PROGRAM STUDI DILUAR KAMPUS UTAMA<br>
                    KABUPATEN PAMEKASAN
                </div>
                <div class="kop-alamat">
                    Jalan Stadion IX Nomor 3 Lawangan Daya, Pademawu, Pamekasan 69323<br>
                    Laman pamekasan.polinema.ac.id
                </div>
            </td>
        </tr>
    </table>

    <!-- NOMOR, LAMPIRAN, HAL & TANGGAL -->
    <table class="meta-table">
        <tr>
            <td style="width: 13%;">Nomor</td>
            <td style="width: 2%;">:</td>
            <td style="width: 53%;">{{ $nomorSurat }}</td>
            <td style="width: 32%; text-align: right;">Pamekasan, {{ $tanggalSurat->translatedFormat('d F Y') }}</td>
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

    <!-- KEPADA YTH -->
    <div class="tujuan-surat">
        Yth.<br>
        @foreach ($surat->kepada as $item)
            <strong>{{ $item->penerima->name ?? '-' }}</strong><br>
        @endforeach
        di Tempat
    </div>

    <!-- ISI SURAT -->
    <div class="isi-surat">
        {!! $surat->isi_surat !!}
    </div>

    <!-- TANDA TANGAN PENGIRIM SURAT -->
    <table class="ttd-table">
        <tr>
            <td class="ttd-spacer">&nbsp;</td>
            <td class="ttd-kanan">
                Hormat kami,<br>
                Pengirim Surat,
                <br><br><br><br>
                <strong><u>{{ $pengirim->name ?? '-' }}</u></strong><br>
                @if (optional($pengirim->mahasiswa)->nim)
                    NIM. {{ $pengirim->mahasiswa->nim }}
                @elseif (optional($pengirim->pegawai)->nip)
                    NIP. {{ $pengirim->pegawai->nip }}
                @endif
            </td>
        </tr>
    </table>
</body>

</html>
