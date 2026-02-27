@extends('layouts.app')

@section('header_title', 'Detail Pengajuan')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <a href="{{ route('marketing.pengajuan.index') }}"
                    class="text-sm font-medium text-gray-500 hover:text-black flex items-center transition duration-150">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
                <h1 class="text-2xl font-bold text-gray-900 mt-2">Detail Pengajuan #{{ $pengajuanKredit->id }}</h1>
            </div>
            <x-status-badge :status="$pengajuanKredit->status_pengajuan" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Main Info -->
            <div class="md:col-span-2 space-y-8">
                <!-- Pelanggan & Motor -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-sm">
                    <div class="p-6 border-b bg-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">Informasi Pengajuan</h3>
                    </div>
                    <div class="p-6 grid grid-cols-2 gap-y-4 gap-x-8">
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Nama Pelanggan</p>
                            <p class="font-bold text-gray-900">{{ $pengajuanKredit->pelanggan->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Email</p>
                            <p class="font-bold text-gray-900">{{ $pengajuanKredit->pelanggan->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Motor</p>
                            <p class="font-bold text-gray-900">{{ $pengajuanKredit->motor->nama_motor }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Tenor</p>
                            <p class="font-bold text-gray-900">{{ $pengajuanKredit->jenisCicilan->tenor }} Bulan</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Cicilan / Bulan</p>
                            <p class="font-bold text-indigo-600">Rp
                                {{ number_format($pengajuanKredit->cicilan_per_bulan, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium mb-1">Tanggal Pengajuan</p>
                            <p class="font-bold text-gray-900">{{ $pengajuanKredit->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b bg-gray-50">
                        <h3 class="font-bold text-gray-900 text-sm">Dokumen Pendukung (Read Only)</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm font-medium">
                        <div
                            class="p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center space-y-2">
                            <span class="text-gray-500">File KTP</span>
                            <a href="{{ asset('storage/' . $pengajuanKredit->file_ktp) }}" target="_blank"
                                class="text-xs text-black underline font-bold uppercase tracking-widest">Buka File</a>
                        </div>
                        <div
                            class="p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center space-y-2">
                            <span class="text-gray-500">File KK</span>
                            <a href="{{ asset('storage/' . $pengajuanKredit->file_kk) }}" target="_blank"
                                class="text-xs text-black underline font-bold uppercase tracking-widest">Buka File</a>
                        </div>
                        <div
                            class="p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center space-y-2">
                            <span class="text-gray-500">Slip Gaji</span>
                            <a href="{{ asset('storage/' . $pengajuanKredit->file_slip_gaji) }}" target="_blank"
                                class="text-xs text-black underline font-bold uppercase tracking-widest">Buka File</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div class="space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b bg-gray-50">
                        <h3 class="font-bold text-gray-900 text-sm">Update Status</h3>
                    </div>
                    <div class="p-6">
                        @if(in_array($pengajuanKredit->status_pengajuan, ['Menunggu', 'Diproses', 'Bermasalah']))
                            <form action="{{ route('marketing.pengajuan.update-status', $pengajuanKredit) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label for="status_pengajuan"
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Ubah Ke
                                        Status</label>
                                    <select name="status_pengajuan" id="status_pengajuan"
                                        class="w-full rounded-xl border-gray-200 focus:ring-black focus:border-black transition duration-150 text-sm">
                                        <option value="Diproses" {{ $pengajuanKredit->status_pengajuan === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Bermasalah" {{ $pengajuanKredit->status_pengajuan === 'Bermasalah' ? 'selected' : '' }}>Bermasalah</option>
                                        <option value="Dibatalkan Penjual" {{ $pengajuanKredit->status_pengajuan === 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                                    </select>
                                    <p class="mt-2 text-[10px] text-gray-400 leading-tight">* Marketing tidak bisa mengubah
                                        status ke "Diterima". Status "Diterima" hanya oleh Master Admin.</p>
                                </div>
                                <button type="submit"
                                    class="w-full bg-black text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-gray-800 transition duration-150">
                                    Update Status
                                </button>
                            </form>
                        @else
                            <div class="p-4 bg-gray-50 rounded-xl text-center">
                                <p class="text-sm text-gray-500 italic">Status "{{ $pengajuanKredit->status_pengajuan }}" sudah
                                    bersifat final atau sedang dikelola system lain.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection