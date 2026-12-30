@extends('layouts.reservasi')

@section('title', __('messages.form.room.title'))
@section('heading', __('messages.form.room.title'))
@section('subheading', __('messages.form.room.subheading'))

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

    <form method="POST" action="{{ route('reservasi.ruang.store') }}" class="max-w-2xl space-y-6"
          x-data="{
              submitting: false,
              checking: false,
              available: null,
              message: '',
              closedDayMessage: '',
              closedDayText: @js(__('messages.form.room.closed_day_error')),
              validateDay(value) {
                  if (!value) { this.closedDayMessage = ''; return true; }
                  const parts = value.split('-').map(Number);
                  const day = new Date(parts[0], parts[1] - 1, parts[2]).getDay();
                  const isClosed = (day === 5 || day === 6 || day === 0);
                  this.closedDayMessage = isClosed ? this.closedDayText : '';
                  if (isClosed) {
                      this.available = false;
                      this.message = this.closedDayText;
                  }
                  return !isClosed;
              },
              init() {
                  window.addEventListener('pageshow', () => { this.submitting = false; });
                  const input = document.getElementById('booking_date');
                  if (input && input.value) this.validateDay(input.value);
              },
              async checkAvailability() {
                  const date = document.getElementById('booking_date').value;
                  const start = document.getElementById('start_time').value;
                  const end = document.getElementById('end_time').value;
                  if (!this.validateDay(date)) return;
                  if (!date || !start || !end) return;
                  this.checking = true;
                  try {
                      const res = await fetch('{{ route('reservasi.availability') }}?' + new URLSearchParams({ booking_date: date, start_time: start, end_time: end }));
                      const data = await res.json();
                      this.available = data.available;
                      this.message = data.message || '';
                  } catch (e) {
                      this.available = null;
                      this.message = '';
                  } finally {
                      this.checking = false;
                  }
              }
          }"
          @submit="if (!validateDay(document.getElementById('booking_date').value)) { $event.preventDefault(); document.getElementById('booking_date').focus(); return; } submitting = true">
        @csrf

        <div class="rounded-xl border border-[#d7edf5] bg-[#f6fbfe] px-4 py-3 text-xs leading-5 text-slate-700">
            <p class="font-medium text-navy-900">{{ __('messages.form.room.hours_note') }}</p>
            <p class="mt-1 text-slate-600">{{ __('messages.form.room.email_verify_note') }}</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.name') }} <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required aria-required="true"
                    @error('name') aria-invalid="true" aria-describedby="name_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('name') border-red-500 @enderror">
                @error('name')
                    <p id="name_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.email') }} <span class="text-red-500">*</span></label>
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
                <label for="phone" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.phone') }} <span class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required aria-required="true" placeholder="{{ __('messages.form.room.phone_placeholder') }}"
                    @error('phone') aria-invalid="true" aria-describedby="phone_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p id="phone_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="institution" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.institution') }} <span class="text-slate-600 font-normal">{{ __('messages.form.optional') }}</span></label>
                <input type="text" id="institution" name="institution" value="{{ old('institution') }}"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
            </div>
        </div>

        <div>
            <label for="booking_date" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.booking_date') }} <span class="text-red-500">*</span></label>
            <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+90 days')) }}" required aria-required="true" @change="checkAvailability()"
                @error('booking_date') aria-invalid="true" aria-describedby="booking_date_error" @enderror
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('booking_date') border-red-500 @enderror">
            <p class="mt-2 text-xs text-slate-600">{{ __('messages.form.room.hours_note') }}</p>
            <p x-show="closedDayMessage" x-cloak role="alert" x-text="closedDayMessage" class="mt-1.5 text-sm text-red-600"></p>
            @error('booking_date')
                <p id="booking_date_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid sm:grid-cols-3 gap-6">
            <div>
                <label for="start_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.start_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}" min="09:00" max="16:30" required aria-required="true" @change="checkAvailability()"
                    @error('start_time') aria-invalid="true" aria-describedby="start_time_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('start_time') border-red-500 @enderror">
                @error('start_time')
                    <p id="start_time_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="end_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.end_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '10:00') }}" min="09:30" max="17:00" required aria-required="true" @change="checkAvailability()"
                    @error('end_time') aria-invalid="true" aria-describedby="end_time_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('end_time') border-red-500 @enderror">
                @error('end_time')
                    <p id="end_time_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="participants" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.participants') }} <span class="text-red-500">*</span></label>
                <input type="number" id="participants" name="participants" value="{{ old('participants', 10) }}" min="1" max="50" required aria-required="true"
                    @error('participants') aria-invalid="true" aria-describedby="participants_error" @enderror
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('participants') border-red-500 @enderror">
                @error('participants')
                    <p id="participants_error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div x-show="checking || available !== null" x-cloak role="status" aria-live="polite" class="rounded-lg p-4 text-sm" :class="available === null ? 'bg-slate-50 border border-slate-200 text-slate-700' : (available ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-amber-50 border border-amber-200 text-amber-800')">
            <p x-show="checking">{{ __('messages.form.room.checking_availability') }}</p>
            <p x-show="!checking && available !== null" x-text="message"></p>
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.purpose') }} <span class="text-slate-600 font-normal">{{ __('messages.form.optional') }}</span></label>
            <textarea id="purpose" name="purpose" rows="4" maxlength="1000" placeholder="{{ __('messages.form.room.purpose_placeholder') }}"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('purpose') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" :disabled="submitting || available === false" class="rounded-full bg-navy-950 px-8 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition disabled:opacity-50 disabled:cursor-not-allowed" x-text="submitting ? '{{ __('messages.form.sending') }}' : '{{ __('messages.form.room.submit') }}'">
                {{ __('messages.form.room.submit') }}
            </button>
            <a href="{{ route('reservasi.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">{{ __('messages.form.cancel') }}</a>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
