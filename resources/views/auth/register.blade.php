<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center gap-2 mb-2">
            <span class="w-8 h-8 rounded-xl bg-[#0F4C81] text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                M
            </span>
            <span class="text-xl font-extrabold tracking-tight text-[#0F4C81]">
                MedMind <span class="text-[#0D9488]">Care</span>
            </span>
        </div>
        <h1 class="text-lg font-extrabold text-slate-900">Buat Akun Pasien Baru</h1>
        <p class="text-xs text-slate-500 mt-1">
            Akses skrining triase medis & psikologis, telekonsultasi, serta penebusan e-prescription terintegrasi.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 mb-1">
                Nama Lengkap (Sesuai Identitas)
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Andi Pratama"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                Alamat Email Aktif
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            <p class="text-[11px] text-slate-400 mt-1">
                Memiliki kode mitra kampus atau perusahaan? Anda dapat menautkannya di dasbor setelah mendaftar.
            </p>
        </div>

        <!-- Kata Sandi -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 mb-1">
                Kata Sandi
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Konfirmasi Kata Sandi -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">
                Konfirmasi Kata Sandi
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi Anda"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <!-- Persetujuan Privasi UU PDP -->
        <div class="bg-teal-50/70 border border-teal-200 rounded-xl p-3 text-[11px] text-slate-600 leading-relaxed">
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" name="pdp_consent" required checked
                       class="mt-0.5 rounded border-slate-300 text-[#0D9488] focus:ring-[#0D9488]">
                <span>
                    Saya menyetujui pemrosesan data kesehatan pribadi untuk keperluan triase dan telekonsultasi sesuai kebijakan privasi <strong class="text-[#0F4C81]">UU No. 27 Tahun 2022 (UU PDP)</strong>.
                </span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-bold shadow-sm transition">
            Daftar & Masuk ke Dasbor &rarr;
        </button>

        <div class="pt-3 border-t border-slate-100 text-center text-xs text-slate-600">
            Sudah memiliki akun MedMind Care?
            <a href="{{ route('login') }}" class="font-bold text-[#0D9488] hover:underline ml-1">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>