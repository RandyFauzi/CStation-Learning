<!-- TAB 2: ENROLLMENT & JADWAL WITA -->
<div x-show="tab === 'enrollments'" x-cloak class="space-y-6">
    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Form Enrollment -->
        <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF]">
            <h3 class="text-base font-extrabold text-[#201D29] mb-1">Daftarkan Murid ke Les (Enrollment)</h3>
            <p class="text-xs text-slate-500 mb-4">Tetapkan murid ke program dan tutor pembimbing.</p>
            <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Murid (Student)</label>
                    <select name="user_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none">
                        @foreach($students as $s) <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option> @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Program</label>
                    <select name="program_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5] focus:bg-white focus:border-[#9561D9] focus:outline-none">
                        @foreach($programs as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-[#201D29] mb-1">Tutor</label>
                        <select name="tutor_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]">
                            <option value="">-- Pilih Tutor --</option>
                            @foreach($tutors as $t) <option value="{{ $t->id }}">{{ $t->name }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-[#201D29] mb-1">Jenis Kelas</label>
                        <select name="class_type" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]">
                            <option value="private">Privat</option>
                            <option value="group">Kelompok</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold transition">
                    + Buat Enrollment
                </button>
            </form>
        </div>

        <!-- Form Jadwal WITA -->
        <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF]">
            <h3 class="text-base font-extrabold text-[#201D29] mb-1">Tambah Slot Jadwal Publik (WITA)</h3>
            <p class="text-xs text-slate-500 mb-4">Slot berstatus Tersedia dapat diklik calon murid menuju WhatsApp.</p>
            <form method="POST" action="{{ route('admin.slots.store') }}" class="grid grid-cols-2 gap-3 text-xs">
                @csrf
                <div class="col-span-2">
                    <label class="block font-bold text-[#201D29] mb-1">Program (Opsional)</label>
                    <select name="program_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]">
                        <option value="">Konsultasi / Les Umum</option>
                        @foreach($programs as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Hari</label>
                    <select name="day_of_week" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d) <option value="{{ $d }}">{{ $d }}</option> @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Status Awal</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]">
                        <option value="available">Tersedia</option>
                        <option value="booked">Terisi</option>
                        <option value="closed">Tidak dibuka</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Mulai (WITA)</label>
                    <input type="time" name="start_time" value="19:00" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]" required />
                </div>
                <div>
                    <label class="block font-bold text-[#201D29] mb-1">Selesai (WITA)</label>
                    <input type="time" name="end_time" value="20:30" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]" required />
                </div>
                <input type="hidden" name="class_mode" value="private">
                <button type="submit" class="col-span-2 py-2.5 rounded-xl bg-[#201D29] hover:bg-slate-800 text-white font-bold transition">
                    + Tambah Slot WITA
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Enrollment & Perpanjangan Manual -->
    <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF] overflow-x-auto">
        <h3 class="text-base font-extrabold text-[#201D29] mb-4">Daftar Enrollment Aktif &amp; Perpanjangan Manual</h3>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-[#E9E4EF] text-slate-400 uppercase">
                    <th class="py-2.5 px-3">Murid</th>
                    <th class="py-2.5 px-3">Program</th>
                    <th class="py-2.5 px-3">Tutor</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Batas Akses (WITA)</th>
                    <th class="py-2.5 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EFFA]">
                @foreach($enrollments as $enr)
                    <tr>
                        <td class="py-3 px-3 font-bold text-[#201D29]">{{ $enr->user->name }}</td>
                        <td class="py-3 px-3">{{ $enr->program->title }}</td>
                        <td class="py-3 px-3 text-slate-500">{{ $enr->tutor?->name ?? '-' }}</td>
                        <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full bg-[#E0F4E5] text-[#166534] font-bold uppercase">{{ $enr->status }}</span></td>
                        <td class="py-3 px-3">{{ ($enr->manual_extension_until ?? $enr->access_expires_at)?->timezone('Asia/Makassar')->format('d M Y') ?? 'Aktif selama les' }}</td>
                        <td class="py-3 px-3 text-right">
                            <button type="button" @click="extendModalId = {{ $enr->id }}; extendStudentName = '{{ addslashes($enr->user->name) }}'"
                                class="px-2.5 py-1 rounded-lg bg-[#EFE5FD] text-[#6B3FA0] font-bold hover:bg-[#8242C5] hover:text-white transition">
                                Perpanjang Manual
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Daftar Slot Jadwal -->
    <div class="bg-white rounded-2xl p-6 border border-[#E9E4EF] overflow-x-auto">
        <h3 class="text-base font-extrabold text-[#201D29] mb-4">Daftar Slot Jadwal Publik (WITA)</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
            @foreach($scheduleSlots as $slot)
                <div class="p-3.5 rounded-xl bg-[#FAF8F5] border border-[#E9E4EF] flex items-center justify-between gap-2">
                    <div>
                        <div class="font-bold text-[#201D29]">{{ $slot->day_of_week }}, {{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }} WITA</div>
                        <div class="text-slate-500">{{ $slot->program?->title ?? 'Umum' }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.slots.update', $slot->id) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-[#E9E4EF] bg-white font-bold">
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
<div x-show="extendModalId" x-cloak class="fixed inset-0 z-50 bg-[#201D29]/45 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div @click.outside="extendModalId = null" class="bg-white rounded-2xl border border-[#E9E4EF] p-6 max-w-md w-full shadow-xl">
        <h3 class="text-base font-extrabold text-[#201D29]">Perpanjang Akses: <span x-text="extendStudentName"></span></h3>
        <p class="text-xs text-slate-500 mt-1">Alasan perpanjangan wajib diisi dan dicatat di Audit Log.</p>
        <form :action="'/admin/enrollments/' + extendModalId + '/extend'" method="POST" class="mt-4 space-y-3 text-xs">
            @csrf @method('PATCH')
            <div>
                <label class="block font-bold text-[#201D29] mb-1">Berlaku Sampai (Tanggal WITA)</label>
                <input type="date" name="manual_extension_until" required class="w-full px-3 py-2 rounded-xl border border-[#E9E4EF]" />
            </div>
            <div>
                <label class="block font-bold text-[#201D29] mb-1">Alasan Perpanjangan</label>
                <textarea name="extension_reason" rows="2" required placeholder="Contoh: Tambahan waktu persiapan ujian akhir" class="w-full px-3 py-2 rounded-xl border border-[#E9E4EF]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="extendModalId = null" class="px-4 py-2 rounded-xl bg-[#FAF8F5] text-slate-700 font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#8242C5] hover:bg-[#6E34AC] text-white font-bold">Simpan Perpanjangan</button>
            </div>
        </form>
    </div>
</div>
