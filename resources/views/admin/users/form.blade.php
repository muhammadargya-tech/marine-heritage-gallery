@extends('admin.layout')

@section('title', $editing ? __('messages.admin.users.edit') : __('messages.admin.users.create'))

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-[#1f6f92] hover:underline">{{ __('messages.admin.users.back') }}</a>
        <h1 class="mt-4 font-serif text-3xl sm:text-4xl text-navy-900">{{ $editing ? __('messages.admin.users.edit') : __('messages.admin.users.create') }}</h1>
    </div>

    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-[0_8px_30px_-20px_rgba(16,45,69,.2)] space-y-5">
        @csrf
        @if($editing) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.users.name') }}</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120" @error('name') aria-invalid="true" aria-describedby="name_error" @enderror class="w-full rounded-lg border px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('name') border-red-500 @else border-slate-300 @enderror">
            @error('name')
                <p id="name_error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.users.email') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="150" @error('email') aria-invalid="true" aria-describedby="email_error" @enderror class="w-full rounded-lg border px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('email') border-red-500 @else border-slate-300 @enderror">
            @error('email')
                <p id="email_error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.users.password') }}</label>
            <input type="password" id="password" name="password" @required(!$editing) minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password_error" @enderror class="w-full rounded-lg border px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('password') border-red-500 @else border-slate-300 @enderror">
            <p class="mt-1.5 text-xs text-slate-500">{{ __('messages.admin.users.password_hint') }}</p>
            @error('password')
                <p id="password_error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.users.password_confirmation') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" @required(!$editing) minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.users.role') }}</label>
            <select id="role" name="role" @error('role') aria-invalid="true" aria-describedby="role_error" @enderror class="w-full rounded-lg border px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none @error('role') border-red-500 @else border-slate-300 @enderror">
                <option value="admin" @selected(old('role', $user->role ?? 'admin') === 'admin')>{{ __('messages.admin.users.role_admin') }}</option>
                <option value="super_admin" @selected(old('role', $user->role ?? 'admin') === 'super_admin')>{{ __('messages.admin.users.role_super_admin') }}</option>
            </select>
            <p class="mt-1.5 text-xs text-slate-500">{{ __('messages.admin.users.role_help') }}</p>
            @error('role')
                <p id="role_error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-full bg-navy-950 px-6 py-3 text-sm font-semibold text-white hover:bg-navy-800 transition">
                {{ __('messages.admin.users.save') }}
            </button>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500 hover:text-navy-900">{{ __('messages.admin.users.cancel') }}</a>
        </div>
    </form>
@endsection
