@extends('layouts.public')

@section('title', $program->title . ' - CStation Learning')

@section('content')
@php $plan = $program->membershipPlans->first(); @endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white rounded-[18px] p-7 sm:p-8 border border-[#E9E4EF] shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-1 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-xs font-bold">
                {{ $program->category_label }}
            </span>
            @if($program->session_count_info)
                <span class="px-3 py-1 rounded-full bg-[#FAF8F5] border border-[#E9E4EF] text-slate-600 text-xs font-bold">
                    {{ $program->session_count_info }}
                </span>
            @endif
        </div>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#201D29] mt-3">{{ $program->title }}</h1>
        <p class="text-slate-600 mt-3 leading-relaxed text-sm sm:text-base">{{ $program->description ?: $program->subtitle }}</p>

        @if($program->target_audience)
            <p class="text-xs text-slate-500 mt-3"><strong>Target Peserta:</strong> {{ $program->target_audience }}</p>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            @if($accessSummary['has_access'] ?? false)
                <a href="{{ route('student.library') }}" class="inline-flex items-center gap-2 px-6 min-h-[44px] rounded-full bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold text-sm transition">
                    ✓ Anda Memiliki Akses ({{ $accessSummary['source'] }}) — Buka Materi
                </a>
            @else
                @if($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-2 px-6 min-h-[44px] rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition">
                        Daftar Les via WhatsApp
                    </a>
                @endif
                @if($plan)
                    <a href="{{ route('student.memberships') }}" class="inline-flex items-center gap-2 px-6 min-h-[44px] rounded-full bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold text-sm transition">
                        Membership Rp {{ number_format($plan->price, 0, ',', '.') }}/bln &rarr;
                    </a>
                @endif
            @endif
        </div>
    </div>

    <div class="mt-8 space-y-5">
        <div>
            <h2 class="text-2xl font-extrabold text-[#201D29]">Silabus &amp; Rincian Pertemuan</h2>
            <p class="text-xs text-slate-500 mt-1">Klik setiap pertemuan untuk melihat detail materi, fokus praktik, dan learning outcome.</p>
        </div>

        @forelse($program->courses as $course)
            <div class="bg-white rounded-[18px] p-5 sm:p-6 border border-[#E9E4EF] space-y-3" x-data="{ openId: {{ $course->modules->first()?->id ?? 'null' }} }">
                <h3 class="text-base font-extrabold text-[#201D29] pb-2 border-b border-[#F3EFFA]">{{ $course->title }}</h3>

                @foreach($course->modules as $mod)
                    @php
                        $lesson = $mod->lessons->first();
                        $canOpen = ($accessSummary['has_access'] ?? false) || ($lesson?->is_free_preview ?? false);
                    @endphp
                    <div class="border border-[#E9E4EF] rounded-2xl overflow-hidden bg-[#FAF8F5]">
                        <button type="button"
                            @click="openId = openId === {{ $mod->id }} ? null : {{ $mod->id }}"
                            class="w-full px-4 py-3.5 flex items-center justify-between gap-3 text-left hover:bg-[#EFE5FD]/40 transition">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="text-xs">{{ $canOpen ? '▶' : '🔒' }}</span>
                                <span class="font-bold text-sm text-[#201D29] truncate">{{ $mod->title }}</span>
                                @if($lesson?->is_free_preview)
                                    <span class="px-2 py-0.5 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[10px] font-bold shrink-0">Preview</span>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-[#8242C5] shrink-0" x-text="openId === {{ $mod->id }} ? '−' : '+'"></span>
                        </button>

                        <div x-show="openId === {{ $mod->id }}" x-cloak class="px-4 pb-4 pt-1 bg-white border-t border-[#E9E4EF] space-y-3 text-xs text-slate-600">
                            @if($lesson?->article_body)
                                <div class="whitespace-pre-line leading-relaxed pt-2">{{ $lesson->article_body }}</div>
                            @elseif($mod->description)
                                <p class="pt-2">{{ $mod->description }}</p>
                            @endif

                            @if($lesson && $canOpen)
                                <div class="pt-2">
                                    <a href="{{ route('student.learn', [$program->slug, $lesson->slug]) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#8242C5] hover:bg-[#6E34AC] text-white text-xs font-bold transition">
                                        ▶ Buka Materi Pertemuan
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF] text-sm text-slate-500">
                Silabus detail sedang disiapkan oleh tim pengajar CStation.
            </div>
        @endforelse
    </div>
</div>
@endsection
