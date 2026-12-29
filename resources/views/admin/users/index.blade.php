@extends('admin.layout')

@section('title', __('messages.admin.users.title'))

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.panel') }}</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.users.title') }}</h1>
            <p class="mt-3 text-slate-600 text-sm leading-6 max-w-2xl">{{ __('messages.admin.users.subheading') }}</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-full bg-navy-950 px-6 py-3 text-sm font-semibold text-white hover:bg-navy-800 transition">
            + {{ __('messages.admin.users.create') }}
        </a>
    </div>

    @if($users->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('messages.admin.users.empty') }}</div>
    @else
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.users.name') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.users.email') }}</th>
                            <th class="text-left px-4 py-3 font-semibold">{{ __('messages.admin.users.role') }}</th>
                            <th class="text-right px-4 py-3 font-semibold">{{ __('messages.admin.reservasi.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-medium text-navy-900">
                                    {{ $item->name }}
                                    @if($item->is(auth()->user()))
                                        <span class="ml-2 rounded-full bg-[#eaf6fb] px-2 py-0.5 text-[10px] font-medium text-[#2f6f9f]">{{ __('messages.admin.users.you') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $item->isSuperAdmin() ? 'bg-navy-950 text-white border-navy-950' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $item->isSuperAdmin() ? __('messages.admin.users.role_super_admin') : __('messages.admin.users.role_admin') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="inline-block rounded-full border border-slate-300 px-3.5 py-1.5 text-xs font-medium text-navy-900 hover:border-[#2f8fb3] transition">
                                        {{ __('messages.admin.koleksi.edit') }}
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('{{ __('messages.admin.users.delete_confirm') }}')" class="inline-block ml-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 px-3.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 transition">
                                            {{ __('messages.admin.koleksi.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
