<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12 px-4">
        <div class="max-w-lg mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700">Menunggu Pembayaran</span>
                <h1 class="text-xl font-extrabold text-slate-900 mt-2">Checkout Layanan Konsultasi</h1>
                <p class="text-xs text-slate-500 mt-0.5">No. Invoice: <strong>{{ $consultation->payment_reference }}</strong></p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 space-y-2 text-sm border border-slate-200">
                <div class="flex justify-between">
                    <span class="text-slate-500">Praktisi</span>
                    <span class="font-bold text-slate-800">{{ $consultation->practitioner->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Skema Tarif</span>
                    <span class="font-semibold text-[#0F4C81] uppercase">{{ str_replace('_', ' ', $consultation->billing_type) }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-slate-200 text-base">
                    <span class="font-bold text-slate-800">Total Tagihan</span>
                    <span class="font-extrabold text-[#0D9488]">Rp{{ number_format($consultation->amount_charged, 0, ',', '.') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('consultations.payment.confirm', $consultation) }}" class="space-y-3">
                @csrf
                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white font-bold text-sm shadow-sm transition">
                    Bayar Sekarang via QRIS / Virtual Account &rarr;
                </button>
                <p class="text-[11px] text-center text-slate-400">
                    Sesi konsultasi & ruang Jitsi Meet akan otomatis aktif begitu pembayaran terkonfirmasi.
                </p>
            </form>
        </div>
    </div>
</x-app-layout>