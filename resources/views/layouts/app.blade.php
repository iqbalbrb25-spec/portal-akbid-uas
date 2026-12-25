<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Resmi Akademi Kebidanan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] antialiased min-h-screen flex flex-col">
    {{-- Navbar --}}
    <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-[#0D9488] text-white flex items-center justify-center font-extrabold text-sm shadow-sm">
                        AK
                    </div>
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-bold text-[#0F172A]">Akademi Kebidanan</span>
                        <span class="block text-[11px] text-slate-500">Portal Resmi Institusi</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Beranda</a>
                    <a href="{{ route('programs.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('programs.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Program Studi</a>
                    <a href="{{ route('facilities.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('facilities.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Fasilitas</a>
                    <a href="{{ route('news.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('news.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('announcements.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Pengumuman</a>
                    <a href="{{ route('community-services.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('community-services.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-600 hover:text-[#0D9488] hover:bg-slate-50' }}">Pengabdian Masyarakat</a>
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition shadow-sm">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition shadow-sm">
                            Login Admin
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-[#0D9488] hover:bg-slate-100 focus:outline-none" aria-label="Toggle menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenuOpen" x-transition x-cloak class="lg:hidden border-t border-slate-200 bg-white">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('programs.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('programs.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Program Studi</a>
                <a href="{{ route('facilities.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('facilities.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Fasilitas</a>
                <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('news.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
                <a href="{{ route('announcements.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('announcements.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Pengumuman</a>
                <a href="{{ route('community-services.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('community-services.*') ? 'text-[#0D9488] bg-teal-50' : 'text-slate-700 hover:bg-slate-50' }}">Pengabdian Masyarakat</a>
                <div class="pt-2 border-t border-slate-100">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0F172A] text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-[#0D9488] text-white flex items-center justify-center font-extrabold text-sm">
                            AK
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-base">Akademi Kebidanan</h3>
                            <p class="text-xs text-slate-400">Pendidikan Tinggi Kesehatan Ibu &amp; Anak</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Mencetak tenaga bidan yang profesional, humanis, beretika, dan berdedikasi tinggi dalam pengabdian kepada masyarakat.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-teal-400 transition">Beranda</a></li>
                        <li><a href="{{ route('programs.index') }}" class="hover:text-teal-400 transition">Program Studi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-teal-400 transition">Fasilitas Kampus</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-teal-400 transition">Berita Kampus</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-teal-400 transition">Pengumuman</a></li>
                        <li><a href="{{ route('community-services.index') }}" class="hover:text-teal-400 transition">Pengabdian Masyarakat</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Kontak Kampus</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>Jl. Kesehatan Ibu &amp; Anak No. 12, Indonesia</li>
                        <li>Telepon: (0511) 123-4567</li>
                        <li>Email: info@akbid.ac.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Akademi Kebidanan. Hak Cipta Dilindungi.</p>
                <p>Portal Resmi Institusi</p>
            </div>
        </div>
    </footer>
</body>
</html>
