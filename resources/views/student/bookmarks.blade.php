@extends('layouts.student')

@section('title', 'Bookmarks - CStation Learning')
@section('page_title', 'Bookmarks')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold text-[#201D29]">Timestamp Bookmarks</h1>
        <p class="text-xs text-slate-500 mt-0.5">Kumpulan catatan menit penting dari video pembelajaran Anda.</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
        @forelse($bookmarks as $bm)
            <div class="flex items-center justify-between p-4 mb-3 rounded-xl bg-[#FAF8F5] border border-[#EAE6F3]">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-lg bg-[#F0E6FC] text-[#6B3FA0]">{{ gmdate('i:s', $bm->timestamp_seconds) }}</span>
                        <a href="{{ route('student.learn', [$bm->lesson->module->course->program->slug, $bm->lesson->slug]) }}?t={{ $bm->timestamp_seconds }}"
                           class="text-sm font-bold text-[#201D29] hover:text-[#9561D9]">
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
</div>
@endsection
