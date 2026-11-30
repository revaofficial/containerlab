<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category')
            ->withCount('activeApplications')
            ->where('status', 'published');

        // Поиск по названию или описанию
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Фильтр по категории
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Сортировка
        $sort = $request->input('sort', 'soonest');
        match ($sort) {
            'newest' => $query->orderByDesc('created_at'),
            'title'  => $query->orderBy('title'),
            default  => $query->orderBy('starts_at'),
        };

        $items = $query->paginate(6)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories'));
    }

    public function show(Item $item)
    {
        if ($item->status !== 'published' && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $item->load(['category', 'author'])->loadCount('activeApplications');

        $userApplication = null;
        if (auth()->check()) {
            $userApplication = $item->applications()
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('items.show', compact('item', 'userApplication'));
    }
}