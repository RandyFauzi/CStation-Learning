@extends('layouts.student')

@section('title', $lesson->title . ' - CStation Learning')
@section('page_title', $program->title)

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <div class="xl:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
            @if(!$accessCheck['allowed'])
                <div class="aspect-video rounded-xl bg-[#201D29] text-white flex flex-col items-center justify-center p-8 text-center">
                    <div class="text-3xl mb-2">🔒</div>
                    <h2 class="text-xl font-extrabold">Materi Terkunci</h2>
                    <p class="text-sm text-slate-300 mt-2 max-w-md">
                        {{ $accessCheck['reason'] === 'prerequisite_incomplete'
                            ? 'Selesaikan modul sebelumnya terlebih dahulu untuk membuka materi ini.'
                            : 'Anda memerlukan enrollment les aktif atau membership mandiri untuk program ini.' }}
                    </p>
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('student.memberships') }}" class="px-5 py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">Aktifkan Membership</a>
                        <a href="{{ route('programs.show', $program->slug) }}" class="px-5 py-2.5 rounded-xl bg-white/10 text-white text-xs font-bold">Info Les Privat</a>
                    </div>
                </div>
            @elseif($lesson->video)
                <div>
                    <video id="lessonVideo" controls controlsList="nodownload" class="w-full aspect-video rounded-xl bg-black"
                           src="{{ route('media.video.stream', $lesson->video->id) }}"></video>
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#201D29]">{{ $lesson->title }}</h2>
                            <p class="text-xs text-slate-500">Akses: {{ $accessSummary['source'] ?? ($lesson->is_free_preview ? 'Free Preview' : 'Aktif') }}</p>
                        </div>
                        <form method="POST" action="{{ route('student.progress.save', $lesson->id) }}">
                            @csrf
                            <input type="hidden" name="last_watched_seconds" id="completeSecondsInput" value="{{ $progress?->last_watched_seconds ?? 0 }}">
                            <input type="hidden" name="mark_completed" value="1">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                                ✓ Tandai Selesai
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="p-6 bg-[#FAF8F5] rounded-xl">
                    <h2 class="text-lg font-extrabold text-[#201D29]">{{ $lesson->title }}</h2>
                    <p class="text-sm text-slate-700 mt-3 whitespace-pre-line">{{ $lesson->article_body }}</p>
                </div>
            @endif
        </div>

        @if($accessCheck['allowed'])
            <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
                <h3 class="font-extrabold text-base text-[#201D29] mb-3">Timestamp Bookmarks</h3>
                <form method="POST" action="{{ route('student.bookmarks.store', $lesson->id) }}" class="flex flex-col sm:flex-row gap-2 mb-4">
                    @csrf
                    <input type="hidden" name="timestamp_seconds" id="bookmarkTimestampInput" value="{{ $progress?->last_watched_seconds ?? 0 }}">
                    <input type="text" name="title" placeholder="Catatan di menit ini..." required class="flex-1 px-3.5 py-2 rounded-xl border border-[#EAE6F3] text-sm focus:border-[#9561D9] focus:outline-none" />
                    <select name="tag_label" class="px-3 py-2 rounded-xl border border-[#EAE6F3] text-xs font-semibold">
                        <option value="Key Concept">Key Concept</option>
                        <option value="Introduction">Introduction</option>
                        <option value="Rumus / Jurnal">Rumus / Jurnal</option>
                        <option value="Penting">Penting</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold whitespace-nowrap transition">+ Simpan</button>
                </form>

                <div class="space-y-2">
                    @foreach($bookmarks as $bm)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#FAF8F5] border border-[#EAE6F3]">
                            <button type="button" onclick="seekVideo({{ $bm->timestamp_seconds }})" class="flex items-center gap-3 text-left">
                                <span class="font-mono text-xs font-bold text-[#9561D9]">{{ gmdate('i:s', $bm->timestamp_seconds) }}</span>
                                <span class="text-sm font-semibold text-[#201D29]">{{ $bm->title }}</span>
                            </button>
                            <div class="flex items-center gap-2">
                                @if($bm->tag_label)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-[11px] font-bold">{{ $bm->tag_label }}</span>
                                @endif
                                <form method="POST" action="{{ route('student.bookmarks.delete', $bm->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 text-xs font-bold px-1">✕</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($lesson->resources->count() > 0)
                <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
                    <h3 class="font-extrabold text-base text-[#201D29] mb-3">Materi Pendukung</h3>
                    <div class="space-y-2">
                        @foreach($lesson->resources as $res)
                            <a href="{{ route('media.resource.download', $res->id) }}" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF8F5] hover:bg-[#F0E6FC]/50 border border-[#EAE6F3] transition">
                                <span class="text-sm font-semibold text-[#201D29]">{{ $res->title }}</span>
                                <span class="text-xs font-bold text-[#9561D9]">⬇ Unduh ({{ strtoupper($res->file_type) }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>

    <div class="xl:col-span-4">
        <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3] space-y-4">
            <h3 class="font-extrabold text-base text-[#201D29]">{{ $course->title }}</h3>
            @foreach($course->modules as $mod)
                @php $st = $moduleStatuses[$mod->id] ?? 'locked'; @endphp
                <div class="border border-[#EAE6F3] rounded-xl p-3.5 bg-[#FAF8F5]">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold text-[#201D29]">{{ $mod->title }}</span>
                        <span>@if($st === 'completed') ✓ @elseif($st === 'locked') 🔒 @endif</span>
                    </div>
                    <div class="space-y-1.5">
                        @foreach($mod->lessons as $l)
                            <a href="{{ route('student.learn', [$program->slug, $l->slug]) }}"
                               class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold transition {{ $l->id === $lesson->id ? 'bg-[#9561D9] text-white' : 'bg-white text-slate-700 hover:bg-[#F0E6FC]' }}">
                                <span>▶</span>
                                <span class="truncate">{{ $l->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    const video = document.getElementById('lessonVideo');
    const bmInput = document.getElementById('bookmarkTimestampInput');
    const compInput = document.getElementById('completeSecondsInput');
    let lastSaved = {{ (int) ($progress?->last_watched_seconds ?? 0) }};

    function seekVideo(sec) {
        if (video) { video.currentTime = sec; video.play(); }
    }

    if (video) {
        if (lastSaved > 0) {
            video.addEventListener('loadedmetadata', () => { video.currentTime = lastSaved; }, { once: true });
        }
        video.addEventListener('timeupdate', () => {
            const t = Math.floor(video.currentTime);
            if (bmInput) bmInput.value = t;
            if (compInput) compInput.value = t;
            if (Math.abs(t - lastSaved) >= 15) {
                const delta = Math.max(0, Math.min(60, t - lastSaved));
                lastSaved = t;
                fetch('{{ route('student.progress.save', $lesson->id) }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ last_watched_seconds: t, watched_delta_seconds: delta })
                });
            }
        });
    }
</script>
@endsection
