<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Header Institusi & Tombol Aksi -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-[#0D9488] border border-teal-200">
                            Portal Mitra B2B
                        </span>
                        @if($institution?->access_code)
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-slate-100 text-slate-700">
                                Kode Akses: {{ $institution->access_code }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $institution->name ?? 'Institusi Mitra' }}</h1>
                    <p class="text-sm text-slate-600 mt-0.5">
                        Analitik pemanfaatan layanan kesehatan & kesejahteraan anggota secara agregat anonim (sesuai UU PDP).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('institution.audit-logs') }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        Log Audit UU PDP
                    </a>
                    @if($institution)
                        <a href="{{ route('institution.report.pdf') }}"
                           class="px-4 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold shadow-sm transition">
                            Unduh Laporan & Tagihan (PDF) &darr;
                        </a>
                    @endif
                </div>
            </div>

            <!-- 4 Kartu Metrik Utama -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Anggota Terdaftar</p>
                    <p class="text-3xl font-extrabold text-[#0F4C81] mt-2">{{ $membersCount }}</p>
                    <p class="text-xs text-slate-400 mt-1">Akun aktif terhubung</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Sesi Konsultasi</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalSessions }}</p>
                    <p class="text-xs text-slate-400 mt-1">Kuota: {{ $institution->monthly_quota_per_user ?? 2 }} sesi/bulan</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sesi Bersubsidi B2B</p>
                    <p class="text-3xl font-extrabold text-[#0D9488] mt-2">{{ $subsidizedSessions }}</p>
                    <p class="text-xs text-slate-400 mt-1">Ditanggung oleh institusi</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estimasi Tagihan Bulanan</p>
                    <p class="text-2xl font-extrabold text-[#0F4C81] mt-2">Rp{{ number_format($estimatedBilling, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Tarif: Rp{{ number_format($institution->plan_price_per_user ?? 0, 0, ',', '.') }} / sesi</p>
                </div>
            </div>

            <!-- Distribusi Agregat Tingkat Urgensi (Anonim) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Distribusi Tingkat Urgensi Skrining (Data Agregat Anonim)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Menampilkan pemetaan kesehatan populasi anggota tanpa membuka identitas maupun rekam medis individu.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 self-start">
                        Perlindungan Privasi Aktif
                    </span>
                </div>

                @php $totalAssessments = array_sum($severityBreakdown); @endphp

                @if($totalAssessments > 0)
                    <div class="space-y-4">
                        @foreach($severityBreakdown as $level => $count)
                            @php
                                $pct = round(($count / $totalAssessments) * 100);
                                $barColor = match(strtolower((string) $level)) {
                                    'critical_alert', 'emergency', 'severe', 'high' => 'bg-rose-600',
                                    'moderate' => 'bg-amber-500',
                                    default => 'bg-[#0D9488]',
                                };
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1.5">
                                    <span class="uppercase">{{ str_replace('_', ' ', $level) }}</span>
                                    <span>{{ $count }} kasus ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 py-4">Belum ada data skrining anggota institusi yang tercatat pada periode ini.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>