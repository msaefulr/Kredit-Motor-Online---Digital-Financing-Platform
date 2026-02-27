@extends('layouts.app')

@section('header_title', 'Admin Control Center')

@section('content')
  <div class="flex flex-col">
    <div class="mb-10">
      <h1 class="text-3xl font-black text-gray-900 tracking-tight">Pusat Kendali Admin.</h1>
      <p class="text-gray-500 font-semibold mt-1">Kelola infrastruktur data dan akses pengguna sistem.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
      <x-card class="lg:col-span-2">
        <x-slot name="header">
          <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Manajemen Akses</h3>
        </x-slot>
        <p class="text-gray-500 font-medium mb-8">Kelola akun operasional untuk CEO, Manajer Marketing, dan Administrator
          lainnya.</p>
        <div class="flex flex-wrap gap-4">
          <a href="{{ route('admin.users.index') }}">
            <x-button variant="primary" class="flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              Daftar Pengguna
            </x-button>
          </a>
          <a href="{{ route('admin.users.create') }}">
            <x-button variant="secondary" class="flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
              </svg>
              Tambah Akses Baru
            </x-button>
          </a>
        </div>
      </x-card>

      <x-card class="bg-black text-white">
        <h3 class="text-sm font-black uppercase tracking-widest opacity-60 mb-6">Status Sistem</h3>
        <div class="space-y-6">
          <div class="flex items-center justify-between">
            <span class="text-sm font-semibold">Database Engine</span>
            <x-badge type="success" class="!bg-emerald-500/20 !text-emerald-400 !border-transparent">Online</x-badge>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm font-semibold">Asset Pipeline</span>
            <x-badge type="success" class="!bg-emerald-500/20 !text-emerald-400 !border-transparent">Healthy</x-badge>
          </div>
        </div>
      </x-card>
    </div>

    <div class="mb-6">
      <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Master Data & Konfigurasi</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <x-card class="hover:-translate-y-1 transition-all">
        <div class="flex items-center gap-4 mb-6">
          <div class="h-12 w-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-900 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
          </div>
          <div>
            <h4 class="font-black text-gray-900">Katalog Unit</h4>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Motor & Varian</p>
          </div>
        </div>
        <div class="flex gap-2">
          <a href="{{ route('admin.jenis-motor.index') }}"
            class="text-xs font-bold text-gray-900 hover:underline">Kategori</a>
          <span class="text-gray-200">•</span>
          <a href="{{ route('admin.motor.index') }}" class="text-xs font-bold text-gray-900 hover:underline">Daftar
            Unit</a>
        </div>
      </x-card>

      <x-card class="hover:-translate-y-1 transition-all">
        <div class="flex items-center gap-4 mb-6">
          <div class="h-12 w-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-900 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div>
            <h4 class="font-black text-gray-900">Skema Finansial</h4>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Tenor & Asuransi</p>
          </div>
        </div>
        <div class="flex gap-2">
          <a href="{{ route('admin.jenis-cicilan.index') }}" class="text-xs font-bold text-gray-900 hover:underline">Jenis
            Tenor</a>
          <span class="text-gray-200">•</span>
          <a href="{{ route('admin.asuransi.index') }}"
            class="text-xs font-bold text-gray-900 hover:underline">Asuransi</a>
        </div>
      </x-card>

      <x-card class="hover:-translate-y-1 transition-all">
        <div class="flex items-center gap-4 mb-6">
          <div class="h-12 w-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-900 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
          </div>
          <div>
            <h4 class="font-black text-gray-900">Perbankan</h4>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Gateway Pembayaran</p>
          </div>
        </div>
        <div class="flex gap-2">
          <a href="{{ route('admin.metode-bayar.index') }}" class="text-xs font-bold text-gray-900 hover:underline">Metode
            Bayar</a>
        </div>
      </x-card>
    </div>
  </div>
@endsection