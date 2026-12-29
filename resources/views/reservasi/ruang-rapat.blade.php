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
              async checkAvailability() {
                  const date = document.getElementById('booking_date').value;
                  const start = document.getElementById('start_time').value;
                  const end = document.getElementById('end_time').value;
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
          @submit="submitting = true">
        @csrf

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.name') }} <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.email') }} <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="phone" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.phone') }} <span class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required aria-required="true" placeholder="{{ __('messages.form.room.phone_placeholder') }}"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="institution" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.institution') }} <span class="text-slate-400 font-normal">{{ __('messages.form.optional') }}</span></label>
                <input type="text" id="institution" name="institution" value="{{ old('institution') }}"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
            </div>
        </div>

        <div>
            <label for="booking_date" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.booking_date') }} <span class="text-red-500">*</span></label>
            <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+90 days')) }}" required aria-required="true" @change="checkAvailability()"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('booking_date') border-red-500 @enderror">
            <p class="mt-2 text-xs text-slate-500">{{ __('messages.form.room.hours_note') }}</p>
            @error('booking_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid sm:grid-cols-3 gap-6">
            <div>
                <label for="start_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.start_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}" min="09:00" max="16:30" required aria-required="true" @change="checkAvailability()"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('start_time') border-red-500 @enderror">
                @error('start_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="end_time" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.end_time') }} <span class="text-red-500">*</span></label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '10:00') }}" min="09:01" max="17:00" required aria-required="true" @change="checkAvailability()"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('end_time') border-red-500 @enderror">
                @error('end_time')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="participants" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.participants') }} <span class="text-red-500">*</span></label>
                <input type="number" id="participants" name="participants" value="{{ old('participants', 10) }}" min="1" max="50" required aria-required="true"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('participants') border-red-500 @enderror">
                @error('participants')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div x-show="checking || available !== null" x-cloak class="rounded-lg p-4 text-sm" :class="available === null ? 'bg-slate-50 border border-slate-200' : (available ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-amber-50 border border-amber-200 text-amber-800')">
            <p x-show="checking">⏳ Memeriksa ketersediaan...</p>
            <p x-show="!checking && available !== null" x-text="message"></p>
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.form.room.purpose') }} <span class="text-slate-400 font-normal">{{ __('messages.form.optional') }}</span></label>
            <textarea id="purpose" name="purpose" rows="4" maxlength="1000" placeholder="{{ __('messages.form.room.purpose_placeholder') }}"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('purpose') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" :disabled="submitting" class="rounded-full bg-navy-950 px-8 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition disabled:opacity-50 disabled:cursor-not-allowed" x-text="submitting ? '{{ __('messages.form.sending') }}' : '{{ __('messages.form.room.submit') }}'">
                {{ __('messages.form.room.submit') }}
            </button>
            <a href="{{ url('/#reservasi') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">{{ __('messages.form.cancel') }}</a>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
