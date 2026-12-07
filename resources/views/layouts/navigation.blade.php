<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-lg bg-[#0F4C81] flex items-center justify-center text-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold tracking-tight text-[#0F4C81]">MedMind <span class="text-[#0D9488]">Care</span></span>
                </a>

                <div class="hidden sm:flex sm:items-center sm:space-x-6">
                    @php
                        $role = Auth::user()->role;
                        $dashboardUrl = match($role) {
                            'doctor', 'psychologist' => route('practitioner.dashboard'),
                            'institution_admin', 'super_admin' => route('institution.dashboard'),
                            default => route('dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardUrl }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->url() === $dashboardUrl ? 'border-[#0F4C81] text-[#0F4C81]' : 'border-transparent text-slate-600 hover:text-[#0F4C81]' }}">
                        Dasbor Utama
                    </a>
                    @if(in_array($role, ['doctor', 'psychologist'], true))
                        <a href="{{ route('practitioner.schedules.index') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition {{ request()->routeIs('practitioner.schedules.*') ? 'border-[#0D9488] text-[#0D9488]' : 'border-transparent text-slate-600 hover:text-[#0F4C81]' }}">
                            Atur Jadwal & Status
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488] border border-teal-200 uppercase">
                    {{ str_replace('_', ' ', Auth::user()->role) }}
                </span>

                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" type="button"
                            class="inline-flex items-center gap-2 px-3 py-2 border border-slate-200 text-sm font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="dropdownOpen" x-transition style="display: none;"
                         class="absolute right-0 mt-2 w-52 rounded-xl shadow-lg bg-white border border-slate-200 py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-xs text-slate-500">Masuk sebagai</p>
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Keluar (Log Out)
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" type="button" class="p-2 rounded-md text-slate-600 hover:bg-slate-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-4 space-y-3">
        <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</div>
        <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left py-2 text-sm font-semibold text-rose-600">
                Keluar (Log Out)
            </button>
        </form>
    </div>
</nav>