@extends('layouts.app')

@section('title', 'Адмін-панель: Усі заявки — ContainerLab')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Усі заявки користувачів</h1>
        <p class="text-sm text-slate-400">Список усіх реєстрацій на воркшопи платформи.</p>
    </div>

    <a href="{{ route('admin.items.index') }}"
       class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">
        &larr; До воркшопів
    </a>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-950 text-slate-400 border-b border-slate-800">
            <tr>
                <th class="px-5 py-3">Учасник</th>
                <th class="px-5 py-3">Воркшоп</th>
                <th class="px-5 py-3">Дата подачі</th>
                <th class="px-5 py-3">Статус</th>
                <th class="px-5 py-3 text-right">Дія</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @foreach($applications as $application)
                <tr class="hover:bg-slate-800/40">
                    <td class="px-5 py-4">
                        <div class="font-medium text-white">{{ $application->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $application->user->email }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('items.show', $application->item) }}" class="text-slate-200 hover:text-sky-400">
                            {{ $application->item->title }}
                        </a>
                        <span class="block text-xs text-slate-500">{{ $application->item->category->name }}</span>
                    </td>
                    <td class="px-5 py-4 text-slate-400 whitespace-nowrap">
                        {{ $application->created_at->format('d.m.Y H:i') }}
                    </td>
                    <td class="px-5 py-4">
                        @if($application->status === 'active')
                            <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-500/10 text-emerald-400">Активна</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs bg-slate-700 text-slate-300">Скасована</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right">
                        <form action="{{ route('admin.applications.destroy', $application) }}" method="POST" class="inline"
                              onsubmit="return confirm('Видалити цю заявку?');">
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
    {{ $applications->links() }}
</div>
@endsection