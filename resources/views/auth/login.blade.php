<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — MedMind Care</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#0F4C81] flex items-center justify-center text-white shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <span class="text-2xl font-bold tracking-tight text-[#0F4C81]">MedMind <span class="text-[#0D9488]">Care</span></span>
            </a>
            <p class="text-sm text-slate-500 mt-2">Masuk ke portal telekonsultasi medis & psikologis</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-emerald-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-[#0F4C81] focus:ring-[#0F4C81]">
                        <span class="ms-2 text-xs text-slate-600">Ingat saya</span>
                    </label>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-xs font-semibold text-[#0D9488] hover:underline">
                            Belum punya akun? Daftar
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white font-bold text-sm shadow-sm transition">
                    Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>

</body>
</html>