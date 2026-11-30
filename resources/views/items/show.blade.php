@extends('layouts.app')

@section('title', $item->title . ' — ContainerLab')

@section('content')
<a href="{{ route('home') }}" class="inline-block text-sm text-slate-400 hover:text-sky-400 mb-6">
    &larr; Повернутися до каталогу
</a>

<div class="bg-slate-900 border border-slate-800 rounded-xl p-6 md:p-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <span class="text-xs font-medium px-3 py-1 rounded-full bg-sky-500/10 text-sky-400">
            {{ $item->category->name }}
        </span>
        <span class="text-sm text-slate-400">
            Організатор: {{ $item->author->name }}
        </span>
    </div>

    <h1 class="text-3xl font-bold text-white mb-4">{{ $item->title }}</h1>

    <p class="text-slate-300 leading-relaxed mb-8 whitespace-pre-line">
        {{ $item->description }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 p-4 rounded-lg bg-slate-950 border border-slate-800 text-sm">
        <div>
            <span class="block text-slate-500 text-xs mb-1">Початок</span>
            <span class="font-medium">{{ $item->starts_at->format('d.m.Y H:i') }}</span>
        </div>
        <div>
            <span class="block text-slate-500 text-xs mb-1">Завершення</span>
            <span class="font-medium">{{ $item->ends_at->format('d.m.Y H:i') }}</span>
        </div>
        <div>
            <span class="block text-slate-500 text-xs mb-1">Вільні місця</span>
            <span class="font-medium {{ $item->availableSeats() > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                {{ $item->availableSeats() }} з {{ $item->capacity }}
            </span>
        </div>
    </div>

    {{-- Блок записи на воркшоп --}}
    <div class="pt-4 border-t border-slate-800">
        @auth
            @if($userApplication && $userApplication->status === 'active')
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <span class="text-emerald-400 font-medium">Ви вже записані на цей воркшоп.</span>
                    <form action="{{ route('applications.cancel', $userApplication) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-sm font-medium transition">
                            Скасувати заявку
                        </button>
                    </form>
                </div>
            @elseif($item->availableSeats() > 0)
                <form action="{{ route('applications.store', $item) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold transition">
                        Записатися на воркшоп
                    </button>
                </form>
            @else
                <p class="text-rose-400 font-medium">На жаль, усі місця на цей воркшоп вже зайняті.</p>
            @endif
        @else
            <p class="text-slate-400 text-sm">
                Щоб записатися на воркшоп, будь ласка,
                <a href="{{ route('login') }}" class="text-sky-400 hover:underline">увійдіть</a>
                або
                <a href="{{ route('register') }}" class="text-sky-400 hover:underline">зареєструйтеся</a>.
            </p>
        @endauth
    </div>
</div>
@endsection