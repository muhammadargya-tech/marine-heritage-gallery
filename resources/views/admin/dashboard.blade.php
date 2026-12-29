@extends('admin.layout')

@section('title', __('messages.admin.dashboard.title'))

@section('content')
    <div class="mb-8">
        <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.dashboard.greeting', ['name' => auth()->user()->name]) }}</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.dashboard.title') }}</h1>
        <p class="mt-3 text-slate-600 text-sm">{{ __('messages.admin.dashboard.subheading') }}</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
            $stats = [
                ['value' => $collectionsCount, 'label' => __('messages.admin.dashboard.stat_collections'), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'text-[#1f6f92]'],
                ['value' => $pendingCount, 'label' => __('messages.admin.dashboard.stat_pending'), 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-amber-600'],
                ['value' => $unreadCount, 'label' => __('messages.admin.dashboard.stat_notifications'), 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'color' => 'text-red-500'],
                ['value' => $todayCount, 'label' => __('messages.admin.dashboard.stat_today'), 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'text-emerald-600'],
            ];
        @endphp
        @foreach($stats as $stat)
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <div class="flex items-center justify-between">
                    <span class="text-3xl font-semibold text-navy-900">{{ $stat['value'] }}</span>
                    <svg class="w-6 h-6 {{ $stat['color'] }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                </div>
                <p class="mt-2 text-xs font-medium text-slate-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-serif text-xl text-navy-900">{{ __('messages.admin.dashboard.upcoming') }}</h2>
                <a href="{{ route('admin.reservasi.index') }}" class="text-xs font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.dashboard.view_all') }}</a>
            </div>
            @if($upcoming->isEmpty())
                <p class="text-sm text-slate-500 py-6 text-center">{{ __('messages.admin.dashboard.upcoming_empty') }}</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($upcoming as $item)
                        <a href="{{ $item->url }}" class="flex items-center justify-between gap-4 py-3.5 hover:bg-slate-50/70 transition">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-[#1f6f92]">{{ $item->date->format('d M Y') }} · {{ $item->time }}</span>
                                    <span class="text-[10px] rounded-full bg-slate-100 px-2 py-0.5 text-slate-600">{{ $item->type_label }}</span>
                                </div>
                                <div class="mt-1 text-sm font-medium text-navy-900 truncate">{{ $item->name }} <span class="font-normal text-slate-500">· {{ $item->quantity }} {{ __('messages.email.confirmation.people') }}</span></div>
                            </div>
                            <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $statusClasses[$item->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ __('messages.admin.reservasi.status_labels.' . $item->status, [], $item->status) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="space-y-6">
            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <h2 class="font-serif text-xl text-navy-900 mb-4">{{ __('messages.admin.dashboard.quick_actions') }}</h2>
                <div class="space-y-2.5">
                    <a href="{{ route('admin.koleksi.create') }}" class="block w-full rounded-full bg-navy-950 px-5 py-2.5 text-center text-xs font-semibold text-white hover:bg-navy-800 transition">+ {{ __('messages.admin.dashboard.add_collection') }}</a>
                    <a href="{{ route('admin.reservasi.index', ['status' => 'pending']) }}" class="block w-full rounded-full border border-slate-300 px-5 py-2.5 text-center text-xs font-semibold text-navy-900 hover:border-[#2f8fb3] transition">{{ __('messages.admin.dashboard.view_reservations') }}</a>
                </div>
            </section>

            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-xl text-navy-900">{{ __('messages.admin.dashboard.recent_notifications') }}</h2>
                    <a href="{{ route('admin.notifikasi.index') }}" class="text-xs font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.dashboard.view_all') }}</a>
                </div>
                @if($notifications->isEmpty())
                    <p class="text-xs text-slate-500">{{ __('messages.admin.notifikasi.empty') }}</p>
                @else
                    <ul class="space-y-3">
                        @foreach($notifications as $notification)
                            <li class="text-xs leading-5">
                                <div class="font-semibold text-navy-900">{{ $notification->data['title'] ?? '' }}</div>
                                <div class="text-slate-500 line-clamp-2">{{ $notification->data['message'] ?? '' }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
