<!DOCTYPE html>
<html lang="id">
<head>
    <x-head-assets :title="trim($__env->yieldContent('title', 'CStation Learning - Les Akuntansi, Pajak & Excel'))" />
</head>
<body class="min-h-screen flex flex-col bg-[#FAF8F5] text-[#201D29] antialiased">
    <header class="sticky top-0 z-40 bg-[#FAF8F5]/90 backdrop-blur-md border-b border-[#EAE6F3]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <x-brand-logo tag="Learning" />

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('programs.index') }}" class="hover:text-[#9561D9] transition">Program</a>
                <a href="{{ route('schedule.public') }}" class="hover:text-[#9561D9] transition">Jadwal Les</a>
                <a href="{{ route('home') }}#membership" class="hover:text-[#9561D9] transition">Membership</a>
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
                    <a href="{{ $portalUrl }}" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-sm font-bold transition">
                        Buka Portal
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl border border-[#EAE6F3] hover:border-red-200 hover:bg-red-50 text-xs font-bold text-slate-600 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-[#9561D9] px-3 py-2">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-sm font-bold transition">
                        Daftar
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

    <footer class="relative overflow-hidden bg-[#FFD45A] mt-20 pt-14 pb-12 border-t border-yellow-300/60">
        <div class="pointer-events-none absolute -bottom-10 -left-10 w-48 h-48 rounded-full bg-[#F0E6FC] opacity-80"></div>
        <div class="pointer-events-none absolute -bottom-12 right-12 w-64 h-36 rounded-t-full bg-[#9561D9] opacity-90"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="font-extrabold text-2xl text-[#201D29]">CStation Learning</div>
                <p class="text-sm font-medium text-[#201D29]/80 mt-1">
                    CStation Accounting · Platform Belajar Akuntansi, Perpajakan &amp; Excel
                </p>
            </div>
            <div class="flex flex-wrap gap-6 text-sm font-bold text-[#201D29]">
                <a href="{{ route('programs.index') }}" class="hover:underline">Program</a>
                <a href="{{ route('schedule.public') }}" class="hover:underline">Jadwal Tersedia</a>
                <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
            </div>
        </div>
    </footer>
</body>
</html>
