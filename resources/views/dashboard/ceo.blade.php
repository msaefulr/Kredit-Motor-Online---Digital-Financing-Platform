@extends('layouts.app')

@section('header_title', 'Business Intelligence Dashboard')

@section('content')
  <div class="flex flex-col">
    <div class="mb-10">
      <h1 class="text-3xl font-black text-gray-900 tracking-tight">Executive Summary.</h1>
      <p class="text-gray-500 font-semibold mt-1">Laporan performa bisnis dan pertumbuhan Kredit Motor Online.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
      <x-card class="bg-gray-900 text-white">
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em] mb-4">Volume Penjualan</p>
        <h4 class="text-4xl font-black mb-2 tracking-tighter">Rp 2.4B</h4>
        <div class="flex items-center gap-2 text-emerald-400 text-[10px] font-bold">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" />
          </svg>
          +12.5% vs Bulan Lalu
        </div>
      </x-card>

      <x-card>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">Total Nasabah</p>
        <h4 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">8,420</h4>
        <p class="text-[11px] font-bold text-gray-400">Pengguna Terverifikasi</p>
      </x-card>

      <x-card>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">NPL (Non-Performing Loan)</p>
        <h4 class="text-4xl font-black text-rose-500 mb-2 tracking-tighter">0.8%</h4>
        <p class="text-[11px] font-bold text-gray-400 italic">Within safety threshold</p>
      </x-card>
    </div>

    <x-card>
      <x-slot name="header">
        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Aksi Strategis</h3>
      </x-slot>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-8 border border-gray-100 rounded-3xl bg-gray-50/50 hover:bg-white transition-all group">
          <svg class="w-10 h-10 text-gray-400 mb-6 group-hover:text-black transition-colors" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h4 class="text-xl font-black text-gray-900 mb-4">Laporan Komprehensif</h4>
          <p class="text-sm text-gray-500 font-semibold mb-6 leading-relaxed">Analisis mendalam mengenai tren pasar,
            performa marketing, dan proyeksi pendapatan tahunan.</p>
          <a href="{{ route('ceo.report') }}">
            <x-button variant="primary" class="w-full">Unduh Report (PDF)</x-button>
          </a>
        </div>

        <div class="p-8 border border-gray-100 rounded-3xl bg-gray-50/50 hover:bg-white transition-all group">
          <svg class="w-10 h-10 text-gray-400 mb-6 group-hover:text-black transition-colors" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
          </svg>
          <h4 class="text-xl font-black text-gray-900 mb-4">Pengaturan Global</h4>
          <p class="text-sm text-gray-500 font-semibold mb-6 leading-relaxed">Konfigurasi limit kredit maksimum, suku
            bunga dasar, dan kebijakan risiko perusahaan.</p>
          <x-button variant="secondary" class="w-full">Buka Panel Konfigurasi</x-button>
        </div>
      </div>
    </x-card>
  </div>
@endsection