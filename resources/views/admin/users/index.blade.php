@extends('layouts.app')

@section('header_title', 'Manajemen User')

@section('content')
  <div class="flex flex-col">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
      <div>
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Daftar User.</h1>
        <p class="text-gray-500 font-semibold mt-1 text-sm">Kelola data CEO, Marketing, dan Pelanggan sistem.</p>
      </div>
      <a href="{{ route('admin.users.create') }}">
        <x-button variant="primary" class="flex items-center gap-2">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
          </svg>
          Tambah User Baru
        </x-button>
      </a>
    </div>

    <x-table>
      <x-slot name="header">
        <th class="px-6 py-4">Nama Pengguna</th>
        <th class="px-6 py-4">Alamat Email</th>
        <th class="px-6 py-4">Peran / Role</th>
        <th class="px-6 py-4">Tanggal Bergabung</th>
        <th class="px-6 py-4 text-right">Aksi</th>
      </x-slot>

      @foreach ($users as $user)
        <tr class="hover:bg-gray-50/80 transition-all group">
          <td class="px-6 py-5 whitespace-nowrap">
            <div class="flex items-center gap-3">
              <div
                class="h-9 w-9 rounded-xl bg-gray-50 flex items-center justify-center font-bold text-gray-400 text-xs border border-gray-100">
                {{ substr($user->name, 0, 1) }}
              </div>
              <span class="font-black text-gray-900">{{ $user->name }}</span>
            </div>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            <span class="text-gray-500 font-medium">{{ $user->email }}</span>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            @php
              $badgeType = match ($user->role) {
                'master_admin' => 'danger',
                'ceo' => 'success',
                'marketing' => 'info',
                'pelanggan' => 'default',
                default => 'default'
              };
            @endphp
            <x-badge :type="$badgeType">
              {{ strtoupper(str_replace('_', ' ', $user->role)) }}
            </x-badge>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            <span class="text-gray-400 font-bold text-xs uppercase">{{ $user->created_at->format('d M Y') }}</span>
          </td>
          <td class="px-6 py-5 whitespace-nowrap text-right">
            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
              <button class="p-2 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-900 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z" />
                </svg>
              </button>
              <button class="p-2 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      @endforeach

      @if(isset($users) && $users->hasPages())
        <x-slot name="footer">
          <td colspan="5" class="px-6 py-4">
            {{ $users->links() }}
          </td>
        </x-slot>
      @endif
    </x-table>
  </div>
@endsection