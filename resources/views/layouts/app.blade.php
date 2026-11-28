<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MED ROYALE CAR | كراء السيارات الفاخرة بالمغرب')</title>
    <meta name="description" content="@yield('meta_description', 'أفضل شركة لتأجير السيارات الفاخرة بالمغرب - الحسيمة، طنجة، الدار البيضاء')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { font-family: 'Tajawal', 'Cairo', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: #0A0A0C; color: #ffffff; overflow-x: hidden; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #F9E8B8, #E8C87A, #C9A24B); border-radius: 30px; }

        .gold {
            background: linear-gradient(135deg, #FFF3D1, #E8C87A, #C9A24B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gold-bg { background: linear-gradient(135deg, #FFF3D1, #E8C87A, #C9A24B); }

        /* --- Single Clean Navbar (No Double Layer on Scroll) --- */
        #header {
            background: rgba(10,10,12,.35);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border-bottom: 1px solid transparent;
            transition: background-color .3s ease, border-color .3s ease, box-shadow .3s ease, backdrop-filter .3s ease;
        }
        #header.scrolled,
        #header.menu-open {
            background: rgba(10,10,12,.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(232,200,122,.22);
            box-shadow: 0 10px 30px rgba(0,0,0,.5);
        }

        .nav-link { position: relative; transition: .3s; font-weight: 700; color: #fff; text-shadow: 0 2px 12px rgba(0,0,0,.9); }
        .nav-link:hover,
        .nav-link.active { color: #F9E8B8; }
        .nav-link::after { content: ''; position: absolute; bottom: -8px; right: 0; width: 0; height: 2px; background: #E8C87A; transition: .3s; }
        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }

        .btn-gold {
            background: linear-gradient(135deg, #FFF3D1, #E8C87A);
            color: #0A0A0C;
            font-weight: 800;
            transition: .3s;
            box-shadow: 0 8px 25px rgba(232,200,122,.35);
        }
        .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(232,200,122,.5); }

        /* Bouton Admin Dashboard */
        .btn-admin {
            background: linear-gradient(135deg, #FFF3D1, #E8C87A);
            color: #0A0A0C;
            font-weight: 900;
            transition: .3s;
            box-shadow: 0 8px 25px rgba(232,200,122,.35);
            border: 1px solid rgba(255,255,255,.30);
        }
        .btn-admin:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(232,200,122,.55); }
        .admin-badge {
            background: #0A0A0C;
            color: #E8C87A;
            font-size: 9px;
            font-weight: 900;
            padding: 3px 7px;
            border-radius: 99px;
            letter-spacing: 1px;
            border: 1px solid rgba(232,200,122,.50);
        }

        .btn-logout {
            background: rgba(24, 24, 27, 0.85);
            border: 1px solid rgba(248, 113, 113, 0.35);
            color: #fca5a5;
            font-weight: 800;
            transition: .25s;
        }
        .btn-logout:hover {
            background: rgba(127, 29, 29, 0.35);
            border-color: rgba(248, 113, 113, 0.65);
            color: #fee2e2;
        }

        #menuButton {
            background: rgba(10,10,12,.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(232,200,122,.40);
            color: #F9E8B8;
            box-shadow: 0 6px 18px rgba(0,0,0,.35);
        }
        #menuButton:active { transform: scale(.95); }

        #mobileMenu {
            background: rgba(10,10,12,.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(232,200,122,.16);
            box-shadow: 0 20px 40px rgba(0,0,0,.6);
        }
        .mobile-link { color: #fff; border-bottom: 1px solid rgba(255,255,255,.07); transition: .25s; }
        .mobile-link:hover, .mobile-link:active { color: #F9E8B8; background: rgba(232,200,122,.08); }
        .mobile-link:last-of-type { border-bottom: none; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .8s ease forwards; }
    </style>

    @stack('styles')
</head>
<body>

@php
    $u = auth()->user();
    $isAdmin = auth()->check() && (
        ($u->is_admin ?? false) == 1 ||
        ($u->role ?? '') === 'admin' ||
        ($u->email ?? '') === 'admin@medroyalecar.ma'
    );
@endphp

    <!-- Single Navbar - 85% -->
    <header id="header" class="fixed top-0 left-0 right-0 z-50">
        <div class="w-[85%] mx-auto">
            <div class="flex items-center justify-between h-[72px] sm:h-[76px]">

                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 gold-bg rounded-xl flex items-center justify-center text-[#0A0A0C] text-xl sm:text-2xl font-black shadow-lg shadow-amber-500/20">M</div>
                    <div class="leading-none min-w-0">
                        <span class="text-[17px] sm:text-[22px] lg:text-2xl font-black gold block truncate">{{ $settings?->company_name ?? 'MED ROYALE CAR' }}</span>
                        <span class="text-[9px] sm:text-[11px] tracking-[2px] sm:tracking-[3px] text-zinc-200/90 block mt-0.5">LUXURY CAR RENTAL • MOROCCO</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 xl:gap-8">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
                    <a href="{{ route('cars.index') }}" class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}">السيارات</a>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">من نحن</a>
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">تواصل معنا</a>

                    {{-- ===== ADMIN vs CLIENT - DESKTOP ===== --}}
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="btn-admin px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
                            <i class="fa-solid fa-gauge-high text-sm"></i>
                            لوحة التحكم
                            <span class="admin-badge">ADMIN</span>
                        </a>
                    @else
                        <a href="{{ route('cars.index') }}" class="btn-gold px-6 py-3 rounded-xl flex items-center gap-2">
                            احجز الآن <i class="fa-solid fa-arrow-left text-sm"></i>
                        </a>
                    @endif

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="btn-logout px-4 py-2.5 rounded-xl text-sm flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-right-from-bracket text-xs"></i>
                                <span>خروج</span>
                            </button>
                        </form>
                    @endauth
                </nav>

                <button id="menuButton" type="button" aria-label="القائمة"
                        class="lg:hidden w-11 h-11 shrink-0 rounded-xl flex items-center justify-center text-lg transition">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden">
            <div class="w-[85%] mx-auto py-4 flex flex-col text-[16px] font-bold">
                <a href="{{ route('home') }}" class="mobile-link py-3.5 px-3 rounded-lg flex justify-between items-center">
                    الرئيسية <i class="fa-solid fa-chevron-left text-xs text-[#E8C87A]"></i>
                </a>
                <a href="{{ route('cars.index') }}" class="mobile-link py-3.5 px-3 rounded-lg flex justify-between items-center">
                    السيارات <i class="fa-solid fa-chevron-left text-xs text-[#E8C87A]"></i>
                </a>
                <a href="{{ route('about') }}" class="mobile-link py-3.5 px-3 rounded-lg flex justify-between items-center">
                    من نحن <i class="fa-solid fa-chevron-left text-xs text-[#E8C87A]"></i>
                </a>
                <a href="{{ route('contact') }}" class="mobile-link py-3.5 px-3 rounded-lg flex justify-between items-center">
                    تواصل معنا <i class="fa-solid fa-chevron-left text-xs text-[#E8C87A]"></i>
                </a>

                {{-- ===== ADMIN vs CLIENT - MOBILE ===== --}}
                @if($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="btn-admin mt-4 py-3.5 rounded-xl text-center text-[16px] flex items-center justify-center gap-2">
                        <i class="fa-solid fa-gauge-high"></i> لوحة التحكم - ADMIN
                    </a>
                @else
                    <a href="{{ route('cars.index') }}" class="btn-gold mt-4 py-3.5 rounded-xl text-center text-[16px]">
                        احجز الآن
                    </a>
                @endif

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit"
                                class="btn-logout w-full py-3 rounded-xl text-[15px] flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>تسجيل الخروج</span>
                        </button>
                    </form>
                @endauth

                <p class="text-center text-[12px] text-zinc-400 font-medium mt-4">الحسيمة • طنجة • الدار البيضاء</p>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="min-h-screen fade-up">
        @yield('content')
    </main>

    <script>
        (function () {
            const header = document.getElementById('header');
            const button = document.getElementById('menuButton');
            const menu   = document.getElementById('mobileMenu');
            let isOpen   = false;

            function onScroll() {
                if (window.scrollY > 20) header.classList.add('scrolled');
                else header.classList.remove('scrolled');
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            if (button && menu) {
                button.addEventListener('click', () => {
                    isOpen = !isOpen;
                    menu.classList.toggle('hidden');
                    header.classList.toggle('menu-open', isOpen);
                    button.innerHTML = isOpen ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
                });

                menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
                    menu.classList.add('hidden');
                    header.classList.remove('menu-open');
                    isOpen = false;
                    button.innerHTML = '<i class="fa-solid fa-bars"></i>';
                }));
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>