@extends('layouts.student')

@section('title', 'Tugas & Bank Soal - CStation Learning')
@section('page_title', 'Tugas Tutor & Bank Soal')

@section('content')
<div class="space-y-8">
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">Tugas dari Tutor</h2>
        @forelse($assignments as $a)
            @php $latestSub = $a->submissions->first(); @endphp
            <div class="p-5 mb-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#F96B27]">{{ $a->program->title }}</span>
                    <span class="text-xs font-semibold text-slate-500">Skor Maks: {{ $a->max_score }}</span>
                </div>
                <h3 class="font-extrabold text-base text-slate-900">{{ $a->title }}</h3>
                <p class="text-xs text-slate-600 whitespace-pre-line">{{ $a->instructions }}</p>

                @if($latestSub)
                    <div class="p-3 rounded-xl bg-white border border-slate-200 text-xs">
                        <div class="font-bold text-slate-800">Status: {{ $latestSub->status }} @if($latestSub->score !== null) · Nilai: {{ $latestSub->score }} @endif</div>
                        @if($latestSub->tutor_feedback)
                            <div class="text-slate-600 mt-1">Feedback Tutor: {{ $latestSub->tutor_feedback }}</div>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('student.assignments.submit', $a->id) }}" enctype="multipart/form-data" class="space-y-2 pt-2">
                    @csrf
                    <textarea name="answer_text" rows="2" placeholder="Tulis catatan atau jawaban..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white"></textarea>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <input type="file" name="answer_file" class="text-xs text-slate-600" />
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#F96B27] text-white text-xs font-bold">Kirim Jawaban</button>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada tugas aktif pada program Anda.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Bank Soal & Live Scoring</h2>
        <p class="text-xs text-slate-500 mb-4">Percobaan tidak terbatas (unlimited). Semua riwayat attempt dan skor tercatat otomatis.</p>

        @forelse($questionBanks as $bank)
            <form method="POST" action="{{ route('student.quiz.attempt', $bank->id) }}" class="p-5 mb-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                @csrf
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#F96B27]">{{ $bank->program->title }} · {{ $bank->difficulty }}</span>
                        <h3 class="font-extrabold text-base text-slate-900">{{ $bank->title }}</h3>
                    </div>
                    @if($bank->attempts->count() > 0)
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                            Skor Terakhir: {{ $bank->attempts->first()->score }} / {{ $bank->attempts->first()->max_score }}
                        </span>
                    @endif
                </div>

                @foreach($bank->questions as $idx => $q)
                    <div class="bg-white p-4 rounded-xl border border-slate-200/70 space-y-2">
                        <div class="text-xs font-bold text-slate-800">{{ $idx + 1 }}. {{ $q->question_text }} ({{ $q->points }} poin)</div>
                        @if($q->options->count() > 0)
                            <div class="space-y-1.5 pt-1">
                                @foreach($q->options as $opt)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                        <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt->id }}" required>
                                        {{ $opt->option_text }}
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <input type="text" name="answers[{{ $q->id }}]" placeholder="{{ $q->question_type === 'numeric' ? 'Masukkan angka penuh...' : 'Tulis jawaban...' }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs" required />
                        @endif
                    </div>
                @endforeach

                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition">
                    Submit & Lihat Skor
                </button>
            </form>
        @empty
            <p class="text-xs text-slate-500">Belum ada bank soal tersedia untuk program Anda.</p>
        @endforelse
    </div>
</div>
@endsection
