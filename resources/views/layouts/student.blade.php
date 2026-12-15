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
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('student.library') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.library') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>Library Program</span>
                </a>
                <a href="{{ route('student.bookmarks') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.bookmarks') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>Bookmarks</span>
                </a>
                <a href="{{ route('student.downloads') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.downloads') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>Downloads</span>
                </a>
                <a href="{{ route('student.assessments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.assessments') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>Tugas & Bank Soal</span>
                </a>
                <a href="{{ route('student.memberships') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('student.memberships') ? 'bg-orange-50 text-[#F96B27]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>Membership</span>
                </a>

                @if(in_array(auth()->user()->role, ['tutor', 'admin']))
                    <a href="{{ route('tutor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-indigo-600 hover:bg-indigo-50 transition mt-3">
                        <span>Panel Tutor</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-700 hover:bg-emerald-50 transition">
                        <span>Panel Admin</span>
                    </a>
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
                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-red-600 hover:bg-red-50 transition">
                    Keluar ({{ auth()->user()->name }})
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
