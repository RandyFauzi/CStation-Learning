@props(['plan'])

@php
    $slug = $plan->program->slug ?? '';
    $category = $plan->program->category_label ?? 'Program';

    $illustrationMap = [
        'akuntansi-dasar' => ['file' => 'accounting-basic.webp', 'tint' => 'from-[#EFE5FD]/70 to-white', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
        'akuntansi-keuangan' => ['file' => 'financial-accounting.webp', 'tint' => 'from-[#FCE7DF]/70 to-white', 'pill' => 'bg-[#FCE7DF] text-[#9A3412]'],
        'pajak-dasar' => ['file' => 'tax-basic.webp', 'tint' => 'from-[#E5F5E9]/70 to-white', 'pill' => 'bg-[#E5F5E9] text-[#166534]'],
        'akuntansi-perpajakan' => ['file' => 'tax-accounting.webp', 'tint' => 'from-[#EFE5FD]/70 to-white', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'],
        'excel-untuk-akuntansi' => ['file' => 'excel-accounting.webp', 'tint' => 'from-[#FFF3CD]/70 to-white', 'pill' => 'bg-[#FFF3CD] text-[#854D0E]'],
    ];

    $visual = $illustrationMap[$slug] ?? ['file' => 'accounting-basic.webp', 'tint' => 'from-[#EFE5FD]/70 to-white', 'pill' => 'bg-[#EFE5FD] text-[#6B3FA0]'];
    $hasAccess = $plan->access_summary['has_access'] ?? false;
    $durationText = $plan->duration_months == 1 ? '1 bulan' : $plan->duration_months . ' bulan';
@endphp

<article class="relative bg-white rounded-[18px] border border-[#E9E4EF] shadow-[0_2px_12px_rgba(32,29,41,0.04)] hover:border-[#9561D9]/60 transition-all duration-200 flex flex-col justify-between h-full overflow-hidden">
    <!-- Top Section: Category, Title & 3D Clay Illustration -->
    <div class="bg-gradient-to-br {{ $visual['tint'] }} p-5 pb-4 flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1 space-y-2.5">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $visual['pill'] }}">
                {{ $category }}
            </span>
            <h3 class="text-[19px] sm:text-[21px] font-extrabold text-[#201D29] leading-snug tracking-tight">
                {{ $plan->program->title ?? $plan->name }}
            </h3>
        </div>

        <div class="w-24 h-24 sm:w-28 sm:h-28 shrink-0 flex items-center justify-center">
            <img src="{{ asset('images/learning-pass/assets/' . $visual['file']) }}"
                 alt=""
                 loading="lazy"
                 class="w-full h-full object-contain drop-shadow-sm" />
        </div>
    </div>

    <!-- Middle Section: Concise Benefits with Outline Icons -->
    <div class="px-5 py-3.5 grid grid-cols-2 gap-x-3 gap-y-2 text-[12.5px] font-medium text-slate-600">
        <div class="flex items-center gap-2 min-w-0">
            <svg class="w-4 h-4 text-[#9561D9] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span class="truncate">{{ $durationText }}</span>
        </div>
        <div class="flex items-center gap-2 min-w-0">
            <svg class="w-4 h-4 text-[#9561D9] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polygon points="10 9 15 12 10 15 10 9"/></svg>
            <span class="truncate">Video rekaman</span>
        </div>
        <div class="flex items-center gap-2 min-w-0">
            <svg class="w-4 h-4 text-[#9561D9] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span class="truncate">Modul PDF</span>
        </div>
        <div class="flex items-center gap-2 min-w-0">
            <svg class="w-4 h-4 text-[#9561D9] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            <span class="truncate">File latihan</span>
        </div>
        <div class="flex items-center gap-2 col-span-2 min-w-0">
            <svg class="w-4 h-4 text-[#9561D9] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <span class="truncate">Bank soal &amp; pembahasan</span>
        </div>
    </div>

    <!-- Ticket Perforated Divider with Left/Right Semicircular Notches -->
    <div class="relative flex items-center my-1">
        <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border border-[#E9E4EF] -ml-2.5 shrink-0"></span>
        <div class="flex-1 border-t border-dashed border-[#E9E4EF] mx-1"></div>
        <span aria-hidden="true" class="w-5 h-5 rounded-full bg-[#FAF8F5] border border-[#E9E4EF] -mr-2.5 shrink-0"></span>
    </div>

    <!-- Bottom Section: Dynamic Price & CTA -->
    <div class="p-5 pt-3 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <div class="text-[24px] sm:text-[26px] font-extrabold text-[#201D29] tracking-tight leading-none">
                Rp {{ number_format($plan->price, 0, ',', '.') }}
            </div>
        </div>

        @if($hasAccess)
            <span class="inline-flex items-center gap-1.5 px-3.5 min-h-[44px] rounded-xl bg-[#E0F4E5] text-[#166534] text-xs font-extrabold shrink-0">
                ✓ Aktif
            </span>
        @else
            <button type="button"
                @click="openCheckout({{ $plan->id }}, '{{ addslashes($plan->name) }}', '{{ number_format($plan->price, 0, ',', '.') }}')"
                class="inline-flex items-center justify-center gap-1.5 px-4 min-h-[44px] rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] focus:outline-none focus:ring-2 focus:ring-[#9561D9] focus:ring-offset-2 text-white text-xs font-bold transition shrink-0 cursor-pointer">
                <span>Pilih &amp; Upload Bukti</span>
                <span aria-hidden="true">&rarr;</span>
            </button>
        @endif
    </div>
</article>
