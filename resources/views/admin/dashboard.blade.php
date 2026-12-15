@extends('layouts.student')

@section('title', 'Admin Back-Office - CStation Learning')
@section('page_title', 'Admin Back-Office')

@section('content')
<div class="space-y-6"
     x-data="{
         tab: 'overview',
         extendModalId: null,
         extendStudentName: '',
         programSearch: '',
         createProgramOpen: false,
         createTitle: '',
         createSlug: '',
         editProgram: null,
         syllabusProgram: null,
         openEditProgram(prog) { this.editProgram = prog; },
         openSyllabus(prog) { this.syllabusProgram = prog; }
     }"
     @keydown.escape.window="createProgramOpen = false; editProgram = null; syllabusProgram = null; extendModalId = null">
    <!-- Top Welcome Banner + Quick Stats -->
    <div class="bg-gradient-to-r from-[#F0E6FC] via-[#F7F1FE] to-[#FFF7E2] rounded-2xl p-6 border border-[#E6D6FA] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-white text-[#6B3FA0] text-[11px] font-bold uppercase tracking-wider mb-2">
                CStation Control Center
            </span>
            <h2 class="text-2xl font-extrabold text-[#201D29] tracking-tight">Kelola Platform CStation Learning</h2>
            <p class="text-xs text-slate-600 mt-1">
                Verifikasi pembayaran membership, kelola enrollment &amp; jadwal, atur program, dan pantau audit log.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 rounded-xl bg-white hover:bg-[#FAF8F5] border border-[#EAE6F3] text-[#201D29] text-xs font-bold transition">
                ↗ Website Publik
            </a>
            <a href="{{ route('schedule.public') }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                📅 Kalender Jadwal
            </a>
        </div>
    </div>

    <!-- 6 KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F96B27] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Students</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['students'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Tutors</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['tutors'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Programs</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['programs'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Enrollments</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['active_enrollments'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Memberships</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['active_subscriptions'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border {{ $stats['pending_payments'] > 0 ? 'border-amber-300 bg-amber-50/40' : 'border-slate-200/80' }} shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-slate-500">Pending Bayar</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $stats['pending_payments'] }}</div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 bg-white p-1.5 rounded-2xl border border-[#EAE6F3]">
        <button type="button" @click="tab = 'overview'"
            :class="tab === 'overview' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            Verifikasi Pembayaran
            @if($stats['pending_payments'] > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#FFD45A] text-[#201D29] text-[10px]">{{ $stats['pending_payments'] }}</span>
            @endif
        </button>
        <button type="button" @click="tab = 'enrollments'"
            :class="tab === 'enrollments' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Enrollment &amp; Jadwal
        </button>
        <button type="button" @click="tab = 'programs'"
            :class="tab === 'programs' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Program &amp; Kurikulum
        </button>
        <button type="button" @click="tab = 'users'"
            :class="tab === 'users' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            User &amp; Role
        </button>
        <button type="button" @click="tab = 'settings'"
            :class="tab === 'settings' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Pengaturan &amp; Audit Log
        </button>
    </div>

    <!-- TAB 1: VERIFIKASI PEMBAYARAN -->
    <div x-show="tab === 'overview'" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Verifikasi Pembayaran Membership</h3>
                <p class="text-xs text-slate-500">Akses membership mandiri per program hanya aktif setelah Admin menyetujui bukti transfer.</p>
            </div>
        </div>

        @forelse($pendingTransactions as $tx)
            <div class="flex flex-wrap items-center justify-between gap-4 p-4 mb-3 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs">
                <div>
                    <div class="font-extrabold text-sm text-slate-900">{{ $tx->transaction_code }} · {{ $tx->user->name }}</div>
                    <div class="text-slate-500 mt-0.5">
                        Program: <strong class="text-slate-800">{{ $tx->program->title }}</strong> ·
                        Rp {{ number_format($tx->amount, 0, ',', '.') }} · {{ $tx->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $tx->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-100 text-amber-800') }}">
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
            <div class="py-10 text-center border-2 border-dashed border-slate-200 rounded-2xl">
                <p class="text-sm font-bold text-slate-700">Belum ada transaksi membership</p>
                <p class="text-xs text-slate-400 mt-1">Transaksi yang dikirim murid akan muncul di sini untuk diverifikasi.</p>
            </div>
        @endforelse
    </div>

    <!-- TAB 2: ENROLLMENT & JADWAL WITA -->
    <div x-show="tab === 'enrollments'" x-cloak class="space-y-6">
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Form Enrollment -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-1">Daftarkan Murid ke Les (Enrollment)</h3>
                <p class="text-xs text-slate-500 mb-4">Tetapkan murid ke program dan tutor pembimbing.</p>
                <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Murid (Student)</label>
                        <select name="user_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none">
                            @foreach($students as $s) <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Program</label>
                        <select name="program_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none">
                            @foreach($programs as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tutor</label>
                            <select name="tutor_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                                <option value="">-- Pilih Tutor --</option>
                                @foreach($tutors as $t) <option value="{{ $t->id }}">{{ $t->name }}</option> @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Jenis Kelas</label>
                            <select name="class_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                                <option value="private">Privat</option>
                                <option value="group">Kelompok</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold transition">
                        + Buat Enrollment
                    </button>
                </form>
            </div>

            <!-- Form Jadwal WITA -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-1">Tambah Slot Jadwal Publik (WITA)</h3>
                <p class="text-xs text-slate-500 mb-4">Slot berstatus Tersedia dapat diklik calon murid menuju WhatsApp.</p>
                <form method="POST" action="{{ route('admin.slots.store') }}" class="grid grid-cols-2 gap-3 text-xs">
                    @csrf
                    <div class="col-span-2">
                        <label class="block font-bold text-slate-700 mb-1">Program (Opsional)</label>
                        <select name="program_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                            <option value="">Konsultasi / Les Umum</option>
                            @foreach($programs as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Hari</label>
                        <select name="day_of_week" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d) <option value="{{ $d }}">{{ $d }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status Awal</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                            <option value="available">Tersedia</option>
                            <option value="booked">Terisi</option>
                            <option value="closed">Tidak dibuka</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mulai (WITA)</label>
                        <input type="time" name="start_time" value="19:00" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50" required />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Selesai (WITA)</label>
                        <input type="time" name="end_time" value="20:30" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50" required />
                    </div>
                    <input type="hidden" name="class_mode" value="private">
                    <button type="submit" class="col-span-2 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                        + Tambah Slot WITA
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Enrollment & Perpanjangan Manual -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm overflow-x-auto">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Daftar Enrollment Aktif & Perpanjangan Manual</h3>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase">
                        <th class="py-2.5 px-3">Murid</th>
                        <th class="py-2.5 px-3">Program</th>
                        <th class="py-2.5 px-3">Tutor</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Batas Akses (WITA)</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($enrollments as $enr)
                        <tr>
                            <td class="py-3 px-3 font-bold text-slate-900">{{ $enr->user->name }}</td>
                            <td class="py-3 px-3">{{ $enr->program->title }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $enr->tutor?->name ?? '-' }}</td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold uppercase">{{ $enr->status }}</span></td>
                            <td class="py-3 px-3">{{ ($enr->manual_extension_until ?? $enr->access_expires_at)?->timezone('Asia/Makassar')->format('d M Y') ?? 'Aktif selama les' }}</td>
                            <td class="py-3 px-3 text-right">
                                <button type="button" @click="extendModalId = {{ $enr->id }}; extendStudentName = '{{ addslashes($enr->user->name) }}'"
                                    class="px-2.5 py-1 rounded-lg bg-orange-50 text-[#F96B27] font-bold hover:bg-orange-100">
                                    Perpanjang Manual
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Daftar Slot Jadwal -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm overflow-x-auto">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Daftar Slot Jadwal Publik (WITA)</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                @foreach($scheduleSlots as $slot)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-bold text-slate-900">{{ $slot->day_of_week }}, {{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }} WITA</div>
                            <div class="text-slate-500">{{ $slot->program?->title ?? 'Umum' }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.slots.update', $slot->id) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white font-bold">
                                <option value="available" @selected($slot->status === 'available')>Tersedia</option>
                                <option value="booked" @selected($slot->status === 'booked')>Terisi</option>
                                <option value="closed" @selected($slot->status === 'closed')>Tidak dibuka</option>
                            </select>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Perpanjangan Manual -->
    <div x-show="extendModalId" x-cloak class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-xl">
            <h3 class="text-base font-extrabold text-slate-900">Perpanjang Akses: <span x-text="extendStudentName"></span></h3>
            <p class="text-xs text-slate-500 mt-1">Alasan perpanjangan wajib diisi dan dicatat di Audit Log.</p>
            <form :action="'/admin/enrollments/' + extendModalId + '/extend'" method="POST" class="mt-4 space-y-3 text-xs">
                @csrf @method('PATCH')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Berlaku Sampai (Tanggal WITA)</label>
                    <input type="date" name="manual_extension_until" required class="w-full px-3 py-2 rounded-xl border border-slate-200" />
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alasan Perpanjangan</label>
                    <textarea name="extension_reason" rows="2" required placeholder="Contoh: Tambahan waktu persiapan ujian akhir" class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="extendModalId = null" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#F96B27] text-white font-bold">Simpan Perpanjangan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 3: PROGRAM & KURIKULUM (FULL WIDTH + POP-UP MODALS) -->
    <div x-show="tab === 'programs'" x-cloak class="space-y-5">
        <div class="bg-white rounded-2xl p-5 border border-[#E9E4EF] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-extrabold text-[#201D29]">Manajemen Program &amp; Kurikulum</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tambah, edit detail &amp; harga membership, atau tambahkan pertemuan silabus lewat pop-up.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <input type="text" x-model="programSearch" placeholder="Cari program..."
                       class="px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none text-xs w-48" />
                <button type="button" @click="createProgramOpen = true; createTitle = ''; createSlug = ''"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white text-xs font-bold transition cursor-pointer">
                    + Tambah Program
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E9E4EF] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAF8F5] border-b border-[#E9E4EF] text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Program</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Pertemuan</th>
                            <th class="py-3.5 px-4">Harga / Bln</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3EFFA] text-xs">
                        @foreach($programs as $prog)
                            @php
                                $planPrice = $prog->membershipPlans->first()?->price;
                                $modules = $prog->courses->flatMap->modules->sortBy('sort_order')->values();
                                $progPayload = [
                                    'id' => $prog->id,
                                    'title' => $prog->title,
                                    'slug' => $prog->slug,
                                    'category_label' => $prog->category_label,
                                    'subtitle' => $prog->subtitle,
                                    'description' => $prog->description,
                                    'target_audience' => $prog->target_audience,
                                    'level' => $prog->level,
                                    'session_count_info' => $prog->session_count_info,
                                    'price_display' => $prog->price_display,
                                    'plan_price' => $planPrice ? (int) $planPrice : '',
                                    'status' => $prog->status,
                                    'modules' => $modules->map(fn ($m) => ['id' => $m->id, 'title' => $m->title])->values(),
                                ];
                            @endphp
                            <tr x-show="programSearch === '' || '{{ strtolower($prog->title) }}'.includes(programSearch.toLowerCase())"
                                class="hover:bg-[#FAF8F5]/80 transition">
                                <td class="py-3.5 px-5 max-w-xs">
                                    <div class="font-extrabold text-sm text-[#201D29]">{{ $prog->title }}</div>
                                    <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $prog->subtitle }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[11px] font-bold">
                                        {{ $prog->category_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-slate-600">
                                    {{ $modules->count() }} Pertemuan
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-extrabold text-[#201D29]">
                                    {{ $planPrice ? 'Rp ' . number_format($planPrice, 0, ',', '.') : ($prog->price_display ?: '-') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.programs.update', $prog->id) }}">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="px-2.5 py-1 rounded-lg border border-[#E9E4EF] bg-white text-[11px] font-bold text-[#201D29] focus:border-[#9561D9] focus:outline-none">
                                            <option value="published" @selected($prog->status === 'published')>Published</option>
                                            <option value="coming_soon" @selected($prog->status === 'coming_soon')>Segera Hadir</option>
                                            <option value="draft" @selected($prog->status === 'draft')>Draft</option>
                                            <option value="archived" @selected($prog->status === 'archived')>Archived</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click='openEditProgram(@json($progPayload))'
                                                class="px-3 py-1.5 rounded-lg bg-[#EFE5FD] hover:bg-[#8242C5] text-[#6B3FA0] hover:text-white font-bold transition cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" @click='openSyllabus(@json($progPayload))'
                                                class="px-3 py-1.5 rounded-lg bg-[#FAF8F5] hover:bg-slate-200 border border-[#E9E4EF] text-[#201D29] font-bold transition cursor-pointer">
                                            Silabus ({{ $modules->count() }})
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH PROGRAM BARU -->
    <div x-show="createProgramOpen" x-cloak class="fixed inset-0 z-50 bg-[#201D29]/45 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div @click.outside="createProgramOpen = false" class="bg-white rounded-2xl border border-[#E9E4EF] p-6 max-w-xl w-full shadow-xl max-h-[90dvh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[11px] font-bold">Program Baru</span>
                    <h3 class="text-lg font-extrabold text-[#201D29] mt-1">Tambah Program Pembelajaran</h3>
                </div>
                <button type="button" @click="createProgramOpen = false" class="w-8 h-8 rounded-xl bg-[#FAF8F5] text-slate-500 font-bold text-sm">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.programs.store') }}" class="grid sm:grid-cols-2 gap-3.5 text-xs">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Nama Program</label>
                    <input type="text" name="title" x-model="createTitle"
                           @input="createSlug = createTitle.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')"
                           placeholder="Contoh: Audit Keuangan Dasar" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] focus:border-[#9561D9] focus:outline-none text-sm" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Slug URL</label>
                    <input type="text" name="slug" x-model="createSlug" placeholder="audit-keuangan-dasar"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Kategori</label>
                    <select name="category_label" required class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]">
                        <option value="Akuntansi">Akuntansi</option>
                        <option value="Perpajakan">Perpajakan</option>
                        <option value="Excel">Excel</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Harga Membership / Bulan (Rp)</label>
                    <input type="number" name="plan_price" placeholder="150000" min="0"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Jumlah Pertemuan</label>
                    <input type="text" name="session_count_info" placeholder="Contoh: 8 Pertemuan"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Level</label>
                    <select name="level" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="all_levels">All Levels</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Status Publikasi</label>
                    <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]">
                        <option value="published">Published</option>
                        <option value="coming_soon">Segera Hadir</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="subtitle" placeholder="Ringkasan program dalam 1-2 kalimat"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Deskripsi Lengkap (Opsional)</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]"></textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" @click="createProgramOpen = false" class="px-4 py-2.5 rounded-xl bg-[#FAF8F5] text-slate-700 font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold">Simpan Program</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: EDIT PROGRAM -->
    <div x-show="editProgram" x-cloak class="fixed inset-0 z-50 bg-[#201D29]/45 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div @click.outside="editProgram = null" class="bg-white rounded-2xl border border-[#E9E4EF] p-6 max-w-xl w-full shadow-xl max-h-[90dvh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[11px] font-bold">Edit Program</span>
                    <h3 class="text-lg font-extrabold text-[#201D29] mt-1" x-text="editProgram?.title"></h3>
                </div>
                <button type="button" @click="editProgram = null" class="w-8 h-8 rounded-xl bg-[#FAF8F5] text-slate-500 font-bold text-sm">✕</button>
            </div>

            <form :action="'/admin/programs/' + (editProgram?.id || '')" method="POST" class="grid sm:grid-cols-2 gap-3.5 text-xs">
                @csrf @method('PATCH')
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Nama Program</label>
                    <input type="text" name="title" x-model="editProgram.title" required class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] text-sm" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Slug URL</label>
                    <input type="text" name="slug" x-model="editProgram.slug" required class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Kategori</label>
                    <input type="text" name="category_label" x-model="editProgram.category_label" required class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Harga Membership / Bulan (Rp)</label>
                    <input type="number" name="plan_price" x-model="editProgram.plan_price" min="0" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Jumlah Pertemuan</label>
                    <input type="text" name="session_count_info" x-model="editProgram.session_count_info" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Level</label>
                    <select name="level" x-model="editProgram.level" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="all_levels">All Levels</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Status</label>
                    <select name="status" x-model="editProgram.status" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]">
                        <option value="published">Published</option>
                        <option value="coming_soon">Segera Hadir</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="subtitle" x-model="editProgram.subtitle" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Deskripsi Lengkap</label>
                    <textarea name="description" x-model="editProgram.description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]"></textarea>
                </div>

                <div class="sm:col-span-2 flex items-center justify-between gap-2 pt-2 border-t border-[#F3EFFA]">
                    <button type="submit" form="deleteProgramForm" onclick="return confirm('Hapus program ini?')" class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-bold">
                        Hapus Program
                    </button>
                    <div class="flex gap-2">
                        <button type="button" @click="editProgram = null" class="px-4 py-2 rounded-xl bg-[#FAF8F5] text-slate-700 font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
            <form id="deleteProgramForm" :action="'/admin/programs/' + (editProgram?.id || '')" method="POST" class="hidden">
                @csrf @method('DELETE')
            </form>
        </div>
    </div>

    <!-- MODAL 3: KELOLA SILABUS / PERTEMUAN -->
    <div x-show="syllabusProgram" x-cloak class="fixed inset-0 z-50 bg-[#201D29]/45 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div @click.outside="syllabusProgram = null" class="bg-white rounded-2xl border border-[#E9E4EF] p-6 max-w-xl w-full shadow-xl max-h-[90dvh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EFE5FD] text-[#6B3FA0] text-[11px] font-bold">Silabus Pertemuan</span>
                    <h3 class="text-lg font-extrabold text-[#201D29] mt-1" x-text="syllabusProgram?.title"></h3>
                </div>
                <button type="button" @click="syllabusProgram = null" class="w-8 h-8 rounded-xl bg-[#FAF8F5] text-slate-500 font-bold text-sm">✕</button>
            </div>

            <div class="space-y-2 max-h-52 overflow-y-auto mb-5 pr-1">
                <template x-for="mod in (syllabusProgram?.modules || [])" :key="mod.id">
                    <div class="px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-[#E9E4EF] text-xs font-bold text-[#201D29]" x-text="mod.title"></div>
                </template>
                <div x-show="!syllabusProgram?.modules?.length" class="text-xs text-slate-400 italic py-2">Belum ada pertemuan pada program ini.</div>
            </div>

            <form :action="'/admin/programs/' + (syllabusProgram?.id || '') + '/meetings'" method="POST" class="space-y-3 pt-4 border-t border-[#E9E4EF] text-xs">
                @csrf
                <h4 class="font-extrabold text-[#201D29]">+ Tambah Pertemuan Baru</h4>
                <input type="text" name="title" required placeholder="Judul (mis. Pertemuan 11 · Studi Kasus)" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
                <textarea name="article_body" rows="3" placeholder="Rincian materi, fokus latihan, dan learning outcome..." class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]"></textarea>
                <label class="flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="is_free_preview" value="1" class="rounded border-slate-300 text-[#9561D9]">
                    Jadikan Free Preview
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="syllabusProgram = null" class="px-4 py-2 rounded-xl bg-[#FAF8F5] text-slate-700 font-bold">Tutup</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold">Tambahkan Pertemuan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 4: USER & ROLE -->
    <div x-show="tab === 'users'" x-cloak class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm overflow-x-auto">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Manajemen Akun & Role</h3>
        <p class="text-xs text-slate-500 mb-4">Role Admin & Tutor hanya dapat diberikan melalui panel ini (tercatat di Audit Log).</p>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 uppercase">
                    <th class="py-2.5 px-3">Nama</th>
                    <th class="py-2.5 px-3">Email</th>
                    <th class="py-2.5 px-3">Role</th>
                    <th class="py-2.5 px-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr>
                        <td class="py-3 px-3 font-bold text-slate-900">{{ $u->name }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $u->email }}</td>
                        <td class="py-3 px-3">
                            <form method="POST" action="{{ route('admin.users.role', $u->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="is_active" value="{{ $u->is_active ? 1 : 0 }}">
                                <select name="role" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white font-bold">
                                    <option value="student" @selected($u->role === 'student')>student</option>
                                    <option value="tutor" @selected($u->role === 'tutor')>tutor</option>
                                    <option value="admin" @selected($u->role === 'admin')>admin</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded-full font-bold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- TAB 5: PENGATURAN & AUDIT LOG -->
    <div x-show="tab === 'settings'" x-cloak class="space-y-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Pengaturan WhatsApp Bisnis, Rekening & Landing Page</h3>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="grid sm:grid-cols-2 gap-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nomor WhatsApp Resmi (628xxxx)</label>
                    <input type="text" name="whatsapp_business_number" value="{{ $settings['whatsapp_business_number'] }}" placeholder="6281234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none" />
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Info Rekening Transfer Manual</label>
                    <input type="text" name="bank_transfer_info" value="{{ $settings['bank_transfer_info'] }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Judul Hero Landing Page</label>
                    <input type="text" name="hero_title" value="{{ $settings['hero_title'] }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Sub-judul Hero Landing Page</label>
                    <textarea name="hero_subtitle" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#F96B27] focus:outline-none">{{ $settings['hero_subtitle'] }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold transition">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-900 mb-4">Audit Log Aktivitas Penting</h3>
            <div class="space-y-2 text-xs">
                @forelse($auditLogs as $log)
                    <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <span class="font-bold text-slate-900">{{ $log->action }}</span>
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
</div>
@endsection
