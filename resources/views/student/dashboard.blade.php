@extends('layouts.student')

@section('title', 'Dashboard - CStation Learning')
@section('page_title', 'Overview')

@section('content')
@php
    $progressPct = ($stats['total_modules'] ?? 0) > 0 ? round(($stats['completed_modules'] / $stats['total_modules']) * 100) : 0;
@endphp

<div class="space-y-6">
    <!-- Top Greeting & Search Row -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-slate-400 mb-1">
                {{ now()->timezone('Asia/Makassar')->translatedFormat('l, d M Y') }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#201D29] tracking-tight">
                Selamat datang, {{ auth()->user()->name }}!
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau progres belajar dan lanjutkan materi Anda hari ini.
            </p>
        </div>

        <form action="{{ route('programs.index') }}" method="GET"
              class="flex items-center bg-white border border-[#EAE6F3] rounded-2xl px-4 py-2.5 w-full md:w-72 focus-within:border-[#9561D9] transition">
            <svg class="w-4 h-4 text-slate-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="q" placeholder="Cari program atau materi..." class="bg-transparent text-xs w-full focus:outline-none text-[#201D29]" />
        </form>
    </div>

    <!-- Main Grid (Matching Overview Reference) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Left 8 cols -->
        <div class="xl:col-span-8 space-y-6">
            <!-- Lavender Hero Banner -->
            <div class="bg-gradient-to-r from-[#F0E6FC] via-[#F7F1FE] to-[#FFF7E2] rounded-2xl p-6 sm:p-7 border border-[#E6D6FA] flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="space-y-3 text-center sm:text-left">
                    <h2 class="text-2xl font-extrabold text-[#201D29]">Terus Melangkah!</h2>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-sm">
                        Progres belajar Anda berjalan dengan baik. Lanjutkan materi berikutnya untuk mencapai target.
                    </p>
                    @if($featuredLesson)
                        <a href="{{ route('student.learn', [$featuredLesson->module->course->program->slug, $featuredLesson->slug]) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                            Lanjut Belajar &rarr;
                        </a>
                    @else
                        <a href="{{ route('student.library') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                            Lihat Program &rarr;
                        </a>
                    @endif
                </div>
                <img src="{{ asset('images/3d-assets/webp/mascot-peeking.webp') }}"
                     alt="CStation Mascot"
                     class="w-36 h-36 object-contain drop-shadow-md shrink-0" />
            </div>

            <!-- Continue Learning Card -->
            @if($featuredLesson)
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-extrabold text-base text-[#201D29]">Lanjut Belajar</h3>
                        <a href="{{ route('student.library') }}" class="text-xs font-bold text-[#9561D9] hover:underline">Lihat semua &rarr;</a>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-[#EAE6F3] flex flex-col sm:flex-row items-center gap-4">
                        <div class="w-full sm:w-36 h-24 rounded-xl bg-[#F0E6FC] flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/3d-assets/webp/icon-reading.webp') }}" alt="Lesson" class="w-16 h-16 object-contain" />
                        </div>
                        <div class="flex-1 min-w-0 w-full">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-[10px] font-bold">
                                {{ $featuredLesson->module?->course?->program?->title }}
                            </span>
                            <h4 class="font-extrabold text-sm text-[#201D29] mt-1.5 truncate">{{ $featuredLesson->title }}</h4>
                            <p class="text-xs text-slate-500 truncate">{{ $featuredLesson->module?->title }}</p>
                            <div class="mt-2.5 flex items-center gap-3">
                                <div class="flex-1 bg-[#F0E6FC] h-2 rounded-full overflow-hidden">
                                    <div class="bg-[#9561D9] h-full rounded-full" style="width: {{ $continueWatching?->progress_percent ?? 0 }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-[#6B3FA0]">{{ $continueWatching?->progress_percent ?? 0 }}%</span>
                            </div>
                        </div>
                        <a href="{{ route('student.learn', [$featuredLesson->module->course->program->slug, $featuredLesson->slug]) }}"
                           class="w-10 h-10 rounded-xl bg-[#F0E6FC] hover:bg-[#9561D9] text-[#9561D9] hover:text-white flex items-center justify-center shrink-0 transition"
                           title="Putar Video">
                            ▶
                        </a>
                    </div>
                </div>
            @endif

            <!-- My Courses List -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-extrabold text-base text-[#201D29]">Program Saya</h3>
                    <a href="{{ route('student.library') }}" class="text-xs font-bold text-[#9561D9] hover:underline">Lihat semua &rarr;</a>
                </div>
                <div class="bg-white rounded-2xl border border-[#EAE6F3] divide-y divide-[#F3EFFA]">
                    @foreach($programs->take(4) as $prog)
                        @php
                            $pct = $prog['total_lessons'] > 0 ? round(($prog['completed_lessons'] / $prog['total_lessons']) * 100) : 0;
                        @endphp
                        <a href="{{ route('programs.show', $prog['slug']) }}" class="p-4 flex items-center justify-between gap-4 hover:bg-[#FAF8F5] transition">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#F0E6FC] flex items-center justify-center shrink-0">
                                    <img src="{{ asset('images/3d-assets/webp/decor-books.webp') }}" alt="" class="w-6 h-6 object-contain" />
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-[#201D29] truncate">{{ $prog['title'] }}</div>
                                    <div class="text-xs text-slate-400">{{ $prog['total_lessons'] }} materi · {{ ($prog['access']['has_access'] ?? false) ? 'Aktif' : 'Terkunci' }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <div class="hidden sm:block text-right">
                                    <div class="text-xs font-bold text-[#201D29]">{{ $pct }}%</div>
                                    <div class="w-24 bg-[#F0E6FC] h-1.5 rounded-full overflow-hidden mt-1">
                                        <div class="bg-[#9561D9] h-full rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                                <span class="text-slate-400 text-xs font-bold">&rsaquo;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right 4 cols -->
        <div class="xl:col-span-4 space-y-6">
            <!-- Your Progress Card -->
            <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-base text-[#201D29]">Progres Anda</h3>
                    <span class="text-[11px] font-semibold text-slate-400">Minggu ini</span>
                </div>

                <div class="flex items-center gap-5">
                    <div class="w-24 h-24 rounded-full border-[8px] border-[#F0E6FC] flex items-center justify-center relative shrink-0">
                        <span class="text-xl font-extrabold text-[#201D29]">{{ $progressPct }}%</span>
                    </div>
                    <div class="space-y-3 text-xs">
                        <div>
                            <div class="text-slate-400 font-medium">Modul selesai</div>
                            <div class="font-extrabold text-[#201D29] text-sm">{{ $stats['completed_modules'] }} dari {{ $stats['total_modules'] }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 font-medium">Waktu belajar</div>
                            <div class="font-extrabold text-[#201D29] text-sm">{{ $stats['hours_learned'] ?? 0 }} jam</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Path Modules / Bookmarks Quick Card -->
            @if($activeCourse)
                <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-extrabold text-base text-[#201D29]">Modul Kurikulum</h3>
                        <a href="{{ route('student.assessments') }}" class="text-xs font-bold text-[#9561D9] hover:underline">Tugas &rarr;</a>
                    </div>
                    <div class="space-y-2.5">
                        @foreach($activeCourse->modules as $mod)
                            @php $st = $moduleStatuses[$mod->id] ?? 'locked'; @endphp
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-[#FAF8F5] text-xs">
                                <span class="font-semibold truncate {{ $st === 'locked' ? 'text-slate-400' : 'text-[#201D29]' }}">
                                    {{ $mod->title }}
                                </span>
                                <span class="shrink-0 font-bold">
                                    @if($st === 'completed')
                                        <span class="text-emerald-600">✓</span>
                                    @elseif($st === 'in_progress')
                                        <span class="text-[#9561D9]">●</span>
                                    @else
                                        <span class="text-slate-400">🔒</span>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Achievements Card -->
            <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-extrabold text-base text-[#201D29]">Pencapaian</h3>
                    <a href="{{ route('student.bookmarks') }}" class="text-xs font-bold text-[#9561D9] hover:underline">Bookmarks &rarr;</a>
                </div>
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/3d-assets/webp/decor-trophy.webp') }}" alt="Trophy" class="w-14 h-14 object-contain shrink-0" />
                    <div>
                        <div class="text-sm font-extrabold text-[#201D29]">{{ $stats['videos_watched'] ?? 0 }} Video Ditonton</div>
                        <p class="text-xs text-slate-500 mt-0.5">Terus pertahankan konsistensi belajar Anda!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
