<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mahasiswa - SIMANTAP PSDKU Pamekasan</title>
    <style>
        @page {
            margin: 1.5cm 1.5cm 1.8cm 1.5cm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #1e293b;
            line-height: 1.4;
        }
        /* Kop Surat Resmi */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #0f294a;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-logo {
            width: 72px;
            text-align: center;
            vertical-align: middle;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
        }
        .kop-kementerian {
            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .kop-institusi {
            font-size: 13pt;
            font-weight: bold;
            color: #0f294a;
            margin: 2px 0;
        }
        .kop-prodi {
            font-size: 10pt;
            font-weight: bold;
            margin: 1px 0;
        }
        .kop-alamat {
            font-size: 8pt;
            color: #475569;
            margin: 2px 0 0 0;
        }

        /* Judul Laporan */
        .judul-laporan {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-laporan h3 {
            margin: 0;
            font-size: 12pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f294a;
            text-decoration: underline;
        }
        .judul-laporan p {
            margin: 3px 0 0 0;
            font-size: 9pt;
            color: #64748b;
        }

        /* Info Ringkas */
        .meta-table {
            width: 100%;
            margin-bottom: 10px;
            font-size: 9pt;
        }

        /* Tabel Data Utama */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.8pt;
        }
        .data-table th {
            background-color: #0f294a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 8px 8px;
            border: 1px solid #0f294a;
            text-transform: uppercase;
            font-size: 8pt;
        }
        .data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .foto-mhs {
            width: 32px;
            height: 40px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
        }

        /* Blok Tanda Tangan */
        .ttd-wrapper {
            width: 100%;
            margin-top: 28px;
            page-break-inside: avoid;
        }
        .ttd-box {
            width: 280px;
            float: right;
            text-align: left;
            font-size: 9.5pt;
        }
        .ttd-line {
            white-space: nowrap;
        }

        /* Footer Halaman */
        .footer {
            position: fixed;
            bottom: -1cm;
            left: 0;
            right: 0;
            font-size: 8pt;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    {{-- 1. KOP SURAT RESMI --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if(file_exists(public_path('images/logo-polinema.png')))
                    <img src="{{ public_path('images/logo-polinema.png') }}" width="64" alt="Logo">
                @endif
            </td>
            <td class="kop-text">
                <p class="kop-kementerian">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</p>
                <p class="kop-institusi">POLITEKNIK NEGERI MALANG</p>
                <p class="kop-prodi">PROGRAM STUDI D-III MANAJEMEN INFORMATIKA — PSDKU PAMEKASAN</p>
                <p class="kop-alamat">Jl. Raya Tlanakan, Pamekasan, Jawa Timur • Laman: psdkupamekasan.polinema.ac.id</p>
            </td>
        </tr>
    </table>

    {{-- 2. JUDUL DOKUMEN --}}
    <div class="judul-laporan">
        <h3>Laporan Data Mahasiswa Aktif</h3>
        <p>SIMANTAP - Sistem Informasi Manajemen Administrasi dan Tata Persuratan</p>
    </div>

    {{-- 3. METADATA CETAK --}}
    <table class="meta-table">
        <tr>
            <td><strong>Total Mahasiswa:</strong> {{ $mhs->count() }} Orang (L: {{ $mhs->where('j_kel', 'L')->count() }} | P: {{ $mhs->where('j_kel', 'P')->count() }})</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    {{-- 4. TABEL DATA RINGKAS & PROPORSIONAL --}}
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                {{-- <th class="text-center" style="width: 42px;">Foto</th> --}}
                <th style="width: 95px;">NIM</th>
                <th>Nama Lengkap</th>
                <th style="width: 175px;">Tempat, Tgl Lahir</th>
                <th class="text-center" style="width: 35px;">L/P</th>
                <th style="width: 95px;">No. Telepon</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mhs as $data)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    {{-- <td class="text-center">
                        @if ($data->foto && file_exists(public_path('storage/' . $data->foto)))
                            <img src="{{ public_path('storage/' . $data->foto) }}" class="foto-mhs">
                        @else
                            <span style="color: #94a3b8; font-size: 7.5pt;">-</span>
                        @endif
                    </td> --}}
                    <td class="fw-bold">{{ $data->nim }}</td>
                    <td class="fw-bold">{{ $data->nama ?? '-' }}</td>
                    <td style="white-space: nowrap;">
                        {{ $data->tempat_lahir ?? '-' }},
                        {{ $data->tgl_lahir ? \Carbon\Carbon::parse($data->tgl_lahir)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-center">{{ $data->j_kel ?? '-' }}</td>
                    <td>{{ $data->no_telp ?? '-' }}</td>
                    <td>{{ $data->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 16px;">Belum ada data mahasiswa terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>    

  {{-- 5. BLOK PENGESAHAN / TANDA TANGAN --}}
    <table style="width: 100%; margin-top: 65px; page-break-inside: avoid;">
        <tr>
            <td style="width: 90%;"></td>
            <td style="width: 32%; font-size: 9.5pt; line-height: 1.5; vertical-align: top;">
                Pamekasan, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Mengetahui,<br>
                <strong>Koordinator Program Studi,</strong>
                <br><br><br><br>
                <strong style="text-decoration: underline;">( ........................................ )</strong><br>
                NIP. ...................................
            </td>
        </tr>
    </table>

    {{-- 6. FOOTER DOKUMEN --}}
    <div class="footer">
        Dicetak otomatis melalui SIMANTAP Polinema PSDKU Pamekasan • {{ auth()->user()->name ?? 'Administrator' }}
    </div>

</body>
</html>