<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-[#0D9488]">Portal Apotek Mitra</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1.5">Antrean E-Prescription & Dispensing Obat</h1>
                <p class="text-sm text-slate-600 mt-0.5">Validasi token resep digital dari dokter dan perbarui status penyiapan obat pasien.</p>
            </div>

            <div class="space-y-4">
                @forelse($orders as $order)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md font-mono text-xs font-extrabold bg-blue-50 text-[#0F4C81]">{{ $order->rx_code }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-amber-100 text-amber-800">{{ str_replace('_', ' ', $order->status) }}</span>
                                @if($order->insuranceClaim)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Penjamin: {{ $order->insuranceClaim->policy->provider->name }} ({{ strtoupper($order->insuranceClaim->status) }})
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-base font-bold text-slate-900">
                                Pasien: {{ $order->patient->name }} &bull; <span class="text-slate-500 font-normal">Peresep: {{ $order->consultation->practitioner->name ?? '-' }}</span>
                            </h2>
                            <p class="text-xs text-slate-500">Apotek Tujuan: <strong>{{ $order->pharmacy->name ?? '-' }}</strong></p>

                            <ul class="text-xs text-slate-700 list-disc list-inside pt-1">
                                @foreach($order->items as $item)
                                    <li><strong>{{ $item->medicine_name }}</strong> ({{ $item->quantity }}x) &mdash; Rp{{ number_format($item->unit_price, 0, ',', '.') }}</li>
                                @endforeach
                            </ul>

                            <p class="text-xs font-bold text-slate-800 pt-1">
                                Total: Rp{{ number_format($order->total_medicine_cost, 0, ',', '.') }}
                                (Ditanggung Asuransi: Rp{{ number_format($order->covered_by_insurance, 0, ',', '.') }} | Copay Pasien: Rp{{ number_format($order->patient_copay, 0, ',', '.') }})
                            </p>
                        </div>

                        <form method="POST" action="{{ route('pharmacy.orders.status', $order) }}" class="flex items-center gap-2 shrink-0">
                            @csrf
                            <select name="status" class="rounded-xl border-slate-300 text-xs font-semibold">
                                <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Sedang Diracik / Disiapkan</option>
                                <option value="dispatched" {{ $order->status === 'dispatched' ? 'selected' : '' }}>Siap Diambil / Dikirim</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai Diserahkan</option>
                            </select>
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold transition">
                                Simpan Status
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                        Belum ada pesanan resep digital yang masuk ke apotek.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>