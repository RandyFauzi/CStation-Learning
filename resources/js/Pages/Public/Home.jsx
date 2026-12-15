import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { ArrowRight, BarChart3, CheckCircle2, Lightbulb, ListChecks, MessageCircle, Search, Sparkles } from 'lucide-react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Home({ programs = [], hero }) {
    const [query, setQuery] = useState('');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get('/program', { q: query });
    };

    return (
        <PublicLayout>
            <Head title="CStation Learning - Les Akuntansi, Pajak & Excel" />

            {/* Hero Section (Lumpy-inspired Warm & Playful) */}
            <section className="max-w-5xl mx-auto px-4 sm:px-6 pt-12 pb-10 text-center">
                <span className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-100 text-[#F96B27] text-xs font-extrabold tracking-wide mb-5">
                    <Sparkles className="w-3.5 h-3.5" />
                    CStation Accounting · LMS & Les Praktisi
                </span>

                <h1 className="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                    {hero?.title || 'Belajar Akuntansi & Pajak Tanpa Bingung.'}
                </h1>

                <p className="mt-5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    {hero?.subtitle}
                </p>

                {/* Interactive Search / Helper Bar */}
                <form
                    onSubmit={handleSearch}
                    className="mt-8 max-w-xl mx-auto bg-white rounded-full p-2 shadow-md shadow-orange-900/5 border border-orange-100 flex items-center gap-2"
                >
                    <Search className="w-5 h-5 text-slate-400 ml-3 shrink-0" />
                    <input
                        type="text"
                        value={query}
                        onChange={(e) => setQuery(e.target.value)}
                        placeholder="Cari program: Akuntansi Dasar, Pajak, Excel..."
                        className="flex-1 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none px-2"
                    />
                    <button
                        type="submit"
                        className="w-10 h-10 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white flex items-center justify-center transition shrink-0"
                        aria-label="Cari Program"
                    >
                        <ArrowRight className="w-4 h-4" />
                    </button>
                </form>

                {/* Playful Clay-inspired Mascot Divider */}
                <div className="mt-10 flex justify-center">
                    <div className="relative bg-[#8B5CF6] text-white px-8 py-4 rounded-t-[2.5rem] rounded-b-2xl shadow-lg inline-flex items-center gap-4">
                        <div className="flex gap-2">
                            <span className="w-4 h-4 rounded-full bg-white inline-flex items-center justify-center">
                                <span className="w-2 h-2 rounded-full bg-slate-900" />
                            </span>
                            <span className="w-4 h-4 rounded-full bg-white inline-flex items-center justify-center">
                                <span className="w-2 h-2 rounded-full bg-slate-900" />
                            </span>
                        </div>
                        <span className="text-sm font-bold">
                            2 Jalur Belajar: Les Privat/Kelompok + Membership Mandiri per Program
                        </span>
                    </div>
                </div>
            </section>

            {/* 3 Value Proposition Cards (Lumpy Style) */}
            <section className="max-w-5xl mx-auto px-4 sm:px-6 py-8">
                <div className="grid md:grid-cols-3 gap-6">
                    <div className="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
                        <div className="w-14 h-14 rounded-2xl bg-[#FFD93D] text-slate-900 flex items-center justify-center mb-5 shadow-inner">
                            <Lightbulb className="w-7 h-7" />
                        </div>
                        <h3 className="text-lg font-extrabold text-slate-900">Materi Terstruktur</h3>
                        <p className="text-sm text-slate-600 mt-2 leading-relaxed">
                            Dari persamaan dasar akuntansi hingga rekonsiliasi pajak & studi kasus Excel yang siap pakai.
                        </p>
                    </div>

                    <div className="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
                        <div className="w-14 h-14 rounded-2xl bg-[#F96B27] text-white flex items-center justify-center mb-5 shadow-inner">
                            <ListChecks className="w-7 h-7" />
                        </div>
                        <h3 className="text-lg font-extrabold text-slate-900">Tugas & Bank Soal</h3>
                        <p className="text-sm text-slate-600 mt-2 leading-relaxed">
                            Latihan soal unlimited dengan live scoring otomatis, plus tugas esai/Excel yang dikoreksi tutor.
                        </p>
                    </div>

                    <div className="bg-white rounded-3xl p-7 border border-orange-100/80 shadow-sm">
                        <div className="w-14 h-14 rounded-2xl bg-[#8B5CF6] text-white flex items-center justify-center mb-5 shadow-inner">
                            <BarChart3 className="w-7 h-7" />
                        </div>
                        <h3 className="text-lg font-extrabold text-slate-900">Pantau Progres</h3>
                        <p className="text-sm text-slate-600 mt-2 leading-relaxed">
                            Resume video di detik terakhir, simpan timestamp bookmark penting, dan akses hingga 1 bulan setelah les selesai.
                        </p>
                    </div>
                </div>
            </section>

            {/* 5 Official Programs Section */}
            <section id="membership" className="max-w-6xl mx-auto px-4 sm:px-6 py-12">
                <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <h2 className="text-3xl font-extrabold text-slate-900">Program CStation Learning</h2>
                        <p className="text-sm text-slate-600 mt-1">
                            Pilih les bersama tutor atau membership mandiri per program.
                        </p>
                    </div>
                    <Link href="/jadwal" className="text-sm font-bold text-[#F96B27] hover:underline">
                        Cek Jadwal Tersedia (WITA) &rarr;
                    </Link>
                </div>

                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {programs.map((program) => (
                        <div
                            key={program.id}
                            className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:border-orange-300 transition"
                        >
                            <div>
                                <div className="flex items-center justify-between gap-2 mb-3">
                                    <span className="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
                                        {program.category_label}
                                    </span>
                                    <span className="text-xs font-semibold text-slate-400 uppercase">
                                        {program.status === 'coming_soon' ? 'Segera Hadir' : program.level}
                                    </span>
                                </div>
                                <h3 className="text-xl font-extrabold text-slate-900">{program.title}</h3>
                                <p className="text-sm text-slate-600 mt-2 line-clamp-3">{program.subtitle}</p>

                                {program.membership_plan && (
                                    <div className="mt-4 p-3 rounded-2xl bg-[#FBF9F5] border border-orange-100">
                                        <div className="text-xs text-slate-500 font-semibold">Membership Mandiri</div>
                                        <div className="text-base font-extrabold text-slate-900">
                                            Rp {Number(program.membership_plan.price).toLocaleString('id-ID')}
                                            <span className="text-xs font-normal text-slate-500"> / {program.membership_plan.duration_months} bulan</span>
                                        </div>
                                    </div>
                                )}
                            </div>

                            <div className="mt-6 flex flex-col gap-2.5">
                                <Link
                                    href={`/program/${program.slug}`}
                                    className="w-full text-center py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition"
                                >
                                    Lihat Silabus & Detail
                                </Link>
                                {program.whatsapp_url ? (
                                    <a
                                        href={program.whatsapp_url}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition"
                                    >
                                        <MessageCircle className="w-4 h-4" />
                                        Daftar / Konsultasi WhatsApp
                                    </a>
                                ) : (
                                    <Link
                                        href="/jadwal"
                                        className="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-orange-50 text-[#F96B27] text-xs font-bold"
                                    >
                                        <CheckCircle2 className="w-4 h-4" />
                                        Lihat Jadwal Les (WITA)
                                    </Link>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </section>
        </PublicLayout>
    );
}
