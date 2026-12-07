<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488]">Portal Mitra B2B</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $institution->name ?? 'Institusi Mitra' }}</h1>
                <p class="text-sm text-slate-600 mt-1">Ringkasan pemanfaatan kuota layanan kesehatan dan kesejahteraan anggota (data agregat anonim sesuai UU PDP).</p>
            </div>

            <div class="grid sm:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase text-slate-500">Anggota Terdaftar</p>
                    <p class="text-3xl font-extrabold text-[#0F4C81] mt-2">{{ $membersCount }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase text-slate-500">Total Sesi Terpakai</p>
                    <p class="text-3xl font-extrabold text-[#0D9488] mt-2">{{ $totalSessions }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase text-slate-500">Kuota per Anggota / Bulan</p>
                    <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $institution->monthly_quota_per_user ?? 2 }} Sesi</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>