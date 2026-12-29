@extends('admin.layout')

@section('title', __('messages.admin.koleksi.title'))

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.panel') }}</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.koleksi.title') }}</h1>
            <p class="mt-3 text-slate-600 text-sm leading-6 max-w-2xl">{{ __('messages.admin.koleksi.subheading') }}</p>
        </div>
        <a href="{{ route('admin.koleksi.create') }}" class="inline-flex items-center justify-center rounded-full bg-navy-950 px-6 py-3 text-sm font-semibold text-white hover:bg-navy-800 transition">
            + {{ __('messages.admin.koleksi.create') }}
        </a>
    </div>

    @if ($collections->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">
            {{ __('messages.admin.koleksi.empty') }}
        </div>
    @else
        <div class="space-y-4">
            @foreach ($collections as $item)
                <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 shadow-[0_8px_30px_-20px_rgba(16,45,69,.3)]">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title() }}" class="w-full sm:w-28 h-28 rounded-lg object-cover bg-slate-100 shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="text-[#1f6f92] text-[11px] tracking-[0.14em] uppercase font-semibold">{{ $item->categoryLabel() }}</span>
                            @if ($item->is_featured)
                                <span class="rounded-full bg-[#eaf6fb] px-2.5 py-0.5 text-[11px] font-medium text-[#2f6f9f]">{{ __('messages.admin.koleksi.featured') }}</span>
                            @endif
                            @unless ($item->is_active)
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-500">{{ __('messages.admin.koleksi.hidden') }}</span>
                            @endunless
                        </div>
                        <h2 class="font-serif text-xl text-navy-900 leading-snug">{{ $item->title_id }}</h2>
                        <p class="text-sm text-slate-500 mt-1">{{ $item->title_en }}</p>
                        <p class="text-xs text-slate-400 mt-2">{{ __('messages.admin.koleksi.sort_order') }}: {{ $item->sort_order }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('admin.koleksi.edit', $item) }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-navy-900 hover:border-[#2f8fb3] transition">
                            {{ __('messages.admin.koleksi.edit') }}
                        </a>
                        <form method="POST" action="{{ route('admin.koleksi.destroy', $item) }}" onsubmit="return confirm('{{ __('messages.admin.koleksi.delete_confirm') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-red-200 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50 transition">
                                {{ __('messages.admin.koleksi.delete') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
