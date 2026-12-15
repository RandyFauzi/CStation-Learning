import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { CheckCircle2, Lock, MessageCircle, PlayCircle } from 'lucide-react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function ProgramDetail({ program, accessSummary, whatsappUrl }) {
    const plan = program.membership_plans?.[0];

    return (
        <PublicLayout>
            <Head title={program.title} />
            <div className="max-w-5xl mx-auto px-4 sm:px-6 py-12">
                <div className="bg-white rounded-3xl p-8 border border-orange-100 shadow-sm">
                    <span className="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
                        {program.category_label} · {program.level}
                    </span>
                    <h1 className="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">{program.title}</h1>
                    <p className="text-slate-600 mt-3 leading-relaxed">{program.description || program.subtitle}</p>

                    <div className="mt-6 flex flex-wrap gap-3">
                        {accessSummary?.has_access ? (
                            <Link
                                href="/library"
                                className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F96B27] text-white font-bold text-sm"
                            >
                                <CheckCircle2 className="w-4 h-4" />
                                Anda Memiliki Akses ({accessSummary.source}) — Buka Materi
                            </Link>
                        ) : (
                            <>
                                {whatsappUrl && (
                                    <a
                                        href={whatsappUrl}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition"
                                    >
                                        <MessageCircle className="w-4 h-4" />
                                        Daftar Les via WhatsApp
                                    </a>
                                )}
                                {plan && (
                                    <Link
                                        href="/memberships"
                                        className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition"
                                    >
                                        Beli Membership Rp {Number(plan.price).toLocaleString('id-ID')}/bln
                                    </Link>
                                )}
                            </>
                        )}
                    </div>
                </div>

                {/* Syllabus */}
                <div className="mt-8 space-y-6">
                    <h2 className="text-2xl font-extrabold text-slate-900">Silabus & Kurikulum</h2>
                    {program.courses?.length === 0 ? (
                        <div className="bg-white rounded-2xl p-6 border border-slate-200 text-sm text-slate-500">
                            Silabus detail sedang disiapkan oleh tim pengajar CStation.
                        </div>
                    ) : (
                        program.courses.map((course) => (
                            <div key={course.id} className="bg-white rounded-3xl p-6 border border-slate-200/80 space-y-4">
                                <h3 className="text-lg font-extrabold text-slate-900">{course.title}</h3>
                                {course.modules?.map((mod) => (
                                    <div key={mod.id} className="border border-slate-100 rounded-2xl p-4 bg-slate-50/50">
                                        <div className="font-bold text-sm text-slate-800 mb-2">{mod.title}</div>
                                        <div className="space-y-2">
                                            {mod.lessons?.map((lesson) => {
                                                const canOpen = accessSummary?.has_access || lesson.is_free_preview;
                                                return (
                                                    <div key={lesson.id} className="flex items-center justify-between bg-white px-3.5 py-2.5 rounded-xl border border-slate-100 text-sm">
                                                        <div className="flex items-center gap-2.5">
                                                            {canOpen ? (
                                                                <PlayCircle className="w-4 h-4 text-[#F96B27]" />
                                                            ) : (
                                                                <Lock className="w-4 h-4 text-slate-400" />
                                                            )}
                                                            <span className="font-medium text-slate-800">{lesson.title}</span>
                                                            {lesson.is_free_preview && (
                                                                <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                                                    Free Preview
                                                                </span>
                                                            )}
                                                        </div>
                                                        {canOpen && (
                                                            <Link
                                                                href={`/learn/${program.slug}/${lesson.slug}`}
                                                                className="text-xs font-bold text-[#F96B27] hover:underline"
                                                            >
                                                                Tonton
                                                            </Link>
                                                        )}
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ))
                    )}
                </div>
            </div>
        </PublicLayout>
    );
}
