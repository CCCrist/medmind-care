<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Dokumen — MedMind Care</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border-2 border-emerald-500 shadow-md p-6 space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">&#10003;</div>
            <div>
                <span class="text-xs font-bold uppercase text-emerald-700">Dokumen Terverifikasi Sah</span>
                <h1 class="text-lg font-extrabold text-slate-900">MedMind Care Digital Record</h1>
            </div>
        </div>
        <div class="bg-slate-50 rounded-xl p-4 text-xs space-y-2 border border-slate-200">
            <p><span class="text-slate-500">Nomor Referensi:</span> <strong>#MM-{{ str_pad($consultation->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
            <p><span class="text-slate-500">Nama Pasien:</span> <strong>{{ $consultation->patient->name }}</strong></p>
            <p><span class="text-slate-500">Diterbitkan Oleh:</span> <strong>{{ $consultation->practitioner->name }}</strong></p>
            <p><span class="text-slate-500">Nomor STR / SIPP:</span> <strong>{{ $consultation->practitioner->practitionerProfile->license_number ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Tanggal Terbit:</span> <strong>{{ $consultation->updated_at->format('d M Y, H:i') }} WIB</strong></p>
        </div>
    </div>
</body>
</html>