@extends('layouts.app')

@section('title', 'Контакти — ContainerLab')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-3xl font-bold text-white mb-2">Контакти</h1>
    <p class="text-slate-400 mb-8">Маєте запитання щодо воркшопів або хочете стати спікером? Зв’яжіться з нами.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-4">
            <h2 class="text-lg font-semibold text-white">Контактна інформація</h2>
            <div class="text-sm space-y-3 text-slate-300">
                <div>
                    <span class="block text-xs text-slate-500">Локація</span>
                    м. Київ, вул. Політехнічна, 14 (інноваційний хаб)
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Email</span>
                    info@containerlab.test
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Графік роботи підтримки</span>
                    Пн–Пт: 09:00 – 19:00
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-4">
            <h2 class="text-lg font-semibold text-white">Часті запитання</h2>
            <div class="text-sm space-y-3 text-slate-400">
                <div>
                    <strong class="text-slate-200 block">Чи потрібна попередня підготовка?</strong>
                    Для базових воркшопів достатньо ноутбука зі встановленим Docker Desktop або Linux.
                </div>
                <div>
                    <strong class="text-slate-200 block">Як скасувати запис?</strong>
                    Перейдіть у розділ «Мої заявки» у верхньому меню та натисніть «Скасувати».
                </div>
            </div>
        </div>
    </div>
</div>
@endsection