<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('institution.dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">&larr; Kembali ke Dasbor Institusi</a>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Log Audit Akses Data Klinis (UU PDP)</h1>
                    <p class="text-sm text-slate-600 mt-0.5">Pencatatan otomatis setiap kali praktisi mengakses atau membagikan hasil skrining pasien.</p>
                </div>
                <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-[#0F4C81] border border-blue-200 self-start">
                    Immutable Security Trail
                </span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">Waktu Akses</th>
                                <th class="py-3.5 px-5">Aktor / Praktisi</th>
                                <th class="py-3.5 px-5">Aktivitas</th>
                                <th class="py-3.5 px-5">Referensi Sesi</th>
                                <th class="py-3.5 px-5">Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @forelse($logs as $log)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-5 whitespace-nowrap font-medium text-slate-900">
                                        {{ $log->created_at->format('d M Y, H:i:s') }}
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <p class="font-bold text-slate-800">{{ $log->user->name ?? 'Sistem' }}</p>
                                        <p class="text-[11px] text-slate-400 uppercase">{{ $log->user->role ?? '-' }}</p>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <span class="px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold bg-teal-50 text-[#0D9488] border border-teal-200">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 font-semibold text-[#0F4C81]">
                                        {{ $log->consultation_id ? 'Sesi #' . $log->consultation_id : '-' }}
                                    </td>
                                    <td class="py-3.5 px-5 font-mono text-slate-500">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-sm text-slate-500">
                                        Belum ada aktivitas akses data klinis yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>