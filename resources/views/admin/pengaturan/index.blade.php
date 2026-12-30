@extends('admin.layout')

@section('title', __('messages.admin.pengaturan.title'))

@section('content')
    <div class="mb-8">
        <p class="text-[#1f6f92] tracking-[0.2em] uppercase text-xs font-semibold mb-3">{{ __('messages.admin.panel') }}</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-navy-900">{{ __('messages.admin.pengaturan.title') }}</h1>
        <p class="mt-3 text-slate-600 text-sm">{{ __('messages.admin.pengaturan.subheading') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
            <h2 class="font-serif text-xl text-navy-900 mb-3">{{ __('messages.admin.pengaturan.admin_email_title') }}</h2>
            <p class="text-sm text-slate-600 mb-4">{{ __('messages.admin.pengaturan.admin_email_desc') }}</p>
            @forelse($adminEmails as $email)
                <p class="inline-block rounded-full bg-[#f3fbfd] border border-[#9ed4f3] px-3.5 py-1.5 text-sm font-medium text-navy-900">{{ $email }}</p>
            @empty
                <p class="text-sm text-amber-700">{{ __('messages.admin.pengaturan.admin_email_missing') }}</p>
            @endforelse
            <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                <p><strong>{{ __('messages.admin.pengaturan.mail_driver') }}:</strong> {{ $mailDriver }}</p>
                <p>{{ __('messages.admin.pengaturan.mail_note') }}</p>
                <p>{{ __('messages.admin.pengaturan.queue_note') }}</p>
            </div>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)]">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-serif text-xl text-navy-900">{{ __('messages.admin.pengaturan.telegram_title') }}</h2>
                <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $telegramEnabled ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                    {{ $telegramEnabled ? __('messages.admin.pengaturan.telegram_active') : __('messages.admin.pengaturan.telegram_inactive') }}
                </span>
            </div>
            <p class="text-sm text-slate-600 mb-3">{{ __('messages.admin.pengaturan.telegram_subscribers') }}: <strong class="text-navy-900">{{ $telegramSubscribers }}</strong></p>

            <div class="mt-5 rounded-lg bg-slate-50 border border-slate-200 p-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">{{ __('messages.admin.pengaturan.telegram_setup_title') }}</h3>
                <ol class="list-decimal list-inside space-y-2 text-xs text-slate-700 leading-5">
                    <li>{{ __('messages.admin.pengaturan.telegram_setup_step1') }}</li>
                    <li><code class="bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ __('messages.admin.pengaturan.telegram_setup_step2') }}</code></li>
                    <li>{{ __('messages.admin.pengaturan.telegram_setup_step3') }}</li>
                    <li>{{ __('messages.admin.pengaturan.telegram_setup_step4') }}</li>
                </ol>
            </div>
        </section>
    </div>
@endsection
