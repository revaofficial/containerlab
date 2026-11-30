@extends('layouts.app')

@section('title', 'Мої заявки — ContainerLab')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">Мої заявки на воркшопи</h1>

@if($applications->isEmpty())
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-8 text-center text-slate-400">
        Ви ще не подавали жодної заявки.
        <a href="{{ route('home') }}" class="text-sky-400 hover:underline ml-1">Перейти до каталогу</a>
    </div>
@else
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-950 text-slate-400 border-b border-slate-800">
                <tr>
                    <th class="px-5 py-3">Воркшоп</th>
                    <th class="px-5 py-3">Категорія</th>
                    <th class="px-5 py-3">Дата проведення</th>
                    <th class="px-5 py-3">Статус</th>
                    <th class="px-5 py-3 text-right">Дія</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @foreach($applications as $application)
                    <tr class="hover:bg-slate-800/40">
                        <td class="px-5 py-4 font-medium">
                            <a href="{{ route('items.show', $application->item) }}" class="hover:text-sky-400">
                                {{ $application->item->title }}
                            </a>
                        </td>
                        <td class="px-5 py-4 text-slate-400">{{ $application->item->category->name }}</td>
                        <td class="px-5 py-4 text-slate-400">{{ $application->item->starts_at->format('d.m.Y H:i') }}</td>
                        <td class="px-5 py-4">
                            @if($application->status === 'active')
                                <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-500/10 text-emerald-400">Активна</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs bg-slate-700 text-slate-300">Скасована</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if($application->status === 'active')
                                <form action="{{ route('applications.cancel', $application) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-medium">
                                        Скасувати
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-600 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection