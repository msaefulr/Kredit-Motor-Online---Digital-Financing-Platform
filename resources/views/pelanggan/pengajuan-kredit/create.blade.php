@extends('layouts.app')

@section('header_title', 'Pengajuan Kredit Motor')

@section('content')
  <div class="max-w-5xl mx-auto flex flex-col">
    <div class="mb-10">
      <h1 class="text-3xl font-black text-gray-900 tracking-tight">Pengajuan Kredit Motor.</h1>
      <p class="text-gray-500 font-semibold mt-1">Lengkapi formulir di bawah untuk memulai proses pembiayaan digital Anda.
      </p>
    </div>

    <form method="POST" action="{{ route('pengajuan-kredit.store') }}" enctype="multipart/form-data" class="space-y-10">
      @csrf

      <x-card>
        <x-slot name="header">
          <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">01. Data Pelanggan</h3>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Nama Lengkap</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Sesuai KTP">
            @error('nama_pelanggan') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Nomor Telepon /
              WhatsApp</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="no_telp" value="{{ old('no_telp') }}" placeholder="0812xxxxxxxx">
            @error('no_telp') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
            </p> @enderror
          </div>

          <div class="md:col-span-2 space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Kode
              Undangan</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="kata_kunci" value="{{ old('kata_kunci') }}" placeholder="Masukkan kode undangan jika ada">
            @error('kata_kunci') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
            <p class="text-[10px] text-gray-400 font-medium px-1 flex items-center gap-2">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Gunakan kode verifikasi internal jika Anda mendapatkannya dari tim pemasaran kami.
            </p>
          </div>

          <div class="md:col-span-2 space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Foto Profil
              Pelanggan</label>
            <div class="relative group">
              <input type="file" name="foto_pelanggan" accept="image/*"
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
              <div
                class="h-14 px-5 rounded-2xl border-2 border-dashed border-gray-100 bg-gray-50/30 flex items-center justify-between group-hover:bg-gray-50 transition-all duration-300">
                <span class="text-sm font-semibold text-gray-400">Pilih file foto atau drag & drop di sini...</span>
                <span
                  class="text-[10px] font-black text-black uppercase tracking-widest bg-white shadow-sm px-3 py-1 rounded-lg border border-gray-100">Upload</span>
              </div>
            </div>
            @error('foto_pelanggan') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
          </div>
        </div>
      </x-card>

      <x-card>
        <x-slot name="header">
          <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">02. Domisili Utama</h3>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="md:col-span-2 lg:col-span-4 space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Alamat
              Lengkap</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="alamat1" value="{{ old('alamat1') }}" placeholder="Nama jalan, nomor rumah, RT/RW">
            @error('alamat1') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
            </p> @enderror
          </div>

          <div class="space-y-2 lg:col-span-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Kota</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="kota1" value="{{ old('kota1') }}">
            @error('kota1') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
            </p> @enderror
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Provinsi</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="provinsi1" value="{{ old('provinsi1') }}">
            @error('provinsi1') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Kodepos</label>
            <input
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
              name="kodepos1" value="{{ old('kodepos1') }}">
            @error('kodepos1') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
            </p> @enderror
          </div>
        </div>
      </x-card>

      <x-card>
        <x-slot name="header">
          <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">03. Konfigurasi Kredit</h3>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="md:col-span-2 space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Pilih Unit
              Motor</label>
            <select
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 focus:ring-black focus:border-black transition-all duration-300 font-bold"
              name="id_motor">
              <option value="">Pilih varian motor impian Anda</option>
              @foreach($motors as $m)
                <option value="{{ $m->id }}" @selected(old('id_motor') == $m->id)>
                  {{ $m->nama_motor }} - Rp {{ number_format($m->harga_jual, 0, ',', '.') }}
                </option>
              @endforeach
            </select>
            @error('id_motor') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
            </p> @enderror
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Uang Muka
              (DP)</label>
            <div class="relative">
              <span
                class="absolute left-5 top-1/2 -translate-y-1/2 text-sm font-bold text-gray-400 uppercase tracking-widest">Rp</span>
              <input type="number"
                class="w-full h-14 pl-14 pr-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-black"
                name="dp" value="{{ old('dp') }}" placeholder="0">
            </div>
            @error('dp') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}</p>
            @enderror
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Durasi Tenor</label>
            <select
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 focus:ring-black focus:border-black transition-all duration-300 font-bold"
              name="id_jenis_cicilan">
              <option value="">Pilih masa tenor</option>
              @foreach($tenors as $t)
                <option value="{{ $t->id }}" @selected(old('id_jenis_cicilan') == $t->id)>
                  {{ $t->lama_cicilan }} Bulan (Margin {{ $t->margin_kredit }}%)
                </option>
              @endforeach
            </select>
            @error('id_jenis_cicilan') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
          </div>

          <div class="md:col-span-2 space-y-2">
            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">Pilihan
              Asuransi</label>
            <select
              class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 focus:ring-black focus:border-black transition-all duration-300 font-bold"
              name="id_asuransi">
              <option value="">Pilih perlindungan asuransi</option>
              @foreach($asuransis as $a)
                <option value="{{ $a->id }}" @selected(old('id_asuransi') == $a->id)>
                  {{ $a->nama_asuransi }} - {{ $a->nama_perusahaan_asuransi }}
                </option>
              @endforeach
            </select>
            @error('id_asuransi') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
              {{ $message }}
            </p> @enderror
          </div>
        </div>
      </x-card>

      <x-card>
        <x-slot name="header">
          <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">04. Digital Vault (Upload Dokumen)</h3>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          @php
            $docs = [
              ['name' => 'url_ktp', 'label' => 'Kartu Tanda Penduduk (KTP)', 'required' => true],
              ['name' => 'url_kk', 'label' => 'Kartu Keluarga (KK)', 'required' => true],
              ['name' => 'url_npwp', 'label' => 'NPWP', 'required' => false],
              ['name' => 'url_slip_gaji', 'label' => 'Slip Gaji Terakhir', 'required' => true],
              ['name' => 'url_foto', 'label' => 'Foto Diri (Selfie)', 'required' => true],
            ];
          @endphp

          @foreach($docs as $doc)
            <div class="space-y-2">
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 px-1">
                {{ $doc['label'] }} {!! $doc['required'] ? '<span class="text-rose-500">*</span>' : '(Opsional)' !!}
              </label>
              <div class="relative group">
                <input type="file" name="{{ $doc['name'] }}" {{ $doc['required'] ? 'required' : '' }}
                  class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                <div
                  class="h-14 px-5 rounded-2xl border-2 border-dashed border-gray-100 bg-gray-50/30 flex items-center justify-between group-hover:bg-gray-50 transition-all duration-300">
                  <span class="text-[11px] font-semibold text-gray-400 truncate pr-4">Pilih file scan/foto...</span>
                  <svg class="w-5 h-5 text-gray-300 group-hover:text-black transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                  </svg>
                </div>
              </div>
              @error($doc['name']) <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
                {{ $message }}
              </p> @enderror
            </div>
          @endforeach
        </div>

        <div
          class="mt-12 bg-gray-50 border border-gray-100 rounded-[2rem] p-8 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="flex items-center gap-4">
            <div class="h-12 w-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-emerald-500">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04" />
              </svg>
            </div>
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest leading-relaxed">Seluruh data Anda
              dienkripsi dan <br>disimpan secara aman dalam sistem kami.</p>
          </div>
          <x-button type="submit" variant="primary"
            class="!px-12 !py-5 !text-lg !rounded-2xl shadow-xl shadow-black/10 w-full md:w-auto">
            Kirim Pengajuan
          </x-button>
        </div>
      </x-card>
    </form>
  </div>
@endsection