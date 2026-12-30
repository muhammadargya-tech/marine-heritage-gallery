@extends('admin.layout')

@section('title', __('messages.admin.reservasi.title'))

@section('content')
    <div class="mb-8">
        <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.panel') }}</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.reservasi.title') }}</h1>
        <p class="mt-3 text-slate-600 text-sm leading-6 max-w-2xl">{{ __('messages.admin.reservasi.subheading') }}</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        @php
            $cards = [
                ['key' => 'pending', 'label' => __('messages.admin.reservasi.status_labels.pending'), 'class' => 'border-amber-200 bg-amber-50 text-amber-800'],
                ['key' => 'pending_confirmation', 'label' => __('messages.admin.reservasi.status_labels.pending_confirmation'), 'class' => 'border-sky-200 bg-sky-50 text-sky-800'],
                ['key' => 'confirmed', 'label' => __('messages.admin.reservasi.status_labels.confirmed'), 'class' => 'border-emerald-200 bg-emerald-50 text-emerald-800'],
                ['key' => 'cancelled', 'label' => __('messages.admin.reservasi.status_labels.cancelled'), 'class' => 'border-slate-200 bg-slate-50 text-slate-700'],
            ];
        @endphp
        @foreach($cards as $card)
            @php
                $isActiveCard = ($filters['status'] ?? 'all') === $card['key'];
            @endphp
            <a href="{{ route('admin.reservasi.index', array_merge(request()->except('page'), ['status' => $card['key']])) }}"
               @if($isActiveCard) aria-current="true" @endif
               class="block rounded-xl border {{ $card['class'] }} px-4 py-3 transition hover:shadow-sm {{ $isActiveCard ? 'ring-2 ring-navy-900/20' : '' }}">
                <div class="text-2xl font-semibold">{{ $counts[$card['key']] ?? 0 }}</div>
                <div class="text-xs font-medium mt-1">{{ $card['label'] }}</div>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.reservasi.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="filter_q" class="block text-[11px] font-medium text-slate-600 mb-1">{{ __('messages.admin.reservasi.search') }}</label>
                <input id="filter_q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="{{ __('messages.admin.reservasi.search') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-500 focus:border-[#1f6f92] focus:outline-none">
            </div>
            <div>
                <label for="filter_type" class="block text-[11px] font-medium text-slate-600 mb-1">{{ __('messages.admin.reservasi.type') }}</label>
                <select id="filter_type" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#1f6f92] focus:outline-none">
                    <option value="all">{{ __('messages.admin.reservasi.all') }}</option>
                    <option value="kunjungan" @selected($filters['type'] === 'kunjungan')>{{ __('messages.admin.reservasi.type_visit') }}</option>
                    <option value="ruang" @selected($filters['type'] === 'ruang')>{{ __('messages.admin.reservasi.type_room') }}</option>
                </select>
            </div>
            <div>
                <label for="filter_status" class="block text-[11px] font-medium text-slate-600 mb-1">{{ __('messages.admin.reservasi.status') }}</label>
                <select id="filter_status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#1f6f92] focus:outline-none">
                    <option value="all">{{ __('messages.admin.reservasi.all') }}</option>
                    @foreach(__('messages.admin.reservasi.status_labels') as $key => $label)
                        <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_date_from" class="block text-[11px] font-medium text-slate-600 mb-1">{{ __('messages.admin.reservasi.date_from') }}</label>
                <input id="filter_date_from" type="date" name="date_from" value="{{ $filters['date_from'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#1f6f92] focus:outline-none">
            </div>
            <div>
                <label for="filter_date_to" class="block text-[11px] font-medium text-slate-600 mb-1">{{ __('messages.admin.reservasi.date_to') }}</label>
                <input id="filter_date_to" type="date" name="date_to" value="{{ $filters['date_to'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#1f6f92] focus:outline-none">
            </div>
        </div>
        <div class="mt-3 flex items-center gap-3">
            <button type="submit" class="rounded-full bg-navy-950 px-5 py-2 text-xs font-semibold text-white hover:bg-navy-800 transition">{{ __('messages.admin.reservasi.filter') }}</button>
            <a href="{{ route('admin.reservasi.index') }}" class="text-xs text-slate-500 hover:text-navy-900">{{ __('messages.admin.reservasi.reset') }}</a>
        </div>
    </form>

    @php
        $statusClasses = [
            'pending_confirmation' => 'bg-sky-50 text-sky-800 border-sky-200',
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
        ];
    @endphp

    @if($items->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('messages.admin.reservasi.empty') }}</div>
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.code') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.name') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.type') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.date') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.status') }}</th>
                            <th class="text-right px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-xs text-navy-900">{{ $item->code }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-navy-900">{{ $item->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->email }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $item->type_label }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    <div>{{ $item->date?->format('d M Y') }}</div>
                                    <div class="text-slate-500">{{ $item->time }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $statusClasses[$item->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ __('messages.admin.reservasi.status_labels.' . $item->status, [], $item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.reservasi.show', ['type' => $item->type, 'reservation' => $item->id]) }}" class="inline-block rounded-full border border-slate-300 px-3.5 py-1.5 text-xs font-medium text-navy-900 hover:border-[#2f8fb3] transition">
                                        {{ __('messages.admin.reservasi.detail') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">{{ $items->links() }}</div>
    @endif
@endsection
