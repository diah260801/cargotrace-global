@extends('layouts.app')

@section('title', 'Notifikasi Pengiriman')

@section('content')
<div class="space-y-5">
    <div class="border-b border-theme pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">Notifikasi Pengiriman</h1>
            <p class="text-xs text-gray-400 mt-1">Pemberitahuan pembaruan status, keterlambatan, dan exception pengiriman.</p>
        </div>
        @if($unreadCount > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-brandBlue text-white text-xs font-semibold hover:brightness-110 transition">
                Tandai Semua Sudah Dibaca ({{ $unreadCount }})
            </button>
        </form>
        @endif
    </div>

    <div class="bg-surface border border-theme rounded-2xl p-5 shadow-lg space-y-3">
        @forelse($notifications as $notif)
        <div class="p-4 rounded-xl border {{ $notif->is_read ? 'bg-darkBg/40 border-theme/60 opacity-80' : 'bg-darkBg/80 border-brandBlue/50' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    @if(!$notif->is_read)
                    <span class="px-2 py-0.5 rounded-full bg-pink-500/20 text-pink-300 border border-pink-400/40 text-[10px] font-mono font-bold">BARU</span>
                    @endif
                    <span class="font-bold text-sm text-white">{{ $notif->title }}</span>
                    @if($notif->shipment)
                    <a href="{{ route('shipments.show', $notif->shipment_id) }}" class="text-xs font-mono text-brandBlue hover:underline">
                        {{ $notif->shipment->reference }}
                    </a>
                    @endif
                </div>
                <p class="text-xs text-gray-300">{{ $notif->message }}</p>
                <div class="text-[11px] font-mono text-gray-400">{{ $notif->created_at?->format('d M Y H:i') }} ({{ $notif->created_at?->diffForHumans() }})</div>
            </div>
            @if(!$notif->is_read)
            <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-surface border border-theme text-xs text-gray-200 hover:border-brandBlue transition">
                    Tandai Dibaca
                </button>
            </form>
            @endif
        </div>
        @empty
        <div class="py-10 text-center text-xs text-gray-400 font-mono">Belum ada notifikasi untuk akun Anda.</div>
        @endforelse

        @if($notifications->hasPages())
        <div class="pt-3 border-t border-theme">{{ $notifications->links() }}</div>
        @endif
    </div>
</div>
@endsection
