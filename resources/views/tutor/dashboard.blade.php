@extends('layouts.student')

@section('title', 'Panel Tutor - CStation Learning')
@section('page_title', 'Panel Tutor')

@section('content')
<div class="space-y-8">
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Kelas & Murid yang Ditugaskan</h2>
        <p class="text-xs text-slate-500 mb-4">
            Menandai sesi sebagai <strong>Completed</strong> otomatis menghitung ulang masa akses 1 bulan kalender setelah sesi terakhir.
        </p>

        @foreach($enrollments as $enr)
            <div class="p-4 mb-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <div class="font-extrabold text-sm text-slate-900">{{ $enr->user->name }} · {{ $enr->program->title }}</div>
                        <div class="text-xs text-slate-500">
                            Tipe: {{ $enr->class_type }} · Akses s/d: {{ $enr->access_expires_at?->timezone('Asia/Makassar')->format('d M Y') ?? 'Aktif selama les' }}
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">{{ $enr->status }}</span>
                </div>

                <div class="space-y-2">
                    @foreach($enr->sessions as $s)
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-white p-3 rounded-xl border border-slate-100 text-xs">
                            <div>
                                <span class="font-bold text-slate-800">{{ $s->title }}</span>
                                <span class="text-slate-500">({{ $s->session_date->format('Y-m-d') }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold uppercase text-slate-500">{{ $s->status }}</span>
                                @if($s->status !== 'completed')
                                    <form method="POST" action="{{ route('tutor.sessions.status', $s->id) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold">Tandai Completed</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">Antrean Penilaian Tugas</h2>
        @forelse($submissions as $sub)
            <form method="POST" action="{{ route('tutor.submissions.grade', $sub->id) }}" class="p-4 mb-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                @csrf @method('PATCH')
                <div class="font-bold text-slate-900">{{ $sub->student->name }} — {{ $sub->assignment->title }}</div>
                <p class="text-slate-600">{{ $sub->answer_text ?: '(File terlampir)' }}</p>
                <div class="flex flex-wrap items-center gap-2 pt-2">
                    <input type="number" name="score" value="{{ $sub->score ?? 80 }}" placeholder="Skor" class="w-24 px-3 py-1.5 rounded-lg border border-slate-200 bg-white" required />
                    <input type="hidden" name="status" value="graded">
                    <input type="text" name="tutor_feedback" value="{{ $sub->tutor_feedback }}" placeholder="Komentar / feedback tutor..." class="flex-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white" />
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#F96B27] text-white font-bold">Simpan Nilai</button>
                </div>
            </form>
        @empty
            <p class="text-xs text-slate-500">Belum ada submission tugas dari murid.</p>
        @endforelse
    </div>
</div>
@endsection
