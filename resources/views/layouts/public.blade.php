<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CStation Learning - Les Akuntansi, Pajak & Excel')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FBF9F5] text-slate-900 antialiased">
    <header class="sticky top-0 z-40 bg-[#FBF9F5]/90 backdrop-blur-md border-b border-orange-100/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-2xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold shadow-sm group-hover:scale-105 transition">
                    C
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-slate-900">CStation</span>
                    <span class="ml-1 text-xs font-bold text-[#F96B27] uppercase tracking-wider">Learning</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('programs.index') }}" class="hover:text-[#F96B27] transition">Program</a>
                <a href="{{ route('schedule.public') }}" class="hover:text-[#F96B27] transition">Jadwal Les (WITA)</a>
                <a href="{{ route('home') }}#membership" class="hover:text-[#F96B27] transition">Membership</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    @php
                        $portalUrl = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'tutor' => route('tutor.dashboard'),
                            default => route('student.dashboard'),
                        };
                    @endphp
                    <a href="{{ $portalUrl }}" class="px-4 py-2 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold shadow-sm transition">
                        Buka Portal
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-full border border-slate-200 hover:border-red-200 hover:bg-red-50 text-xs font-bold text-slate-600 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-[#F96B27] px-3 py-2">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold shadow-sm transition">
                        Daftar Student
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="relative overflow-hidden bg-[#FFD93D] mt-20 pt-14 pb-12 border-t border-yellow-300">
        <div class="pointer-events-none absolute -bottom-10 -left-10 w-48 h-48 rounded-full bg-[#F472B6] opacity-80"></div>
        <div class="pointer-events-none absolute -bottom-12 right-12 w-64 h-36 rounded-t-full bg-[#8B5CF6] opacity-85"></div>
        <div class="pointer-events-none absolute top-6 right-1/4 w-6 h-6 rounded-full bg-[#F96B27]"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="font-extrabold text-2xl text-slate-900">CStation Learning</div>
                <p class="text-sm font-medium text-slate-800 mt-1">
                    CStation Accounting · Your Accounting Specialist (Zona Waktu: WITA / Asia/Makassar)
                </p>
            </div>
            <div class="flex flex-wrap gap-6 text-sm font-bold text-slate-900">
                <a href="{{ route('programs.index') }}" class="hover:underline">Program</a>
                <a href="{{ route('schedule.public') }}" class="hover:underline">Jadwal Tersedia</a>
                <a href="{{ route('login') }}" class="hover:underline">Portal Murid</a>
                <a href="{{ route('register') }}" class="hover:underline">Registrasi</a>
            </div>
        </div>
    </footer>
</body>
</html>
