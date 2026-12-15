@props(['continueWatching' => null])

@php
    $sections = $portalNavigation ?? [];

    $icons = [
        'dashboard' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'library' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
        'bookmark' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'assessment' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        'membership' => '<rect x="1" y="4" width="22" height="16" rx="2.5"/><line x1="1" y1="10" x2="23" y2="10"/>',
        'tutor' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'admin' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    ];
@endphp

<!-- Mobile Backdrop -->
<div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-[#201D29]/35 backdrop-blur-xs z-40 lg:hidden"></div>

<!-- Sidebar (240px Desktop) -->
<aside
    :class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        sidebarCollapsed ? 'lg:w-20' : 'lg:w-60'
    ]"
    class="fixed lg:sticky lg:top-0 lg:h-[100dvh] inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#EAE6F3] flex flex-col justify-between p-4 transition-all duration-300 ease-out overflow-y-auto">

    <div class="space-y-5">
        <!-- Brand Header + Collapse Toggle -->
        <div class="flex items-center justify-between px-1.5 pt-0.5">
            <div x-show="!sidebarCollapsed" x-transition.opacity>
                <x-brand-logo size="sm" />
            </div>
            <a x-show="sidebarCollapsed" x-cloak href="{{ route('home') }}" class="mx-auto">
                <img src="{{ asset('images/logo.webp') }}" alt="CStation" class="w-8 h-8 object-contain" />
            </a>

            <button type="button" @click="toggleCollapse()"
                class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-[#9561D9] hover:bg-[#F0E6FC] transition"
                :title="sidebarCollapsed ? 'Perluas Sidebar' : 'Kecilkan Sidebar'">
                <svg :class="sidebarCollapsed ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>

            <button type="button" @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-xl bg-[#FAF8F5] text-slate-500 hover:text-[#201D29] flex items-center justify-center text-sm font-bold">
                ✕
            </button>
        </div>

        <!-- Dynamic Navigation Sections -->
        <nav class="space-y-4">
            @foreach($sections as $section)
                <div>
                    <div x-show="!sidebarCollapsed" class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                        {{ $section['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach($section['items'] as $item)
                            <a href="{{ route($item['route']) }}"
                               :title="sidebarCollapsed ? '{{ $item['label'] }}' : ''"
                               class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all duration-150 {{ $item['active'] ? 'bg-[#F0E6FC] text-[#6B3FA0] font-bold' : 'text-slate-600 hover:bg-[#FAF8F5] hover:text-[#201D29]' }}">
                                <div class="flex items-center gap-3 min-w-0" :class="sidebarCollapsed ? 'mx-auto' : ''">
                                    <svg class="w-[18px] h-[18px] shrink-0 {{ $item['active'] ? 'text-[#9561D9]' : 'text-slate-400 group-hover:text-[#9561D9]' }} transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        {!! $icons[$item['icon']] ?? '' !!}
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                                </div>

                                @if(!empty($item['badge']))
                                    <span x-show="!sidebarCollapsed"
                                          class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#FFD45A] text-[#201D29]">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
    </div>

    <!-- Bottom Ready-to-Learn Lavender Card + User Profile -->
    <div class="space-y-3 pt-4">
        <div x-show="!sidebarCollapsed" class="bg-[#F0E6FC] rounded-2xl p-4 text-center">
            <img src="{{ asset('images/3d-assets/webp/mascot-reading.webp') }}"
                 alt="CStation Learner"
                 class="w-20 h-20 object-contain mx-auto -mt-1 drop-shadow-sm" />
            <div class="text-xs font-extrabold text-[#201D29] mt-1.5">Siap belajar?</div>
            <a href="{{ route('student.library') }}"
               class="mt-2.5 block w-full py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                Mulai Belajar &rarr;
            </a>
        </div>

        <div class="pt-2 border-t border-[#EAE6F3] flex items-center justify-between gap-2">
            <div x-show="!sidebarCollapsed" class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-[#F0E6FC] text-[#9561D9] font-extrabold text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold text-[#201D29] truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] font-medium text-slate-400 capitalize">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" :class="sidebarCollapsed ? 'mx-auto' : ''">
                @csrf
                <button type="submit" title="Keluar"
                    class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
