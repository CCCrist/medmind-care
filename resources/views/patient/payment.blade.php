<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#0F4C81]">Pembayaran & Penjaminan Konsultasi</span>
                    <h1 class="text-xl font-extrabold text-slate-900 mt-2">Ringkasan Tagihan Sesi #{{ $consultation->id }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Praktisi: <strong>{{ $consultation->practitioner->name }}</strong> ({{ $consultation->practitioner->practitionerProfile->specialization ?? '-' }})</p>
                </div>

                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-600">Total Biaya Konsultasi</span>
                    <span class="text-2xl font-extrabold text-[#0F4C81]">Rp{{ number_format($consultation->amount_charged, 0, ',', '.') }}</span>
                </div>

                <!-- Jika Pasien Belum Memiliki Polis Aktif, Tampilkan Form Tautkan Polis Asuransi -->
                @if(!$activePolicy && isset($providers) && $providers->isNotEmpty())
                    <div class="bg-teal-50/60 border border-teal-200 rounded-2xl p-4 space-y-3">
                        <div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#0D9488] text-white">Manfaat Asuransi / TPA</span>
                            <h2 class="text-sm font-bold text-slate-900 mt-1">Punya Asuransi Kesehatan atau BPJS? Tautkan Polis Anda</h2>
                            <p class="text-xs text-slate-600">Aktifkan penjaminan <em>cashless</em> agar biaya konsultasi dan obat ditanggung oleh penjamin Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('patient.policies.store') }}" class="grid sm:grid-cols-2 gap-2.5">
                            @csrf
                            <div>
                                <select name="insurance_provider_id" required class="w-full rounded-xl border-slate-300 text-xs">
                                    @foreach($providers as $provider)
                                        <option value="{{ $provider->id }}">{{ $provider->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="text" name="policy_number" required placeholder="Nomor Polis (cth: POL-2026-12345)"
                                       class="w-full rounded-xl border-slate-300 text-xs">
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="w-full py-2 rounded-xl bg-[#0D9488] hover:bg-[#0f766e] text-white text-xs font-bold transition">
                                    Verifikasi & Aktifkan Polis Asuransi
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <form method="POST" action="{{ route('consultations.payment.confirm', $consultation) }}" class="space-y-4">
                    @csrf
                    <p class="text-xs font-bold uppercase text-slate-500">Pilih Metode Pembayaran / Penjamin</p>

                    <div class="space-y-2.5">
                        @if($activePolicy)
                            <label class="flex items-start gap-3 p-4 rounded-xl border-2 border-[#0D9488] bg-teal-50/50 cursor-pointer">
                                <input type="radio" name="payment_method" value="insurance" checked class="mt-1 text-[#0D9488] focus:ring-[#0D9488]">
                                <div class="text-xs space-y-1">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#0D9488] text-white">Direkomendasikan &bull; Cashless</span>
                                    <p class="text-sm font-bold text-slate-900">Asuransi / TPA: {{ $activePolicy->provider->name }}</p>
                                    <p class="text-slate-600">No. Polis: <strong>{{ $activePolicy->policy_number }}</strong> &bull; Sisa Plafon: <strong>Rp{{ number_format($activePolicy->remaining_limit, 0, ',', '.') }}</strong></p>
                                    <p class="text-[11px] text-teal-800">Biaya konsultasi (serta resep obat jika ada) akan otomatis diajukan ke portal verifikator asuransi.</p>
                                </div>
                            </label>
                        @endif

                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer text-sm">
                            <input type="radio" name="payment_method" value="qris" {{ !$activePolicy ? 'checked' : '' }} class="text-[#0F4C81]">
                            <div>
                                <p class="font-bold text-slate-800">QRIS Instan (Mandiri)</p>
                                <p class="text-xs text-slate-500">GoPay, OVO, DANA, ShopeePay, Mobile Banking</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer text-sm">
                            <input type="radio" name="payment_method" value="va_bca" class="text-[#0F4C81]">
                            <div>
                                <p class="font-bold text-slate-800">Virtual Account Bank (BCA / Mandiri / BNI)</p>
                                <p class="text-xs text-slate-500">Verifikasi otomatis tanpa unggah bukti transfer</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer text-sm">
                            <input type="radio" name="payment_method" value="ewallet" class="text-[#0F4C81]">
                            <div>
                                <p class="font-bold text-slate-800">Kartu Debit / Kredit Online</p>
                                <p class="text-xs text-slate-500">Visa, Mastercard, JCB</p>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white font-bold text-sm shadow-sm transition">
                        Konfirmasi Pembayaran & Masuk Ruang Konsultasi &rarr;
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>