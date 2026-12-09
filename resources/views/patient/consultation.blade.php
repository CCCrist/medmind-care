<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header Sesi -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">&larr; Kembali ke Dasbor</a>
                    <h1 class="text-xl font-bold text-slate-900 mt-1">Sesi Konsultasi #{{ $consultation->id }}</h1>
                    <p class="text-sm text-slate-600">Praktisi: <strong>{{ $consultation->practitioner->name }}</strong> &bull; Biaya: <strong>Rp{{ number_format($consultation->amount_charged, 0, ',', '.') }}</strong></p>
                    <p class="text-xs text-slate-500 mt-1">
                        Mode: <strong>{{ $consultation->consultation_mode === 'scheduled' ? 'Terjadwal' : 'Langsung (On-Demand)' }}</strong>
                        &bull; Waktu Sesi: <strong>{{ ($consultation->scheduled_at ?? $consultation->created_at)->translatedFormat('d M Y, H:i') }} WIB</strong>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $consultation->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        Status: {{ ucfirst($consultation->status) }}
                    </span>

                    @if($consultation->meeting_room_url && $consultation->status !== 'completed')
                        <a href="{{ $consultation->meeting_room_url }}" target="_blank"
                           class="px-4 py-2.5 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-xs font-bold shadow-sm transition">
                            Buka Video Call (Jitsi Meet)
                        </a>
                    @endif
                </div>
            </div>

            <!-- Privasi & Hasil Skrining Awal (Clinician-Mediated Disclosure) -->
            @php $triage = $consultation->triageAssessment; @endphp

            @if($triage && $triage->is_released_to_patient)
                <div class="bg-white rounded-2xl border border-blue-200 p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-[#0F4C81]">
                                Dibagikan oleh {{ $consultation->practitioner->name }}
                            </span>
                            <h2 class="text-base font-bold text-slate-900 mt-1">Ringkasan Skrining Awal Anda</h2>
                        </div>
                        <span class="text-[11px] text-slate-400">
                            Diotorisasi: {{ $triage->released_at?->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 items-center bg-slate-50 p-4 rounded-xl border border-slate-200/70">
                        <div>
                            <p class="text-xs text-slate-500">Skor Skrining Awal</p>
                            <p class="text-2xl font-extrabold text-[#0F4C81]">
                                {{ $triage->total_score }} <span class="text-xs font-normal text-slate-500">/ {{ $triage->category === 'psychological' ? '30' : '20' }}</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Kategori Tingkat Urgensi</p>
                            <p class="text-sm font-bold uppercase text-[#0D9488] mt-0.5">{{ $triage->severity_level }}</p>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        <strong>Disclaimer Klinis:</strong> Angka di atas merupakan hasil skrining awal yang dibuka atas pertimbangan klinis praktisi Anda dan <strong>bukan merupakan diagnosis medis/psikologis akhir</strong>. Selalu ikuti rekomendasi resmi praktisi Anda.
                    </p>
                </div>
            @else
                <div class="bg-teal-50/70 border border-teal-200 rounded-xl p-4 text-xs text-slate-700">
                    <strong class="text-[#0D9488]">Catatan Privasi Pasien (UU PDP):</strong> Jawaban skrining awal Anda telah diteruskan secara rahasia kepada praktisi untuk mempercepat analisis klinis dan mencegah <em>self-diagnosis</em>.
                </div>
            @endif

            <!-- Hasil Rekomendasi Praktisi (Hanya Muncul Jika Sesi Selesai) -->
            @if($consultation->status === 'completed')
                <div class="bg-white rounded-2xl border-2 border-[#0D9488] p-6 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-base font-bold text-[#0F4C81]">Rekomendasi & Catatan Akhir Praktisi</h2>
                            <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Sesi Selesai</span>
                        </div>
                        <a href="{{ route('consultations.pdf', $consultation) }}"
                           class="px-4 py-2 rounded-xl {{ $consultation->follow_up_action === 'Rujukan Tatap Muka / Spesialis' ? 'bg-[#0D9488] hover:bg-[#0f766e]' : 'bg-[#0F4C81] hover:bg-[#0c3c66]' }} text-white text-xs font-bold shadow-sm transition">
                            {{ $consultation->follow_up_action === 'Rujukan Tatap Muka / Spesialis' ? 'Unduh Surat Rujukan Resmi (PDF)' : 'Unduh Rekomendasi & Resep (PDF)' }} &darr;
                        </a>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase">Rekomendasi Klinis</p>
                        <p class="text-sm text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->clinical_recommendation }}</p>
                    </div>

                    @if($consultation->prescription_notes)
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">Resep / Rencana Terapi</p>
                            <p class="text-sm text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->prescription_notes }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase">Tindak Lanjut</p>
                        <p class="text-sm font-semibold text-[#0D9488] mt-0.5">{{ $consultation->follow_up_action }}</p>
                    </div>
                </div>

                <!-- Integrasi Apotek Mitra & Klaim Asuransi Cashless -->
                @if($consultation->prescriptionOrder)
                    @php
                        $order = $consultation->prescriptionOrder;
                        [$rxStatusLabel, $rxBadgeClass] = match($order->status) {
                            'preparing' => ['Sedang Diracik / Disiapkan Apotek', 'bg-blue-100 text-blue-800'],
                            'dispatched' => ['Siap Diambil / Dalam Pengiriman', 'bg-indigo-100 text-indigo-800'],
                            'completed' => ['Selesai Diserahkan ke Pasien', 'bg-emerald-100 text-emerald-800'],
                            default => ['Menunggu Konfirmasi Apotek', 'bg-amber-100 text-amber-800'],
                        };
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-[#0D9488]">Closed-Loop E-Pharmacy & E-Claim</span>
                                <h3 class="text-base font-bold text-slate-900 mt-1">Penebusan Resep Obat Dokter ke Apotek Mitra</h3>
                            </div>
                            @if($activePolicy)
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-[#0F4C81] border border-blue-200">
                                    Polis Aktif: {{ $activePolicy->provider->name }} (Sisa Plafon Rp{{ number_format($activePolicy->remaining_limit, 0, ',', '.') }})
                                </span>
                            @endif
                        </div>

                        <!-- Daftar Obat yang Diresepkan Dokter -->
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 space-y-2 text-xs">
                            <p class="font-bold text-slate-800">Daftar Obat Diresepkan Praktisi ({{ $order->rx_code }}):</p>
                            <ul class="list-disc list-inside text-slate-700 space-y-1">
                                @foreach($order->items as $item)
                                    <li><strong>{{ $item->medicine_name }}</strong> ({{ $item->quantity }}x) &mdash; Rp{{ number_format($item->unit_price, 0, ',', '.') }}</li>
                                @endforeach
                            </ul>
                            <p class="pt-2 border-t border-slate-200 font-bold text-slate-900">
                                Total Biaya Obat: Rp{{ number_format($order->total_medicine_cost, 0, ',', '.') }}
                            </p>
                        </div>

                        @if($order->pharmacy_id !== null)
                            <div class="bg-emerald-50/70 rounded-xl p-4 border border-emerald-200 space-y-2.5 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span class="text-slate-500">Apotek Tujuan:</span>
                                        <strong class="text-slate-900 ml-1">{{ $order->pharmacy->name ?? '-' }}</strong>
                                    </div>
                                    <span class="px-3 py-1 rounded-full font-bold {{ $rxBadgeClass }}">
                                        {{ $rxStatusLabel }}
                                    </span>
                                </div>

                                <p class="text-[11px] text-slate-500">
                                    Pembaruan Terakhir Apotek: <strong>{{ ($order->dispensed_at ?? $order->updated_at)->format('d M Y, H:i') }} WIB</strong>
                                </p>

                                <div class="flex flex-wrap justify-between gap-2 pt-2 border-t border-emerald-200/70">
                                    <span class="text-emerald-700">Ditanggung Asuransi: <strong>Rp{{ number_format($order->covered_by_insurance, 0, ',', '.') }}</strong></span>
                                    <span>Bayar Mandiri (Copay): <strong>Rp{{ number_format($order->patient_copay, 0, ',', '.') }}</strong></span>
                                </div>

                                @if($consultation->insuranceClaim)
                                    <div class="bg-white border border-blue-200 rounded-lg p-2.5 flex justify-between items-center mt-2">
                                        <span>No. Klaim E-Claim: <strong>{{ $consultation->insuranceClaim->claim_number }}</strong></span>
                                        <span class="font-bold uppercase text-[#0F4C81]">Status Klaim: {{ $consultation->insuranceClaim->status }}</span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <form method="POST" action="{{ route('consultations.redeem-pharmacy', $consultation) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Apotek Mitra untuk Penebusan Obat</label>
                                    <select name="pharmacy_id" required class="w-full rounded-xl border-slate-300 text-sm">
                                        @foreach($pharmacies as $pharmacy)
                                            <option value="{{ $pharmacy->id }}">{{ $pharmacy->name }} &mdash; {{ $pharmacy->city }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if($activePolicy)
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-900 cursor-pointer">
                                        <input type="checkbox" name="use_insurance" value="1" checked class="rounded text-[#0D9488]">
                                        <span>Gunakan manfaat <strong>Cashless Asuransi ({{ $activePolicy->provider->name }})</strong> untuk menanggung biaya obat & konsultasi.</span>
                                    </label>
                                @endif

                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-xs font-bold shadow-sm transition">
                                    Kirim Resep ke Apotek Terpilih &rarr;
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endif

            <!-- Ruang Chat Konsultasi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="bg-[#0F4C81] px-6 py-3.5 text-white font-bold text-sm">
                    Obrolan Konsultasi
                </div>

                <div class="p-6 space-y-4 max-h-96 overflow-y-auto bg-slate-50/50">
                    @forelse($consultation->messages as $msg)
                        @php $isMine = $msg->sender_id === Auth::id(); @endphp
                        <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}">
                            <span class="text-[11px] text-slate-400 mb-1">{{ $msg->sender->name }} &bull; {{ $msg->created_at->format('H:i') }}</span>
                            <div class="max-w-lg px-4 py-2.5 rounded-2xl text-sm {{ $isMine ? 'bg-[#0F4C81] text-white rounded-br-none' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none' }}">
                                {{ $msg->message }}
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-slate-400 py-8">Belum ada pesan. Sapa praktisi Anda untuk memulai percakapan.</p>
                    @endforelse
                </div>

                @if($consultation->status !== 'completed')
                    <form method="POST" action="{{ route('consultations.messages', $consultation) }}" class="p-4 bg-white border-t border-slate-200 flex gap-3">
                        @csrf
                        <input type="text" name="message" required placeholder="Tulis pesan atau keluhan Anda kepada praktisi..."
                               class="flex-1 rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-bold transition">
                            Kirim
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>