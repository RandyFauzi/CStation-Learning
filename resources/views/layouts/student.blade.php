<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Library - CStation Learning')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F7F6F2] text-slate-900 flex antialiased" x-data="{ sidebarOpen: false }">
    <!-- Mobile backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/30 z-40 lg:hidden"></div>

    <!-- Left Sidebar (Training Library Reference) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between p-4 transition-transform duration-200">
        <div class="space-y-6">
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold">C</div>
                    <span class="font-extrabold text-base tracking-tight">CStation LMS</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1 text-slate-500 text-sm font-bold">✕</button>
            </div>

            <nav class="space-y-1 text-sm font-semibold">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.dashboard') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('student.library') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.library') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    <span>Library Program</span>
                </a>
                <a href="{{ route('student.bookmarks') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.bookmarks') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                    <span>Bookmarks</span>
                </a>
                <a href="{{ route('student.downloads') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.downloads') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Downloads</span>
                </a>
                <a href="{{ route('student.assessments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.assessments') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <span>Tugas & Bank Soal</span>
                </a>
                <a href="{{ route('student.memberships') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.memberships') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    <span>Membership</span>
                </a>

                @if(in_array(auth()->user()->role, ['tutor', 'admin']))
                    <div class="pt-3 mt-3 border-t border-slate-100">
                        <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('tutor.*') ? 'bg-indigo-50 text-indigo-700' : 'text-indigo-600 hover:bg-indigo-50' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Panel Tutor</span>
                        </a>
                @endif

                @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.*') ? 'bg-emerald-50 text-emerald-800' : 'text-emerald-700 hover:bg-emerald-50' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>Panel Admin</span>
                        </a>
                    </div>
                @endif
            </nav>

            @isset($continueWatching)
                @if($continueWatching && $continueWatching->lesson)
                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5 space-y-2.5">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Continue Watching</div>
                        <div class="text-sm font-bold text-slate-900 line-clamp-2">{{ $continueWatching->lesson->title }}</div>
                        <div class="text-xs text-slate-500">{{ $continueWatching->progress_percent }}% selesai</div>
                        <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#F96B27] h-full rounded-full" style="width: {{ $continueWatching->progress_percent }}%"></div>
                        </div>
                        <a href="{{ route('student.learn', [$continueWatching->lesson->module->course->program->slug, $continueWatching->lesson->slug]) }}"
                           class="w-full block text-center py-2 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition">
                            ▶ Resume
                        </a>
                    </div>
                @endif
            @endisset
        </div>

        <div class="space-y-3 pt-4 border-t border-slate-100">
            <div class="bg-orange-50/70 border border-orange-100 rounded-2xl p-3.5">
                <div class="text-xs font-bold text-slate-800">Butuh Bantuan?</div>
                <p class="text-xs text-slate-600 mt-1">Cek jadwal les atau hubungi admin CStation.</p>
                <a href="{{ route('schedule.public') }}" class="mt-2.5 block text-center py-1.5 rounded-lg bg-white border border-orange-200 text-xs font-bold text-slate-800 hover:bg-orange-100/50 transition">
                    Lihat Jadwal & Kontak
                </a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white/80 backdrop-blur border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden px-2.5 py-1.5 rounded-lg border border-slate-200 text-sm font-bold">☰</button>
                <div>
                    <h1 class="font-extrabold text-lg text-slate-900 leading-tight">@yield('page_title', 'Training Library')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Portal Belajar CStation Accounting</p>
                </div>
            </div>

            <form action="{{ route('programs.index') }}" method="GET" class="hidden md:flex items-center bg-slate-100 rounded-full px-3.5 py-2 w-72">
                <input type="text" name="q" placeholder="Cari materi akuntansi..." class="bg-transparent text-xs w-full focus:outline-none text-slate-700" />
            </form>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-xs text-slate-500">Selamat datang,</div>
                    <div class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-orange-100 text-[#F96B27] font-extrabold flex items-center justify-center text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 hover:border-red-200 hover:bg-red-50 text-xs font-bold text-slate-600 hover:text-red-600 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
