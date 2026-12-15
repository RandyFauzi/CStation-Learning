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

    @php
        $illustrationMap = [
            'akuntansi-dasar' => ['file' => 'accounting-basic.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
            'akuntansi-keuangan' => ['file' => 'financial-accounting.webp', 'glow' => 'bg-[#FCE7DF]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
            'pajak-dasar' => ['file' => 'tax-basic.webp', 'glow' => 'bg-[#E5F5E9]', 'pill' => 'bg-[#E5F5E9] text-[#166534]'],
            'akuntansi-perpajakan' => ['file' => 'tax-accounting.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#E0F4E5] text-[#166534]'],
            'excel-untuk-akuntansi' => ['file' => 'excel-accounting.webp', 'glow' => 'bg-[#FFF3CD]', 'pill' => 'bg-[#FFF3CD] text-[#854D0E]'],
        ];
    @endphp

    <div class="flex flex-wrap justify-center gap-5">
        @foreach($programs as $program)
            @php
                $plan = $program->membershipPlans->first();
                $visual = $illustrationMap[$program->slug] ?? ['file' => 'accounting-basic.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'];
            @endphp
            <article class="w-full md:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] bg-white rounded-[18px] border border-[#E9E4EF] shadow-[0_4px_20px_rgba(32,29,41,0.04)] hover:border-[#9561D9]/60 transition-all duration-200 flex flex-col justify-between">
                <!-- Top Section with Soft Glow & 3D Illustration -->
                <div class="relative p-5 pb-3 flex items-start justify-between gap-2 overflow-hidden rounded-t-[18px]">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-8 -right-8 w-44 h-44 rounded-full {{ $visual['glow'] }} opacity-65 blur-2xl"></div>

                    <div class="relative z-10 min-w-0 flex-1 space-y-2 pr-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $visual['pill'] }}">
                                {{ $program->category_label }}
                            </span>
                            @if($program->status === 'coming_soon')
                                <span class="text-[10px] font-bold uppercase text-amber-700 bg-[#FFF3CD] px-2 py-0.5 rounded-full">Segera Hadir</span>
                            @endif
                        </div>
                        <h3 class="text-[20px] font-extrabold text-[#201D29] leading-[1.2] tracking-tight">
                            {{ $program->title }}
                        </h3>
                    </div>

                    <div class="relative z-10 w-24 h-24 shrink-0 flex items-center justify-center">
                        <img src="{{ asset('images/learning-pass/assets/' . $visual['file']) }}"
                             alt=""
                             loading="lazy"
                             class="w-full h-full object-contain drop-shadow-sm" />
                    </div>
                </div>

                <!-- Subtitle -->
                <div class="px-5 pb-3">
                    <p class="text-[13px] text-slate-600 leading-relaxed">{{ $program->subtitle }}</p>
                </div>

                <!-- Ticket Perforated Divider -->
                <div class="relative flex items-center h-5">
                    <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border-r border-[#E9E4EF] -ml-2.5 shrink-0"></span>
                    <div class="flex-1 border-t border-dashed border-[#DFD8EA] mx-1.5"></div>
                    <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border-l border-[#E9E4EF] -mr-2.5 shrink-0"></span>
                </div>

                <!-- Bottom Price & CTAs -->
                <div class="p-5 pt-2.5 space-y-3">
                    @if($plan)
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-500">Membership Mandiri</span>
                            <div class="text-[20px] font-extrabold text-[#201D29] whitespace-nowrap">
                                Rp {{ number_format($plan->price, 0, ',', '.') }}<span class="text-xs font-normal text-slate-400">/{{ $plan->duration_months }} bln</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-2">
                        <a href="{{ route('programs.show', $program->slug) }}"
                           class="w-full inline-flex items-center justify-center min-h-[44px] rounded-full bg-[#8242C5] hover:bg-[#6E34AC] text-white text-xs font-bold transition">
                            Lihat Silabus &amp; Detail &rarr;
                        </a>
                        @if($program->whatsapp_url)
                            <a href="{{ $program->whatsapp_url }}" target="_blank" rel="noreferrer"
                               class="w-full inline-flex items-center justify-center min-h-[42px] rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                Konsultasi WhatsApp
                            </a>
                        @else
                            <a href="{{ route('schedule.public') }}"
                               class="w-full inline-flex items-center justify-center min-h-[40px] rounded-full bg-[#EFE5FD] hover:bg-[#E2D0FA] text-[#6B3FA0] text-xs font-bold transition">
                                Lihat Jadwal Les
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
