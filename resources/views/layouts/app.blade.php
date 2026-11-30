<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ContainerLab — Воркшопи з контейнерних технологій')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col selection:bg-sky-500 selection:text-slate-950">

    {{-- Навігація --}}
    <nav class="sticky top-0 z-50 bg-slate-900/80 backdrop-blur-md border-b border-slate-800/80">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex items-center justify-between">
            {{-- Логотип --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-400 to-indigo-500 flex items-center justify-center text-slate-950 font-black text-sm shadow-lg shadow-sky-500/20">
                    CL
                </div>
                <span class="text-xl font-bold tracking-tight text-white group-hover:text-sky-400 transition">
                    Container<span class="text-sky-400">Lab</span>
                </span>
            </a>

            {{-- Десктопне меню --}}
            <div class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home', 'items.*') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                    Каталог
                </a>
                <a href="{{ route('pages.schedule') }}"
                   class="{{ request()->routeIs('pages.schedule') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                    Розклад
                </a>
                <a href="{{ route('pages.speakers') }}"
                   class="{{ request()->routeIs('pages.speakers') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                    Спікери
                </a>
                <a href="{{ route('pages.about') }}"
                   class="{{ request()->routeIs('pages.about') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                    Про нас
                </a>
                <a href="{{ route('pages.contacts') }}"
                   class="{{ request()->routeIs('pages.contacts') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                    Контакти
                </a>
            </div>

            {{-- Права частина (десктоп) --}}
            <div class="hidden md:flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('applications.index') }}"
                       class="{{ request()->routeIs('applications.*') ? 'text-sky-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition">
                        Мої заявки
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="/admin/items" class="px-2.5 py-1 rounded-md bg-amber-500/10 border border-amber-500/30 text-amber-400 hover:bg-amber-500/20 font-medium transition">
                            Адмін
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 transition">
                            Вийти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white transition">Увійти</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold shadow-lg shadow-sky-500/20 transition">
                        Реєстрація
                    </a>
                @endauth
            </div>

            {{-- Кнопка бургер-меню --}}
            <button id="burger-btn" type="button" aria-label="Відкрити меню"
                    class="md:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition">
                <svg id="burger-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="burger-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Випадаюче мобільне бургер-меню --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-800 bg-slate-900/95 backdrop-blur-md">
            <div class="px-4 py-4 space-y-2 text-sm">
                <a href="{{ route('home') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('home', 'items.*') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Каталог воркшопів
                </a>
                <a href="{{ route('pages.schedule') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pages.schedule') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Розклад занять
                </a>
                <a href="{{ route('pages.speakers') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pages.speakers') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Спікери
                </a>
                <a href="{{ route('pages.about') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pages.about') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Про нас
                </a>
                <a href="{{ route('pages.contacts') }}"
                   class="block px-3 py-2 rounded-lg {{ request()->routeIs('pages.contacts') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                    Контакти
                </a>

                <div class="pt-3 mt-3 border-t border-slate-800 space-y-2">
                    @auth
                        <div class="px-3 py-1 text-xs text-slate-500">Акаунт: {{ auth()->user()->name }}</div>
                        <a href="{{ route('applications.index') }}" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                            Мої заявки
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="/admin/items" class="block px-3 py-2 rounded-lg text-amber-400 hover:bg-slate-800 font-medium">
                                Адмін-панель
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-400 hover:bg-slate-800">
                                Вийти
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                            Увійти
                        </a>
                        <a href="{{ route('register') }}" class="block text-center px-3 py-2 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold">
                            Реєстрація
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Основний контент --}}
    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Футер --}}
    <footer class="border-t border-slate-800/80 bg-slate-900/40 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <span class="text-lg font-bold text-white">Container<span class="text-sky-400">Lab</span></span>
                <p class="text-slate-400 mt-2 text-xs leading-relaxed">
                    Платформа практичних воркшопів та інтенсивів із Docker, Kubernetes, CI/CD та безпеки контейнерної інфраструктури.
                </p>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-3">Навігація</h3>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-sky-400 transition">Каталог воркшопів</a></li>
                    <li><a href="{{ route('pages.schedule') }}" class="hover:text-sky-400 transition">Розклад занять</a></li>
                    <li><a href="{{ route('pages.speakers') }}" class="hover:text-sky-400 transition">Наші спікери</a></li>
                    <li><a href="{{ route('pages.about') }}" class="hover:text-sky-400 transition">Про платформу</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-3">Контакти</h3>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li>м. Київ, вул. Політехнічна, 14</li>
                    <li>info@containerlab.test</li>
                    <li><a href="{{ route('pages.contacts') }}" class="text-sky-400 hover:underline">Сторінка контактів &rarr;</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800/60 py-4 text-center text-xs text-slate-500">
            ContainerLab {{ date('Y') }} — Усі права захищено
        </div>
    </footer>

    {{-- Скрипт роботи бургер-меню --}}
    <script>
        const burgerBtn = document.getElementById('burger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('burger-icon-open');
        const iconClose = document.getElementById('burger-icon-close');

        if (burgerBtn) {
            burgerBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden');
                iconClose.classList.toggle('hidden');
            });
        }
    </script>
    {{-- Модальне вікно для збільшення фото спікерів --}}
    <div id="photo-modal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-300">
        <div id="photo-modal-content"
             class="relative max-w-md w-full bg-slate-900 border border-slate-700/80 rounded-2xl p-3 shadow-2xl transform scale-90 transition-transform duration-300">
            <button id="photo-modal-close" type="button" aria-label="Закрити"
                    class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-slate-800 hover:bg-sky-500 text-slate-200 hover:text-slate-950 border border-slate-700 flex items-center justify-center shadow-lg transition">
                ✕
            </button>

            <img id="photo-modal-img" src="" alt=""
                 class="w-full max-h-[75vh] object-cover rounded-xl">

            <div class="pt-3 pb-1 text-center">
                <p id="photo-modal-name" class="text-white font-semibold text-base"></p>
                <p class="text-xs text-sky-400">Спікер ContainerLab</p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('photo-modal');
            const modalContent = document.getElementById('photo-modal-content');
            const modalImg = document.getElementById('photo-modal-img');
            const modalName = document.getElementById('photo-modal-name');
            const closeBtn = document.getElementById('photo-modal-close');

            function openModal(src, name) {
                modalImg.src = src;
                modalImg.alt = name;
                modalName.textContent = name;

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    modalContent.classList.remove('scale-90');
                    modalContent.classList.add('scale-100');
                });
            }

            function closeModal() {
                modal.classList.add('opacity-0');
                modalContent.classList.remove('scale-100');
                modalContent.classList.add('scale-90');

                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 300);
            }

            // Автоматично підключаємо до всіх фото спікерів на сайті
            document.querySelectorAll('img[src*="images/speakers"]').forEach((img) => {
                img.classList.add('cursor-zoom-in', 'hover:scale-110', 'hover:ring-2', 'hover:ring-sky-400', 'transition', 'duration-200');
                img.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    openModal(img.src, img.alt || 'Спікер');
                });
            });

            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>
</body>
</html>