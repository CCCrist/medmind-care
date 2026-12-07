<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dasbor Praktisi Klinis</h1>
                <p class="text-sm text-slate-600 mt-0.5">Selamat bertugas, {{ Auth::user()->name }}</p>
            </div>

            <!-- Kartu Statistik -->
            <div class="grid sm:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Antrian Aktif</p>
                    <p class="text-3xl font-extrabold text-[#0F4C81] mt-2">{{ $stats['active'] ?? 0 }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sesi Selesai</p>
                    <p class="text-3xl font-extrabold text-[#0D9488] mt-2">{{ $stats['completed'] ?? 0 }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kasus Prioritas / Alert</p>
                    <p class="text-3xl font-extrabold text-rose-600 mt-2">{{ $stats['critical'] ?? 0 }}</p>
                </div>
            </div>

            <!-- Daftar Antrian Aktif -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Jadwal & Antrian Konsultasi Aktif</h2>
                @forelse($activeConsultations as $item)
                    @php
                        $sev = strtolower($item->triageAssessment->severity_level ?? 'low');
                        $badgeColor = match($sev) {
                            'critical_alert', 'emergency', 'severe', 'high' => 'bg-rose-100 text-rose-700',
                            'moderate' => 'bg-amber-100 text-amber-700',
                            default => 'bg-emerald-100 text-emerald-700',
                        };
                    @endphp
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-4 border-b border-slate-100 last:border-0 gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-slate-900">{{ $item->patient->name }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $badgeColor }}">
                                    {{ $item->triageAssessment->severity_level ?? '-' }} (Skor: {{ $item->triageAssessment->total_score ?? 0 }})
                                </span>
                                @if($item->consultation_mode === 'scheduled')
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-[#0F4C81] border border-blue-200">
                                        Terjadwal
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-teal-50 text-[#0D9488] border border-teal-200">
                                        Langsung (On-Demand)
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600">
                                Sesi #{{ $item->id }} &bull; Jadwal:
                                <strong>{{ ($item->scheduled_at ?? $item->created_at)->translatedFormat('d M Y, H:i') }} WIB</strong>
                            </p>
                        </div>
                        <a href="{{ route('practitioner.consultations.show', $item) }}"
                           class="px-4 py-2 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold transition text-center">
                            Buka Ruang Klinis &rarr;
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4">Tidak ada antrian aktif saat ini.</p>
                @endforelse
            </div>

            <!-- Riwayat Selesai -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Riwayat Sesi Selesai</h2>
                @forelse($completed as $done)
                    <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $done->patient->name }} (Sesi #{{ $done->id }})</p>
                            <p class="text-xs text-slate-500">
                                Jadwal: {{ ($done->scheduled_at ?? $done->created_at)->translatedFormat('d M Y, H:i') }} WIB &bull; Selesai {{ $done->updated_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <a href="{{ route('practitioner.consultations.show', $done) }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">
                            Lihat Catatan
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada sesi yang selesai.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>