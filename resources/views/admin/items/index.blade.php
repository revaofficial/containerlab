@extends('layouts.app')

@section('title', 'Адмін-панель: Воркшопи — ContainerLab')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Керування воркшопами</h1>
        <p class="text-sm text-slate-400">Створення, редагування та керування статусами подій.</p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.applications.index') }}"
           class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">
            Усі заявки
        </a>
        <a href="{{ route('admin.items.create') }}"
           class="px-4 py-2 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 text-sm font-semibold transition">
            + Новий воркшоп
        </a>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-950 text-slate-400 border-b border-slate-800">
            <tr>
                <th class="px-5 py-3">Назва</th>
                <th class="px-5 py-3">Спікер</th>
                <th class="px-5 py-3">Дата</th>
                <th class="px-5 py-3">Записи</th>
                <th class="px-5 py-3">Статус</th>
                <th class="px-5 py-3 text-right">Дії</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @foreach($items as $item)
                <tr class="hover:bg-slate-800/40">
                    <td class="px-5 py-4">
                        <a href="{{ route('items.show', $item) }}" class="font-medium text-white hover:text-sky-400">
                            {{ $item->title }}
                        </a>
                        <span class="block text-xs text-slate-500">{{ $item->category->name }}</span>
                    </td>
                    <td class="px-5 py-4 text-slate-300">{{ $item->speaker_name ?? '—' }}</td>
                    <td class="px-5 py-4 text-slate-400 whitespace-nowrap">{{ $item->starts_at->format('d.m.Y H:i') }}</td>
                    <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                        {{ $item->active_applications_count }} / {{ $item->capacity }}
                    </td>
                    <td class="px-5 py-4">
                        @if($item->status === 'published')
                            <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-500/10 text-emerald-400">Опубліковано</span>
                        @elseif($item->status === 'draft')
                            <span class="px-2.5 py-1 rounded-full text-xs bg-amber-500/10 text-amber-400">Чернетка</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs bg-slate-700 text-slate-300">Архів</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right whitespace-nowrap space-x-3">
                        <a href="{{ route('admin.items.edit', $item) }}" class="text-sky-400 hover:text-sky-300 text-xs font-medium">
                            Редагувати
                        </a>
                        <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline"
                              onsubmit="return confirm('Видалити цей воркшоп?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-medium">
                                Видалити
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection