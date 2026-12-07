<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekomendasi Klinis — Sesi #{{ $consultation->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 3px solid #0F4C81; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #0F4C81; }
        .brand span { color: #0D9488; }
        .subtitle { font-size: 10px; color: #64748b; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin-bottom: 16px; }
        .label { font-size: 10px; font-weight: bold; text-transform: uppercase; color: #0F4C81; margin-bottom: 4px; }
        .section { margin-bottom: 16px; }
        .footer { margin-top: 30px; border-top: 1px solid #cbd5e1; padding-top: 12px; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">MedMind <span>Care</span></div>
                    <div class="subtitle">Platform Telekonsultasi Medis & Konseling Psikologis Digital</div>
                </td>
                <td style="text-align: right;">
                    <strong>DOKUMEN KLINIS RESMI</strong><br>
                    No. Sesi: #MM-{{ str_pad($consultation->id, 5, '0', STR_PAD_LEFT) }}<br>
                    Tanggal: {{ $consultation->updated_at->format('d/m/Y H:i') }} WIB
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table>
            <tr>
                <td style="width: 50%;">
                    <div class="label">Data Pasien</div>
                    <strong>{{ $consultation->patient->name }}</strong><br>
                    Email: {{ $consultation->patient->email }}
                </td>
                <td style="width: 50%;">
                    <div class="label">Praktisi Penanggung Jawab</div>
                    <strong>{{ $consultation->practitioner->name }}</strong><br>
                    Spesialisasi: {{ $consultation->practitioner->practitionerProfile->specialization ?? '-' }}<br>
                    No. Izin ({{ $consultation->practitioner->practitionerProfile->license_type ?? 'STR/SIPP' }}):
                    <strong>{{ $consultation->practitioner->practitionerProfile->license_number ?? '-' }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="label">Rekomendasi Klinis & Evaluasi</div>
        <div class="box" style="background: #ffffff;">
            {!! nl2br(e($consultation->clinical_recommendation)) !!}
        </div>
    </div>

    @if($consultation->prescription_notes)
        <div class="section">
            <div class="label">Resep Digital / Rencana Intervensi Terapi</div>
            <div class="box" style="background: #ffffff; border-color: #0D9488;">
                {!! nl2br(e($consultation->prescription_notes)) !!}
            </div>
        </div>
    @endif

    <div class="section">
        <div class="label">Rencana Tindak Lanjut</div>
        <p><strong>{{ $consultation->follow_up_action }}</strong></p>
    </div>

    <div class="footer">
        <table>
            <tr>
                <td style="width: 75%;">
                    <strong>Verifikasi Keaslian Dokumen:</strong><br>
                    Dokumen ini diterbitkan secara elektronik oleh MedMind Care dan sah tanpa tanda tangan basah.<br>
                    Tautan validasi resmi: <span style="color: #0F4C81;">{{ $verifyUrl }}</span>
                </td>
                <td style="width: 25%; text-align: right;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($verifyUrl) }}" width="80" height="80" alt="QR Verifikasi">
                </td>
            </tr>
        </table>
    </div>
</body>
</html>