<!-- TAB 1: VERIFIKASI PEMBAYARAN -->
<div x-show="tab === 'overview'" class="bg-white rounded-2xl p-6 border border-[#E9E4EF]">
    <div class="mb-4">
        <h3 class="text-lg font-extrabold text-[#201D29]">Verifikasi Pembayaran Membership</h3>
        <p class="text-xs text-slate-500">Akses membership mandiri per program hanya aktif setelah Admin menyetujui bukti transfer.</p>
    </div>

    @forelse($pendingTransactions as $tx)
        <div class="flex flex-wrap items-center justify-between gap-4 p-4 mb-3 rounded-xl bg-[#FAF8F5] border border-[#E9E4EF] text-xs">
            <div>
                <div class="font-extrabold text-sm text-[#201D29]">{{ $tx->transaction_code }} · {{ $tx->user->name }}</div>
                <div class="text-slate-500 mt-0.5">
                    Program: <strong class="text-[#201D29]">{{ $tx->program->title }}</strong> ·
                    Rp {{ number_format($tx->amount, 0, ',', '.') }} · {{ $tx->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $tx->status === 'approved' ? 'bg-[#E0F4E5] text-[#166534]' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-[#FFF3CD] text-[#854D0E]') }}">
                    {{ $tx->status }}
                </span>
                @if($tx->status === 'pending')
                    <form method="POST" action="{{ route('admin.payments.verify', $tx->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" value="approved">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">✓ Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.verify', $tx->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" value="rejected">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold transition">✕ Tolak</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="py-10 text-center border-2 border-dashed border-[#E9E4EF] rounded-2xl">
            <p class="text-sm font-bold text-[#201D29]">Belum ada transaksi membership</p>
            <p class="text-xs text-slate-400 mt-1">Transaksi yang dikirim murid akan muncul di sini untuk diverifikasi.</p>
        </div>
    @endforelse
</div>
