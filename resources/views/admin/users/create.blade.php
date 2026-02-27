@extends('layouts.app')

@section('header_title', 'Tambah User')

@section('content')
  <div class="max-w-3xl mx-auto">
    <div class="mb-10">
      <a href="{{ route('admin.users.index') }}"
        class="text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-black flex items-center transition-colors">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Daftar
      </a>
      <h1 class="text-3xl font-black text-gray-900 mt-4 tracking-tight">Buat User Baru.</h1>
      <p class="text-gray-500 font-semibold mt-1">Daftarkan akun operasional untuk internal tim.</p>
    </div>

    <x-card class="!p-0 overflow-hidden">
      <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="p-8 lg:p-10 space-y-8">
          <div class="grid grid-cols-1 gap-8">
            <div class="space-y-2">
              <label for="name" class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-400 px-1">Nama
                Lengkap</label>
              <input type="text" name="name" id="name" value="{{ old('name') }}"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
                placeholder="Masukkan nama lengkap" required>
              @error('name') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
              </p> @enderror
            </div>

            <div class="space-y-2">
              <label for="email" class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-400 px-1">Alamat
                Email</label>
              <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
                placeholder="email@perusahaan.com" required>
              @error('email') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
              </p> @enderror
            </div>

            <div class="space-y-2">
              <label for="role" class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-400 px-1">Peran Kerja
                / Role</label>
              <select name="role" id="role"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 focus:ring-black focus:border-black transition-all duration-300 font-bold"
                required>
                <option value="" disabled selected>Pilih Role Pengguna</option>
                @foreach($roles as $role)
                  <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>
                    {{ strtoupper(str_replace('_', ' ', $role)) }}</option>
                @endforeach
              </select>
              @error('role') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">{{ $message }}
              </p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <div class="space-y-2">
                <label for="password" class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-400 px-1">Kata
                  Sandi</label>
                <input type="password" name="password" id="password"
                  class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
                  placeholder="Minimal 8 karakter" required>
                @error('password') <p class="mt-2 text-[11px] text-rose-500 font-bold uppercase tracking-wider">
                {{ $message }}</p> @enderror
              </div>
              <div class="space-y-2">
                <label for="password_confirmation"
                  class="block text-xs font-bold uppercase tracking-[0.2em] text-gray-400 px-1">Ulangi Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                  class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300 font-semibold"
                  placeholder="Ketik ulang sandi" required>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-gray-50/50 border-t border-gray-100 p-8 flex justify-between items-center">
          <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pastikan data yang diinput sudah sesuai
          </p>
          <x-button type="submit" variant="primary" class="!px-10 h-14 shadow-lg shadow-black/10">
            Simpan User Baru
          </x-button>
        </div>
      </form>
    </x-card>
  </div>
@endsection