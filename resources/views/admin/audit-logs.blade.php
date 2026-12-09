@extends('layouts.app')

@section('title', 'Audit Log Sistem')

@section('content')
<div class="space-y-5">
    <div class="border-b border-theme pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">Audit Log Sistem</h1>
            <p class="text-xs text-gray-400 mt-1">Catatan append-only seluruh perubahan penting (aktor, aksi, entitas, waktu).</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-mono bg-brandBlue/20 text-brandBlue border border-brandBlue/30">
            Total: {{ $logs->total() }}
        </span>
    </div>

    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] font-mono uppercase text-gray-400 border-b border-theme">
                <tr>
                    <th class="py-2.5 pr-3">ID</th>
                    <th class="py-2.5 pr-3">Aktor</th>
                    <th class="py-2.5 pr-3">Aksi</th>
                    <th class="py-2.5 pr-3">Entitas</th>
                    <th class="py-2.5 pr-3">IP Address</th>
                    <th class="py-2.5">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/40">
                @forelse($logs as $log)
                <tr class="hover:bg-darkBg/30">
                    <td class="py-2.5 pr-3 font-mono text-gray-400">#{{ $log->id }}</td>
                    <td class="py-2.5 pr-3">
                        <span class="font-semibold text-white">{{ $log->user?->name ?? 'System' }}</span>
                        <span class="text-[10px] font-mono text-gray-400 block">{{ $log->user?->role ?? '-' }}</span>
                    </td>
                    <td class="py-2.5 pr-3 font-mono font-bold text-brandBlue">{{ $log->action }}</td>
                    <td class="py-2.5 pr-3 font-mono text-gray-200">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                    <td class="py-2.5 pr-3 font-mono text-gray-400">{{ $log->ip_address ?? '-' }}</td>
                    <td class="py-2.5 font-mono text-gray-300">{{ $log->created_at?->format('d M Y H:i:s') ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 font-mono">Belum ada catatan audit log.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($logs->hasPages())
        <div class="pt-4 border-t border-theme mt-3">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
