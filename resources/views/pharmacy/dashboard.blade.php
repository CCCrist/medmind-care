<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-[#0D9488]">
                    Portal Apotek Mitra &bull; {{ $user->pharmacy->name ?? 'Semua Cabang' }}
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1.5">Antrean E-Prescription & Dispensing Obat</h1>
                <p class="text-sm text-slate-600 mt-0.5">Menampilkan khusus pesanan resep digital yang dikirim pasien ke <strong>{{ $user->pharmacy->name ?? 'apotek ini' }}</strong>.</p>
            </div>
            @if($user->pharmacy)
                <div class="text-xs text-slate-500 bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <p class="font-bold text-slate-800">{{ $user->pharmacy->license_number }}</p>
                    <p>{{ $user->pharmacy->address }}</p>
                </div>
            @endif
        </div>

            <div class="space-y-4">
                @forelse($orders as $order)
                    @php
                        [$statusLabel, $badgeClass] = match($order->status) {
                            'preparing' => ['Sedang Diracik / Disiapkan', 'bg-blue-100 text-blue-800'],
                            'dispatched' => ['Siap Diambil / Dikirim', 'bg-indigo-100 text-indigo-800'],
                            'completed' => ['Selesai Diserahkan', 'bg-emerald-100 text-emerald-800'],
                            default => ['Menunggu Konfirmasi Apotek', 'bg-amber-100 text-amber-800'],
                        };
                    @endphp

                    <div class="bg-white rounded-2xl border {{ $order->status === 'completed' ? 'border-emerald-200 bg-emerald-50/10' : 'border-slate-200' }} p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md font-mono text-xs font-extrabold bg-blue-50 text-[#0F4C81]">{{ $order->rx_code }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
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

                        @if($order->status === 'completed')
                            <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 shrink-0">
                                <p class="font-bold">&#10003; Obat Telah Diserahkan (Terkunci)</p>
                                <p class="text-[11px] text-emerald-700 mt-0.5">
                                    Waktu Serah: {{ ($order->dispensed_at ?? $order->updated_at)->format('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('pharmacy.orders.status', $order) }}" class="flex items-center gap-2 shrink-0">
                                @csrf
                                <select name="status" class="rounded-xl border-slate-300 text-xs font-semibold">
                                    <option value="pending_pharmacy" {{ $order->status === 'pending_pharmacy' ? 'selected' : '' }}>Menunggu Konfirmasi Apotek</option>
                                    <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Sedang Diracik / Disiapkan</option>
                                    <option value="dispatched" {{ $order->status === 'dispatched' ? 'selected' : '' }}>Siap Diambil / Dikirim</option>
                                    <option value="completed">Selesai Diserahkan (Final)</option>
                                </select>
                                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold transition">
                                    Simpan Status
                                </button>
                            </form>
                        @endif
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