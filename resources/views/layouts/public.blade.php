<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM ORMAWA KM Universitas Adzkia')</title>
    <meta name="description" content="@yield('description', 'Portal informasi SIM ORMAWA KM Universitas Adzkia untuk profil ORMAWA, berita, kalender, aspirasi, arsip, dan galeri.')">
    <link rel="icon" href="{{ asset('assets/brand/km-adzkia/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/brand/km-adzkia/icon-16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/brand/km-adzkia/icon-32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/brand/km-adzkia/icon-180.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#002b5b">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-soft text-slate-800 antialiased">
    <div class="hidden bg-navy text-white lg:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-2 text-xs">
            <p>Portal Informasi SIM ORMAWA KM Universitas Adzkia</p>
            <div class="flex items-center gap-5 text-slate-300">
                <span>simormawa@adzkia.ac.id</span>
                <span>Padang, Sumatera Barat</span>
            </div>
        </div>
    </div>

    <header class="glass-nav sticky top-0 z-50 border-b border-white/70">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 lg:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <img src="{{ asset('assets/brand/km-adzkia/logo-emblem.png') }}" alt="Logo KM Universitas Adzkia" class="h-11 w-11 rounded-2xl object-contain shadow-glow lg:hidden">
                <img src="{{ asset('assets/brand/km-adzkia/logo-horizontal-transparent.png') }}" alt="Logo KM Universitas Adzkia" class="hidden h-11 w-auto max-w-[190px] object-contain lg:block">
                <span class="lg:hidden">
                    <span class="block text-sm font-black leading-tight text-navy sm:text-base">SIM ORMAWA</span>
                    <span class="block text-xs font-medium text-slate-500">KM Universitas Adzkia</span>
                </span>
            </a>

            @php
                $menus = [
                    ['label' => 'Beranda', 'route' => 'beranda'],
                    ['label' => 'Profil KM', 'route' => 'profil'],
                    ['label' => 'ORMAWA', 'route' => 'ormawa'],
                    ['label' => 'Berita', 'route' => 'berita'],
                    ['label' => 'Kalender', 'route' => 'kalender'],
                    ['label' => 'Aspirasi', 'route' => 'aspirasi'],
                    ['label' => 'Arsip', 'route' => 'arsip'],
                    ['label' => 'Galeri', 'route' => 'galeri'],
                    ['label' => 'Kontak', 'route' => 'kontak'],
                ];
            @endphp

            <div class="hidden items-center gap-1 lg:flex">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}" @class([
                        'rounded-full px-4 py-2 text-sm font-semibold transition',
                        'bg-primary-50 text-primary-700' => request()->routeIs($menu['route']) || request()->routeIs($menu['route'] . '.*'),
                        'text-slate-600 hover:bg-primary-50 hover:text-primary-700' => ! (request()->routeIs($menu['route']) || request()->routeIs($menu['route'] . '.*')),
                    ])>{{ $menu['label'] }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="/admin" class="rounded-full border border-primary-200 px-4 py-2 text-sm font-bold text-primary-700 transition hover:bg-primary-50">Login Admin</a>
            </div>

            <button id="mobile-menu-button" class="rounded-xl border border-slate-200 bg-white p-2 lg:hidden" type="button" aria-label="Buka menu">
                <svg class="h-6 w-6 text-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-4 py-3 lg:hidden">
            <div class="grid gap-2">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}" @class([
                        'rounded-xl px-4 py-3 text-sm font-bold',
                        'bg-primary-50 text-primary-700' => request()->routeIs($menu['route']) || request()->routeIs($menu['route'] . '.*'),
                        'text-slate-700 hover:bg-primary-50' => ! (request()->routeIs($menu['route']) || request()->routeIs($menu['route'] . '.*')),
                    ])>{{ $menu['label'] }}</a>
                @endforeach
                <a href="/admin" class="rounded-xl bg-[#0069d9] px-4 py-3 text-center text-sm font-black text-white">Login Admin</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <section class="bg-navy px-4 py-14 text-white lg:px-6" id="admin">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-soft md:flex-row md:items-center md:justify-between md:p-8">
            <div>
                <p class="text-sm font-black uppercase tracking-wider text-primary-100">Dashboard Internal</p>
                <h2 class="mt-2 text-3xl font-black">Kelola administrasi ORMAWA melalui dashboard internal.</h2>
                <p class="mt-3 max-w-2xl leading-7 text-slate-300">Akses ini digunakan oleh pengelola ORMAWA, BEM, MPM, dan Kemahasiswaan untuk mengelola proposal, RAB, LPJ, laporan kegiatan, dan dokumen organisasi.</p>
            </div>
            <a href="/admin" class="w-full rounded-2xl bg-[#0069d9] px-6 py-4 text-center font-black text-white shadow-glow transition hover:bg-primary-700 md:w-auto">Masuk Dashboard</a>
        </div>
    </section>

    <footer class="bg-white px-4 py-12 lg:px-6">
        <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-4">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/brand/km-adzkia/logo-emblem.png') }}" alt="Logo KM Universitas Adzkia" class="h-12 w-12 rounded-2xl object-contain">
                    <div>
                        <p class="font-black text-navy">KM Universitas Adzkia</p>
                        <p class="text-xs text-slate-500">SIM ORMAWA</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-7 text-slate-600">Keluarga Mahasiswa Universitas Adzkia menjadi wadah koordinasi, aspirasi, dan pengembangan organisasi kemahasiswaan di lingkungan Universitas Adzkia.</p>
            </div>
            <div>
                <h3 class="font-black text-navy">Menu</h3>
                <div class="mt-4 grid gap-2 text-sm text-slate-600">
                    <a href="{{ route('profil') }}">Profil KM</a>
                    <a href="{{ route('ormawa') }}">Data ORMAWA</a>
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('kalender') }}">Kalender</a>
                </div>
            </div>
            <div>
                <h3 class="font-black text-navy">Layanan</h3>
                <div class="mt-4 grid gap-2 text-sm text-slate-600">
                    <a href="{{ route('aspirasi') }}">Aspirasi Mahasiswa</a>
                    <a href="{{ route('arsip') }}">Arsip Dokumen</a>
                    <a href="{{ route('galeri') }}">Galeri Kegiatan</a>
                    <a href="/admin">Login Admin</a>
                </div>
            </div>
            <div>
                <h3 class="font-black text-navy">Info</h3>
                <div class="mt-4 grid gap-2 text-sm text-slate-600">
                    <span>simormawa@adzkia.ac.id</span>
                    <span>Padang, Sumatera Barat</span>
                    <span>Senin-Jumat, 08.00-16.00 WIB</span>
                    <span>@simormawa_adzkia</span>
                </div>
            </div>
        </div>
        <div class="mx-auto mt-10 max-w-7xl border-t border-slate-100 pt-6 text-sm text-slate-500">
            &copy; {{ date('Y') }} SIM ORMAWA KM Universitas Adzkia. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
