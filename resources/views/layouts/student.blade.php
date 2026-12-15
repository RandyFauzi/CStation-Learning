<!DOCTYPE html>
<html lang="id">
<head>
    <x-head-assets :title="trim($__env->yieldContent('title', 'CStation Learning'))" />
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#201D29] flex antialiased"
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
        <!-- Mobile Top Bar -->
        <header class="lg:hidden sticky top-0 z-30 h-14 bg-white/90 backdrop-blur border-b border-[#EAE6F3] px-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="p-2 rounded-xl border border-[#EAE6F3] text-sm font-bold">☰</button>
                <span class="font-extrabold text-sm text-[#201D29]">@yield('page_title', 'CStation')</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#F0E6FC] text-[#6B3FA0] text-xs font-bold">Logout</button>
            </form>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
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
