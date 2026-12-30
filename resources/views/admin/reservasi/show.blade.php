@extends('admin.layout')

@section('title', __('messages.admin.reservasi.detail_title'))

@section('content')
    @php
        $isVisit = $type === 'kunjungan';
        $date = $isVisit ? $reservation->visit_date : $reservation->booking_date;
        $time = $isVisit ? $reservation->visit_time : ($reservation->start_time . ' - ' . $reservation->end_time . ' WIB');
        $qtyLabel = $isVisit ? __('messages.admin.reservasi.group_size') : __('messages.admin.reservasi.participants');
        $qty = $isVisit ? $reservation->group_size : $reservation->participants;
        $statusClasses = [
            'pending_confirmation' => 'bg-sky-50 text-sky-800 border-sky-200',
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
        ];
    @endphp

    <div class="mb-6">
        <a href="{{ route('admin.reservasi.index') }}" class="text-xs font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.reservasi.back') }}</a>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <h1 class="font-serif text-3xl text-navy-900">{{ __('messages.admin.reservasi.detail_title') }}</h1>
            <span class="font-mono text-xs rounded-full bg-slate-100 px-3 py-1 text-navy-900">{{ $reservation->code }}</span>
            <span class="inline-block rounded-full border px-3 py-1 text-xs font-medium {{ $statusClasses[$reservation->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                {{ __('messages.admin.reservasi.status_labels.' . $reservation->status, [], $reservation->status) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <h2 class="font-serif text-xl text-navy-900 mb-4">{{ __('messages.admin.reservasi.visitor_info') }}</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.name') }}</dt><dd class="mt-1 font-medium text-navy-900">{{ $reservation->name }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.email') }}</dt><dd class="mt-1 text-slate-700">{{ $reservation->email }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.phone') }}</dt><dd class="mt-1 text-slate-700">{{ $reservation->phone }}</dd></div>
                    @unless($isVisit)
                        <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.institution') }}</dt><dd class="mt-1 text-slate-700">{{ $reservation->institution ?: '-' }}</dd></div>
                    @endunless
                </dl>
            </section>

            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <h2 class="font-serif text-xl text-navy-900 mb-4">{{ __('messages.admin.reservasi.booking_info') }}</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.type') }}</dt><dd class="mt-1 text-slate-700">{{ $isVisit ? __('messages.admin.reservasi.type_visit') : __('messages.admin.reservasi.type_room') }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.date') }}</dt><dd class="mt-1 text-slate-700">{{ $date?->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.time') }}</dt><dd class="mt-1 text-slate-700">{{ $time }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-slate-500">{{ $qtyLabel }}</dt><dd class="mt-1 text-slate-700">{{ $qty }} {{ __('messages.email.confirmation.people') }}</dd></div>
                    @unless($isVisit)
                        <div class="sm:col-span-2"><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.purpose') }}</dt><dd class="mt-1 text-slate-700">{{ $reservation->purpose ?: '-' }}</dd></div>
                    @else
                        <div class="sm:col-span-2"><dt class="text-xs uppercase tracking-wider text-slate-500">{{ __('messages.admin.reservasi.notes') }}</dt><dd class="mt-1 text-slate-700">{{ $reservation->notes ?: '-' }}</dd></div>
                    @endunless
                </dl>
            </section>
        </div>

        <div class="space-y-6">
            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                <h2 class="font-serif text-xl text-navy-900 mb-4">{{ __('messages.admin.reservasi.status_timeline') }}</h2>
                <ol class="space-y-4 text-sm">
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-[#1f6f92] shrink-0"></span>
                        <div>
                            <div class="font-medium text-navy-900">{{ __('messages.admin.reservasi.submitted') }}</div>
                            <div class="text-xs text-slate-500">{{ $reservation->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full {{ $reservation->confirmed_at ? 'bg-emerald-500' : 'bg-slate-300' }} shrink-0"></span>
                        <div>
                            <div class="font-medium text-navy-900">{{ __('messages.admin.reservasi.confirmed_email_at') }}</div>
                            <div class="text-xs text-slate-500">{{ $reservation->confirmed_at ? $reservation->confirmed_at->format('d M Y, H:i') : __('messages.admin.reservasi.not_confirmed_yet') }}</div>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full {{ in_array($reservation->status, ['confirmed', 'cancelled']) ? 'bg-navy-900' : 'bg-slate-300' }} shrink-0"></span>
                        <div>
                            <div class="font-medium text-navy-900">{{ __('messages.admin.reservasi.status') }}</div>
                            <div class="text-xs text-slate-500">{{ __('messages.admin.reservasi.status_labels.' . $reservation->status, [], $reservation->status) }}</div>
                        </div>
                    </li>
                </ol>
            </section>

            @if(in_array($reservation->status, ['pending', 'pending_confirmation', 'confirmed'], true))
            <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
                @if($reservation->status === 'pending')
                    <form method="POST" action="{{ route('admin.reservasi.approve', ['type' => $type, 'reservation' => $reservation->id]) }}" class="mb-4">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                            ✓ {{ __('messages.admin.reservasi.approve') }}
                        </button>
                    </form>
                @elseif($reservation->status === 'pending_confirmation')
                    <div role="status" class="mb-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-xs leading-5 text-sky-900">
                        {{ __('messages.admin.reservasi.awaiting_email_note') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.reservasi.reject', ['type' => $type, 'reservation' => $reservation->id]) }}" onsubmit="return confirm(@js(__('messages.admin.reservasi.reject_confirm')));">
                    @csrf
                    <label class="block text-xs font-medium text-slate-600 mb-2" for="reason">{{ __('messages.admin.reservasi.reject_reason_label') }}</label>
                    <textarea id="reason" name="reason" rows="3" maxlength="500" placeholder="{{ __('messages.admin.reservasi.reject_reason_placeholder') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-500 focus:border-[#1f6f92] focus:outline-none"></textarea>
                    <button type="submit" class="mt-3 w-full rounded-full border border-red-300 px-5 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50 transition">
                        ✕ {{ __('messages.admin.reservasi.reject') }}
                    </button>
                </form>
            </section>
            @endif
        </div>
    </div>
@endsection
