<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isPsychologist = Auth::user()->role === 'psychologist';
                $triage = $consultation->triageAssessment;
            @endphp

            <!-- Header Sesi Praktisi -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('practitioner.dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">&larr; Kembali ke Dasbor Praktisi</a>
                    <h1 class="text-xl font-bold text-slate-900 mt-1">
                        Sesi Konsultasi #{{ $consultation->id }} &mdash; {{ $consultation->patient->name }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Email Pasien: <strong>{{ $consultation->patient->email }}</strong>
                        &bull; Mode: <strong>{{ $consultation->consultation_mode === 'scheduled' ? 'Terjadwal' : 'Langsung (On-Demand)' }}</strong>
                        &bull; Jadwal: <strong>{{ ($consultation->scheduled_at ?? $consultation->created_at)->translatedFormat('d M Y, H:i') }} WIB</strong>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $consultation->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        Status: {{ ucfirst($consultation->status) }}
                    </span>

                    @if($consultation->meeting_room_url && $consultation->status !== 'completed')
                        <a href="{{ $consultation->meeting_room_url }}" target="_blank"
                           class="px-4 py-2.5 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-xs font-bold shadow-sm transition">
                            Buka Ruang Video (Jitsi Meet)
                        </a>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Triase Klinis (S-O-A-P) & Clinician-Mediated Disclosure -->
            @if($triage)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-[#0F4C81]">
                                Anamnesis & Skrining Pra-Konsultasi (Rahasia Klinis)
                            </span>
                            <h2 class="text-base font-bold text-slate-900 mt-1">
                                Ringkasan Klinis S-O-A-P &bull; Skor: {{ $triage->total_score }}/{{ $triage->category === 'psychological' ? '30' : '20' }}
                                ({{ strtoupper($triage->severity_level) }})
                            </h2>
                        </div>

                        @if($triage->is_released_to_patient)
                            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                                &#10003; Hasil Skrining Sudah Dibagikan ke Pasien
                            </span>
                        @elseif(!$triage->is_red_flag)
                            <form method="POST" action="{{ route('practitioner.consultations.release-triage', $consultation) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold shadow-sm transition">
                                    Otorisasi & Bagikan Skor ke Pasien
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($triage->is_red_flag)
                        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3.5 text-xs">
                            <strong>Peringatan Red Flag Darurat Terdeteksi:</strong> Pasien melaporkan gejala berisiko tinggi pada skrining awal. Evaluasi kebutuhan rujukan tatap muka segera.
                        </div>
                    @endif

                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 text-xs text-slate-700 whitespace-pre-line leading-relaxed">
                        {{ $triage->ai_soap_summary ?? 'Ringkasan SOAP belum tersedia.' }}
                    </div>
                </div>
            @endif

            <!-- Riwayat Longitudinal Pasien -->
            @if(isset($patientHistory) && $patientHistory->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Riwayat Skrining Longitudinal Pasien</h2>
                    <div class="grid sm:grid-cols-3 gap-3">
                        @foreach($patientHistory as $hist)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                                <p class="text-slate-400">{{ $hist->created_at->format('d M Y, H:i') }}</p>
                                <p class="font-bold text-[#0F4C81] mt-0.5">Skor: {{ $hist->total_score }} ({{ ucfirst($hist->severity_level) }})</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Ruang Chat Konsultasi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="bg-[#0F4C81] px-6 py-3.5 text-white font-bold text-sm">
                    Obrolan Konsultasi dengan Pasien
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
                        <p class="text-center text-sm text-slate-400 py-8">Belum ada pesan pada sesi ini.</p>
                    @endforelse
                </div>

                @if($consultation->status !== 'completed')
                    <form method="POST" action="{{ route('practitioner.consultations.messages', $consultation) }}" class="p-4 bg-white border-t border-slate-200 flex gap-3">
                        @csrf
                        <input type="text" name="message" required placeholder="Tulis pertanyaan anamnesis atau arahan kepada pasien..."
                               class="flex-1 rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-bold transition">
                            Kirim
                        </button>
                    </form>
                @endif
            </div>

            <!-- Form Penyelesaian Sesi / Ringkasan Hasil Akhir -->
            @if($consultation->status === 'completed')
                <div class="bg-white rounded-2xl border-2 border-[#0D9488] p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-[#0F4C81]">Catatan Akhir & Rekomendasi Sudah Diterbitkan</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Sesi Selesai</span>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase text-slate-500">Evaluasi & Rekomendasi Klinis</p>
                        <p class="text-sm text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->clinical_recommendation }}</p>
                    </div>

                    @if($consultation->prescription_notes)
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-500">Catatan Resep / Terapi</p>
                            <p class="text-sm text-slate-800 mt-1 whitespace-pre-line">{{ $consultation->prescription_notes }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-bold uppercase text-slate-500">Tindak Lanjut</p>
                        <p class="text-sm font-semibold text-[#0D9488] mt-0.5">{{ $consultation->follow_up_action }}</p>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-[#0D9488]">
                            {{ $isPsychologist ? 'Penutupan Sesi Konseling Psikologis' : 'Penutupan Sesi Konsultasi Medis & E-Prescription' }}
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1">Selesaikan Sesi & Terbitkan Dokumen Resmi</h2>
                    </div>

                    <form method="POST" action="{{ route('practitioner.consultations.complete', $consultation) }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                {{ $isPsychologist ? 'Evaluasi Psikologis & Rekomendasi Intervensi' : 'Rekomendasi Klinis & Diagnosis Evaluasi' }}
                            </label>
                            <textarea name="clinical_recommendation" rows="3" required
                                      placeholder="{{ $isPsychologist ? 'Tuliskan hasil asesmen psikologis dan rencana intervensi...' : 'Tuliskan hasil evaluasi klinis dan anjuran perawatan...' }}"
                                      class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                        </div>

                        @if($isPsychologist)
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3.5 text-xs text-blue-900">
                                <strong>Kewenangan Klinis Psikolog:</strong> Sesuai regulasi praktik psikologi klinis, peresepan obat farmakologis dinonaktifkan. Apabila pasien memerlukan farmakoterapi, pilih tindak lanjut <strong>Rujukan ke Psikiater / Spesialis Kedokteran Jiwa</strong>.
                            </div>
                        @else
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

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Aturan Pakai & Resep Digital (Opsional)</label>
                                <textarea name="prescription_notes" rows="2" placeholder="Contoh: Paracetamol 500mg 3x1 tab sesudah makan bila demam..."
                                          class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tindak Lanjut Klinis</label>
                            <select name="follow_up_action" required class="w-full rounded-xl border-slate-300 text-sm">
                                @if($isPsychologist)
                                    <option value="Sesi Konseling Lanjutan & Pemantauan Mandiri">Sesi Konseling Lanjutan & Pemantauan Mandiri</option>
                                    <option value="Rujukan ke Psikiater / Spesialis Kedokteran Jiwa">Rujukan ke Psikiater / Spesialis Kedokteran Jiwa</option>
                                @else
                                    <option value="Edukasi & Pemantauan Mandiri">Edukasi & Pemantauan Mandiri</option>
                                    <option value="Tebus Resep Obat & Kontrol Ulang">Tebus Resep Obat & Kontrol Ulang</option>
                                    <option value="Rujukan Tatap Muka / Spesialis">Rujukan Tatap Muka / Spesialis</option>
                                @endif
                            </select>
                        </div>

                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-sm font-bold shadow-sm transition">
                            Selesaikan Sesi & Terbitkan Dokumen &rarr;
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>