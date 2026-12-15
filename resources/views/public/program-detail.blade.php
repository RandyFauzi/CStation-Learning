@extends('layouts.public')

@section('title', $program->title . ' - CStation Learning')

@section('content')
@php $plan = $program->membershipPlans->first(); @endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white rounded-3xl p-8 border border-orange-100 shadow-sm">
        <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
            {{ $program->category_label }} · {{ $program->level }}
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">{{ $program->title }}</h1>
        <p class="text-slate-600 mt-3 leading-relaxed">{{ $program->description ?: $program->subtitle }}</p>

        <div class="mt-6 flex flex-wrap gap-3">
            @if($accessSummary['has_access'] ?? false)
                <a href="{{ route('student.library') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F96B27] text-white font-bold text-sm">
                    ✓ Anda Memiliki Akses ({{ $accessSummary['source'] }}) — Buka Materi
                </a>
            @else
                @if($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition">
                        Daftar Les via WhatsApp
                    </a>
                @endif
                @if($plan)
                    <a href="{{ route('student.memberships') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition">
                        Beli Membership Rp {{ number_format($plan->price, 0, ',', '.') }}/bln
                    </a>
                @endif
            @endif
        </div>
    </div>

    <div class="mt-8 space-y-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Silabus & Kurikulum</h2>
        @forelse($program->courses as $course)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 space-y-4">
                <h3 class="text-lg font-extrabold text-slate-900">{{ $course->title }}</h3>
                @foreach($course->modules as $mod)
                    <div class="border border-slate-100 rounded-2xl p-4 bg-slate-50/50">
                        <div class="font-bold text-sm text-slate-800 mb-2">{{ $mod->title }}</div>
                        <div class="space-y-2">
                            @foreach($mod->lessons as $lesson)
                                @php $canOpen = ($accessSummary['has_access'] ?? false) || $lesson->is_free_preview; @endphp
                                <div class="flex items-center justify-between bg-white px-3.5 py-2.5 rounded-xl border border-slate-100 text-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span>{{ $canOpen ? '▶' : '🔒' }}</span>
                                        <span class="font-medium text-slate-800">{{ $lesson->title }}</span>
                                        @if($lesson->is_free_preview)
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Free Preview</span>
                                        @endif
                                    </div>
                                    @if($canOpen)
                                        <a href="{{ route('student.learn', [$program->slug, $lesson->slug]) }}" class="text-xs font-bold text-[#F96B27] hover:underline">
                                            Tonton
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="bg-white rounded-2xl p-6 border border-slate-200 text-sm text-slate-500">
                Silabus detail sedang disiapkan oleh tim pengajar CStation.
            </div>
        @endforelse
    </div>
</div>
@endsection
