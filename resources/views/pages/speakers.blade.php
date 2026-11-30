@extends('layouts.app')

@section('title', 'Спікери — ContainerLab')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Наші спікери</h1>
    <p class="text-slate-400 text-sm">Практики DevOps, Kubernetes та хмарної безпеки, які ведуть воркшопи в ContainerLab.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($speakers as $speaker)
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden flex flex-col hover:border-sky-500/50 transition">
            <div class="aspect-[4/3] bg-slate-950 overflow-hidden">
                <img src="{{ asset('images/speakers/' . $speaker['image']) }}"
                     alt="{{ $speaker['name'] }}"
                     data-zoomable
                     class="w-full h-full object-cover object-top cursor-zoom-in hover:scale-105 transition duration-300">
            </div>

            <div class="p-5 flex-1 flex flex-col">
                <h2 class="text-lg font-bold text-white">{{ $speaker['name'] }}</h2>
                <p class="text-xs font-medium text-sky-400 mb-3">{{ $speaker['role'] }}</p>
                <p class="text-sm text-slate-300 mb-4 flex-1">{{ $speaker['bio'] }}</p>

                <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                    <span>Активних воркшопів:</span>
                    <span class="px-2.5 py-1 rounded-full bg-sky-500/10 text-sky-400 font-semibold">
                        {{ $speaker['workshops_count'] }}
                    </span>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection