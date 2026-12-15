@props(['continueWatching' => null])

@php
    $sections = $portalNavigation ?? [];

    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'library' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'bookmark' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'assessment' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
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
     class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden"></div>

<!-- Branded Sidebar -->
<aside
    :class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        sidebarCollapsed ? 'lg:w-20' : 'lg:w-68'
    ]"
    class="fixed lg:sticky lg:top-0 lg:h-[100dvh] inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#FFF9F3] via-white to-[#FAF7FF] border-r border-orange-100/90 shadow-xl shadow-orange-950/5 lg:shadow-none flex flex-col justify-between p-4 transition-all duration-300 ease-out overflow-y-auto">

    <div class="space-y-5">
        <!-- Brand Header + Collapse Toggle -->
        <div class="flex items-center justify-between px-1.5 pt-0.5">
            <div x-show="!sidebarCollapsed" x-transition.opacity>
                <x-brand-logo tag="LMS" size="sm" />
            </div>
            <a x-show="sidebarCollapsed" x-cloak href="{{ route('home') }}" class="mx-auto">
                <img src="{{ asset('images/logo.webp') }}" alt="CStation" class="w-8 h-8 object-contain" />
            </a>

            <!-- Desktop Collapse Button -->
            <button type="button" @click="toggleCollapse()"
                class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-[#F96B27] hover:bg-orange-50 transition"
                :title="sidebarCollapsed ? 'Perluas Sidebar' : 'Kecilkan Sidebar'">
                <svg :class="sidebarCollapsed ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>

            <!-- Mobile Close Button -->
            <button type="button" @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-xl bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold">
                ✕
            </button>
        </div>

        <!-- Role Pill -->
        <div x-show="!sidebarCollapsed" class="px-3 py-2 rounded-2xl bg-white/90 border border-orange-100/80 shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-[#F96B27] to-[#8B5CF6] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#F96B27]">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <span class="w-2 h-2 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20 shrink-0" title="Online"></span>
        </div>

        <!-- Dynamic Navigation Sections (from SharePortalNavigation Middleware) -->
        <nav class="space-y-4">
            @foreach($sections as $section)
                <div>
                    <div x-show="!sidebarCollapsed" class="px-3 mb-1.5 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                        {{ $section['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach($section['items'] as $item)
                            @php
                                $accent = $item['accent'] ?? 'orange';
                                $activeClasses = match ($accent) {
                                    'indigo' => 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-500/20',
                                    'emerald' => 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md shadow-emerald-500/20',
                                    default => 'bg-gradient-to-r from-[#F96B27] to-[#FF8A4C] text-white shadow-md shadow-orange-500/25',
                                };
                                $hoverClasses = match ($accent) {
                                    'indigo' => 'text-slate-600 hover:bg-indigo-50/80 hover:text-indigo-700',
                                    'emerald' => 'text-slate-600 hover:bg-emerald-50/80 hover:text-emerald-700',
                                    default => 'text-slate-600 hover:bg-orange-50/90 hover:text-[#F96B27]',
                                };
                            @endphp
                            <a href="{{ route($item['route']) }}"
                               :title="sidebarCollapsed ? '{{ $item['label'] }}' : ''"
                               class="group flex items-center justify-between px-3 py-2.5 rounded-2xl text-[13px] font-bold transition-all duration-200 {{ $item['active'] ? $activeClasses : $hoverClasses . ' hover:translate-x-0.5' }}">
                                <div class="flex items-center gap-3 min-w-0" :class="sidebarCollapsed ? 'mx-auto' : ''">
                                    <svg class="w-[18px] h-[18px] shrink-0 transition-transform duration-200 group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        {!! $icons[$item['icon']] ?? '' !!}
                                    </svg>
                                    <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                                </div>

                                @if(!empty($item['badge']))
                                    <span x-show="!sidebarCollapsed"
                                          class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $item['active'] ? 'bg-white/25 text-white' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <!-- Continue Watching Widget -->
        @if($continueWatching && $continueWatching->lesson)
            <div x-show="!sidebarCollapsed" class="bg-white rounded-2xl p-3.5 border border-orange-100 shadow-xs space-y-2">
                <div class="flex items-center justify-between text-[10px] font-extrabold uppercase tracking-wider text-[#F96B27]">
                    <span>Lanjut Belajar</span>
                    <span>{{ $continueWatching->progress_percent }}%</span>
                </div>
                <div class="text-xs font-extrabold text-slate-900 line-clamp-2 leading-snug">
                    {{ $continueWatching->lesson->title }}
                </div>
                <div class="w-full bg-orange-100 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-[#F96B27] to-[#8B5CF6] h-full rounded-full transition-all" style="width: {{ $continueWatching->progress_percent }}%"></div>
                </div>
                <a href="{{ route('student.learn', [$continueWatching->lesson->module->course->program->slug, $continueWatching->lesson->slug]) }}"
                   class="w-full block text-center py-2 rounded-xl bg-slate-900 hover:bg-[#F96B27] text-white text-[11px] font-bold transition">
                    ▶ Resume Video
                </a>
            </div>
        @endif
    </div>

    <!-- Bottom Help Card (with Peeking 3D Mascot) + Logout -->
    <div class="space-y-3 pt-6 mt-4">
        <div x-show="!sidebarCollapsed" class="relative mt-4 bg-gradient-to-br from-[#FFF3E6] to-[#F4EEFF] border border-orange-100 rounded-2xl p-3.5 pt-5">
            <img src="{{ asset('images/3d-assets/webp/mascot-peeking.webp') }}"
                 alt="Bantuan CStation"
                 class="w-14 h-14 object-contain absolute -top-7 right-3 drop-shadow-md pointer-events-none" />
            <div class="text-xs font-extrabold text-slate-900">Butuh Bantuan?</div>
            <p class="text-[11px] text-slate-600 mt-0.5 leading-snug">Cek jadwal atau konsultasi dengan tim kami.</p>
            <a href="{{ route('schedule.public') }}"
               class="mt-2.5 block text-center py-1.5 rounded-xl bg-white hover:bg-[#F96B27] hover:text-white border border-orange-200/80 text-[11px] font-bold text-slate-800 transition">
                Lihat Jadwal
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                :title="sidebarCollapsed ? 'Keluar' : ''"
                class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl text-xs font-bold text-red-600 bg-red-50/80 hover:bg-red-600 hover:text-white border border-red-100 transition-all duration-200">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span x-show="!sidebarCollapsed">Keluar</span>
            </button>
        </form>
    </div>
</aside>
