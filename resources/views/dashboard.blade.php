<x-app-layout>
    @section('header_title', 'Dashboard Overview')

    <div class="py-2">
        <div class="mb-10">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight text-center lg:text-left">Halo,
                {{ auth()->user()->name }}.</h1>
            <p class="text-gray-500 font-semibold mt-1 text-center lg:text-left">Selamat datang kembali di panel kerja
                Anda.</p>
        </div>

        <x-card class="text-center py-16">
            <div
                class="h-20 w-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 text-gray-300">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-4">Akses Dashboard Sesuai Role</h2>
            <p class="text-gray-500 max-w-lg mx-auto font-semibold leading-relaxed mb-10">
                Gunakan navigasi di sebelah kiri untuk mengakses modul-modul yang tersedia sesuai dengan peran Anda di
                sistem Kredit Motor Online.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @if(auth()->user()->role === 'marketing')
                    <a href="{{ route('marketing.dashboard') }}">
                        <x-button variant="primary">Masuk ke Dashboard Marketing</x-button>
                    </a>
                @elseif(auth()->user()->role === 'ceo')
                    <a href="{{ route('ceo.dashboard') }}">
                        <x-button variant="primary">Masuk ke Dashboard CEO</x-button>
                    </a>
                @elseif(auth()->user()->role === 'pelanggan')
                    <a href="{{ route('pelanggan.kredit.index') }}">
                        <x-button variant="primary">Lihat Kredit Saya</x-button>
                    </a>
                @endif
            </div>
        </x-card>
    </div>
</x-app-layout>