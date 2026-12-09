<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Top Info Bar -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('practitioner.dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">&larr; Kembali ke Dasbor Praktisi</a>
                    <h1 class="text-lg font-bold text-slate-900 mt-1">Pasien: {{ $consultation->patient->name }} <span class="text-xs font-normal text-slate-500">(Sesi #{{ $consultation->id }})</span></h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Mode: <strong>{{ $consultation->consultation_mode === 'scheduled' ? 'Terjadwal' : 'Langsung (On-Demand)' }}</strong>
                        &bull; Waktu Sesi: <strong>{{ ($consultation->scheduled_at ?? $consultation->created_at)->translatedFormat('d M Y, H:i') }} WIB</strong>
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $consultation->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ ucfirst($consultation->status) }}
                    </span>
                    @if($consultation->meeting_room_url && $consultation->status !== 'completed')
                        <a href="{{ $consultation->meeting_room_url }}" target="_blank"
                           class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                            Buka Jitsi Meet Video Call
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <!-- KOLOM KIRI: DATA RAHASIA TRIASE & PREDIKSI (5 KOLOM) -->
                <div class="lg:col-span-5 space-y-6">
                    @php $triage = $consultation->triageAssessment; @endphp

                    @if($triage?->is_red_flag)
                        <div class="bg-rose-600 text-white rounded-2xl p-4 shadow-sm">
                            <p class="text-xs font-extrabold uppercase tracking-wider">Peringatan Prioritas Tinggi (Red Flag)</p>
                            <p class="text-xs mt-1">Terdeteksi indikator risiko pada skrining pasien. Lakukan evaluasi keamanan segera.</p>
                        </div>
                    @endif

                    <!-- Kartu Skor & SOAP -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-base font-bold text-slate-900">Hasil Triase (Rahasia)</h2>
                            <p class="text-xs text-slate-500">Hanya terlihat oleh praktisi yang ditugaskan.</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-500">Total Skor</p>
                                <p class="text-3xl font-extrabold text-slate-900">{{ $triage->total_score ?? 0 }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-teal-50 text-[#0D9488] border border-teal-200">
                                {{ $triage->severity_level ?? '-' }}
                            </span>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-600 mb-1.5">AI SOAP Summary</p>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $triage->ai_soap_summary ?? 'Ringkasan SOAP tidak tersedia.' }}
                            </div>
                        </div>
                    </div>

                    <!-- Kontrol Otorisasi Pembukaan Hasil ke Pasien (Clinician-Mediated Disclosure) -->
                    <div class="pt-3 border-t border-slate-100">
                        @if($triage->is_released_to_patient)
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                                <p class="font-bold">&#10003; Hasil Skrining Sudah Dibagikan ke Pasien</p>
                                <p class="text-[11px] text-emerald-700 mt-0.5">
                                    Diotorisasi pada {{ $triage->released_at?->format('d M Y, H:i') }} WIB.
                                </p>
                            </div>
                        @elseif($triage->total_score < 12 && !$triage->is_red_flag)
                            <form method="POST" action="{{ route('practitioner.consultations.release-triage', $consultation) }}"
                                onsubmit="return confirm('Apakah Anda yakin kondisi psikologis/fisik pasien aman untuk melihat skor skrining awal ini?');">
                                @csrf
                                <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#0D9488] border border-teal-200 text-xs font-bold transition">
                                    Bagikan Ringkasan Skor ke Pasien (Skor &lt; 12)
                                </button>
                                <p class="text-[11px] text-slate-400 mt-1.5 leading-relaxed">
                                    Opsi ini tersedia karena skor pasien berada di bawah 12 dan bebas Red Flag.
                                </p>
                            </form>
                        @else
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                                <p class="font-bold">Terkunci Secara Sistem (Perlindungan Pasien)</p>
                                <p class="text-[11px] mt-0.5">
                                    Skor triase &ge; 12 atau mengandung indikator Red Flag sehingga tidak dapat dibagikan langsung ke pasien.
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Grafik Probabilitas Prediksi -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <h3 class="text-base font-bold text-slate-900">Probabilitas Prediksi</h3>
                        <div class="space-y-3.5">
                            @foreach(($triage->probability_json ?? []) as $label => $percent)
                                <div>
                                    <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                        <span>{{ $label }}</span>
                                        <span class="text-[#0F4C81]">{{ $percent }}%</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-[#0F4C81] rounded-full" style="width: {{ min(100, (int) $percent) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Longitudinal Symptom Tracker -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Longitudinal Symptom Tracker</h3>
                                <p class="text-xs text-slate-500">Tren perkembangan skor triase pasien lintas sesi</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#0F4C81]">
                                {{ $patientHistory->count() }} Riwayat
                            </span>
                        </div>

                        @php $maxScale = ($triage->category === 'psychological') ? 30 : 20; @endphp
                        <div class="space-y-3 pt-1">
                            @foreach($patientHistory as $idx => $hist)
                                @php
                                    $isCurrent = $hist->id === $triage->id;
                                    $widthPct = min(100, round(($hist->total_score / $maxScale) * 100));
                                @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="{{ $isCurrent ? 'font-bold text-[#0F4C81]' : 'text-slate-600' }}">
                                            Skrining #{{ $idx + 1 }} ({{ $hist->created_at->format('d M Y') }})
                                            @if($isCurrent) <span class="text-[10px] text-[#0D9488]">(Sesi Ini)</span> @endif
                                        </span>
                                        <span class="font-bold text-slate-800">
                                            Skor {{ $hist->total_score }}/{{ $maxScale }} &bull; {{ strtoupper($hist->severity_level) }}
                                        </span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full {{ $isCurrent ? 'bg-[#0D9488]' : 'bg-slate-400' }}" style="width: {{ $widthPct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Jawaban Kuesioner -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                        <h3 class="text-base font-bold text-slate-900">Jawaban Kuesioner</h3>
                        <div class="divide-y divide-slate-100 text-xs">
                            @foreach(($triage->raw_answers ?? []) as $qKey => $qVal)
                                <div class="py-2 flex justify-between gap-4">
                                    <span class="text-slate-500">{{ $qKey }}</span>
                                    <span class="font-bold text-slate-800 text-right">{{ is_array($qVal) ? json_encode($qVal) : $qVal }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: CHAT & FORM REKOMENDASI (7 KOLOM) -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Obrolan -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="bg-[#0F4C81] px-6 py-3.5 text-white font-bold text-sm">
                            Obrolan Konsultasi
                        </div>
                        <div class="p-6 space-y-4 max-h-80 overflow-y-auto bg-slate-50/50">
                            @forelse($consultation->messages as $msg)
                                @php $isMine = $msg->sender_id === Auth::id(); @endphp
                                <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}">
                                    <span class="text-[11px] text-slate-400 mb-1">{{ $msg->sender->name }} &bull; {{ $msg->created_at->format('H:i') }}</span>
                                    <div class="max-w-md px-4 py-2.5 rounded-2xl text-sm {{ $isMine ? 'bg-[#0F4C81] text-white rounded-br-none' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none' }}">
                                        {{ $msg->message }}
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-sm text-slate-400 py-8">Belum ada pesan.</p>
                            @endforelse
                        </div>

                        @if($consultation->status !== 'completed')
                            <form method="POST" action="{{ route('practitioner.consultations.messages', $consultation) }}" class="p-4 bg-white border-t border-slate-200 flex gap-3">
                                @csrf
                                <input type="text" name="message" required placeholder="Ketik balasan untuk pasien..."
                                       class="flex-1 rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-semibold">
                                    Kirim
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Form Rekomendasi & Resep -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <h3 class="text-base font-bold text-slate-900 mb-4">Rekomendasi & Resep</h3>

                        @if($consultation->status === 'completed')
                            <div class="space-y-3 text-sm">
                                <div>
                                    <p class="text-xs font-semibold text-slate-500">Rekomendasi Klinis</p>
                                    <p class="text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->clinical_recommendation }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-500">Resep / Catatan Terapi</p>
                                    <p class="text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->prescription_notes ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-500">Tindak Lanjut</p>
                                    <p class="font-semibold text-[#0D9488]">{{ $consultation->follow_up_action }}</p>
                                </div>
                            </div>
                        @else
                            <form method="POST" action="{{ route('practitioner.consultations.complete', $consultation) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rekomendasi Klinis</label>
                                    <textarea name="clinical_recommendation" rows="3" required placeholder="Tuliskan evaluasi dan saran penanganan untuk pasien..."
                                              class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Resep / Catatan Obat / Terapi</label>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Obat Resep Digital (Opsional)</label>
                                        <div class="grid sm:grid-cols-2 gap-2 max-h-44 overflow-y-auto p-2.5 rounded-xl border border-slate-200 bg-slate-50">
                                            @foreach($medicines as $med)
                                                <label class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200 text-xs cursor-pointer hover:border-[#0D9488]">
                                                    <span class="flex items-center gap-2">
                                                        <input type="checkbox" name="medicine_ids[]" value="{{ $med->id }}" class="rounded text-[#0D9488]">
                                                        <span class="font-semibold text-slate-800">{{ $med->name }}</span>
                                                    </span>
                                                    <span class="text-[11px] text-slate-500">Rp{{ number_format($med->base_price, 0, ',', '.') }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <textarea name="prescription_notes" rows="2" placeholder="Opsional: Nama obat, dosis, atau latihan relaksasi..."
                                              class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tindak Lanjut</label>
                                    <select name="follow_up_action" required class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                                        <option value="Perawatan Mandiri & Observasi">Perawatan Mandiri & Observasi</option>
                                        <option value="Kontrol Ulang 7 Hari">Kontrol Ulang 7 Hari</option>
                                        <option value="Sesi Konseling Lanjutan">Sesi Konseling Lanjutan</option>
                                        <option value="Rujukan Tatap Muka / Spesialis">Rujukan Tatap Muka / Spesialis</option>
                                    </select>
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-bold shadow-sm transition">
                                        Selesaikan Konsultasi
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>