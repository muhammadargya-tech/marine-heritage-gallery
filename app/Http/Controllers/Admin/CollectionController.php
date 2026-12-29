<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(): View
    {
        $collections = Collection::ordered()->get();

        return view('admin.koleksi.index', compact('collections'));
    }

    public function create(): View
    {
        return view('admin.koleksi.form', [
            'collection' => new Collection,
            'featuredCount' => Collection::featured()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(true));
        $this->ensureFeaturedLimit($request, null);

        $validated['image_path'] = $request->file('image')->store('koleksi', 'public');
        unset($validated['image']);

        Collection::create($validated);

        return redirect()->route('admin.koleksi.index')
            ->with('success', __('messages.admin.koleksi.created'));
    }

    public function edit(Collection $collection): View
    {
        $featuredCount = Collection::featured()->whereKeyNot($collection->id)->count();

        return view('admin.koleksi.form', compact('collection', 'featuredCount'));
    }

    public function update(Request $request, Collection $collection): RedirectResponse
    {
        $validated = $request->validate($this->rules(false));
        $this->ensureFeaturedLimit($request, $collection);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('koleksi', 'public');
            unset($validated['image']);

            $oldPath = $collection->image_path;
            $collection->update($validated);

            if (! str_starts_with($oldPath, 'http://') && ! str_starts_with($oldPath, 'https://')) {
                Storage::disk('public')->delete($oldPath);
            }
        } else {
            unset($validated['image']);
            $collection->update($validated);
        }

        return redirect()->route('admin.koleksi.index')
            ->with('success', __('messages.admin.koleksi.updated'));
    }

    public function destroy(Collection $collection): RedirectResponse
    {
        if ($collection->hasUploadedImage()) {
            Storage::disk('public')->delete($collection->image_path);
        }

        $collection->delete();

        return redirect()->route('admin.koleksi.index')
            ->with('success', __('messages.admin.koleksi.deleted'));
    }

    private function rules(bool $requireImage): array
    {
        return [
            'title_id' => ['required', 'string', 'max:150'],
            'title_en' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', Collection::CATEGORIES)],
            'description_id' => ['required', 'string', 'max:2000'],
            'description_en' => ['required', 'string', 'max:2000'],
            'image' => array_merge($requireImage ? ['required'] : ['nullable'], ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']),
            'is_featured' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    private function ensureFeaturedLimit(Request $request, ?Collection $collection): void
    {
        if (! $request->boolean('is_featured')) {
            return;
        }

        $count = Collection::featured()
            ->when($collection, fn ($query) => $query->whereKeyNot($collection->id))
            ->count();

        if ($count >= 3) {
            throw ValidationException::withMessages([
                'is_featured' => __('messages.admin.koleksi.featured_limit'),
            ]);
        }
    }
}
