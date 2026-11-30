@extends('layouts.app')

@section('title', 'Розклад занять — ContainerLab')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Розклад найближчих воркшопів</h1>
    <p class="text-slate-400">Хронологічний календар усіх активних інтенсивів із зазначенням спікерів та вільних місць.</p>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-950 text-slate-400 border-b border-slate-800">
            <tr>
                <th class="px-5 py-3.5">Дата і час</th>
                <th class="px-5 py-3.5">Воркшоп</th>
                <th class="px-5 py-3.5">Спікер</th>
                <th class="px-5 py-3.5">Місця</th>
                <th class="px-5 py-3.5 text-right">Дія</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @foreach($items as $item)
                <tr class="hover:bg-slate-800/40 transition">
                    <td class="px-5 py-4 whitespace-nowrap text-sky-400 font-medium">
                        {{ $item->starts_at->format('d.m.Y H:i') }}
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('items.show', $item) }}" class="font-semibold text-white hover:text-sky-400 transition">
                            {{ $item->title }}
                        </a>
                        <span class="block text-xs text-slate-500 mt-0.5">{{ $item->category->name }}</span>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ $item->speaker_image ? asset('images/speakers/' . $item->speaker_image) : 'https://ui-avatars.com/api/?name=' . urlencode($item->speaker_name ?? 'Спікер') }}"
                                 alt="{{ $item->speaker_name }}"
                                 class="w-7 h-7 rounded-full object-cover border border-slate-700">
                            <span class="text-slate-300">{{ $item->speaker_name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <span class="{{ $item->availableSeats() > 0 ? 'text-emerald-400' : 'text-rose-400' }} font-medium">
                            {{ $item->availableSeats() }} / {{ $item->capacity }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('items.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-sky-500 hover:text-slate-950 text-xs font-medium transition">
                            Записатися
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection