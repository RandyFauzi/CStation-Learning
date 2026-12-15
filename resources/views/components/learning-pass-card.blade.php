@props(['plan'])

@php
    $slug = $plan->program->slug ?? '';
    $category = $plan->program->category_label ?? 'Program';

    $illustrationMap = [
        'akuntansi-dasar' => ['file' => 'accounting-basic.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
        'akuntansi-perusahaan-dagang' => ['file' => 'financial-accounting.webp', 'glow' => 'bg-[#FCE7DF]', 'pill' => 'bg-[#FCE7DF] text-[#9A3412]'],
        'akuntansi-keuangan' => ['file' => 'financial-accounting.webp', 'glow' => 'bg-[#FCE7DF]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
        'pajak-dasar' => ['file' => 'tax-basic.webp', 'glow' => 'bg-[#E5F5E9]', 'pill' => 'bg-[#E5F5E9] text-[#166534]'],
        'akuntansi-perpajakan' => ['file' => 'tax-accounting.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#E0F4E5] text-[#166534]'],
        'excel-untuk-akuntansi' => ['file' => 'excel-accounting.webp', 'glow' => 'bg-[#FFF3CD]', 'pill' => 'bg-[#FFF3CD] text-[#854D0E]'],
    ];

    $visual = $illustrationMap[$slug] ?? ['file' => 'accounting-basic.webp', 'glow' => 'bg-[#EFE5FD]', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'];
    $hasAccess = $plan->access_summary['has_access'] ?? false;
    $durationText = $plan->duration_months == 1 ? 'Satu bulan' : $plan->duration_months . ' bulan';
@endphp

<article class="relative bg-white rounded-[18px] border border-[#E9E4EF] shadow-[0_4px_20px_rgba(32,29,41,0.04)] hover:border-[#9561D9]/60 transition-all duration-200 flex flex-col justify-between h-full">
    <!-- Top Section: Soft Corner Glow + Category, Title & 3D Clay Illustration -->
    <div class="relative p-5 pb-3 flex items-start justify-between gap-2 overflow-hidden rounded-t-[18px]">
        <!-- Soft pastel glow behind illustration -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-8 -right-8 w-44 h-44 rounded-full {{ $visual['glow'] }} opacity-65 blur-2xl"></div>

        <div class="relative z-10 min-w-0 flex-1 space-y-2.5 pr-1">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $visual['pill'] }}">
                {{ $category }}
            </span>
            <h3 class="text-[20px] font-extrabold text-[#201D29] leading-[1.2] tracking-tight">
                {{ $plan->program->title ?? $plan->name }}
            </h3>
        </div>

        <div class="relative z-10 w-24 h-24 sm:w-28 sm:h-28 shrink-0 flex items-center justify-center">
            <img src="{{ asset('images/learning-pass/assets/' . $visual['file']) }}"
                 alt=""
                 loading="lazy"
                 class="w-full h-full object-contain drop-shadow-sm" />
        </div>
    </div>

    <!-- Middle Section: 2-row Compact Benefits matching reference -->
    <div class="px-5 pb-3.5 space-y-2 text-[11.5px] font-medium text-slate-600">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>{{ $durationText }}</span>
            </div>
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polygon points="10 9 15 12 10 15 10 9"/></svg>
                <span>Video rekaman</span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Modul PDF</span>
            </div>
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                <span>File latihan</span>
            </div>
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                <span>Bank soal</span>
            </div>
        </div>
    </div>

    <!-- Ticket Perforated Divider with Clean Semicircular Notches -->
    <div class="relative flex items-center h-5">
        <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border-r border-[#E9E4EF] -ml-2.5 shrink-0"></span>
        <div class="flex-1 border-t border-dashed border-[#DFD8EA] mx-1.5"></div>
        <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border-l border-[#E9E4EF] -mr-2.5 shrink-0"></span>
    </div>

    <!-- Bottom Section: Non-clipping Price & Compact Accessible CTA -->
    <div class="px-5 pb-5 pt-2.5 flex flex-wrap items-center justify-between gap-2.5">
        <div class="text-[20px] sm:text-[21px] font-extrabold text-[#201D29] tracking-tight whitespace-nowrap shrink-0">
            Rp {{ number_format($plan->price, 0, ',', '.') }}
        </div>

        @if($hasAccess)
            <span class="inline-flex items-center gap-1 px-3 min-h-[40px] rounded-full bg-[#E0F4E5] text-[#166534] text-xs font-extrabold whitespace-nowrap shrink-0">
                ✓ Aktif
            </span>
        @else
            <button type="button"
                @click="openCheckout({{ $plan->id }}, '{{ addslashes($plan->name) }}', '{{ number_format($plan->price, 0, ',', '.') }}')"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 min-h-[44px] rounded-full bg-[#8242C5] hover:bg-[#6E34AC] focus:outline-none focus:ring-2 focus:ring-[#9561D9] focus:ring-offset-2 text-white text-[11.5px] font-bold whitespace-nowrap shrink-0 transition cursor-pointer">
                <span>Pilih &amp; Upload Bukti</span>
                <span aria-hidden="true">&rarr;</span>
            </button>
        @endif
    </div>
</article>
