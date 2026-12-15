@extends('layouts.public')

@section('title', 'Katalog Program - CStation Learning')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Katalog Program</h1>
            <p class="text-sm text-slate-600 mt-1">Pilih program les privat/kelompok atau membership mandiri sesuai kebutuhan Anda.</p>
        </div>

        <form action="{{ route('programs.index') }}" method="GET" class="flex items-center bg-white rounded-full border border-slate-200 px-4 py-2 w-full md:w-80">
            <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}">
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari program..." class="bg-transparent text-sm w-full focus:outline-none" />
        </form>
    </div>

    <div class="flex flex-wrap gap-2 mb-8">
        @foreach(['' => 'Semua Program', 'Akuntansi' => 'Akuntansi', 'Perpajakan' => 'Perpajakan', 'Excel' => 'Excel'] as $val => $label)
            <a href="{{ route('programs.index', ['q' => $filters['q'] ?? '', 'category' => $val]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ ($filters['category'] ?? '') === $val ? 'bg-[#F96B27] text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-orange-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($programs as $program)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">{{ $program->category_label }}</span>
                    <h2 class="text-xl font-extrabold text-slate-900 mt-3">{{ $program->title }}</h2>
                    <p class="text-sm text-slate-600 mt-2">{{ $program->subtitle }}</p>
                    <div class="mt-4 text-xs text-slate-500 space-y-1">
                        @if($program->target_audience) <div>Target: {{ $program->target_audience }}</div> @endif
                        @if($program->session_count_info) <div>Format: {{ $program->session_count_info }}</div> @endif
                        @if($program->price_display) <div class="font-bold text-slate-800">{{ $program->price_display }}</div> @endif
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-2">
                    <a href="{{ route('programs.show', $program->slug) }}" class="w-full text-center py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                        Detail & Silabus
                    </a>
                    @if($program->whatsapp_url)
                        <a href="{{ $program->whatsapp_url }}" target="_blank" rel="noreferrer" class="w-full text-center py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                            Konsultasi WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
