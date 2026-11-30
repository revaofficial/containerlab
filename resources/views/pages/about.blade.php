@extends('layouts.app')

@section('title', 'Про платформу — ContainerLab')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-3xl font-bold text-white mb-4">Про платформу ContainerLab</h1>
    <p class="text-slate-300 leading-relaxed mb-8">
        <strong>ContainerLab</strong> — це освітня платформа практичних воркшопів та інтенсивів із сучасних контейнерних технологій.
        Ми об’єднуємо розробників, системних адміністраторів та студентів, які хочуть на практиці опанувати Docker, Kubernetes, CI/CD-пайплайни та безпеку хмарної інфраструктури.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 text-center">
            <div class="text-3xl font-bold text-sky-400">{{ $stats['workshops'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Активних воркшопів</div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 text-center">
            <div class="text-3xl font-bold text-sky-400">{{ $stats['speakers'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Спікерів-практиків</div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 text-center">
            <div class="text-3xl font-bold text-sky-400">{{ $stats['categories'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Напрямки навчання</div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 text-center">
            <div class="text-3xl font-bold text-sky-400">{{ $stats['users'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Учасників спільноти</div>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-3">
        <h2 class="text-xl font-semibold text-white">Як проходять заняття?</h2>
        <ul class="list-disc list-inside text-sm text-slate-400 space-y-2">
            <li>80% часу — жива практика в терміналі, написання Dockerfile, YAML-маніфестів та CI-конфігурацій.</li>
            <li>Невеликі групи до 25 учасників, щоб кожен отримав фідбек від спікера.</li>
            <li>Зручний запис на воркшопи та керування заявками через особистий кабінет.</li>
        </ul>
    </div>
</div>
@endsection