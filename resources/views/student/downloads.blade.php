@extends('layouts.student')

@section('title', 'Downloads - CStation Learning')
@section('page_title', 'Downloads')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold text-[#201D29]">Materi & File Pendukung</h1>
        <p class="text-xs text-slate-500 mt-0.5">Unduh modul PDF dan file latihan Excel dari program yang aktif.</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
        @forelse($resources as $res)
            <div class="flex items-center justify-between p-4 mb-3 rounded-xl bg-[#FAF8F5] border border-[#EAE6F3]">
                <div>
                    <div class="text-sm font-bold text-[#201D29]">{{ $res->title }}</div>
                    <div class="text-xs text-slate-500">{{ $res->lesson->module->course->program->title }} · {{ strtoupper($res->file_type) }}</div>
                </div>
                <a href="{{ route('media.resource.download', $res->id) }}" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                    ⬇ Unduh
                </a>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada file pendukung yang tersedia untuk akun Anda.</p>
        @endforelse
    </div>
</div>
@endsection
