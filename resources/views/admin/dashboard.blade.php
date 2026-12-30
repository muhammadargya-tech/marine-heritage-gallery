@extends('admin.layout')

@section('title', __('messages.admin.dashboard.title'))

@section('content')
    <div class="mb-8">
        <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-2">{{ __('messages.admin.dashboard.greeting', ['name' => auth()->user()->name]) }}</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-navy-900 tracking-[-0.01em]">{{ __('messages.admin.dashboard.title') }}</h1>
        <p class="mt-2 text-slate-500 text-sm">{{ __('messages.admin.dashboard.subheading') }}</p>
    </div>

    @php
        $stats = [
            [
                'value' => $collectionsCount,
                'label' => __('messages.admin.dashboard.stat_collections'),
                'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                'icon_bg' => 'bg-sky-50 text-[#1f6f92]',
                'url' => route('admin.koleksi.index'),
            ],
            [
                'value' => $pendingCount,
                'label' => __('messages.admin.dashboard.stat_pending'),
                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                'icon_bg' => 'bg-amber-50 text-amber-600',
                'url' => route('admin.reservasi.index', ['status' => 'pending']),
            ],
            [
                'value' => $unreadCount,
                'label' => __('messages.admin.dashboard.stat_notifications'),
                'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                'icon_bg' => 'bg-rose-50 text-rose-500',
                'url' => route('admin.notifikasi.index'),
            ],
            [
                'value' => $todayCount,
                'label' => __('messages.admin.dashboard.stat_today'),
                'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                'icon_bg' => 'bg-emerald-50 text-emerald-600',
                'url' => route('admin.reservasi.index'),
            ],
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach($stats as $stat)
            <a href="{{ $stat['url'] }}" class="group bg-white rounded-xl border border-slate-200 p-5 shadow-[0_8px_30px_-20px_rgba(16,45,69,.18)] hover:shadow-[0_12px_32px_-18px_rgba(16,45,69,.28)] hover:border-slate-300 transition">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-3xl font-semibold text-navy-900 leading-none">{{ $stat['value'] }}</p>
                        <p class="mt-2.5 text-xs font-medium text-slate-500 leading-snug">{{ $stat['label'] }}</p>
                    </div>
                    <div class="shrink-0 h-10 w-10 rounded-lg {{ $stat['icon_bg'] }} grid place-items-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-[0_8px_30px_-20px_rgba(16,45,69,.18)] overflow-hidden">
            <div class="flex items-center justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="font-serif text-xl text-navy-900">{{ __('messages.admin.dashboard.upcoming') }}</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ __('messages.admin.dashboard.upcoming_hint') }}</p>
                </div>
                <a href="{{ route('admin.reservasi.index') }}" class="shrink-0 inline-flex items-center gap-1.5 text-xs font-medium text-[#1f6f92] hover:text-navy-900 transition">
                    {{ __('messages.admin.dashboard.view_all') }}
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if($upcoming->isEmpty())
                <div class="px-6 py-12 text-center">
                    <div class="mx-auto h-12 w-12 rounded-full bg-slate-100 grid place-items-center text-slate-400 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm text-slate-500">{{ __('messages.admin.dashboard.upcoming_empty') }}</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($upcoming as $item)
                        <a href="{{ $item->url }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-slate-50 transition group">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-[#1f6f92]">{{ $item->date->format('d M Y') }} · {{ $item->time }}</span>
                                    <span class="text-[10px] rounded-full bg-slate-100 px-2 py-0.5 text-slate-600 font-medium">{{ $item->type_label }}</span>
                                </div>
                                <div class="mt-1.5 flex items-baseline gap-2 min-w-0">
                                    <span class="text-sm font-medium text-navy-900 truncate">{{ $item->name }}</span>
                                    <span class="text-xs text-slate-500 shrink-0">· {{ $item->quantity }} {{ __('messages.email.confirmation.people') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="rounded-full border px-2.5 py-1 text-[11px] font-medium {{ $statusClasses[$item->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ __('messages.admin.reservasi.status_labels.' . $item->status, [], $item->status) }}
                                </span>
                                <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-500 transition hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="space-y-6">
            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.18)]">
                <h2 class="font-serif text-xl text-navy-900 mb-1">{{ __('messages.admin.dashboard.quick_actions') }}</h2>
                <p class="text-xs text-slate-500 mb-5">{{ __('messages.admin.dashboard.quick_actions_hint') }}</p>
                <div class="space-y-2.5">
                    <a href="{{ route('admin.koleksi.create') }}" class="flex items-center justify-center gap-2 w-full rounded-full bg-navy-950 px-5 py-2.5 text-xs font-semibold text-white hover:bg-navy-800 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        {{ __('messages.admin.dashboard.add_collection') }}
                    </a>
                    <a href="{{ route('admin.reservasi.index', ['status' => 'pending']) }}" class="flex items-center justify-center gap-2 w-full rounded-full border border-slate-300 px-5 py-2.5 text-xs font-semibold text-navy-900 hover:border-[#2f8fb3] hover:bg-slate-50 transition">
                        {{ __('messages.admin.dashboard.view_reservations') }}
                    </a>
                    <a href="{{ route('admin.notifikasi.index') }}" class="flex items-center justify-center gap-2 w-full rounded-full border border-slate-200 px-5 py-2.5 text-xs font-medium text-slate-600 hover:border-slate-300 hover:bg-slate-50 transition">
                        {{ __('messages.admin.dashboard.view_notifications') }}
                    </a>
                </div>
            </section>

            <section class="bg-white rounded-xl border border-slate-200 shadow-[0_8px_30px_-20px_rgba(16,45,69,.18)] overflow-hidden">
                <div class="flex items-center justify-between gap-3 px-6 py-5 border-b border-slate-100">
                    <h2 class="font-serif text-xl text-navy-900">{{ __('messages.admin.dashboard.recent_notifications') }}</h2>
                    <a href="{{ route('admin.notifikasi.index') }}" class="text-xs font-medium text-[#1f6f92] hover:underline shrink-0">{{ __('messages.admin.dashboard.view_all') }}</a>
                </div>

                @if($notifications->isEmpty())
                    <div class="px-6 py-10 text-center">
                        <p class="text-sm text-slate-500">{{ __('messages.admin.notifikasi.empty') }}</p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach($notifications as $notification)
                            @php $notifUrl = $notification->data['url'] ?? null; @endphp
                            <li>
                                @if($notifUrl)
                                    <a href="{{ $notifUrl }}" class="block px-6 py-4 hover:bg-slate-50 transition">
                                @else
                                    <div class="px-6 py-4">
                                @endif
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full {{ $notification->read_at ? 'bg-slate-300' : 'bg-[#1f6f92]' }} shrink-0"></span>
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-navy-900 leading-snug">{{ $notification->data['title'] ?? '' }}</p>
                                                <p class="mt-1 text-[11px] text-slate-500 leading-relaxed line-clamp-2">{{ $notification->data['message'] ?? '' }}</p>
                                                <p class="mt-1.5 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                @if($notifUrl)
                                    </a>
                                @else
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
