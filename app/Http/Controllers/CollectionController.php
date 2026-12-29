<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function home(): View
    {
        $featured = Collection::active()->featured()->ordered()->limit(3)->get();

        return view('welcome', compact('featured'));
    }

    public function show(Collection $collection): View
    {
        abort_unless($collection->is_active, 404);

        return view('koleksi.show', compact('collection'));
    }

    public function index(Request $request): View
    {
        $category = $request->string('kategori')->toString();
        $validCategories = Collection::CATEGORIES;

        if (! in_array($category, $validCategories, true)) {
            $category = 'all';
        }

        $categories = Collection::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $collections = Collection::active()
            ->when($category !== 'all', fn ($query) => $query->where('category', $category))
            ->ordered()
            ->get();

        return view('koleksi.index', compact('collections', 'categories', 'category'));
    }
}
