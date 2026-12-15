@extends('layouts.student')

@section('title', 'Membership - CStation Learning')
@section('page_title', 'Membership')

@section('content')
<div class="space-y-8"
     x-data="{
         selectedPlanId: null,
         selectedPlanName: '',
         selectedPlanPrice: '',
         openCheckout(id, name, price) {
             this.selectedPlanId = id;
             this.selectedPlanName = name;
             this.selectedPlanPrice = price;
         },
         closeCheckout() {
             this.selectedPlanId = null;
         }
     }"
     @keydown.escape.window="closeCheckout()">

    <!-- Page Header -->
    <div>
        <h1 class="text-[24px] sm:text-[28px] font-extrabold text-[#201D29] tracking-tight">Membership</h1>
        <p class="text-[13.5px] text-slate-500 mt-1">
            Pilih program belajar yang sesuai dengan tujuanmu.
        </p>
    </div>

    <!-- Learning Pass Ticket Grid (3 col desktop centered bottom row, 2 col tablet, 1 col mobile) -->
    <div class="flex flex-wrap justify-center gap-5">
        @foreach($plans as $plan)
            <div class="w-full md:w-[calc(50%-10px)] xl:w-[calc(33.333%-14px)]">
                <x-learning-pass-card :plan="$plan" />
            </div>
        @endforeach
    </div>

    <!-- Existing Bank Transfer & Mayar Info Banner -->
    @if($bankTransferInfo)
        <div class="bg-[#EFE5FD]/70 border border-[#E9E4EF] rounded-[18px] p-4 sm:p-5 text-[13px] text-[#201D29]">
            <div class="font-extrabold">Info Pembayaran Manual &amp; Verifikasi</div>
            <p class="mt-1 text-slate-700">{{ $bankTransferInfo }}</p>
            <p class="mt-1 text-xs text-slate-500">
                Status awal transaksi adalah <strong>Pending</strong>. Akses membership aktif setelah Admin memverifikasi bukti transfer (tidak ada auto-renewal).
                {{ $mayarEnabled ? 'Integrasi Mayar aktif.' : '' }}
            </p>
        </div>
    @endif

    <!-- Accessible Checkout / Upload Proof Modal -->
    <div x-show="selectedPlanId" x-cloak
         class="fixed inset-0 z-50 bg-[#201D29]/45 backdrop-blur-xs flex items-center justify-center p-4"
         role="dialog" aria-modal="true">
        <div @click.outside="closeCheckout()" class="bg-white rounded-[18px] border border-[#E9E4EF] p-6 max-w-lg w-full shadow-xl">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[11px] font-bold">Upload Bukti Transfer</span>
                    <h2 class="text-lg font-extrabold text-[#201D29] mt-1.5" x-text="selectedPlanName"></h2>
                    <p class="text-xs font-bold text-[#8242C5] mt-0.5">Total: Rp <span x-text="selectedPlanPrice"></span></p>
                </div>
                <button type="button" @click="closeCheckout()"
                        class="w-9 h-9 rounded-xl bg-[#FAF8F5] hover:bg-[#EFE5FD] text-slate-500 hover:text-[#201D29] font-bold text-sm focus:outline-none focus:ring-2 focus:ring-[#9561D9]">
                    ✕
                </button>
            </div>

            <form :action="'/memberships/' + selectedPlanId + '/checkout'" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#201D29] mb-1">Nama Pengirim</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] focus:border-[#9561D9] focus:outline-none text-sm" />
                        @error('sender_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#201D29] mb-1">Bank / E-Wallet</label>
                        <input type="text" name="sender_bank" value="{{ old('sender_bank') }}" placeholder="BCA / Mandiri / QRIS" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] focus:border-[#9561D9] focus:outline-none text-sm" />
                        @error('sender_bank') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#201D29] mb-1">Bukti Transfer (JPG/PNG/PDF, max 4MB)</label>
                    <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-[#EFE5FD] file:text-[#6B3FA0] file:font-bold hover:file:bg-[#E2D0FA]" />
                    @error('proof_file') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#201D29] mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Catatan tambahan untuk Admin..."
                           class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] focus:border-[#9561D9] focus:outline-none text-sm" />
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="closeCheckout()" class="px-4 min-h-[44px] rounded-xl bg-[#FAF8F5] text-slate-700 text-xs font-bold">
                        Batal
                    </button>
                    <button type="submit" class="px-5 min-h-[44px] rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] focus:outline-none focus:ring-2 focus:ring-[#9561D9] text-white text-xs font-bold transition">
                        Kirim Bukti Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="bg-white rounded-[18px] p-5 border border-[#E9E4EF]">
        <h2 class="text-base font-extrabold text-[#201D29] mb-4">Riwayat Transaksi Membership</h2>
        @forelse($transactions as $tx)
            <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 mb-2 rounded-xl bg-[#FAF8F5] border border-[#E9E4EF] text-sm">
                <div>
                    <div class="font-bold text-[#201D29]">{{ $tx->transaction_code }} · {{ $tx->program->title }}</div>
                    <div class="text-xs text-slate-500">
                        Rp {{ number_format($tx->amount, 0, ',', '.') }} · {{ $tx->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $tx->status === 'approved' ? 'bg-[#E0F4E5] text-[#166534]' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-[#FFF3CD] text-[#854D0E]') }}">
                    {{ $tx->status }}
                </span>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada transaksi pembayaran.</p>
        @endforelse
    </div>
</div>
@endsection
