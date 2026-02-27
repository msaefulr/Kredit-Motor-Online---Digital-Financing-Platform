<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kredit Motor Online') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased text-gray-900 bg-white min-h-screen overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Left Side: Interactive Branding (Split Screen) -->
        <div class="hidden lg:flex w-full lg:w-[45%] p-20 flex-col justify-between relative overflow-hidden bg-gray-50">
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-3 group mb-20">
                    <div
                        class="h-12 w-12 bg-black rounded-2xl flex items-center justify-center transform group-hover:rotate-12 transition-all duration-500 shadow-xl shadow-black/10">
                        <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-black tracking-tighter">Kredit<span
                            class="text-gray-400">Motor.</span></span>
                </a>

                <div class="space-y-8">
                    <h1 class="text-6xl lg:text-7xl font-black leading-tight tracking-tighter text-gray-900">
                        Ride Into <br />
                        <span class="text-gray-300">The Future.</span>
                    </h1>
                    <p class="text-xl text-gray-500 max-w-md leading-relaxed font-semibold">
                        Pengalaman kredit motor online termudah, tercepat, dan sepenuhnya transparan untuk Anda.
                    </p>
                </div>
            </div>

            <div class="relative z-10">
                <div
                    class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 inline-flex items-center gap-6">
                    <div class="flex -space-x-4">
                        <div class="h-12 w-12 rounded-full border-4 border-white bg-gray-200 shadow-sm"></div>
                        <div class="h-12 w-12 rounded-full border-4 border-white bg-gray-300 shadow-sm"></div>
                        <div class="h-12 w-12 rounded-full border-4 border-white bg-gray-400 shadow-sm"></div>
                    </div>
                    <div>
                        <p class="text-sm font-black text-gray-900 leading-none">10k+ Pengguna</p>
                        <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest mt-1">Sudah bergabung
                            hari ini</p>
                    </div>
                </div>
            </div>

            <!-- Absolute Decorative Elements -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-gray-100 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-24 w-64 h-64 bg-gray-200 rounded-full blur-3xl opacity-50"></div>
        </div>

        <!-- Right Side: Form Content -->
        <div class="flex-1 flex items-center justify-center p-8 lg:p-20 bg-white">
            <div class="w-full max-w-md">
                {{ $slot }}

                <div class="mt-12 text-center">
                    <p class="text-[10px] font-bold text-gray-300 uppercase tracking-[0.4em]">
                        © {{ date('Y') }} Kredit Motor Online
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>