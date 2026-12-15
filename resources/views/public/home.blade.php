@extends('layouts.public')

@section('title', 'CStation Learning - Les Akuntansi, Pajak & Excel')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 pt-12 pb-8 text-center">
    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-xs font-extrabold tracking-wide mb-5">
        CStation Accounting · LMS &amp; Les Praktisi
    </span>

    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-[#201D29] leading-[1.12]">
        {{ $hero['title'] ?? 'Belajar Akuntansi & Pajak Tanpa Bingung.' }}
    </h1>

    <p class="mt-5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
        {{ $hero['subtitle'] ?? '' }}
    </p>

    <form action="{{ route('programs.index') }}" method="GET"
        class="mt-8 max-w-xl mx-auto bg-white rounded-full p-2 shadow-sm border border-[#EAE6F3] focus-within:border-[#9561D9] flex items-center gap-2 transition">
        <input type="text" name="q" placeholder="Cari program: Akuntansi Dasar, Pajak, Excel..."
            class="flex-1 bg-transparent text-sm text-[#201D29] placeholder:text-slate-400 focus:outline-none px-4" />
        <button type="submit" class="w-10 h-10 rounded-full bg-[#9561D9] hover:bg-[#7E4BC4] text-white flex items-center justify-center transition font-bold">
            &rarr;
        </button>
    </form>

    <div class="mt-10 flex justify-center">
        <img src="{{ asset('images/3d-assets/webp/mascot-peeking.webp') }}"
             alt="CStation Mascot"
             class="w-36 h-36 object-contain drop-shadow-lg -mb-6 relative z-10" />
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 pb-8">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-7 border border-[#EAE6F3] relative z-20">
            <div class="w-14 h-14 rounded-2xl bg-[#FFF5E1] flex items-center justify-center mb-5">
                <img src="{{ asset('images/3d-assets/webp/icon-idea.webp') }}" alt="" class="w-10 h-10 object-contain" />
            </div>
            <h3 class="text-lg font-extrabold text-[#201D29]">Materi Terstruktur</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Dari persamaan dasar akuntansi hingga rekonsiliasi pajak &amp; studi kasus Excel yang siap pakai.
            </p>
        </div>

        <div class="bg-white rounded-2xl p-7 border border-[#EAE6F3] relative z-20">
            <div class="w-14 h-14 rounded-2xl bg-[#F0E6FC] flex items-center justify-center mb-5">
                <img src="{{ asset('images/3d-assets/webp/icon-checklist.webp') }}" alt="" class="w-10 h-10 object-contain" />
            </div>
            <h3 class="text-lg font-extrabold text-[#201D29]">Tugas &amp; Bank Soal</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Latihan soal unlimited dengan live scoring otomatis, plus tugas esai/Excel yang dikoreksi tutor.
            </p>
        </div>

        <div class="bg-white rounded-2xl p-7 border border-[#EAE6F3] relative z-20">
            <div class="w-14 h-14 rounded-2xl bg-[#E8F6F3] flex items-center justify-center mb-5">
                <img src="{{ asset('images/3d-assets/webp/icon-progress.webp') }}" alt="" class="w-10 h-10 object-contain" />
            </div>
            <h3 class="text-lg font-extrabold text-[#201D29]">Pantau Progres</h3>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Resume video di detik terakhir, simpan timestamp bookmark penting, dan pantau perkembangan belajar.
            </p>
        </div>
    </div>
</section>

<section id="membership" class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-[#201D29]">Program CStation Learning</h2>
            <p class="text-sm text-slate-600 mt-1">Pilih les bersama tutor atau membership mandiri per program.</p>
        </div>
        <a href="{{ route('schedule.public') }}" class="text-sm font-bold text-[#9561D9] hover:underline">
            Cek Jadwal Tersedia &rarr;
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($programs as $program)
            @php $plan = $program->membershipPlans->first(); @endphp
            <div class="bg-white rounded-2xl p-6 border border-[#EAE6F3] flex flex-col justify-between hover:border-[#9561D9]/60 transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-xs font-bold">{{ $program->category_label }}</span>
                        <span class="text-xs font-semibold text-slate-400 uppercase">
                            {{ $program->status === 'coming_soon' ? 'Segera Hadir' : $program->level }}
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#201D29]">{{ $program->title }}</h3>
                    <p class="text-sm text-slate-600 mt-2">{{ $program->subtitle }}</p>

                    @if($plan)
                        <div class="mt-4 p-3 rounded-xl bg-[#FAF8F5] border border-[#EAE6F3]">
                            <div class="text-xs text-slate-500 font-semibold">Membership Mandiri</div>
                            <div class="text-base font-extrabold text-[#201D29]">
                                Rp {{ number_format($plan->price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-slate-500">/ {{ $plan->duration_months }} bulan</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex flex-col gap-2.5">
                    <a href="{{ route('programs.show', $program->slug) }}"
                       class="w-full text-center py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-sm font-bold transition">
                        Lihat Silabus &amp; Detail
                    </a>
                    @if($program->whatsapp_url)
                        <a href="{{ $program->whatsapp_url }}" target="_blank" rel="noreferrer"
                           class="w-full text-center py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                            Konsultasi WhatsApp
                        </a>
                    @else
                        <a href="{{ route('schedule.public') }}"
                           class="w-full text-center py-2.5 rounded-xl bg-[#F0E6FC] text-[#6B3FA0] text-xs font-bold">
                            Lihat Jadwal Les
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
