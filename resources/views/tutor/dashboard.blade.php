@extends('layouts.student')

@section('title', 'Panel Tutor - CStation Learning')
@section('page_title', 'Panel Tutor')

@section('content')
<div class="space-y-6" x-data="{ tab: 'classes' }">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-3xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-indigo-100 text-[11px] font-bold uppercase tracking-wider mb-2">
                {{ $isAdmin ? 'Tutor Workspace (Mode Pengawasan Admin)' : 'Tutor Workspace' }}
            </span>
            <h2 class="text-2xl font-extrabold tracking-tight">Bimbingan Kelas & Penilaian Tugas</h2>
            <p class="text-xs text-indigo-100/90 mt-1">
                Tandai sesi selesai untuk menghitung masa akses 1 bulan kalender murid, buat tugas baru, dan berikan koreksi.
            </p>
        </div>
        <button type="button" @click="tab = 'create_assignment'" class="px-4 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition shrink-0">
            + Buat Tugas Baru
        </button>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Kelas Aktif</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['assigned_classes'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Sesi Completed</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['completed_sessions'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F96B27] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Sesi Terjadwal</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['scheduled_sessions'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border {{ $stats['pending_submissions'] > 0 ? 'border-amber-300 bg-amber-50/40' : 'border-slate-200/80' }} shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Perlu Dinilai</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['pending_submissions'] }}</div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-sm">
        <button type="button" @click="tab = 'classes'"
            :class="tab === 'classes' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Kelas & Sesi Les
        </button>
        <button type="button" @click="tab = 'submissions'"
            :class="tab === 'submissions' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            Antrean Penilaian Tugas
            @if($stats['pending_submissions'] > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-white text-indigo-700 text-[10px]">{{ $stats['pending_submissions'] }}</span>
            @endif
        </button>
        <button type="button" @click="tab = 'create_assignment'"
            :class="tab === 'create_assignment' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            + Buat Tugas Baru
        </button>
    </div>

    <!-- TAB 1: KELAS & SESI LES -->
    <div x-show="tab === 'classes'" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <div class="mb-5">
            <h3 class="text-lg font-extrabold text-slate-900">Kelas & Murid yang Ditugaskan</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Menandai sesi sebagai <strong>Completed</strong> otomatis menghitung ulang masa akses <strong>1 bulan kalender</strong> setelah sesi terakhir (sesi <em>Cancelled/Rescheduled</em> diabaikan).
            </p>
        </div>

        @forelse($enrollments as $enr)
            <div class="p-5 mb-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <div class="font-extrabold text-base text-slate-900">{{ $enr->user->name }} · {{ $enr->program->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Tutor: <strong>{{ $enr->tutor?->name ?? 'Belum ditetapkan' }}</strong> ·
                            Tipe: {{ ucfirst($enr->class_type) }} ·
                            Batas Akses: <strong>{{ $enr->access_expires_at?->timezone('Asia/Makassar')->format('d M Y') ?? 'Aktif selama les' }}</strong>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">{{ $enr->status }}</span>
                </div>

                <div class="space-y-2">
                    @forelse($enr->sessions as $s)
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-white p-3.5 rounded-xl border border-slate-200/70 text-xs">
                            <div>
                                <span class="font-bold text-slate-800">{{ $s->title }}</span>
                                <span class="text-slate-500 ml-1">({{ $s->session_date->format('d M Y') }})</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full font-bold uppercase {{ $s->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($s->status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-slate-600') }}">
                                    {{ $s->status }}
                                </span>
                                @if($s->status !== 'completed')
                                    <form method="POST" action="{{ route('tutor.sessions.status', $s->id) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">✓ Completed</button>
                                    </form>
                                @endif
                                @if($s->status === 'scheduled')
                                    <form method="POST" action="{{ route('tutor.sessions.status', $s->id) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rescheduled">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-bold">Reschedule</button>
                                    </form>
                                    <form method="POST" action="{{ route('tutor.sessions.status', $s->id) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-700 font-bold">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada sesi pertemuan terjadwal untuk enrollment ini.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="py-12 text-center border-2 border-dashed border-slate-200 rounded-2xl">
                <p class="text-sm font-bold text-slate-700">Belum ada kelas atau murid yang ditugaskan</p>
                <p class="text-xs text-slate-400 mt-1">Admin dapat menugaskan murid ke tutor melalui menu Panel Admin &rarr; Enrollment.</p>
            </div>
        @endforelse
    </div>

    <!-- TAB 2: ANTREAN PENILAIAN TUGAS -->
    <div x-show="tab === 'submissions'" x-cloak class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Antrean Penilaian Tugas</h3>
        @forelse($submissions as $sub)
            <form method="POST" action="{{ route('tutor.submissions.grade', $sub->id) }}" class="p-5 mb-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3 text-xs">
                @csrf @method('PATCH')
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="font-extrabold text-sm text-slate-900">{{ $sub->student->name }} — {{ $sub->assignment->title }}</div>
                    <span class="px-2.5 py-1 rounded-full font-bold uppercase {{ $sub->status === 'graded' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $sub->status }}
                    </span>
                </div>
                <div class="p-3 rounded-xl bg-white border border-slate-200/70 text-slate-700">
                    {{ $sub->answer_text ?: '(Murid melampirkan file jawaban)' }}
                </div>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <input type="number" name="score" value="{{ $sub->score ?? 85 }}" min="0" max="{{ $sub->assignment->max_score }}" placeholder="Skor" class="w-24 px-3 py-2 rounded-xl border border-slate-200 bg-white font-bold" required />
                    <select name="status" class="px-3 py-2 rounded-xl border border-slate-200 bg-white font-bold">
                        <option value="graded" @selected($sub->status === 'graded')>Dinilai (Graded)</option>
                        <option value="revision_requested" @selected($sub->status === 'revision_requested')>Minta Revisi</option>
                    </select>
                    <input type="text" name="tutor_feedback" value="{{ $sub->tutor_feedback }}" placeholder="Tulis komentar / koreksi tutor..." class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 bg-white" />
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold transition">Simpan Nilai</button>
                </div>
            </form>
        @empty
            <div class="py-12 text-center border-2 border-dashed border-slate-200 rounded-2xl">
                <p class="text-sm font-bold text-slate-700">Belum ada submission tugas dari murid</p>
                <p class="text-xs text-slate-400 mt-1">Jawaban esai atau file Excel/PDF yang dikirim murid akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    <!-- TAB 3: BUAT TUGAS BARU -->
    <div x-show="tab === 'create_assignment'" x-cloak class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Buat Tugas Baru untuk Murid</h3>
        <p class="text-xs text-slate-500 mb-5">Mendukung tipe jawaban pilihan ganda, isian angka, esai, maupun unggah file Excel/PDF.</p>
        <form method="POST" action="{{ route('tutor.assignments.store') }}" class="grid sm:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Program</label>
                <select name="program_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}">{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Tipe Jawaban</label>
                <select name="answer_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                    <option value="file_upload">Unggah Excel / PDF</option>
                    <option value="essay">Esai / Studi Kasus</option>
                    <option value="numeric">Isian Angka</option>
                    <option value="short_answer">Isian Singkat</option>
                    <option value="multiple_choice">Pilihan Ganda</option>
                    <option value="true_false">Benar / Salah</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1.5">Judul Tugas</label>
                <input type="text" name="title" required placeholder="Contoh: Latihan 2: Rekonsiliasi Bank" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-600 focus:outline-none" />
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 mb-1.5">Instruksi Tugas</label>
                <textarea name="instructions" rows="3" required placeholder="Jelaskan instruksi pengerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-600 focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Skor Maksimal</label>
                <input type="number" name="max_score" value="100" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50" />
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Deadline (Opsional)</label>
                <input type="datetime-local" name="due_at" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50" />
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition">
                    Publikasikan Tugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
