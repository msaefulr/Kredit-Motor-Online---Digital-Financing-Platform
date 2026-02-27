@extends('layouts.app')

@section('header_title', 'Customer Experience Portal')

@section('content')
  <div class="flex flex-col">
    <div class="mb-10">
      <h1 class="text-3xl font-black text-gray-900 tracking-tight text-center lg:text-left">Halo,
        {{ auth()->user()->name }}.</h1>
      <p class="text-gray-500 font-semibold mt-1 text-center lg:text-left">Selamat datang di portal nasabah Kredit Motor
        Online.</p>
    </div>

    @php
      // Dummy logic check since we don't have access to actual user relationships here directly
      // usually passed from controller, but we use safe guards
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <div class="lg:col-span-8 space-y-8">
        <x-card class="relative overflow-hidden">
          <div class="flex flex-col md:flex-row items-center gap-8 py-4">
            <div
              class="h-24 w-24 bg-emerald-50 rounded-[2.5rem] flex items-center justify-center text-emerald-500 shrink-0">
              <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-black text-gray-900 mb-2">Motor Impian Menunggu.</h3>
              <p class="text-gray-500 font-semibold mb-6">Proses pengajuan digital kami sekarang lebih cepat dengan sistem
                automasi terbaru.</p>
              <a href="{{ route('pengajuan-kredit.create') }}">
                <x-button variant="primary">Ajukan Kredit Baru</x-button>
              </a>
            </div>
          </div>
          <div class="absolute -top-10 -right-10 w-40 h-40 bg-gray-50 rounded-full -z-10"></div>
        </x-card>

        <x-card>
          <x-slot name="header">
            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Riwayat Kredit</h3>
            <a href="{{ route('pelanggan.kredit.index') }}"
              class="text-[11px] font-bold text-gray-400 hover:text-black transition-colors uppercase">Lihat Penuh</a>
          </x-slot>

          <div class="py-12 text-center">
            <div class="h-16 w-16 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6 text-gray-300">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
              </svg>
            </div>
            <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">Belum Ada Kredit Aktif</p>
            <p class="text-gray-400 text-xs mt-1">Status pengajuan Anda akan muncul di sini.</p>
          </div>
        </x-card>
      </div>

      <div class="lg:col-span-4 space-y-8">
        <x-card class="bg-black text-white">
          <h3 class="text-sm font-black uppercase tracking-widest opacity-60 mb-10">Dukungan 24/7</h3>
          <div class="space-y-6">
            <div class="p-5 bg-white/5 rounded-2xl border border-white/10 flex items-center gap-4">
              <div
                class="h-10 w-10 bg-white rounded-xl flex items-center justify-center text-black font-bold text-xs shrink-0">
                CS</div>
              <div>
                <p class="text-xs font-bold leading-none">Hubungi Support</p>
                <p class="text-[10px] opacity-40 mt-1 uppercase font-bold tracking-widest">Online Sekarang</p>
              </div>
            </div>
            <x-button variant="secondary" class="w-full !bg-white !text-black border-transparent">Mulai Chat</x-button>
          </div>
        </x-card>

        <div class="px-4">
          <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-4">Informasi Penting</h4>
          <ul class="space-y-4">
            <li class="flex items-start gap-3">
              <div class="h-1.5 w-1.5 rounded-full bg-emerald-500 mt-1.5 shrink-0"></div>
              <p class="text-[11px] font-bold text-gray-500 leading-relaxed">Pembayaran angsuran sebelum tanggal jatuh
                tempo mendapatkan poin tambahan.</p>
            </li>
            <li class="flex items-start gap-3">
              <div class="h-1.5 w-1.5 rounded-full bg-gray-200 mt-1.5 shrink-0"></div>
              <p class="text-[11px] font-bold text-gray-500 leading-relaxed">Pastikan file KTP dalam keadaan jelas dan
                terbaca saat pengajuan.</p>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
@endsection