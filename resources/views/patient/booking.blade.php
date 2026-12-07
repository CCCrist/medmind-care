<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488]">Langkah 2 dari 2</span>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-2">Pilih Praktisi & Waktu Konsultasi</h1>
                    <p class="text-sm text-slate-600 mt-0.5">Skrining awal Anda telah tersimpan rahasia. Silakan pilih konsultasi langsung atau jadwalkan waktu yang sesuai.</p>
                </div>

                <!-- Filter Tanggal untuk Jadwal Slot -->
                <form method="GET" action="{{ route('booking.select', $triage) }}" class="flex items-center gap-2 bg-white p-2 rounded-xl border border-slate-200 shadow-sm">
                    <label class="text-xs font-semibold text-slate-600 pl-2">Tanggal Slot:</label>
                    <input type="date" name="date" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}"
                           onchange="this.form.submit()"
                           class="border-0 text-xs font-bold text-[#0F4C81] focus:ring-0">
                </form>
            </div>

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6">
                @foreach($practitioners as $doc)
                    @php
                        $profile = $doc->practitionerProfile;
                        $isAvailableNow = $profile?->is_available ?? true;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between space-y-5">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#0F4C81]">
                                        {{ $profile->specialization ?? ($triage->category === 'medical' ? 'Dokter Umum' : 'Psikolog Klinis') }}
                                    </span>
                                    <h2 class="text-lg font-bold text-slate-900 mt-1.5">{{ $doc->name }}</h2>
                                    <p class="text-xs text-slate-500">No. Izin: {{ $profile->license_number ?? '-' }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $isAvailableNow ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $isAvailableNow ? 'Online (' . $doc->active_queue . ' antrean)' : 'Offline' }}
                                </span>
                            </div>

                            <!-- Opsi 1: Konsultasi Segera (On-Demand) -->
                            @if($isAvailableNow)
                                <form method="POST" action="{{ route('booking.store', $triage) }}">
                                    @csrf
                                    <input type="hidden" name="practitioner_id" value="{{ $doc->id }}">
                                    <input type="hidden" name="consultation_mode" value="on_demand">
                                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-xs font-bold shadow-sm transition">
                                        Mulai Konsultasi Sekarang (Antrean Langsung) &rarr;
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Opsi 2: Pilih Slot Jam Terjadwal -->
                        <div class="border-t border-slate-100 pt-4">
                            <p class="text-xs font-bold text-slate-700 mb-2.5">
                                Atau Pilih Jam Tersedia ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}):
                            </p>

                            @if(count($doc->available_slots) > 0)
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach($doc->available_slots as $slot)
                                        <form method="POST" action="{{ route('booking.store', $triage) }}">
                                            @csrf
                                            <input type="hidden" name="practitioner_id" value="{{ $doc->id }}">
                                            <input type="hidden" name="consultation_mode" value="scheduled">
                                            <input type="hidden" name="scheduled_date" value="{{ $selectedDate }}">
                                            <input type="hidden" name="scheduled_time" value="{{ $slot }}">
                                            <button type="submit"
                                                    class="w-full py-2 rounded-lg border border-[#0F4C81]/30 text-[#0F4C81] hover:bg-[#0F4C81] hover:text-white text-xs font-bold transition">
                                                {{ $slot }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-slate-400 italic">Tidak ada slot jadwal tersisa pada tanggal ini.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>