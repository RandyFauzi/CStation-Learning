@extends('layouts.public')

@section('title', 'CStation Learning - Les Akuntansi, Pajak & Excel')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 pt-12 pb-10 text-center">
    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-100 text-[#F96B27] text-xs font-extrabold tracking-wide mb-5">
        ✨ CStation Accounting · LMS & Les Praktisi
    </span>

    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
        {{ $hero['title'] ?? 'Belajar Akuntansi & Pajak Tanpa Bingung.' }}
    </h1>

    <p class="mt-5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
        {{ $hero['subtitle'] ?? '' }}
    </p>

    <form action="{{ route('programs.index') }}" method="GET"
        class="mt-8 max-w-xl mx-auto bg-white rounded-full p-2 shadow-md shadow-orange-900/5 border border-orange-100 flex items-center gap-2">
        <input type="text" name="q" placeholder="Cari program: Akuntansi Dasar, Pajak, Excel..."
            class="flex-1 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none px-4" />
        <button type="submit" class="w-10 h-10 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white flex items-center justify-center transition font-bold">
            &rarr;
        </button>
    </form>

    <div class="mt-10 flex justify-center">
        <div class="relative bg-[#8B5CF6] text-white px-8 py-4 rounded-t-[2.5rem] rounded-b-2xl shadow-lg inline-flex items-center gap-4">
            <div class="flex gap-2">
                <span class="w-4 h-4 rounded-full bg-white inline-flex items-center justify-center"><span class="w-2 h-2 rounded-full bg-slate-900"></span></span>
                <span class="w-4 h-4 rounded-full bg-white inline-flex items-center justify-center"><span class="w-2 h-2 rounded-full bg-slate-900"></span></span>
            </div>
            <span class="text-sm font-bold">2 Jalur Belajar: Les Privat/Kelompok + Membership Mandiri per Program</span>
        </div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-[#FFD93D] text-slate-900 flex items-center justify-center mb-5 text-2xl font-extrabold">💡</div>
            <h3 class="text-lg font-extrabold text-slate-900">Materi Terstruktur</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Dari persamaan dasar akuntansi hingga rekonsiliasi pajak & studi kasus Excel yang siap pakai.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-[#F96B27] text-white flex items-center justify-center mb-5 text-2xl font-extrabold">📝</div>
            <h3 class="text-lg font-extrabold text-slate-900">Tugas & Bank Soal</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Latihan soal unlimited dengan live scoring otomatis, plus tugas esai/Excel yang dikoreksi tutor.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-[#8B5CF6] text-white flex items-center justify-center mb-5 text-2xl font-extrabold">📊</div>
            <h3 class="text-lg font-extrabold text-slate-900">Pantau Progres</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Resume video di detik terakhir, simpan timestamp bookmark penting, dan akses hingga 1 bulan setelah les selesai.
            </p>
        </div>
    </div>
</section>

<section id="membership" class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900">Program CStation Learning</h2>
            <p class="text-sm text-slate-600 mt-1">Pilih les bersama tutor atau membership mandiri per program.</p>
        </div>
        <a href="{{ route('schedule.public') }}" class="text-sm font-bold text-[#F96B27] hover:underline">
            Cek Jadwal Tersedia (WITA) &rarr;
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($programs as $program)
            @php $plan = $program->membershipPlans->first(); @endphp
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:border-orange-300 transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">{{ $program->category_label }}</span>
                        <span class="text-xs font-semibold text-slate-400 uppercase">
                            {{ $program->status === 'coming_soon' ? 'Segera Hadir' : $program->level }}
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900">{{ $program->title }}</h3>
                    <p class="text-sm text-slate-600 mt-2">{{ $program->subtitle }}</p>

                    @if($plan)
                        <div class="mt-4 p-3 rounded-2xl bg-[#FBF9F5] border border-orange-100">
                            <div class="text-xs text-slate-500 font-semibold">Membership Mandiri</div>
                            <div class="text-base font-extrabold text-slate-900">
                                Rp {{ number_format($plan->price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-slate-500">/ {{ $plan->duration_months }} bulan</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex flex-col gap-2.5">
                    <a href="{{ route('programs.show', $program->slug) }}"
                       class="w-full text-center py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition">
                        Lihat Silabus & Detail
                    </a>
                    @if($program->whatsapp_url)
                        <a href="{{ $program->whatsapp_url }}" target="_blank" rel="noreferrer"
                           class="w-full text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                            Daftar / Konsultasi WhatsApp
                        </a>
                    @else
                        <a href="{{ route('schedule.public') }}"
                           class="w-full text-center py-2.5 rounded-xl bg-orange-50 text-[#F96B27] text-xs font-bold">
                            Lihat Jadwal Les (WITA)
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
