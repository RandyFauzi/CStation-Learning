<!-- TAB 5: PENGATURAN & AUDIT LOG -->
<div x-show="tab === 'settings'" x-cloak class="space-y-6">
    <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF]">
        <h3 class="text-base font-extrabold text-[#201D29] mb-4">Pengaturan WhatsApp Bisnis, Rekening &amp; Landing Page</h3>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="grid sm:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#201D29] mb-1.5">Nomor WhatsApp Resmi (628xxxx)</label>
                <input type="text" name="whatsapp_business_number" value="{{ $settings['whatsapp_business_number'] }}" placeholder="6281234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none" />
            </div>
            <div>
                <label class="block font-bold text-[#201D29] mb-1.5">Info Rekening Transfer Manual</label>
                <input type="text" name="bank_transfer_info" value="{{ $settings['bank_transfer_info'] }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none" />
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#201D29] mb-1.5">Judul Hero Landing Page</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none" />
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#201D29] mb-1.5">Sub-judul Hero Landing Page</label>
                <textarea name="hero_subtitle" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none">{{ $settings['hero_subtitle'] }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF]">
        <h3 class="text-base font-extrabold text-[#201D29] mb-4">Audit Log Aktivitas Penting</h3>
        <div class="space-y-2 text-xs">
            @forelse($auditLogs as $log)
                <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl bg-[#FAF8F5] border border-[#E9E4EF]">
                    <div>
                        <span class="font-bold text-[#201D29]">{{ $log->action }}</span>
                        <span class="text-slate-500">· {{ $log->target_type }} #{{ $log->target_id }}</span>
                        @if($log->reason) <span class="text-slate-600">({{ $log->reason }})</span> @endif
                    </div>
                    <div class="text-slate-400">
                        {{ $log->actor?->name ?? 'System' }} · {{ $log->created_at?->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                    </div>
                </div>
            @empty
                <p class="text-slate-500">Belum ada audit log tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
