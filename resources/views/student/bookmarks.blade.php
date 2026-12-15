@extends('layouts.student')

@section('title', 'Bookmarks - CStation Learning')
@section('page_title', 'Timestamp Bookmarks')

@section('content')
<div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
    <h2 class="text-lg font-extrabold text-slate-900 mb-4">Semua Bookmark Video Anda</h2>
    @forelse($bookmarks as $bm)
        <div class="flex items-center justify-between p-4 mb-3 rounded-2xl bg-slate-50 border border-slate-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold text-[#F96B27]">{{ gmdate('i:s', $bm->timestamp_seconds) }}</span>
                    <a href="{{ route('student.learn', [$bm->lesson->module->course->program->slug, $bm->lesson->slug]) }}?t={{ $bm->timestamp_seconds }}"
                       class="text-sm font-bold text-slate-900 hover:text-[#F96B27]">
                        {{ $bm->title }}
                    </a>
                </div>
                <div class="text-xs text-slate-500 mt-1">{{ $bm->lesson->module->course->program->title }} · {{ $bm->lesson->title }}</div>
            </div>
            <form method="POST" action="{{ route('student.bookmarks.delete', $bm->id) }}">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-bold text-slate-400 hover:text-red-500 px-2 py-1">Hapus</button>
            </form>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada bookmark tersimpan.</p>
    @endforelse
</div>
@endsection
