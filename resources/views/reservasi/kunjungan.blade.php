@extends('layouts.reservasi')

@section('title', __('messages.form.visit.title'))
@section('heading', __('messages.form.visit.title'))
@section('subheading', __('messages.form.visit.subheading'))

@section('content')
    @if ($errors->any())
        <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="font-semibold text-red-800">{{ __('messages.form.error_title') }}</p>
            <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('reservasi.kunjungan.store') }}" class="max-w-2xl space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.name') }} <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.email') }} <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="phone" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.phone') }} <span class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required aria-required="true" placeholder="{{ __('messages.form.visit.phone_placeholder') }}"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="group_size" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.group_size') }} <span class="text-red-500">*</span></label>
                <input type="number" id="group_size" name="group_size" value="{{ old('group_size', 1) }}" min="1" max="200" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('group_size') border-red-500 @enderror">
                @error('group_size')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="visit_date" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.visit_date') }} <span class="text-red-500">*</span></label>
                <input type="date" id="visit_date" name="visit_date" value="{{ old('visit_date') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+90 days')) }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('visit_date') border-red-500 @enderror">
                @error('visit_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="visit_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.visit_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="visit_time" name="visit_time" value="{{ old('visit_time', '10:00') }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('visit_time') border-red-500 @enderror">
                @error('visit_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.notes') }} <span class="text-slate-400 font-normal">{{ __('messages.form.optional') }}</span></label>
            <textarea id="notes" name="notes" rows="4" maxlength="1000" placeholder="{{ __('messages.form.visit.notes_placeholder') }}"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('notes') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" :disabled="submitting" class="rounded-full bg-navy-950 px-8 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition disabled:opacity-50 disabled:cursor-not-allowed" x-text="submitting ? '{{ __('messages.form.sending') }}' : '{{ __('messages.form.visit.submit') }}'">
                {{ __('messages.form.visit.submit') }}
            </button>
            <a href="{{ url('/#reservasi') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">{{ __('messages.form.cancel') }}</a>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
