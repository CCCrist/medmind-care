<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @php
        $isReferral = $consultation->follow_up_action === 'Rujukan Tatap Muka / Spesialis';
        $isPsych = ($consultation->triageAssessment->category ?? 'medical') === 'psychological';
        $docTitle = $isReferral
            ? ($isPsych ? 'SURAT RUJUKAN PSIKOLOGIS / PSIKIATRI' : 'SURAT RUJUKAN MEDIS')
            : 'DOKUMEN KLINIS RESMI & E-PRESCRIPTION';
        $refPrefix = $isReferral ? 'RUJ' : 'MM';
        $rxOrder = $consultation->prescriptionOrder;
    @endphp
    <title>{{ $docTitle }} — Sesi #{{ $consultation->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 3px solid {{ $isReferral ? '#0D9488' : '#0F4C81' }}; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 20px; font-weight: bold; color: #0F4C81; }
        .brand span { color: #0D9488; }
        .subtitle { font-size: 10px; color: #64748b; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin-bottom: 14px; }
        .referral-to { background: #f0fdfa; border: 1px solid #99f6e4; border-left: 4px solid #0D9488; border-radius: 6px; padding: 12px; margin-bottom: 14px; }
        .rx-banner { background: #eff6ff; border: 1px solid #bfdbfe; border-left: 4px solid #0F4C81; border-radius: 6px; padding: 10px 12px; margin-bottom: 10px; }
        .label { font-size: 10px; font-weight: bold; text-transform: uppercase; color: #0F4C81; margin-bottom: 4px; }
        .section { margin-bottom: 14px; }
        .footer { margin-top: 24px; border-top: 1px solid #cbd5e1; padding-top: 12px; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        table.rx-table th { background: #0F4C81; color: #ffffff; text-align: left; padding: 7px 9px; font-size: 10px; }
        table.rx-table td { border-bottom: 1px solid #e2e8f0; padding: 7px 9px; font-size: 11px; background: #ffffff; }
        table.rx-table tr.total td { background: #f1f5f9; font-weight: bold; color: #0F4C81; }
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
                    <strong style="color: {{ $isReferral ? '#0D9488' : '#0F4C81' }};">{{ $docTitle }}</strong><br>
                    No. Dokumen: #{{ $refPrefix }}-{{ str_pad($consultation->id, 5, '0', STR_PAD_LEFT) }}<br>
                    Tanggal: {{ $consultation->updated_at->format('d/m/Y H:i') }} WIB
                </td>
            </tr>
        </table>
    </div>

    @if($isReferral)
        <div class="referral-to">
            <div class="label" style="color: #0D9488;">Kepada Yth.</div>
            <strong>{{ $isPsych ? 'Psikiater / Psikolog Klinis / Poli Kesehatan Jiwa Rumah Sakit Tujuan' : 'Dokter Spesialis / Poli Umum / Fasilitas Kesehatan Tingkat Lanjut' }}</strong><br>
            <span style="font-size: 11px; color: #334155;">
                Mohon pemeriksaan fisik dan penanganan tatap muka lebih lanjut terhadap pasien berikut berdasarkan hasil skrining pra-konseling dan evaluasi telekonsultasi kami:
            </span>
        </div>
    @endif

    <div class="box">
        <table>
            <tr>
                <td style="width: 50%;">
                    <div class="label">Identitas Pasien</div>
                    <strong>{{ $consultation->patient->name }}</strong><br>
                    Email: {{ $consultation->patient->email }}<br>
                    Waktu Konsultasi: {{ ($consultation->scheduled_at ?? $consultation->created_at)->format('d/m/Y H:i') }} WIB
                </td>
                <td style="width: 50%;">
                    <div class="label">Praktisi Perujuk / Penanggung Jawab</div>
                    <strong>{{ $consultation->practitioner->name }}</strong><br>
                    Spesialisasi: {{ $consultation->practitioner->practitionerProfile->specialization ?? '-' }}<br>
                    No. Izin ({{ $consultation->practitioner->practitionerProfile->license_type ?? 'STR/SIPP' }}):
                    <strong>{{ $consultation->practitioner->practitionerProfile->license_number ?? '-' }}</strong>
                </td>
            </tr>
        </table>
    </div>

    @if($isReferral && $consultation->triageAssessment?->ai_soap_summary)
        <div class="section">
            <div class="label">Ringkasan Anamnesis & Skrining Klinis (SOAP)</div>
            <div class="box" style="background: #ffffff; font-size: 11px;">
                {!! nl2br(e($consultation->triageAssessment->ai_soap_summary)) !!}
            </div>
        </div>
    @endif

    <div class="section">
        <div class="label">{{ $isReferral ? 'Alasan Rujukan & Evaluasi Klinis' : 'Rekomendasi Klinis & Evaluasi' }}</div>
        <div class="box" style="background: #ffffff;">
            {!! nl2br(e($consultation->clinical_recommendation)) !!}
        </div>
    </div>

    @if($rxOrder && $rxOrder->items->isNotEmpty())
        <div class="section">
            <div class="label">Rincian E-Prescription Terstruktur</div>
            <div class="rx-banner">
                <table>
                    <tr>
                        <td>
                            <span style="font-size: 10px; color: #475569;">Kode Token Penebusan Apotek:</span><br>
                            <strong style="font-size: 14px; color: #0F4C81; letter-spacing: 0.5px;">{{ $rxOrder->rx_code }}</strong>
                        </td>
                        <td style="text-align: right;">
                            <span style="font-size: 10px; color: #475569;">Apotek Mitra Tujuan:</span><br>
                            <strong>{{ $rxOrder->pharmacy->name ?? 'Belum dipilih pasien' }}</strong>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="rx-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 38%;">Nama Obat</th>
                        <th style="width: 29%;">Aturan Pakai</th>
                        <th style="width: 10%; text-align: center;">Jml</th>
                        <th style="width: 18%; text-align: right;">Estimasi Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rxOrder->items as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><strong>{{ $item->medicine_name }}</strong></td>
                            <td>{{ $item->dosage }}</td>
                            <td style="text-align: center;">{{ $item->quantity }}x</td>
                            <td style="text-align: right;">Rp{{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="total">
                        <td colspan="4">Total Estimasi Biaya Obat</td>
                        <td style="text-align: right;">Rp{{ number_format($rxOrder->total_medicine_cost, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    @if($consultation->prescription_notes)
        <div class="section">
            <div class="label">{{ $isReferral ? 'Terapi Awal / Catatan Pengantar' : 'Catatan Tambahan & Instruksi Terapi Praktisi' }}</div>
            <div class="box" style="background: #ffffff; border-color: #0D9488;">
                {!! nl2br(e($consultation->prescription_notes)) !!}
            </div>
        </div>
    @endif

    <div class="section">
        <div class="label">Status Tindak Lanjut</div>
        <p><strong>{{ $consultation->follow_up_action }}</strong></p>
    </div>

    <div class="footer">
        <table>
            <tr>
                <td style="width: 75%;">
                    <strong>Verifikasi Keaslian Dokumen:</strong><br>
                    {{ $isReferral ? 'Surat rujukan ini' : 'Dokumen ini' }} diterbitkan secara elektronik oleh MedMind Care dan sah tanpa tanda tangan basah.<br>
                    Tautan validasi resmi: <span style="color: #0F4C81;">{{ $verifyUrl }}</span>
                </td>
                <td style="width: 25%; text-align: right;">
                    <img src="{{ $qrBase64 }}" width="80" height="80" alt="QR Verifikasi">
                </td>
            </tr>
        </table>
    </div>
</body>
</html>