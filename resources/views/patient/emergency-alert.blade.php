<x-app-layout>
    <div class="min-h-screen bg-rose-50 py-14 px-4">
        <div class="max-w-2xl mx-auto bg-white rounded-2xl border-2 border-rose-500 shadow-lg p-8 text-center space-y-6">
            <div class="w-16 h-16 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>

            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white uppercase tracking-wider">Peringatan Kondisi Darurat</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-3">Segera Dapatkan Pertolongan Medis / Krisis Langsung</h1>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Berdasarkan gejala yang Anda laporkan, kondisi ini memerlukan penanganan tatap muka segera dan <strong>tidak aman ditangani melalui konsultasi daring</strong>.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 text-left">
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200">
                    <p class="text-xs font-bold text-rose-800 uppercase">Gawat Darurat Medis</p>
                    <p class="text-lg font-extrabold text-rose-600 mt-1">Ambulans / IGD: 119</p>
                    <p class="text-xs text-slate-600 mt-1">Segera menuju Instalasi Gawat Darurat (IGD) rumah sakit terdekat.</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <p class="text-xs font-bold text-amber-800 uppercase">Layanan Krisis Psikologis</p>
                    <p class="text-lg font-extrabold text-amber-700 mt-1">Hotline: 119 (ext. 8)</p>
                    <p class="text-xs text-slate-600 mt-1">Layanan konseling krisis Kementerian Kesehatan 24 jam bebas pulsa.</p>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ route('dashboard') }}" class="inline-block px-6 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700 transition">
                    Kembali ke Dasbor Pasien
                </a>
            </div>
        </div>
    </div>
</x-app-layout>