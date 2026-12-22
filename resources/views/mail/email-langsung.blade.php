<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $subjek }}</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 32px 15px;">
        <tr>
            <td align="center">
                <table width="580" cellpadding="0" cellspacing="0"
                    style="max-width: 580px; width: 100%; background-color: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);">

                    {{-- Header Identitas Kampus --}}
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #0b2447 0%, #1d4ed8 100%); padding: 26px 32px; color: #ffffff;">
                            <div
                                style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; color: #93c5fd; font-weight: 700;">
                                Notifikasi Surat Masuk
                            </div>
                            <div style="font-size: 18px; font-weight: 700; margin-top: 4px;">
                                Portal Persuratan Polinema PSDKU Pamekasan
                            </div>
                        </td>
                    </tr>

                    {{-- Body Email --}}
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 18px 0; font-size: 15px; line-height: 1.6; color: #334155;">
                                Yth. Bapak/Ibu/Saudara,<br>
                                Anda menerima satu surat resmi baru melalui Sistem Informasi Persuratan kampus dengan
                                rincian sebagai berikut:
                            </p>

                            {{-- Kartu Ringkasan Metadata Surat --}}
                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; border-radius: 8px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 18px 20px; font-size: 14px; line-height: 1.7;">
                                        <div style="margin-bottom: 6px;">
                                            <span style="color: #64748b; display: inline-block; width: 120px;">Perihal
                                                Surat</span>
                                            <strong style="color: #0f172a;">: {{ $subjek }}</strong>
                                        </div>
                                        <div style="margin-bottom: 6px;">
                                            <span
                                                style="color: #64748b; display: inline-block; width: 120px;">Pengirim</span>
                                            <span style="color: #1e293b; font-weight: 600;">: {{ $namaPengirim }}</span>
                                        </div>
                                        <div>
                                            <span style="color: #64748b; display: inline-block; width: 120px;">Email
                                                Pengirim</span>
                                            <span>: <a href="mailto:{{ $emailPengirim }}"
                                                    style="color: #2563eb; text-decoration: none;">{{ $emailPengirim }}</a></span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            {{-- Cuplikan Singkat Isi Surat (Tanpa Tag HTML) --}}
                            <div
                                style="font-size: 13.5px; color: #64748b; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px 16px; margin-bottom: 28px; line-height: 1.6;">
                                <strong
                                    style="color: #475569; display: block; margin-bottom: 4px; font-size: 12px; text-transform: uppercase;">Ringkasan
                                    Naskah:</strong>
                                "{{ \Illuminate\Support\Str::limit(trim(strip_tags($pesan)), 180) }}"
                            </div>

                            {{-- Tombol CTA Utama --}}
                            <div style="text-align: center; margin-bottom: 12px;">
                                <a href="{{ $urlSurat }}?from=email" target="_blank"
                                    style="display: inline-block; background-color: #1d4ed8; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14.5px; padding: 13px 32px; border-radius: 8px; box-shadow: 0 4px 10px rgba(29, 78, 216, 0.25);">
                                    Buka &amp; Baca Naskah Surat
                                </a>
                            </div>

                            <p style="margin: 16px 0 0 0; font-size: 12.5px; color: #94a3b8; text-align: center;">
                                Klik tombol di atas untuk melihat lembar surat lengkap beserta lampiran dan mencatat
                                tanda terima baca.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer Email --}}
                    <tr>
                        <td
                            style="background-color: #f8fafc; padding: 18px 32px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 12px; color: #64748b; line-height: 1.5;">
                            Email ini dikirim secara otomatis oleh <strong>{{ config('app.name') }}</strong><br>
                            Politeknik Negeri Malang — PSDKU Kabupaten Pamekasan
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
