@extends('admin.layout')

@section('title', ($collection->exists ? __('messages.admin.koleksi.edit') : __('messages.admin.koleksi.create')))

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.koleksi.index') }}" class="text-sm text-slate-500 hover:text-navy-900 transition">{{ __('messages.admin.koleksi.back') }}</a>
        <h1 class="font-serif text-3xl sm:text-4xl text-navy-900 mt-4">{{ $collection->exists ? __('messages.admin.koleksi.edit') : __('messages.admin.koleksi.create') }}</h1>
    </div>

    <form method="POST" action="{{ $collection->exists ? route('admin.koleksi.update', $collection) : route('admin.koleksi.store') }}"
        enctype="multipart/form-data" class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-6">
        @csrf
        @if ($collection->exists)
            @method('PUT')
        @endif

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="title_id" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.title_id') }} <span class="text-red-500">*</span></label>
                <input type="text" id="title_id" name="title_id" value="{{ old('title_id', $collection->title_id) }}" required maxlength="150"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
            </div>
            <div>
                <label for="title_en" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.title_en') }} <span class="text-red-500">*</span></label>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $collection->title_en) }}" required maxlength="150"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label for="category" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.category') }} <span class="text-red-500">*</span></label>
                <select id="category" name="category" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
                    @foreach (App\Models\Collection::CATEGORIES as $cat)
                        <option value="{{ $cat }}" {{ old('category', $collection->category ?? 'artifact') === $cat ? 'selected' : '' }}>
                            {{ __('messages.koleksi.categories.'.$cat) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.sort_order') }}</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $collection->sort_order ?? 0) }}" min="0" max="999"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
            </div>
        </div>

        <div>
            <label for="description_id" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.description_id') }} <span class="text-red-500">*</span></label>
            <textarea id="description_id" name="description_id" rows="4" required maxlength="2000"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('description_id', $collection->description_id) }}</textarea>
        </div>

        <div>
            <label for="description_en" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.description_en') }} <span class="text-red-500">*</span></label>
            <textarea id="description_en" name="description_en" rows="4" required maxlength="2000"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">{{ old('description_en', $collection->description_en) }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-medium text-navy-900 mb-2">{{ __('messages.admin.koleksi.image') }} @unless ($collection->exists) <span class="text-red-500">*</span> @endunless</label>
            @if ($collection->exists && $collection->image_path)
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ $collection->image_url }}" alt="{{ $collection->title() }}" class="h-20 w-24 rounded-lg object-cover bg-slate-100">
                    <span class="text-xs text-slate-500">{{ __('messages.admin.koleksi.image_current') }}</span>
                </div>
            @endif
            <input type="file" id="image" name="image" @unless ($collection->exists) required @endunless accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-navy-900 file:px-4 file:py-1.5 file:text-xs file:font-medium file:text-white">
            <p class="mt-2 text-xs text-slate-500">{{ __('messages.admin.koleksi.image_help') }}</p>
            <img id="imagePreview" alt="Preview foto" class="hidden mt-3 h-40 w-full sm:w-56 rounded-lg object-cover border border-slate-200 bg-slate-100">
        </div>

        <div class="space-y-3 border-t border-slate-100 pt-5">
            <label class="flex items-start gap-3 text-sm text-navy-900">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $collection->is_featured) ? 'checked' : '' }} class="mt-1 rounded border-slate-300 text-navy-900">
                <span>{{ __('messages.admin.koleksi.is_featured') }}</span>
            </label>
            @if(($featuredCount ?? 0) >= 3)
                <p id="featuredWarning" class="ml-7 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    {{ __('messages.admin.koleksi.featured_limit') }}
                </p>
            @endif
            <label class="flex items-start gap-3 text-sm text-navy-900">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $collection->exists ? $collection->is_active : true) ? 'checked' : '' }} class="mt-1 rounded border-slate-300 text-navy-900">
                <span>{{ __('messages.admin.koleksi.is_active') }}</span>
            </label>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit" class="rounded-full bg-navy-950 px-8 py-3.5 text-sm font-semibold text-white hover:bg-navy-800 transition">
                {{ __('messages.admin.koleksi.save') }}
            </button>
            <a href="{{ route('admin.koleksi.index') }}" class="text-sm text-slate-500 hover:text-navy-900 transition">{{ __('messages.admin.koleksi.cancel') }}</a>
        </div>
    </form>

    <script>
    (function () {
        const input = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        input?.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) { preview.classList.add('hidden'); return; }
            const reader = new FileReader();
            reader.onload = (e) => { preview.src = e.target.result; preview.classList.remove('hidden'); };
            reader.readAsDataURL(file);
        });
    })();
    </script>
@endsection
