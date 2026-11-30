<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')
            ->withCount('activeApplications')
            ->latest()
            ->paginate(10);

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'speaker_name'  => ['required', 'string', 'max:255'],
            'speaker_image' => ['nullable', 'image', 'max:2048'],
            'description'   => ['required', 'string'],
            'starts_at'     => ['required', 'date'],
            'ends_at'       => ['required', 'date', 'after:starts_at'],
            'capacity'      => ['required', 'integer', 'min:1', 'max:500'],
            'status'        => ['required', 'in:published,draft,archived'],
        ]);

        if ($request->hasFile('speaker_image')) {
            $file = $request->file('speaker_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/speakers'), $filename);
            $data['speaker_image'] = $filename;
        }

        $data['created_by'] = auth()->id();

        Item::create($data);

        return redirect()->route('admin.items.index')
            ->with('success', 'Воркшоп успішно створено!');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'speaker_name'  => ['required', 'string', 'max:255'],
            'speaker_image' => ['nullable', 'image', 'max:2048'],
            'description'   => ['required', 'string'],
            'starts_at'     => ['required', 'date'],
            'ends_at'       => ['required', 'date', 'after:starts_at'],
            'capacity'      => ['required', 'integer', 'min:1', 'max:500'],
            'status'        => ['required', 'in:published,draft,archived'],
        ]);

        if ($request->hasFile('speaker_image')) {
            $file = $request->file('speaker_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/speakers'), $filename);
            $data['speaker_image'] = $filename;
        } else {
            unset($data['speaker_image']);
        }

        $item->update($data);

        return redirect()->route('admin.items.index')
            ->with('success', 'Воркшоп оновлено!');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Воркшоп видалено.');
    }
}