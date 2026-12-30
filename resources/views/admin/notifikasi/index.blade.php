@extends('admin.layout')

@section('title', __('messages.admin.notifikasi.title'))

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.panel') }}</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.notifikasi.title') }}</h1>
            <p class="mt-3 text-slate-600 text-sm leading-6">{{ __('messages.admin.notifikasi.subheading') }}</p>
        </div>
        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('admin.notifikasi.read_all') }}">
                @csrf
                <button type="submit" class="rounded-full border border-slate-300 px-5 py-2.5 text-xs font-semibold text-navy-900 hover:border-[#2f8fb3] transition">
                    {{ __('messages.admin.notifikasi.mark_all') }}
                </button>
            </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('messages.admin.notifikasi.empty') }}</div>
    @else
        <div class="space-y-3">
            @foreach($notifications as $notification)
                @php
                    $data = $notification->data;
                    $unread = is_null($notification->read_at);
                @endphp
                <div class="rounded-xl border {{ $unread ? 'border-[#9ed4f3] bg-[#f3fbfd]' : 'border-slate-200 bg-white' }} p-5 shadow-[0_8px_30px_-20px_rgba(16,45,69,.15)]">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                @if($unread)<span class="h-2 w-2 rounded-full bg-[#1f6f92]"></span>@endif
                                <h2 class="font-semibold text-sm text-navy-900">{{ $data['title'] ?? __('messages.admin.notifikasi.bell') }}</h2>
                            </div>
                            <p class="mt-2 text-sm text-slate-600 leading-6">{{ $data['message'] ?? '' }}</p>
                            <p class="mt-2 text-[11px] text-slate-400">{{ $notification->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(!empty($data['url']))
                                <a href="{{ $data['url'] }}" class="rounded-full bg-navy-950 px-4 py-1.5 text-xs font-semibold text-white hover:bg-navy-800 transition">
                                    {{ __('messages.admin.reservasi.detail') }}
                                </a>
                            @endif
                            @if($unread)
                                <form method="POST" action="{{ route('admin.notifikasi.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" aria-label="{{ __('messages.admin.notifikasi.mark_read') }}" title="{{ __('messages.admin.notifikasi.mark_read') }}" class="rounded-full border border-slate-300 px-3 py-1.5 text-xs text-slate-600 hover:border-[#2f8fb3] transition">
                                        ✓
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
@endsection
