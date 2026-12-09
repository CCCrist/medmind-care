<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#0F4C81]">Portal Penjamin / TPA Asuransi</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1.5">Verifikasi Klaim Cashless Terintegrasi (E-Claim)</h1>
                <p class="text-sm text-slate-600 mt-0.5">Tinjau kesesuaian catatan klinis praktisi dan resep apotek sebelum menyetujui pencairan plafon polis.</p>
            </div>

            <div class="space-y-4">
                @forelse($claims as $claim)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-md font-mono text-xs font-extrabold bg-slate-100 text-slate-800">{{ $claim->claim_number }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-[#0D9488]">{{ $claim->policy->provider->name }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $claim->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($claim->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $claim->status }}
                                    </span>
                                </div>
                                <h2 class="text-base font-bold text-slate-900 mt-2">
                                    Pemegang Polis: {{ $claim->consultation->patient->name }}
                                    <span class="text-xs font-normal text-slate-500">(No. Polis: {{ $claim->policy->policy_number }})</span>
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Praktisi: {{ $claim->consultation->practitioner->name }} &bull; Kode ICD-10: <strong>{{ $claim->icd10_code ?? 'Z00.0' }}</strong>
                                </p>
                            </div>

                            <div class="text-left lg:text-right">
                                <p class="text-xs text-slate-500">Nilai Pengajuan Klaim</p>
                                <p class="text-2xl font-extrabold text-[#0F4C81]">Rp{{ number_format($claim->claimed_amount, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-slate-400">Sisa Plafon Polis: Rp{{ number_format($claim->policy->remaining_limit, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        @if($claim->consultation->triageAssessment?->ai_soap_summary)
                            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 text-xs text-slate-700 whitespace-pre-line">
                                <strong class="text-slate-900 block mb-1">Ringkasan Klinis Pendukung (SOAP):</strong>
                                {{ $claim->consultation->triageAssessment->ai_soap_summary }}
                            </div>
                        @endif

                        @if($claim->status === 'submitted')
                            <form method="POST" action="{{ route('insurance.claims.decide', $claim) }}" class="flex flex-col sm:flex-row gap-3 pt-1">
                                @csrf
                                <input type="text" name="verifier_notes" placeholder="Catatan verifikator medis/asuransi (opsional)"
                                       class="flex-1 rounded-xl border-slate-300 text-xs">
                                <button type="submit" name="decision" value="approved"
                                        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                    &#10003; Setujui Klaim Cashless
                                </button>
                                <button type="submit" name="decision" value="rejected"
                                        class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                                    &#10005; Tolak Klaim
                                </button>
                            </form>
                        @elseif($claim->verifier_notes)
                            <p class="text-xs text-slate-500"><strong>Catatan Verifikator:</strong> {{ $claim->verifier_notes }}</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                        Belum ada pengajuan klaim asuransi yang masuk.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>