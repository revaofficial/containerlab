@extends('layouts.app')

@section('title', 'Каталог воркшопів — ContainerLab')

@section('content')
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950/60 border border-slate-800 p-8 md:p-10 mb-8">
    <div class="max-w-2xl">
        <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 mb-4">
            Практична DevOps-платформа
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-3">
            Воркшопи та інтенсиви з <span class="text-sky-400">контейнерних технологій</span>
        </h1>
        <p class="text-slate-400 text-sm md:text-base leading-relaxed mb-6">
            Практичні заняття з Docker, Kubernetes, CI/CD та безпеки інфраструктури від інженерів-практиків.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('pages.schedule') }}" class="px-5 py-2.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm transition">
                Дивитись розклад
            </a>
            <a href="{{ route('pages.speakers') }}" class="px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white font-medium text-sm transition">
                Наші спікери
            </a>
        </div>
    </div>
</div>

{{-- Форма поиска, фильтрации и сортировки --}}
<form action="{{ route('home') }}" method="GET" class="bg-slate-900 border border-slate-800 rounded-xl p-4 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Пошук воркшопів..."
           class="px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">

    <select name="category" class="px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        <option value="">Усі категорії</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="sort" class="px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        <option value="soonest" @selected(request('sort', 'soonest') === 'soonest')>Найближчі за датою</option>
        <option value="newest" @selected(request('sort') === 'newest')>Новіші додані</option>
        <option value="title" @selected(request('sort') === 'title')>За назвою (А–Я)</option>
    </select>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 px-4 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm transition">
            Застосувати
        </button>
        @if(request()->hasAny(['search', 'category', 'sort']))
            <a href="{{ route('home') }}" class="py-2 px-3 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm transition">
                Скинути
            </a>
        @endif
    </div>
</form>

{{-- Сетка карточек --}}
@if($items->isEmpty())
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-10 text-center text-slate-400">
        За вашим запитом воркшопів не знайдено.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($items as $item)
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 flex flex-col justify-between hover:border-sky-500/50 transition">
                <div>
                    <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-sky-500/10 text-sky-400 mb-3">
                        {{ $item->category->name }}
                    </span>

                    <h2 class="text-lg font-semibold text-white mb-2">
                        <a href="{{ route('items.show', $item) }}" class="hover:text-sky-400 transition">
                            {{ $item->title }}
                        </a>
                    </h2>

                    <p class="text-sm text-slate-400 line-clamp-3 mb-4">
                        {{ $item->description }}
                    </p>
                </div>

                <div class="pt-4 border-t border-slate-800 space-y-3">
                    {{-- Блок спікера/організатора --}}
                    <div class="flex items-center gap-3 my-4 bg-slate-950/40 p-2.5 rounded-lg border border-slate-800/60">
                        <img src="{{ $item->speaker_image ? asset('images/speakers/' . $item->speaker_image) : 'https://ui-avatars.com/api/?name=' . urlencode($item->speaker_name ?? 'Організатор') . '&background=0ea5e9&color=fff' }}" 
                             alt="{{ $item->speaker_name ?? 'Організатор' }}" 
                             class="w-10 h-10 rounded-full object-cover border border-slate-700">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-sky-400 font-semibold">Спікер</span>
                            <span class="text-sm font-medium text-slate-200">{{ $item->speaker_name ?? 'Містенко Артем' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-400">
                        <span>📅 {{ $item->starts_at->format('d.m.Y H:i') }}</span>
                        <span class="{{ $item->availableSeats() > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            Місць: {{ $item->availableSeats() }} / {{ $item->capacity }}
                        </span>
                    </div>

                    <a href="{{ route('items.show', $item) }}"
                       class="block w-full text-center py-2 rounded-lg bg-slate-800 hover:bg-sky-500 hover:text-slate-950 font-medium text-sm transition">
                        Детальніше
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $items->links() }}
    </div>
@endif
@endsection