<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Status Online Real-Time (On-Demand) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#0F4C81]">Status Praktik Langsung</span>
                    <h1 class="text-xl font-extrabold text-slate-900 mt-1.5">Manajemen Jadwal & Ketersediaan</h1>
                    <p class="text-sm text-slate-600 mt-0.5">Atur status online untuk antrean <em>On-Demand</em> serta slot jam janji temu terjadwal Anda.</p>
                </div>

                @php $isOnline = $user->practitionerProfile?->is_available ?? false; @endphp
                <form method="POST" action="{{ route('practitioner.schedules.toggle') }}">
                    @csrf
                    <button type="submit"
                            class="px-5 py-3 rounded-xl font-bold text-xs shadow-sm transition flex items-center gap-2 {{ $isOnline ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-slate-200 hover:bg-slate-300 text-slate-800' }}">
                        <span class="w-2.5 h-2.5 rounded-full {{ $isOnline ? 'bg-white animate-pulse' : 'bg-slate-500' }}"></span>
                        {{ $isOnline ? 'Status: ONLINE (Menerima Pasien)' : 'Status: OFFLINE (Klik untuk Online)' }}
                    </button>
                </form>
            </div>

            <!-- Form Tambah Jadwal Praktik -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Slot Jadwal Praktik Rutin</h2>
                <form method="POST" action="{{ route('practitioner.schedules.store') }}" class="grid sm:grid-cols-5 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hari Praktik</label>
                        <select name="day_of_week" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach($days as $num => $name)
                                <option value="{{ $num }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai</label>
                        <input type="time" name="start_time" value="09:00" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai</label>
                        <input type="time" name="end_time" value="15:00" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi / Sesi</label>
                        <select name="slot_duration_minutes" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="30">30 Menit</option>
                            <option value="45" {{ $user->role === 'psychologist' ? 'selected' : '' }}>45 Menit</option>
                            <option value="60">60 Menit</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-xs font-bold transition">
                            + Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Daftar Jadwal Aktif -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Daftar Jadwal Praktik Anda</h2>
                @forelse($user->schedules as $sched)
                    <div class="flex items-center justify-between py-3.5 border-b border-slate-100 last:border-0">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $days[$sched->day_of_week] ?? '-' }}</p>
                            <p class="text-xs text-slate-600">
                                Pukul <strong>{{ substr($sched->start_time, 0, 5) }} &ndash; {{ substr($sched->end_time, 0, 5) }} WIB</strong>
                                &bull; Durasi {{ $sched->slot_duration_minutes }} menit/slot
                            </p>
                        </div>
                        <form method="POST" action="{{ route('practitioner.schedules.destroy', $sched) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada jadwal praktik rutin yang diatur.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>