@extends('layouts.app')

@section('title', 'Notifications - PlannerX')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-black text-slate-800">Notifications</h1>
                <p class="text-sm text-slate-500">Latest activity and updates for your account.</p>
            </div>
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 transition">Mark all as read</button>
            </form>
        </div>

        @if($notifications->isEmpty())
            <div class="p-6 text-slate-500">Belum ada notifikasi.</div>
        @else
            <div class="space-y-3">
                @foreach($notifications as $notification)
                    @php
                        $data = $notification->data ?? [];
                        $type = $data['type'] ?? 'info';
                        $title = $data['title'] ?? 'Notification';
                        $message = $data['message'] ?? '';
                        $url = $data['url'] ?? '#';
                        $colorClass = match($type) {
                            'success' => 'bg-emerald-50 border-emerald-100 text-emerald-700',
                            'warning' => 'bg-amber-50 border-amber-100 text-amber-700',
                            'error' => 'bg-rose-50 border-rose-100 text-rose-700',
                            default => 'bg-slate-50 border-slate-100 text-slate-700',
                        };
                    @endphp
                    <a href="{{ $url }}" class="block rounded-[1.5rem] border p-5 transition hover:shadow-lg {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-indigo-200 bg-indigo-50' }}">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <p class="text-sm font-bold">{{ $title }}</p>
                                <p class="text-sm text-slate-500 mt-1">{{ $message }}</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest {{ $colorClass }} rounded-full px-3 py-1">{{ $notification->read_at ? 'Read' : 'Unread' }}</span>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-3">{{ $notification->created_at->diffForHumans() }}</p>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
