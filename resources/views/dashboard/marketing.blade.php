@extends('layouts.app')

@section('header_title', 'Marketing Dashboard')

@section('content')
    <div class="flex flex-col">
        <div class="mb-10">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Selamat Datang, Marketing.</h1>
            <p class="text-gray-500 font-semibold mt-1">Sistem Kredit Motor Online - Ringkasan Performa hari ini.</p>
        </div>

        <!-- Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <x-card class="relative overflow-hidden group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Total Pengajuan</p>
                        <p class="text-3xl font-black text-gray-900 mt-2">{{ $stats['total'] }}</p>
                    </div>
                    <div
                        class="h-12 w-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-900 shadow-sm transition-transform group-hover:scale-110">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <x-badge type="info">Update Terakhir</x-badge>
                </div>
            </x-card>

            <x-card class="group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-amber-500 uppercase tracking-[0.2em]">Menunggu</p>
                        <p class="text-3xl font-black text-gray-900 mt-2">{{ $stats['menunggu'] }}</p>
                    </div>
                    <div
                        class="h-12 w-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-500 shadow-sm transition-transform group-hover:scale-110">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-[11px] font-bold text-gray-400">Memerlukan Tindakan</span>
                </div>
            </x-card>

            <x-card class="group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em]">Diterima</p>
                        <p class="text-3xl font-black text-gray-900 mt-2">{{ $stats['diterima'] }}</p>
                    </div>
                    <div
                        class="h-12 w-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 shadow-sm transition-transform group-hover:scale-110">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-[11px] font-bold text-gray-400">Verifikasi Selesai</span>
                </div>
            </x-card>

            <x-card class="group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-rose-500 uppercase tracking-[0.2em]">Bermasalah</p>
                        <p class="text-3xl font-black text-gray-900 mt-2">{{ $stats['bermasalah'] }}</p>
                    </div>
                    <div
                        class="h-12 w-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-500 shadow-sm transition-transform group-hover:scale-110">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-[11px] font-bold text-gray-400">Perlu Review Ulang</span>
                </div>
            </x-card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Aktivitas Terakhir</h3>
                    <x-button variant="secondary" class="!px-3 !py-1.5 !text-[11px]">Refresh</x-button>
                </x-slot>

                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div
                            class="h-10 w-10 shrink-0 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 uppercase font-bold text-xs">
                            UK</div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Udin Kelud baru saja mengajukan kredit</p>
                            <p class="text-xs text-gray-400 mt-0.5">Honda Vario 160 • 2 menit yang lalu</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div
                            class="h-10 w-10 shrink-0 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 uppercase font-bold text-xs">
                            AS</div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Andika Saputra mengunggah bukti bayar</p>
                            <p class="text-xs text-gray-400 mt-0.5">DP Cicilan Ke-1 • 15 menit yang lalu</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Aksi Cepat</h3>
                </x-slot>

                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('marketing.pengajuan.index') }}"
                        class="p-6 rounded-2xl bg-black text-white hover:bg-gray-800 transition-all group">
                        <svg class="h-6 w-6 mb-3 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="font-bold text-sm">Input Pengajuan</p>
                    </a>
                    <a href="{{ route('marketing.angsuran.monitoring') }}"
                        class="p-6 rounded-2xl bg-gray-50 border border-gray-100 text-gray-900 hover:bg-gray-100 transition-all group">
                        <svg class="h-6 w-6 mb-3 group-hover:scale-110 transition-transform text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002 2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <p class="font-bold text-sm">Monitoring</p>
                    </a>
                </div>
            </x-card>
        </div>
    </div>
@endsection