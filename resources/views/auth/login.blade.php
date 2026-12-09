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
        <h1 class="text-lg font-extrabold text-slate-900">Masuk ke Portal MedMind Care</h1>
        <p class="text-xs text-slate-500 mt-1">
            Akses layanan pasien, ruang praktisi, apotek mitra, verifikasi klaim asuransi, atau dasbor institusi.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                Alamat Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-bold text-slate-700">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-[#0F4C81] hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi Anda"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Ingat Saya -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-slate-300 text-[#0D9488] focus:ring-[#0D9488]">
                <span class="text-xs text-slate-600">Ingat sesi saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white text-sm font-bold shadow-sm transition">
            Masuk Sekarang &rarr;
        </button>

        <div class="pt-3 border-t border-slate-100 text-center text-xs text-slate-600">
            Belum punya akun pasien?
            <a href="{{ route('register') }}" class="font-bold text-[#0D9488] hover:underline ml-1">
                Daftar akun baru
            </a>
        </div>
    </form>
</x-guest-layout>