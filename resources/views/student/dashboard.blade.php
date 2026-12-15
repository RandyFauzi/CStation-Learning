@extends('layouts.student')

@section('title', 'Student Dashboard - CStation Learning')
@section('page_title', 'Training Library')

@section('content')
@php
    $progressPct = ($stats['total_modules'] ?? 0) > 0 ? round(($stats['completed_modules'] / $stats['total_modules']) * 100) : 0;
@endphp

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Main Column (8 cols) -->
    <div class="xl:col-span-8 space-y-6">
        @if($featuredLesson)
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-sm">
                <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-video flex items-center justify-center">
                    <div class="text-center text-white p-6 max-w-md">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-orange-300 text-xs font-bold mb-2">
                            {{ $featuredLesson->module?->course?->program?->title }} · {{ $featuredLesson->module?->title }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-extrabold">{{ $featuredLesson->title }}</h2>
                        <p class="text-xs text-slate-300 mt-2">
                            Terakhir ditonton: {{ gmdate('i:s', $continueWatching?->last_watched_seconds ?? 0) }} / {{ gmdate('i:s', $featuredLesson->duration_seconds) }}
                        </p>
                        <a href="{{ route('student.learn', [$featuredLesson->module->course->program->slug, $featuredLesson->slug]) }}"
                           class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold transition">
                            ▶ Putar Video Materi
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Bookmarks Card -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-base text-slate-900">Bookmarks</h3>
                <a href="{{ route('student.bookmarks') }}" class="text-xs font-bold text-[#F96B27] hover:underline">View all</a>
            </div>
            @forelse($bookmarks as $bm)
                <a href="{{ $featuredLesson ? route('student.learn', [$featuredLesson->module->course->program->slug, $featuredLesson->slug]) . '?t=' . $bm->timestamp_seconds : route('student.bookmarks') }}"
                   class="flex items-center justify-between p-3 mb-2 rounded-2xl bg-slate-50 hover:bg-orange-50/50 border border-slate-100 transition">
                    <div class="flex items-center gap-4">
                        <span class="font-mono text-xs font-bold text-slate-500">{{ gmdate('i:s', $bm->timestamp_seconds) }}</span>
                        <span class="text-sm font-semibold text-slate-800">{{ $bm->title }}</span>
                    </div>
                    @if($bm->tag_label)
                        <span class="px-2.5 py-1 rounded-full bg-orange-100 text-[#F96B27] text-[11px] font-bold">{{ $bm->tag_label }}</span>
                    @endif
                </a>
            @empty
                <p class="text-xs text-slate-500">Belum ada timestamp bookmark pada materi ini.</p>
            @endforelse
        </div>

        <!-- Program Categories Grid -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <h3 class="font-extrabold text-base text-slate-900 mb-4">Program CStation</h3>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($programs as $prog)
                    <a href="{{ route('programs.show', $prog['slug']) }}" class="p-3.5 rounded-2xl border border-slate-200/80 hover:border-orange-300 bg-slate-50/50 transition">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-[#F96B27]">{{ $prog['category_label'] }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ ($prog['access']['has_access'] ?? false) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ ($prog['access']['has_access'] ?? false) ? 'Aktif' : 'Terkunci' }}
                            </span>
                        </div>
                        <div class="font-bold text-sm text-slate-900 mt-1.5">{{ $prog['title'] }}</div>
                        <div class="text-xs text-slate-500 mt-1">{{ $prog['total_lessons'] }} materi</div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Recent Videos -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-base text-slate-900">Recent Videos</h3>
                <a href="{{ route('student.library') }}" class="text-xs font-bold text-[#F96B27] hover:underline">View all</a>
            </div>
            @forelse($recentVideos as $item)
                <a href="{{ route('student.learn', [$item->lesson->module->course->program->slug, $item->lesson->slug]) }}"
                   class="flex items-center justify-between gap-4 p-3 mb-2 rounded-2xl hover:bg-slate-50 border border-slate-100 transition">
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-slate-900 truncate">{{ $item->lesson->title }}</div>
                        <div class="text-xs text-slate-500">{{ gmdate('i:s', $item->lesson->duration_seconds) }} · {{ $item->lesson->module->course->program->title }}</div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs font-bold text-slate-600">{{ $item->progress_percent }}%</span>
                        <div class="w-20 bg-slate-200 h-1.5 rounded-full overflow-hidden hidden sm:block">
                            <div class="bg-[#F96B27] h-full rounded-full" style="width: {{ $item->progress_percent }}%"></div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-500">Mulai tonton video pertama Anda untuk melihat riwayat.</p>
            @endforelse
        </div>
    </div>

    <!-- Right Panel (4 cols) -->
    <div class="xl:col-span-4 space-y-6">
        @if($activeCourse)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="font-extrabold text-base text-slate-900">Learning Path Progress</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $activeCourse->title }}</p>

                <div class="my-6 flex flex-col items-center">
                    <div class="w-28 h-28 rounded-full border-[8px] border-orange-100 flex items-center justify-center relative">
                        <div class="text-center">
                            <div class="text-2xl font-extrabold text-slate-900">{{ $progressPct }}%</div>
                            <div class="text-[10px] font-semibold text-slate-400">Complete</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-500 mt-3">{{ $stats['completed_modules'] }} of {{ $stats['total_modules'] }} modules completed</div>
                </div>

                @if($featuredLesson)
                    <a href="{{ route('student.learn', [$featuredLesson->module->course->program->slug, $featuredLesson->slug]) }}"
                       class="w-full block text-center py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold transition mb-6">
                        Continue Learning
                    </a>
                @endif

                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Path Modules</div>
                <div class="space-y-2.5">
                    @foreach($activeCourse->modules as $mod)
                        @php $st = $moduleStatuses[$mod->id] ?? 'locked'; @endphp
                        <div class="flex items-center justify-between gap-2 text-xs py-1.5">
                            <span class="font-semibold truncate {{ $st === 'locked' ? 'text-slate-400' : 'text-slate-800' }}">{{ $mod->title }}</span>
                            <span>
                                @if($st === 'completed') ✅ @elseif($st === 'in_progress') 🟠 @else 🔒 @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="font-extrabold text-base text-slate-900 mb-4">Your Stats</h3>
            <div class="space-y-3.5 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Videos Watched</span>
                    <span class="font-extrabold text-slate-900">{{ $stats['videos_watched'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Hours Learned</span>
                    <span class="font-extrabold text-slate-900">{{ $stats['hours_learned'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">Modules Completed</span>
                    <span class="font-extrabold text-slate-900">{{ $stats['completed_modules'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
