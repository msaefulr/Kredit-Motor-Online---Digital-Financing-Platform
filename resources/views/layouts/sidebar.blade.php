<div class="flex flex-col h-full bg-white border-r border-gray-100 transition-all duration-300 ease-in-out"
    :class="sidebarOpen ? 'w-64' : 'w-20'">
    <div class="p-6 flex items-center gap-3">
        <div class="h-10 w-10 bg-black rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-black/10">
            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                    d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
        <div :class="sidebarOpen ? 'opacity-100' : 'opacity-0 hidden'" class="transition-opacity duration-300">
            <h1 class="text-lg font-black tracking-tighter text-gray-900">Kredit<span class="text-gray-400">Motor</span>
            </h1>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Enterprise</p>
        </div>
    </div>

    <nav class="flex-1 px-4 mt-6 space-y-1.5 overflow-y-auto overflow-x-hidden">
        @php
            $role = auth()->user()->role;

            function navItem($route, $icon, $label, $sidebarOpen)
            {
                $isActive = request()->routeIs($route);
                $activeClass = $isActive ? 'bg-black text-white shadow-lg shadow-black/10' : 'text-gray-500 hover:bg-gray-50';

                return "
                            <a href=\"" . route($route) . "\" class=\"flex items-center p-3 rounded-xl transition-all duration-200 group $activeClass\">
                                <div class=\"flex items-center min-w-[24px] justify-center\">
                                    $icon
                                </div>
                                <span :class=\"sidebarOpen ? 'ml-3 opacity-100' : 'opacity-0 hidden'\" class=\"text-sm font-semibold transition-opacity duration-300 whitespace-nowrap\">$label</span>
                            </a>";
            }
        @endphp

        <div :class="sidebarOpen ? 'px-3 mb-2' : 'hidden'"
            class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">
            Menu Utama
        </div>

        @if($role === 'master_admin')
            {!! navItem('admin.users.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>', 'Data User', true) !!}

            <div :class="sidebarOpen ? 'px-3 mt-6 mb-2' : 'hidden'"
                class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">
                Master Data
            </div>
            {!! navItem('admin.jenis-motor.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>', 'Jenis Motor', true) !!}
            {!! navItem('admin.motor.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>', 'Motor', true) !!}
            {!! navItem('admin.jenis-cicilan.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', 'Tenor', true) !!}

            <div :class="sidebarOpen ? 'px-3 mt-6 mb-2' : 'hidden'"
                class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">
                Transaksi
            </div>
            {!! navItem('admin.pengajuan-kredit.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>', 'Pengajuan', true) !!}
            {!! navItem('admin.angsuran.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>', 'Angsuran', true) !!}
        @endif

        @if($role === 'marketing')
            {!! navItem('marketing.dashboard', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>', 'Dashboard', true) !!}
            {!! navItem('marketing.pengajuan.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>', 'Pengajuan', true) !!}
            {!! navItem('marketing.angsuran.monitoring', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002 2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>', 'Monitoring', true) !!}
        @endif

        @if($role === 'ceo')
            {!! navItem('ceo.dashboard', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>', 'Dashboard', true) !!}
            {!! navItem('ceo.report', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>', 'Laporan', true) !!}
        @endif

        @if($role === 'pelanggan')
            {!! navItem('pengajuan-kredit.create', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>', 'Ajukan Kredit', true) !!}
            {!! navItem('pelanggan.kredit.index', '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>', 'Kredit Saya', true) !!}
        @endif
    </nav>

    <div class="p-4 border-t border-gray-100 flex flex-col gap-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center p-3 rounded-xl text-rose-600 hover:bg-rose-50 transition-all group">
                <div class="flex items-center min-w-[24px] justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <span :class="sidebarOpen ? 'ml-3 opacity-100' : 'opacity-0 hidden'"
                    class="text-sm font-bold transition-opacity duration-300">Keluar</span>
            </button>
        </form>
    </div>
</div>