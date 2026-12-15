import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { CheckCircle2, Lock, PlayCircle } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function Library({ programs = [] }) {
    return (
        <StudentLayout title="Library Program">
            <Head title="Library Program" />
            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                {programs.map((prog) => (
                    <div key={prog.id} className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                        <div>
                            <div className="flex items-center justify-between mb-3">
                                <span className="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
                                    {prog.category_label}
                                </span>
                                {prog.access?.has_access ? (
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-700">
                                        <CheckCircle2 className="w-3.5 h-3.5" />
                                        {prog.access.source}
                                    </span>
                                ) : (
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-slate-400">
                                        <Lock className="w-3.5 h-3.5" />
                                        Belum Aktif
                                    </span>
                                )}
                            </div>
                            <h2 className="text-lg font-extrabold text-slate-900">{prog.title}</h2>
                            <p className="text-xs text-slate-500 mt-2">{prog.subtitle}</p>
                            {prog.access?.expires_at_wita && (
                                <p className="text-[11px] font-semibold text-slate-500 mt-3">
                                    Berlaku s/d: {prog.access.expires_at_wita}
                                </p>
                            )}
                        </div>

                        <div className="mt-5">
                            {prog.first_lesson_slug ? (
                                <Link
                                    href={`/learn/${prog.slug}/${prog.first_lesson_slug}`}
                                    className="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition"
                                >
                                    <PlayCircle className="w-4 h-4" />
                                    {prog.access?.has_access ? 'Lanjut Belajar' : 'Tonton Free Preview'}
                                </Link>
                            ) : (
                                <Link
                                    href={`/program/${prog.slug}`}
                                    className="w-full block text-center py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold"
                                >
                                    Lihat Detail
                                </Link>
                            )}
                        </div>
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
