<!DOCTYPE html>
<html lang="id">
<head>
    <x-head-assets :title="trim($__env->yieldContent('title', 'Training Library - CStation Learning'))" />
</head>
<body class="min-h-screen bg-[#F7F6F2] text-slate-900 flex antialiased"
      x-data="{
          sidebarOpen: false,
          sidebarCollapsed: localStorage.getItem('cstation_sidebar_collapsed') === '1',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('cstation_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
          }
      }">

    <x-portal-sidebar :continue-watching="$continueWatching ?? null" />

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden px-2.5 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold">☰</button>
                <div>
                    <h1 class="font-extrabold text-lg text-slate-900 leading-tight">@yield('page_title', 'Training Library')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Portal Belajar CStation Accounting</p>
                </div>
            </div>

            <form action="{{ route('programs.index') }}" method="GET" class="hidden md:flex items-center bg-slate-100/90 focus-within:bg-white focus-within:ring-2 focus-within:ring-[#F96B27]/30 rounded-full px-4 py-2 w-72 transition">
                <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="q" placeholder="Cari materi akuntansi..." class="bg-transparent text-xs w-full focus:outline-none text-slate-700" />
            </form>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-[11px] text-slate-400 font-medium">Selamat datang,</div>
                    <div class="text-sm font-extrabold text-slate-900 leading-tight">{{ auth()->user()->name }}</div>
                </div>
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-100 to-purple-100 text-[#F96B27] font-extrabold flex items-center justify-center text-sm ring-2 ring-orange-200/60">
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
