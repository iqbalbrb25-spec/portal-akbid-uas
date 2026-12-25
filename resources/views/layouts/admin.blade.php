<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') — Portal Akademi Kebidanan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 lg:translate-x-0 lg:static">
            <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-200 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-[#0D9488] text-white font-extrabold text-xs flex items-center justify-center">AK</div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold text-[#0F172A]">Admin Akbid</span>
                    <span class="block text-[11px] text-slate-500 capitalize">Role: {{ auth()->user()->role }}</span>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                    Dashboard
                </a>

                <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Konten Publik</p>
                <a href="{{ route('admin.community-services.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.community-services.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                    Pengabdian Masyarakat
                </a>
                <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.news.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                    Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.announcements.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                    Pengumuman
                </a>

                @if (auth()->user()->isAdmin())
                    <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Khusus Admin</p>
                    <a href="{{ route('admin.programs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.programs.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                        Program Studi
                    </a>
                    <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.facilities.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                        Fasilitas
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-50 text-[#0D9488]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}">
                        Manajemen Pengguna
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-200 space-y-2">
                <a href="{{ route('home') }}" target="_blank" class="block w-full text-center px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Lihat Website &rarr;
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#0F172A]">@yield('header', 'Dashboard Admin')</h1>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-[#0F172A]">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 font-medium">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
