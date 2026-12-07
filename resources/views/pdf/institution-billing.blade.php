<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan & Tagihan B2B — {{ $institution->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 3px solid #0F4C81; padding-bottom: 12px; margin-bottom: 22px; }
        .brand { font-size: 20px; font-weight: bold; color: #0F4C81; }
        .brand span { color: #0D9488; }
        .meta { font-size: 10px; color: #64748b; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 14px; margin-bottom: 20px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th { background: #0F4C81; color: #ffffff; text-align: left; padding: 9px 10px; font-size: 11px; }
        table.data td { border-bottom: 1px solid #e2e8f0; padding: 9px 10px; font-size: 11px; }
        .total-row td { background: #f1f5f9; font-weight: bold; font-size: 12px; color: #0F4C81; border-top: 2px solid #0F4C81; }
        .note { margin-top: 24px; padding: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 10px; color: #065f46; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="brand">MedMind <span>Care</span></div>
                    <div class="meta">Laporan Pemanfaatan Layanan Kesehatan & Kesejahteraan Mitra (B2B)</div>
                </td>
                <td style="text-align: right;">
                    <strong>INVOICE & REKAPITULASI BULANAN</strong><br>
                    Periode: {{ now()->translatedFormat('F Y') }}<br>
                    Tanggal Cetak: {{ now()->format('d/m/Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 60%;">
                    <strong>Ditagihkan Kepada:</strong><br>
                    <span style="font-size: 14px; font-weight: bold; color: #0F4C81;">{{ $institution->name }}</span><br>
                    Kategori Mitra: {{ strtoupper($institution->type) }}<br>
                    Domain Terdaftar: {{ $institution->email_domain ?? '-' }} (Kode: {{ $institution->access_code ?? '-' }})
                </td>
                <td style="width: 40%; text-align: right;">
                    <strong>Ringkasan Kepesertaan:</strong><br>
                    Total Anggota Aktif: <strong>{{ $membersCount }} orang</strong><br>
                    Kuota Subsidi: <strong>{{ $institution->monthly_quota_per_user }} sesi / bulan</strong>
                </td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th style="text-align: center;">Jumlah Sesi</th>
                <th style="text-align: right;">Tarif Kontrak / Sesi</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Layanan Telekonsultasi Medis & Konseling Psikologis Bersubsidi (Cashless B2B)</td>
                <td style="text-align: center;">{{ $subsidizedCount }} sesi</td>
                <td style="text-align: right;">Rp{{ number_format($unitPrice, 0, ',', '.') }}</td>
                <td style="text-align: right;">Rp{{ number_format($totalAmount, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3">TOTAL TAGIHAN PERIODE INI</td>
                <td style="text-align: right;">Rp{{ number_format($totalAmount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="note">
        <strong>Catatan Kepatuhan Privasi (UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi):</strong><br>
        Demi menjaga kerahasiaan medis dan psikologis pasien, laporan penagihan ini hanya memuat jumlah agregat pemanfaatan kuota tanpa mencantumkan nama pasien, skor skrining triase, maupun rincian diagnosis individu.
    </div>
</body>
</html>