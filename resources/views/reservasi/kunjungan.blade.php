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

    <form
        method="POST"
        action="{{ route('reservasi.kunjungan.store') }}"
        class="max-w-2xl space-y-6"
        x-data="{
            submitting: false,
            closedDayMessage: '',
            closedDayText: @js(__('messages.form.visit.closed_day_error')),
            validateDay(value) {
                if (!value) { this.closedDayMessage = ''; return true; }
                const parts = value.split('-').map(Number);
                const day = new Date(parts[0], parts[1] - 1, parts[2]).getDay();
                const isClosed = (day === 5 || day === 6 || day === 0);
                this.closedDayMessage = isClosed ? this.closedDayText : '';
                return !isClosed;
            },
            init() {
                window.addEventListener('pageshow', () => { this.submitting = false; });
                const input = document.getElementById('visit_date');
                if (input && input.value) this.validateDay(input.value);
            }
        }"
        @submit="if (!validateDay(document.getElementById('visit_date').value)) { $event.preventDefault(); document.getElementById('visit_date').focus(); return; } submitting = true"
    >
        @csrf

        <div class="rounded-xl border border-[#d7edf5] bg-[#f6fbfe] px-4 py-3 text-xs leading-5 text-slate-700">
            <p class="font-medium text-navy-900">{{ __('messages.form.visit.hours_note') }}</p>
            <p class="mt-1 text-slate-600">{{ __('messages.form.visit.email_verify_note') }}</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.name') }} <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required aria-required="true"
                    @error('name') aria-invalid="true" aria-describedby="name_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('name') border-red-500 @enderror">
                @error('name')
                    <p id="name_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.email') }} <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required aria-required="true"
                    @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p id="email_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="phone" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.phone') }} <span class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required aria-required="true" placeholder="{{ __('messages.form.visit.phone_placeholder') }}"
                    @error('phone') aria-invalid="true" aria-describedby="phone_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p id="phone_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="group_size" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.group_size') }} <span class="text-red-500">*</span></label>
                <input type="number" id="group_size" name="group_size" value="{{ old('group_size', 1) }}" min="1" max="200" required aria-required="true"
                    @error('group_size') aria-invalid="true" aria-describedby="group_size_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('group_size') border-red-500 @enderror">
                @error('group_size')
                    <p id="group_size_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="visit_date" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.visit_date') }} <span class="text-red-500">*</span></label>
                <input type="date" id="visit_date" name="visit_date" value="{{ old('visit_date') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+90 days')) }}" required aria-required="true" @change="validateDay($event.target.value)"
                    @error('visit_date') aria-invalid="true" aria-describedby="visit_date_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('visit_date') border-red-500 @enderror">
                <p x-show="closedDayMessage" x-cloak role="alert" x-text="closedDayMessage" class="mt-1.5 text-sm text-red-600"></p>
                @error('visit_date')
                    <p id="visit_date_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="visit_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.visit_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="visit_time" name="visit_time" value="{{ old('visit_time', '10:00') }}" min="08:00" max="18:00" required aria-required="true"
                    @error('visit_time') aria-invalid="true" aria-describedby="visit_time_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('visit_time') border-red-500 @enderror">
                @error('visit_time')
                    <p id="visit_time_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.visit.notes') }} <span class="text-slate-600 font-normal">{{ __('messages.form.optional') }}</span></label>
            <textarea id="notes" name="notes" rows="4" maxlength="1000" placeholder="{{ __('messages.form.visit.notes_placeholder') }}"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('notes') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" :disabled="submitting" class="rounded-full bg-navy-950 px-8 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition disabled:opacity-50 disabled:cursor-not-allowed" x-text="submitting ? '{{ __('messages.form.sending') }}' : '{{ __('messages.form.visit.submit') }}'">
                {{ __('messages.form.visit.submit') }}
            </button>
            <a href="{{ route('reservasi.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">{{ __('messages.form.cancel') }}</a>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
