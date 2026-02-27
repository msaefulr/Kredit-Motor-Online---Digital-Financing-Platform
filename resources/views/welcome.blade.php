<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kredit Motor Online - Premium Digital Financing</title>

    <!-- Fonts: Plus Jakarta Sans for a modern fintech feel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #000000 0%, #4B5563 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#e5e7eb 0.5px, #ffffff 0.5px);
            background-size: 20px 20px;
        }
    </style>
</head>

<body class="antialiased bg-white text-gray-900 selection:bg-black selection:text-white font-sans">
    <!-- Navigation: Unified & Clean -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-xl border-b border-gray-100 h-20 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between">
            <div class="flex items-center gap-4 group cursor-pointer">
                <div class="h-10 w-10 bg-black rounded-xl flex items-center justify-center shadow-2xl shadow-black/20 group-hover:rotate-6 transition-all duration-500">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <span class="text-2xl font-black tracking-tighter block leading-none">Kredit<span class="text-gray-400">Motor.</span></span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-1 block">Online Banking</span>
                </div>
            </div>

            <div class="hidden lg:flex items-center space-x-10">
                <div class="flex items-center space-x-8 text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500">
                    <a href="#fitur" class="hover:text-black transition-colors">Showcase</a>
                    <a href="#cara-kerja" class="hover:text-black transition-colors">Proses</a>
                    <a href="#" class="hover:text-black transition-colors">Bantuan</a>
                </div>
                
                <div class="h-6 w-[1px] bg-gray-100 mx-2"></div>

                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-black text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-gray-800 transition-all shadow-lg shadow-black/10">Panel User</a>
                        @else
                            <a href="{{ route('login') }}" class="text-[11px] font-bold uppercase tracking-widest text-gray-900 hover:text-gray-500 transition-colors">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-3 bg-black text-white text-[11px] font-bold uppercase tracking-widest rounded-xl hover:bg-gray-800 transition-all shadow-xl shadow-black/10">Bergabung Sekarang</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>

            <!-- Mobile Menu Placeholder (Not Interactive Here) -->
            <button class="lg:hidden p-2 text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
            </button>
        </div>
    </nav>

    <!-- Hero: Premium & Professional -->
    <section class="relative min-h-[90vh] flex items-center pt-28 pb-20 overflow-hidden hero-pattern">
        <div class="max-w-7xl mx-auto px-6 w-full">
            <div class="grid lg:grid-cols-12 gap-16 items-center">
                <div class="lg:col-span-7 space-y-10">
                    <div class="inline-flex items-center px-4 py-2 bg-white border border-gray-100 rounded-full text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] shadow-sm">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full mr-3 animate-pulse"></span>
                        Trusted by 10k+ Active Riders
                    </div>

                    <h1 class="text-6xl lg:text-[100px] font-black leading-[0.85] tracking-tighter text-gray-900">
                        Ride The <br />
                        <span class="gradient-text underline decoration-gray-100">Evolution.</span>
                    </h1>

                    <p class="text-xl text-gray-500 max-w-xl leading-relaxed font-semibold">
                        Satu-satunya platform kredit motor yang sepenuhnya transparan. Tanpa biaya tersembunyi, tanpa proses rumit. Hanya kebebasan di jalan raya.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-6">
                        <x-button variant="primary" onclick="window.location='{{ route('register') }}'" class="!px-12 !py-6 !text-lg !rounded-2xl !shadow-2xl !shadow-black/10">
                            Ajukan Sekarang
                        </x-button>
                        <div class="flex items-center gap-4 px-6 border-l border-gray-100">
                            <div class="h-10 w-10 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <span class="text-sm font-bold text-gray-400">Persetujuan Instant <br>Dalam 15 Menit</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div class="relative z-10 p-4 bg-white border border-gray-100 rounded-[3rem] shadow-2xl rotate-2 hover:rotate-0 transition-all duration-700">
                        <div class="overflow-hidden rounded-[2.5rem]">
                            <img src="https://images.unsplash.com/photo-1558981403-c5f91eb9c087?q=80&w=2070&auto=format&fit=crop" alt="Premium Motorcycle" class="w-full h-[500px] object-cover hover:scale-110 transition-transform duration-1000">
                        </div>
                    </div>
                    <!-- Decorative shapes -->
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-gray-50 rounded-full -z-10 animate-bounce"></div>
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-gray-50 rounded-[3rem] -z-10 rotate-12"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 border-y border-gray-50 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center lg:text-left">
                <div>
                    <h4 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">98%</h4>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">Persetujuan <br>Pengajuan</p>
                </div>
                <div>
                    <h4 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">15m</h4>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">Waktu rata-rata <br>Verifikasi</p>
                </div>
                <div>
                    <h4 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">24/7</h4>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">Dukungan <br>Konsumen</p>
                </div>
                <div>
                    <h4 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">0%</h4>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-loose">Biaya Layanan <br>Admin</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="fitur" class="py-32 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row justify-between items-end mb-24 gap-10">
                <div class="max-w-2xl">
                    <h2 class="text-xs font-black text-emerald-500 uppercase tracking-[0.4em] mb-6">Signature Experience</h2>
                    <h3 class="text-5xl lg:text-6xl font-black tracking-tighter text-gray-900 leading-tight">Standar Baru Kredit Digital.</h3>
                </div>
                <p class="text-gray-500 font-semibold text-xl max-w-sm mb-4 leading-relaxed">Kami menggabungkan kenyamanan digital dengan integritas perbankan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-10">
                <x-card class="group !p-10 !rounded-[3rem] hover:-translate-y-4 transition-all duration-500">
                    <div class="h-16 w-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-900 mb-10 group-hover:bg-black group-hover:text-white transition-all duration-500">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black mb-6">Neural Approval</h4>
                    <p class="text-gray-500 font-semibold leading-relaxed">Gunakan sistem AI kami untuk mendapatkan persetujuan awal secara instan berdasarkan algoritma risiko yang adil.</p>
                </x-card>

                <x-card class="group !p-10 !rounded-[3rem] hover:-translate-y-4 transition-all duration-500">
                    <div class="h-16 w-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-900 mb-10 group-hover:bg-black group-hover:text-white transition-all duration-500">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black mb-6">Digital Vault</h4>
                    <p class="text-gray-500 font-semibold leading-relaxed">Unggah berkas KTP dan dokumen pendukung ke dalam server terenkripsi AES-256 yang aman 100%.</p>
                </x-card>

                <x-card class="group !p-10 !rounded-[3rem] hover:-translate-y-4 transition-all duration-500">
                    <div class="h-16 w-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-900 mb-10 group-hover:bg-black group-hover:text-white transition-all duration-500">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black mb-6">Flexi Term</h4>
                    <p class="text-gray-500 font-semibold leading-relaxed">Sesuaikan cicilan dan DP sesuai dengan kondisi finansial Anda secara dinamis dengan slider interaktif.</p>
                </x-card>
            </div>
        </div>
    </section>

    <!-- Footer: Simple & Clean -->
    <footer class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 flex flex-col items-center text-center">
            <div class="flex items-center gap-2 mb-10">
                <div class="h-8 w-8 bg-black rounded-lg flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase">Kredit Motor Online</span>
            </div>

            <p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-300">© {{ date('Y') }} All Rights Reserved • Built for Excellence</p>
        </div>
    </footer>
</body>

</html>