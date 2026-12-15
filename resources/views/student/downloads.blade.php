@extends('layouts.student')

@section('title', 'Downloads - CStation Learning')
@section('page_title', 'Downloads Materi')

@section('content')
<div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
    <h2 class="text-lg font-extrabold text-slate-900 mb-1">Materi & File Pendukung</h2>
    <p class="text-xs text-slate-500 mb-5">Hanya file dari program yang Anda miliki hak aksesnya yang dapat diunduh.</p>

    @forelse($resources as $res)
        <div class="flex items-center justify-between p-4 mb-3 rounded-2xl bg-slate-50 border border-slate-100">
            <div>
                <div class="text-sm font-bold text-slate-900">{{ $res->title }}</div>
                <div class="text-xs text-slate-500">{{ $res->lesson->module->course->program->title }} · {{ strtoupper($res->file_type) }}</div>
            </div>
            <a href="{{ route('media.resource.download', $res->id) }}" class="px-4 py-2 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition">
                ⬇ Unduh
            </a>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada file pendukung yang tersedia untuk akun Anda.</p>
    @endforelse
</div>
@endsection
