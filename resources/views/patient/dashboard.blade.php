<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0D9488]">Status Kepesertaan</p>
                    <h1 class="text-xl font-bold text-slate-900 mt-0.5">Halo, {{ $user->name }}</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        @if($user->institution)
                            Mitra {{ $user->institution->name }} &bull; Kuota Gratis Bulan Ini: <strong>{{ max(0, $user->institution->monthly_quota_per_user - $user->quota_used_this_month) }} dari {{ $user->institution->monthly_quota_per_user }} sesi</strong>
                        @else
                            Pasien Umum (Tarif Reguler B2C)
                        @endif
                    </p>
                    @if(!$user->institution)
                        <form method="POST" action="{{ route('patient.redeem') }}" class="mt-3 flex gap-2 max-w-md">
                            @csrf
                            <input type="text" name="access_code" placeholder="Punya kode kampus/perusahaan? (Misal: UNPAM2026)"
                                class="flex-1 rounded-xl border-slate-300 text-xs focus:border-[#0D9488] focus:ring-[#0D9488]">
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#0D9488] text-white text-xs font-bold hover:bg-[#0f766e]">
                                Klaim Kuota
                            </button>
                        </form>
                    @endif
                </div>
                <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-[#0F4C81] border border-blue-200 self-start">
                    {{ $user->institution ? 'Akses Subsidi Mitra' : 'Layanan Reguler' }}
                </span>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0F4C81]">Medis Umum</span>
                        <h2 class="text-lg font-bold text-slate-900 mt-3">Konsultasi Dokter Umum</h2>
                        <p class="text-sm text-slate-600 mt-1">Evaluasi gejala fisik harian, penanganan keluhan akut non-darurat, dan resep digital resmi.</p>
                    </div>
                    <a href="{{ route('triage.create', 'medical') }}" class="mt-6 block text-center py-3 rounded-xl bg-[#0F4C81] text-white font-semibold text-sm hover:bg-[#0c3c66] transition">
                        Mulai Konsultasi Dokter &rarr;
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488]">Kesehatan Mental</span>
                        <h2 class="text-lg font-bold text-slate-900 mt-3">Konseling Psikolog Klinis</h2>
                        <p class="text-sm text-slate-600 mt-1">Sesi konseling privat untuk stres akademik/kerja, kecemasan, dan pemulihan emosional.</p>
                    </div>
                    <a href="{{ route('triage.create', 'psychological') }}" class="mt-6 block text-center py-3 rounded-xl bg-[#0D9488] text-white font-semibold text-sm hover:bg-[#0f766e] transition">
                        Mulai Konseling Psikolog &rarr;
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-4">Jadwal & Riwayat Sesi Konsultasi Anda</h3>
                @forelse($consultations as $item)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-4 border-b border-slate-100 last:border-0 gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-slate-900">Sesi #{{ $item->id }} &mdash; {{ $item->practitioner->name }}</p>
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
                                Waktu Sesi:
                                <strong>{{ ($item->scheduled_at ?? $item->created_at)->translatedFormat('d M Y, H:i') }} WIB</strong>
                                &bull; Biaya: Rp{{ number_format($item->amount_charged, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                            <a href="{{ route('consultations.show', $item) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-800">
                                Buka Ruang Sesi
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada riwayat sesi konsultasi.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>