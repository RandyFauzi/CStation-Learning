@extends('layouts.student')

@section('title', 'Program Saya - CStation Learning')
@section('page_title', 'Program Saya')

@section('content')
@php
    $cardAssets = [
        ['img' => 'decor-books.webp', 'bg' => 'bg-[#FFF5E1]'],
        ['img' => 'icon-progress.webp', 'bg' => 'bg-[#F0E6FC]'],
        ['img' => 'icon-idea.webp', 'bg' => 'bg-[#FFF8DD]'],
        ['img' => 'icon-reading.webp', 'bg' => 'bg-[#E8F6F3]'],
        ['img' => 'icon-checklist.webp', 'bg' => 'bg-[#FCECE8]'],
    ];
@endphp

<div class="space-y-6" x-data="{ search: '', filter: 'all' }">
    <!-- Top Header with Mascot (Matching My Courses Reference) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#201D29] tracking-tight">Program Saya</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Lanjutkan belajar dari materi terakhir Anda.</p>

            <div class="mt-4 flex items-center bg-white border border-[#EAE6F3] rounded-2xl px-4 py-2.5 w-full sm:w-80 focus-within:border-[#9561D9] transition">
                <svg class="w-4 h-4 text-slate-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" x-model="search" placeholder="Cari program..." class="bg-transparent text-xs w-full focus:outline-none text-[#201D29]" />
            </div>
        </div>

        <img src="{{ asset('images/3d-assets/webp/mascot-reading.webp') }}"
             alt="CStation Mascot"
             class="hidden sm:block w-28 h-28 object-contain drop-shadow-md shrink-0" />
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-6 border-b border-[#EAE6F3] text-xs font-bold">
        <button type="button" @click="filter = 'all'"
            :class="filter === 'all' ? 'text-[#201D29] border-b-2 border-[#9561D9]' : 'text-slate-400 hover:text-[#201D29]'"
            class="pb-3 transition">
            Semua Program
        </button>
        <button type="button" @click="filter = 'active'"
            :class="filter === 'active' ? 'text-[#201D29] border-b-2 border-[#9561D9]' : 'text-slate-400 hover:text-[#201D29]'"
            class="pb-3 transition">
            Akses Aktif
        </button>
        <button type="button" @click="filter = 'completed'"
            :class="filter === 'completed' ? 'text-[#201D29] border-b-2 border-[#9561D9]' : 'text-slate-400 hover:text-[#201D29]'"
            class="pb-3 transition">
            Selesai
        </button>
    </div>

    <!-- 3-Column Course Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($programs as $idx => $prog)
            @php
                $asset = $cardAssets[$idx % count($cardAssets)];
                $hasAccess = $prog->access_summary['has_access'] ?? false;
                $pct = $prog->progress_percent ?? 0;
            @endphp
            <div x-show="(search === '' || '{{ strtolower($prog->title) }}'.includes(search.toLowerCase())) && (filter === 'all' || (filter === 'active' && {{ $hasAccess ? 'true' : 'false' }}) || (filter === 'completed' && {{ $pct >= 100 ? 'true' : 'false' }}))"
                 class="bg-white rounded-2xl p-4 border border-[#EAE6F3] flex flex-col justify-between hover:border-[#9561D9]/50 transition">
                <div>
                    <div class="{{ $asset['bg'] }} rounded-xl h-36 flex items-center justify-center mb-4 relative overflow-hidden">
                        <img src="{{ asset('images/3d-assets/webp/' . $asset['img']) }}"
                             alt="{{ $prog->title }}"
                             class="w-24 h-24 object-contain drop-shadow" />
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $hasAccess ? 'bg-white/90 text-[#6B3FA0]' : 'bg-white/80 text-slate-500' }}">
                            {{ $hasAccess ? ($prog->access_summary['source'] ?? 'Aktif') : 'Preview' }}
                        </span>
                    </div>

                    <h2 class="text-base font-extrabold text-[#201D29]">{{ $prog->title }}</h2>
                    <div class="text-xs text-slate-400 mt-1 flex items-center gap-1.5">
                        <span>☰ {{ $prog->total_lessons ?? 0 }} materi</span>
                    </div>

                    <div class="mt-3 flex items-center gap-3">
                        <div class="flex-1 bg-[#F0E6FC] h-2 rounded-full overflow-hidden">
                            <div class="bg-[#9561D9] h-full rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-slate-600">{{ $pct }}%</span>
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    @if($prog->first_lesson_slug)
                        <a href="{{ route('student.learn', [$prog->slug, $prog->first_lesson_slug]) }}"
                           class="px-4 py-2 rounded-xl bg-[#F0E6FC] hover:bg-[#9561D9] text-[#6B3FA0] hover:text-white text-xs font-bold transition">
                            {{ $hasAccess ? 'Lanjutkan' : 'Preview' }} &rarr;
                        </a>
                    @else
                        <a href="{{ route('programs.show', $prog->slug) }}"
                           class="px-4 py-2 rounded-xl bg-[#F0E6FC] hover:bg-[#9561D9] text-[#6B3FA0] hover:text-white text-xs font-bold transition">
                            Detail &rarr;
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
