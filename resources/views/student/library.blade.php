@extends('layouts.student')

@section('title', 'Library Program - CStation Learning')
@section('page_title', 'Library Program')

@section('content')
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($programs as $prog)
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">{{ $prog->category_label }}</span>
                    @if($prog->access_summary['has_access'] ?? false)
                        <span class="text-xs font-bold text-emerald-700">✓ {{ $prog->access_summary['source'] }}</span>
                    @else
                        <span class="text-xs font-bold text-slate-400">🔒 Belum Aktif</span>
                    @endif
                </div>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $prog->title }}</h2>
                <p class="text-xs text-slate-500 mt-2">{{ $prog->subtitle }}</p>
                @if(!empty($prog->access_summary['expires_at_wita']))
                    <p class="text-[11px] font-semibold text-slate-500 mt-3">Berlaku s/d: {{ $prog->access_summary['expires_at_wita'] }}</p>
                @endif
            </div>

            <div class="mt-5">
                @if($prog->first_lesson_slug)
                    <a href="{{ route('student.learn', [$prog->slug, $prog->first_lesson_slug]) }}"
                       class="w-full block text-center py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition">
                        {{ ($prog->access_summary['has_access'] ?? false) ? '▶ Lanjut Belajar' : '▶ Tonton Free Preview' }}
                    </a>
                @else
                    <a href="{{ route('programs.show', $prog->slug) }}" class="w-full block text-center py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                        Lihat Detail
                    </a>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
