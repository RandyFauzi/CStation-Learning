@extends('layouts.student')

@section('title', 'Admin Back-Office - CStation Learning')
@section('page_title', 'Admin Back-Office')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach(['Students' => $stats['students'], 'Tutors' => $stats['tutors'], 'Programs' => $stats['programs'], 'Enrollments' => $stats['active_enrollments'], 'Memberships' => $stats['active_subscriptions'], 'Pending Bayar' => $stats['pending_payments']] as $label => $val)
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">{{ $label }}</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $val }}</div>
            </div>
        @endforeach
    </div>

    <!-- Payment Verification -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">Verifikasi Pembayaran Membership</h2>
        @forelse($pendingTransactions as $tx)
            <div class="flex flex-wrap items-center justify-between gap-3 p-4 mb-2 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                <div>
                    <div class="font-extrabold text-slate-900">{{ $tx->transaction_code }} · {{ $tx->user->name }} ({{ $tx->program->title }})</div>
                    <div class="text-slate-500 mt-0.5">Rp {{ number_format($tx->amount, 0, ',', '.') }} · Status: <strong>{{ $tx->status }}</strong></div>
                </div>
                @if($tx->status === 'pending')
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.payments.verify', $tx->id) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="decision" value="approved">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold">✓ Setujui & Aktifkan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.verify', $tx->id) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="decision" value="rejected">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600 text-white font-bold">✕ Tolak</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-xs text-slate-500">Tidak ada transaksi pembayaran.</p>
        @endforelse
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Daftarkan Murid ke Les (Enrollment)</h3>
            <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-3 text-xs">
                @csrf
                <select name="user_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    @foreach($students as $s) <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option> @endforeach
                </select>
                <select name="program_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    @foreach($programs as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                </select>
                <select name="tutor_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    <option value="">-- Pilih Tutor --</option>
                    @foreach($tutors as $t) <option value="{{ $t->id }}">{{ $t->name }}</option> @endforeach
                </select>
                <input type="hidden" name="class_type" value="private">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F96B27] text-white font-bold">Buat Enrollment</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Kelola Slot Jadwal Publik (WITA)</h3>
            <form method="POST" action="{{ route('admin.slots.store') }}" class="grid grid-cols-2 gap-2.5 text-xs mb-4">
                @csrf
                <select name="day_of_week" class="px-3 py-2 rounded-xl border border-slate-200">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d) <option value="{{ $d }}">{{ $d }}</option> @endforeach
                </select>
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-200">
                    <option value="available">Tersedia</option>
                    <option value="booked">Terisi</option>
                    <option value="closed">Tidak dibuka</option>
                </select>
                <input type="time" name="start_time" value="19:00" class="px-3 py-2 rounded-xl border border-slate-200" required />
                <input type="time" name="end_time" value="20:30" class="px-3 py-2 rounded-xl border border-slate-200" required />
                <input type="hidden" name="class_mode" value="private">
                <button type="submit" class="col-span-2 py-2 rounded-xl bg-slate-900 text-white font-bold">+ Tambah Slot WITA</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-900 mb-4">Pengaturan WhatsApp Bisnis, Rekening & Landing Page</h3>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="grid sm:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp Resmi (628xxxx)</label>
                <input type="text" name="whatsapp_business_number" value="{{ $settings['whatsapp_business_number'] }}" placeholder="6281234567890" class="w-full px-3 py-2 rounded-xl border border-slate-200" />
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Info Rekening Transfer Manual</label>
                <input type="text" name="bank_transfer_info" value="{{ $settings['bank_transfer_info'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200" />
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul Hero Landing Page</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200" />
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Sub-judul Hero</label>
                <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200" />
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F96B27] text-white font-bold">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
