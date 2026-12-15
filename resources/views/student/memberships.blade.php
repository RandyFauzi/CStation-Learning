@extends('layouts.student')

@section('title', 'Membership - CStation Learning')
@section('page_title', 'Membership Mandiri per Program')

@section('content')
<div class="space-y-8" x-data="{ selectedPlanId: null, selectedPlanName: '' }">
    <div class="bg-orange-50 border border-orange-200 rounded-3xl p-5 text-sm text-slate-700">
        <div class="font-extrabold text-slate-900">Info Pembayaran Manual & Mayar</div>
        <p class="mt-1 text-xs">{{ $bankTransferInfo }}</p>
        <p class="mt-1 text-xs text-slate-500">
            Status awal transaksi adalah <strong>Pending</strong>. Akses membership aktif setelah Admin memverifikasi bukti transfer (tidak ada auto-renewal).
            {{ $mayarEnabled ? 'Integrasi Mayar aktif.' : '(Integrasi otomatis Mayar disiapkan untuk fase berikutnya.)' }}
        </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($plans as $plan)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">{{ $plan->program->category_label }}</span>
                    <h3 class="text-lg font-extrabold text-slate-900 mt-3">{{ $plan->name }}</h3>
                    <p class="text-xs text-slate-500 mt-2">{{ $plan->description }}</p>
                    <div class="text-2xl font-extrabold text-slate-900 mt-4">
                        Rp {{ number_format($plan->price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-slate-500">/ {{ $plan->duration_months }} bln</span>
                    </div>
                </div>

                <div class="mt-6">
                    @if($plan->access_summary['has_access'] ?? false)
                        <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold">
                            ✓ Aktif ({{ $plan->access_summary['source'] }})
                        </div>
                    @else
                        <button type="button" @click="selectedPlanId = {{ $plan->id }}; selectedPlanName = '{{ addslashes($plan->name) }}'"
                                class="w-full py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition">
                            Pilih & Upload Bukti Transfer
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div x-show="selectedPlanId" x-cloak class="bg-white rounded-3xl p-6 border-2 border-[#F96B27] shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-slate-900">Konfirmasi Pembayaran: <span x-text="selectedPlanName"></span></h3>
            <button type="button" @click="selectedPlanId = null" class="text-xs font-bold text-slate-500">Tutup</button>
        </div>

        <form :action="'/memberships/' + selectedPlanId + '/checkout'" method="POST" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pengirim</label>
                <input type="text" name="sender_name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Bank / E-Wallet Pengirim</label>
                <input type="text" name="sender_bank" placeholder="BCA / Mandiri / QRIS" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Bukti Transfer (JPG/PNG/PDF, max 4MB)</label>
                <input type="file" name="proof_file" required class="w-full text-xs text-slate-600" />
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F96B27] text-white text-xs font-bold">Kirim Bukti Pembayaran</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-900 mb-4">Riwayat Transaksi Membership</h3>
        @forelse($transactions as $tx)
            <div class="flex items-center justify-between p-3.5 mb-2 rounded-2xl bg-slate-50 border border-slate-100 text-sm">
                <div>
                    <div class="font-bold text-slate-900">{{ $tx->transaction_code }} · {{ $tx->program->title }}</div>
                    <div class="text-xs text-slate-500">Rp {{ number_format($tx->amount, 0, ',', '.') }} ({{ $tx->payment_method }})</div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $tx->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                    {{ $tx->status }}
                </span>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada transaksi pembayaran.</p>
        @endforelse
    </div>
</div>
@endsection
