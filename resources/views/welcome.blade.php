<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedMind Care — Telekonsultasi Medis & Konseling Psikologis Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-[#0D9488] selection:text-white">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-[#0F4C81] flex items-center justify-center text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-[#0F4C81]">MedMind <span class="text-[#0D9488]">Care</span></span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#cara-kerja" class="hover:text-[#0F4C81] transition">Digital Triage</a>
                <a href="#paket" class="hover:text-[#0F4C81] transition">Paket B2C & B2B</a>
            </div>

            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        @php
                            $dash = match(Auth::user()->role) {
                                'doctor', 'psychologist' => route('practitioner.dashboard'),
                                'institution_admin', 'super_admin' => route('institution.dashboard'),
                                default => route('dashboard'),
                            };
                        @endphp
                        <a href="{{ $dash }}" class="px-4 py-2 rounded-lg bg-[#0F4C81] text-white text-sm font-semibold hover:bg-[#0c3c66] transition">
                            Buka Dasbor
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-[#0F4C81] hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#0D9488] text-white text-sm font-semibold hover:bg-[#0f766e] shadow-sm transition">
                                Daftar Gratis
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F4C81] via-[#135c9c] to-[#0D9488] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-teal-100 text-xs font-medium backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Terintegrasi Automated Digital Triage & Perlindungan UU PDP
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
                    Konsultasi Medis & Konseling Psikologis yang Aman, Cepat, dan Terukur.
                </h1>
                <p class="text-base sm:text-lg text-blue-100 max-w-2xl leading-relaxed">
                    Terhubung langsung dengan Dokter Umum ber-STR/SIP dan Psikolog Klinis ber-SIPP. Dilengkapi skrining pra-konseling cerdas yang menjaga privasi pasien dari risiko <em>self-diagnosis</em>.
                </p>
                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-xl bg-white text-[#0F4C81] font-bold text-sm shadow-lg hover:bg-slate-50 transition">
                        Mulai Konsultasi Sekarang &rarr;
                    </a>
                    <a href="#paket" class="px-6 py-3.5 rounded-xl bg-white/10 border border-white/25 text-white font-semibold text-sm hover:bg-white/20 transition">
                        Lihat Paket Kampus & Perusahaan
                    </a>
                </div>
            </div>

            <!-- Preview Card -->
            <div id="cara-kerja" class="lg:col-span-5">
                <div class="bg-white text-slate-800 rounded-2xl p-6 shadow-2xl border border-slate-100 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#0D9488]">Clinical Decision Support</p>
                            <h3 class="font-bold text-slate-900">Privasi Skor Triase Terjamin</h3>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">UU PDP Compliant</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Hasil kuesioner skrining awal dianalisis otomatis menjadi ringkasan klinis <strong>SOAP</strong> dan hanya dapat diakses oleh praktisi yang menangani Anda.
                    </p>
                    <div class="bg-slate-50 rounded-xl p-4 space-y-2.5 border border-slate-200/70">
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Akses Pasien</span>
                            <span class="text-[#0D9488]">Rekomendasi & Resep Resmi</span>
                        </div>
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Akses Praktisi</span>
                            <span class="text-[#0F4C81]">Probabilitas Klinis & Catatan SOAP</span>
                        </div>
                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Deteksi Red Flag</span>
                            <span class="text-rose-600">Proteksi Darurat IGD / Krisis</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan & Paket -->
    <section id="paket" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0F4C81]">Layanan & Skema Akses Fleksibel</h2>
            <p class="text-slate-600 mt-2 text-sm sm:text-base">Tersedia untuk pasien individu (B2C) maupun program kesejahteraan mahasiswa dan karyawan (B2B).</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0F4C81] mb-4">B2C Reguler</span>
                    <h3 class="text-lg font-bold text-slate-900">Konsultasi Dokter Umum</h3>
                    <p class="text-3xl font-extrabold text-[#0F4C81] mt-2">Rp25.000 <span class="text-xs font-normal text-slate-500">/ sesi</span></p>
                    <p class="text-sm text-slate-600 mt-3">Penanganan keluhan akut non-darurat, evaluasi gejala, dan resep digital resmi.</p>
                </div>
                <a href="{{ route('login') }}" class="mt-6 block text-center w-full py-2.5 rounded-xl border border-[#0F4C81] text-[#0F4C81] font-semibold text-sm hover:bg-[#0F4C81] hover:text-white transition">Pilih Layanan</a>
            </div>

            <div class="bg-white rounded-2xl p-6 border-2 border-[#0D9488] shadow-md flex flex-col justify-between relative">
                <span class="absolute -top-3 right-6 px-3 py-0.5 rounded-full text-xs font-bold bg-[#0D9488] text-white">Subsidi Kampus & Korporasi</span>
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488] mb-4">B2B & Student Pricing</span>
                    <h3 class="text-lg font-bold text-slate-900">Konseling Psikolog Klinis</h3>
                    <p class="text-3xl font-extrabold text-[#0D9488] mt-2">Rp0 <span class="text-xs font-normal text-slate-500">mitra / Rp45rb mahasiswa</span></p>
                    <p class="text-sm text-slate-600 mt-3">Gunakan email kampus (<code class="text-xs bg-slate-100 px-1 py-0.5 rounded">@univ.ac.id</code>) atau kode korporasi (<code class="text-xs bg-slate-100 px-1 py-0.5 rounded">@corp.com</code>) untuk akses kuota gratis.</p>
                </div>
                <a href="{{ route('login') }}" class="mt-6 block text-center w-full py-2.5 rounded-xl bg-[#0D9488] text-white font-semibold text-sm hover:bg-[#0f766e] transition">Masuk dengan Akun Mitra</a>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0F4C81] mb-4">B2C Psikologi</span>
                    <h3 class="text-lg font-bold text-slate-900">Konseling Individu Umum</h3>
                    <p class="text-3xl font-extrabold text-[#0F4C81] mt-2">Rp120.000 <span class="text-xs font-normal text-slate-500">/ sesi</span></p>
                    <p class="text-sm text-slate-600 mt-3">Sesi konseling privat via chat & video call terenkripsi bersama psikolog klinis ber-SIPP.</p>
                </div>
                <a href="{{ route('login') }}" class="mt-6 block text-center w-full py-2.5 rounded-xl border border-[#0F4C81] text-[#0F4C81] font-semibold text-sm hover:bg-[#0F4C81] hover:text-white transition">Mulai Sesi Privat</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div>
                <p class="font-bold text-white text-sm">MedMind Care — HealthTech & Digital Triage System</p>
                <p class="text-slate-400 mt-1">Peringatan Darurat: Layanan ini tidak menggantikan penanganan IGD. Dalam kondisi darurat medis atau krisis psikologis, hubungi <strong>119 (ext. 8)</strong>.</p>
            </div>
            <p class="text-slate-400">&copy; {{ date('Y') }} MedMind Care. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

</body>
</html>