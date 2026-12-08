@extends('layouts.app')

@section('title', 'Admin - Kelola Pengguna & Peran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-theme pb-4">
        <div>
            <span class="px-2.5 py-0.5 rounded text-[10px] font-mono uppercase font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                ADMINISTRATOR PANEL
            </span>
            <h1 class="text-2xl font-bold heading-font text-white mt-1">Kelola Akun, Peran &amp; Ringkasan Sistem</h1>
            <p class="text-xs text-gray-400">Tambah akun Customer atau Operator baru dan kelola hak akses pengguna CargoTrace.</p>
        </div>
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email / perusahaan..." class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-white">
            <select name="role" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-white">
                <option value="">Semua Peran</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            </select>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-brandBlue text-darkBg font-bold">Filter</button>
        </form>
    </div>

    <!-- Compact Business Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Total Akun</div>
            <div class="text-xl font-bold text-white mt-1">{{ $summary['total_users'] }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Admin</div>
            <div class="text-xl font-bold text-amber-300 mt-1">{{ $summary['admins'] }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Operator</div>
            <div class="text-xl font-bold text-cyan-300 mt-1">{{ $summary['operators'] }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Customer</div>
            <div class="text-xl font-bold text-emerald-300 mt-1">{{ $summary['customers'] }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Total Pesanan</div>
            <div class="text-xl font-bold text-white mt-1">{{ $summary['total_orders'] }}</div>
        </div>
        <div class="bg-surface border border-theme rounded-xl p-3.5">
            <div class="text-gray-400 font-mono text-[10px] uppercase">Total Shipment</div>
            <div class="text-xl font-bold text-white mt-1">{{ $summary['total_shipments'] }}</div>
        </div>
    </div>

    <!-- Create User Form -->
    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-surface border border-theme rounded-2xl p-5 space-y-3 text-xs">
        @csrf
        <h2 class="font-bold text-white text-sm">Tambah Pengguna Baru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="text" name="name" placeholder="Nama Lengkap" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            <input type="email" name="email" placeholder="Email" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            <input type="password" name="password" placeholder="Password (min 8)" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            <select name="role" required class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                <option value="customer">Customer</option>
                <option value="operator">Operator</option>
                <option value="admin">Admin</option>
            </select>
            <input type="text" name="company_name" placeholder="Perusahaan (opsional)" class="px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            <button type="submit" class="px-4 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">+ Tambah Akun</button>
        </div>
    </form>

    <!-- Users Table -->
    <div class="bg-surface border border-theme rounded-2xl overflow-hidden text-xs">
        <table class="w-full text-left">
            <thead class="bg-darkBg/60 border-b border-theme text-gray-400 font-mono uppercase">
                <tr>
                    <th class="p-3.5">Nama &amp; Email</th>
                    <th class="p-3.5">Perusahaan</th>
                    <th class="p-3.5">Peran Saat Ini</th>
                    <th class="p-3.5 text-right">Ubah Peran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/60 text-gray-200">
                @foreach($users as $u)
                <tr>
                    <td class="p-3.5">
                        <div class="font-bold text-white">{{ $u->name }}</div>
                        <div class="text-[11px] font-mono text-gray-400">{{ $u->email }}</div>
                    </td>
                    <td class="p-3.5 text-gray-300">{{ $u->company_name ?? '-' }}</td>
                    <td class="p-3.5">
                        <span class="px-2 py-0.5 rounded font-mono text-[10px] uppercase font-bold {{ $u->role === 'admin' ? 'bg-amber-500/20 text-amber-300' : ($u->role === 'operator' ? 'bg-cyan-500/20 text-cyan-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td class="p-3.5 text-right">
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-flex items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="role" class="px-2.5 py-1 rounded bg-darkBg border border-theme text-white">
                                <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>customer</option>
                                <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>operator</option>
                                <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                            </select>
                            <button type="submit" class="px-3 py-1 rounded bg-darkBg border border-theme text-brandBlue hover:border-brandBlue">Simpan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
