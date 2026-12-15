import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { MessageCircle, Search } from 'lucide-react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Programs({ programs = [], filters = {} }) {
    const [q, setQ] = useState(filters.q || '');

    const submitSearch = (e) => {
        e.preventDefault();
        router.get('/program', { q, category: filters.category || '' }, { preserveState: true });
    };

    const categories = ['', 'Akuntansi', 'Perpajakan', 'Excel'];

    return (
        <PublicLayout>
            <Head title="Katalog Program CStation" />
            <div className="max-w-6xl mx-auto px-4 sm:px-6 py-12">
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <h1 className="text-3xl font-extrabold text-slate-900">Katalog Program</h1>
                        <p className="text-sm text-slate-600 mt-1">
                            Pilih program les privat/kelompok atau membership mandiri sesuai kebutuhan Anda.
                        </p>
                    </div>

                    <form onSubmit={submitSearch} className="flex items-center bg-white rounded-full border border-slate-200 px-4 py-2 w-full md:w-80">
                        <Search className="w-4 h-4 text-slate-400 mr-2" />
                        <input
                            type="text"
                            value={q}
                            onChange={(e) => setQ(e.target.value)}
                            placeholder="Cari program..."
                            className="bg-transparent text-sm w-full focus:outline-none"
                        />
                    </form>
                </div>

                <div className="flex flex-wrap gap-2 mb-8">
                    {categories.map((cat) => (
                        <button
                            key={cat || 'all'}
                            onClick={() => router.get('/program', { q, category: cat })}
                            className={`px-4 py-1.5 rounded-full text-xs font-bold transition ${
                                (filters.category || '') === cat
                                    ? 'bg-[#F96B27] text-white'
                                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-orange-50'
                            }`}
                        >
                            {cat || 'Semua Program'}
                        </button>
                    ))}
                </div>

                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {programs.map((program) => (
                        <div key={program.id} className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                            <div>
                                <span className="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
                                    {program.category_label}
                                </span>
                                <h2 className="text-xl font-extrabold text-slate-900 mt-3">{program.title}</h2>
                                <p className="text-sm text-slate-600 mt-2">{program.subtitle}</p>
                                <div className="mt-4 text-xs text-slate-500 space-y-1">
                                    {program.target_audience && <div>Target: {program.target_audience}</div>}
                                    {program.session_count_info && <div>Format: {program.session_count_info}</div>}
                                    {program.price_display && <div className="font-bold text-slate-800">{program.price_display}</div>}
                                </div>
                            </div>

                            <div className="mt-6 flex flex-col gap-2">
                                <Link
                                    href={`/program/${program.slug}`}
                                    className="w-full text-center py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition"
                                >
                                    Detail & Silabus
                                </Link>
                                {program.whatsapp_url && (
                                    <a
                                        href={program.whatsapp_url}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition"
                                    >
                                        <MessageCircle className="w-4 h-4" />
                                        Konsultasi WhatsApp
                                    </a>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </PublicLayout>
    );
}
