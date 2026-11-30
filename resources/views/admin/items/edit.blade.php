@extends('layouts.app')

@section('title', 'Редагувати воркшоп — Адмін-панель')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.items.index') }}" class="inline-block text-sm text-slate-400 hover:text-sky-400 mb-4">
        &larr; Назад до списку
    </a>

    <h1 class="text-2xl font-bold text-white mb-6">Редагувати: {{ $item->title }}</h1>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.items.update', $item) }}" method="POST" enctype="multipart/form-data"
          class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Назва воркшопу</label>
            <input type="text" name="title" value="{{ old('title', $item->title) }}" required
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Категорія</label>
                <select name="category_id" required
                        class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Статус</label>
                <select name="status" required
                        class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
                    <option value="published" @selected(old('status', $item->status) === 'published')>Опубліковано</option>
                    <option value="draft" @selected(old('status', $item->status) === 'draft')>Чернетка</option>
                    <option value="archived" @selected(old('status', $item->status) === 'archived')>Архів</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Ім’я спікера</label>
                <input type="text" name="speaker_name" value="{{ old('speaker_name', $item->speaker_name) }}" required
                       class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Нове фото спікера (якщо потрібно замінити)</label>
                <input type="file" name="speaker_image" accept="image/*"
                       class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-sm text-slate-400">
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Опис</label>
            <textarea name="description" rows="4" required
                      class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $item->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Початок</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $item->starts_at->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Завершення</label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $item->ends_at->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm text-slate-300 mb-1.5">Кількість місць</label>
                <input type="number" name="capacity" value="{{ old('capacity', $item->capacity) }}" min="1" required
                       class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm transition">
            Зберегти зміни
        </button>
    </form>
</div>
@endsection