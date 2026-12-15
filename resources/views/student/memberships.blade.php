@extends('layouts.student')

@section('title', 'Membership - CStation Learning')
@section('page_title', 'Membership')

@section('content')
<div class="space-y-6" x-data="{ selectedPlanId: null, selectedPlanName: '' }">
    <div>
        <h1 class="text-2xl font-extrabold text-[#201D29]">Membership Mandiri</h1>
        <p class="text-xs text-slate-500 mt-0.5">Akses belajar mandiri per program dengan verifikasi pembayaran oleh Admin.</p>
    </div>

    <div class="bg-[#F0E6FC] border border-[#DFC9FA] rounded-2xl p-4 text-xs text-[#201D29]">
        <div class="font-extrabold">Info Pembayaran Transfer</div>
        <p class="mt-1 text-slate-700">{{ $bankTransferInfo }}</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($plans as $plan)
            <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3] flex flex-col justify-between">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-[11px] font-bold">{{ $plan->program->category_label }}</span>
                    <h3 class="text-base font-extrabold text-[#201D29] mt-3">{{ $plan->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1.5">{{ $plan->description }}</p>
                    <div class="text-2xl font-extrabold text-[#201D29] mt-4">
                        Rp {{ number_format($plan->price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-slate-400">/ {{ $plan->duration_months }} bln</span>
                    </div>
                </div>

                <div class="mt-5">
                    @if($plan->access_summary['has_access'] ?? false)
                        <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold">
                            ✓ Aktif ({{ $plan->access_summary['source'] }})
                        </div>
                    @else
                        <button type="button" @click="selectedPlanId = {{ $plan->id }}; selectedPlanName = '{{ addslashes($plan->name) }}'"
                                class="w-full py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                            Pilih &amp; Upload Bukti
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div x-show="selectedPlanId" x-cloak class="bg-white rounded-2xl p-6 border-2 border-[#9561D9]">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-extrabold text-[#201D29]">Konfirmasi Pembayaran: <span x-text="selectedPlanName"></span></h3>
            <button type="button" @click="selectedPlanId = null" class="text-xs font-bold text-slate-500">Tutup</button>
        </div>

        <form :action="'/memberships/' + selectedPlanId + '/checkout'" method="POST" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pengirim</label>
                <input type="text" name="sender_name" required class="w-full px-3.5 py-2 rounded-xl border border-[#EAE6F3] text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Bank / E-Wallet</label>
                <input type="text" name="sender_bank" placeholder="BCA / Mandiri / QRIS" required class="w-full px-3.5 py-2 rounded-xl border border-[#EAE6F3] text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Bukti Transfer (JPG/PNG/PDF, max 4MB)</label>
                <input type="file" name="proof_file" required class="w-full text-xs text-slate-600" />
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">Kirim Bukti Pembayaran</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#EAE6F3]">
        <h3 class="text-base font-extrabold text-[#201D29] mb-4">Riwayat Transaksi</h3>
        @forelse($transactions as $tx)
            <div class="flex items-center justify-between p-3.5 mb-2 rounded-xl bg-[#FAF8F5] border border-[#EAE6F3] text-sm">
                <div>
                    <div class="font-bold text-[#201D29]">{{ $tx->transaction_code }} · {{ $tx->program->title }}</div>
                    <div class="text-xs text-slate-500">Rp {{ number_format($tx->amount, 0, ',', '.') }}</div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $tx->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-[#FFD45A]/40 text-[#201D29]') }}">
                    {{ $tx->status }}
                </span>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada transaksi pembayaran.</p>
        @endforelse
    </div>
</div>
@endsection
