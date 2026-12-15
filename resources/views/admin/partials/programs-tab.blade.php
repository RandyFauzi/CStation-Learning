<!-- TAB 3: PROGRAM & KURIKULUM (PROFESSIONAL TABLE + POP-UP MODALS) -->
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
                <input type="text" name="slug" x-model="createSlug" placeholder="audit-keuangan-dasar" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF] bg-[#FAF8F5]" />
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
                <input type="number" name="plan_price" placeholder="150000" min="0" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
            </div>
            <div>
                <label class="block font-bold text-[#201D29] mb-1">Jumlah Pertemuan</label>
                <input type="text" name="session_count_info" placeholder="Contoh: 8 Pertemuan" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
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
                <input type="text" name="subtitle" placeholder="Ringkasan program dalam 1-2 kalimat" class="w-full px-3.5 py-2 rounded-xl border border-[#E9E4EF]" />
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
