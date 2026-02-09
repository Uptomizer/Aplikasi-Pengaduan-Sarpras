<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { 
            margin: 0.8cm; 
            size: A4 landscape; /* Landscape agar ruang deskripsi lebih luas */
        }
        
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            color: #000; 
            line-height: 1.2; 
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }

        /* Kop Surat Minimalis Profesional */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        
        .header-title {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .meta-info {
            margin-bottom: 15px;
            font-size: 9pt;
        }

        /* Tabel Utama Mengikuti Style Gambar yang Anda Kirim */
        table.main-table { 
            width: 100%; 
            border-collapse: collapse; 
            table-layout: fixed;
        }

        table.main-table th { 
            border: 1px solid #000; 
            padding: 8px 4px; 
            text-align: left; 
            text-transform: uppercase;
            font-size: 8pt;
            background-color: #f0f0f0; /* Grey light header */
        }

        table.main-table td { 
            border: 1px solid #000; 
            padding: 6px 4px; 
            vertical-align: middle;
            word-wrap: break-word;
            font-size: 8.5pt;
        }

        /* Stripe effect untuk baris agar mudah dibaca seperti count sheet */
        table.main-table tr:nth-child(even) {
            background-color: #fafafa;
        }

        /* Status & Badge */
        .status-text {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5pt;
        }

        /* Footer / Signature Area */
        .footer-section {
            margin-top: 30px;
            width: 100%;
        }

        .signature-table {
            width: 100%;
            border: none;
        }

        .signature-table td {
            border: none;
            width: 33%;
            text-align: center;
            vertical-align: top;
        }

        .sig-line {
            margin-top: 60px;
            border-bottom: 1px solid #000;
            width: 180px;
            display: inline-block;
        }

        .timestamp {
            font-size: 8pt;
            color: #555;
            font-style: italic;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <h1 class="header-title">Laporan Rekapitulasi Aspirasi</h1>
                <div style="font-size: 10pt; margin-top: 5px;">Sistem Inventaris & Koperasi Sekolah (SKIKS)</div>
            </td>
            <td style="width: 30%; text-align: right; vertical-align: bottom;">
                <div class="timestamp">Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <div class="meta-info">
        <strong>Periode:</strong> {{ now()->translatedFormat('F Y') }} <br>
        <strong>Lokasi:</strong> SKIKS Pusat Gedung Sarpras
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 25px; text-align: center;">No</th>
                <th style="width: 120px;">Siswa / Pelapor</th>
                <th style="width: 70px; text-align: center;">Tanggal</th>
                <th style="width: 100px;">Kategori</th>
                <th>Subjek & Deskripsi Detail</th>
                <th style="width: 90px; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aspirations as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->user->name }}</strong><br>
                    <small>{{ $item->user->email }}</small>
                </td>
                <td style="text-align: center;">{{ $item->created_at->format('d/m/Y') }}</td>
                <td>{{ $item->category }}</td>
                <td>
                    <strong>{{ $item->subject }}</strong><br>
                    <div style="font-size: 8pt; color: #333; margin-bottom: 4px;">{{ $item->description }}</div>
                    
                    @if($item->feedback)
                        <div style="border-top: 0.5px solid #eee; padding-top: 2px; font-style: italic;">
                            <span style="font-weight: bold;">Feedback:</span> {{ $item->feedback->feedback_message }}
                        </div>
                    @endif
                </td>
                <td style="text-align: center;">
                    <span class="status-text">{{ $item->status }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada data laporan ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-section">
        <table class="signature-table">
            <tr>
                <td>
                    <p>Dibuat Oleh,</p>
                    <div class="sig-line"></div>
                    <p><strong>Admin Sistem SKIKS</strong></p>
                </td>
                <td>
                    </td>
                <td>
                    <p>Surabaya, {{ now()->translatedFormat('d F Y') }}<br>Menyetujui,</p>
                    <div class="sig-line"></div>
                    <p><strong>Kepala Sarana Prasarana</strong></p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>