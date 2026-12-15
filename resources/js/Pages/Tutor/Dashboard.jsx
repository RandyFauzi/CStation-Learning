import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import { CheckCircle2, Clock } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function TutorDashboard({ enrollments = [], submissions = [] }) {
    const [scores, setScores] = useState({});
    const [feedbacks, setFeedbacks] = useState({});

    const updateSession = (sessionId, status) => {
        router.patch(`/tutor/sessions/${sessionId}/status`, { status });
    };

    const gradeSubmission = (subId) => {
        router.patch(`/tutor/submissions/${subId}/grade`, {
            score: scores[subId] ?? 80,
            status: 'graded',
            tutor_feedback: feedbacks[subId] ?? '',
        });
    };

    return (
        <StudentLayout title="Panel Tutor">
            <Head title="Panel Tutor" />

            <div className="space-y-8">
                {/* Assigned Students & Sessions */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h2 className="text-lg font-extrabold text-slate-900 mb-1">Kelas & Murid yang Ditugaskan</h2>
                    <p className="text-xs text-slate-500 mb-4">
                        Menandai sesi sebagai <strong>Completed</strong> otomatis menghitung ulang masa akses 1 bulan kalender setelah sesi terakhir.
                    </p>

                    <div className="space-y-4">
                        {enrollments.map((enr) => (
                            <div key={enr.id} className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div className="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div>
                                        <div className="font-extrabold text-sm text-slate-900">
                                            {enr.student?.name} · {enr.program?.title}
                                        </div>
                                        <div className="text-xs text-slate-500">
                                            Tipe: {enr.class_type} · Akses s/d: {enr.access_expires_at_wita || 'Aktif selama les'}
                                        </div>
                                    </div>
                                    <span className="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">
                                        {enr.status}
                                    </span>
                                </div>

                                <div className="space-y-2">
                                    {enr.sessions?.map((s) => (
                                        <div key={s.id} className="flex flex-wrap items-center justify-between gap-2 bg-white p-3 rounded-xl border border-slate-100 text-xs">
                                            <div className="flex items-center gap-2">
                                                <Clock className="w-3.5 h-3.5 text-[#F96B27]" />
                                                <span className="font-bold text-slate-800">{s.title}</span>
                                                <span className="text-slate-500">({s.session_date?.slice(0, 10)})</span>
                                            </div>
                                            <div className="flex items-center gap-2">
                                                <span className="font-bold uppercase text-slate-500">{s.status}</span>
                                                {s.status !== 'completed' && (
                                                    <button
                                                        type="button"
                                                        onClick={() => updateSession(s.id, 'completed')}
                                                        className="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold"
                                                    >
                                                        Tandai Completed
                                                    </button>
                                                )}
                                                {s.status === 'scheduled' && (
                                                    <button
                                                        type="button"
                                                        onClick={() => updateSession(s.id, 'cancelled')}
                                                        className="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-700 font-bold"
                                                    >
                                                        Cancel
                                                    </button>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Submissions Queue */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h2 className="text-lg font-extrabold text-slate-900 mb-4">Antrean Penilaian Tugas</h2>
                    {submissions.length === 0 ? (
                        <p className="text-xs text-slate-500">Belum ada submission tugas dari murid.</p>
                    ) : (
                        <div className="space-y-4">
                            {submissions.map((sub) => (
                                <div key={sub.id} className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                                    <div className="font-bold text-slate-900">
                                        {sub.student?.name} — {sub.assignment?.title}
                                    </div>
                                    <p className="text-slate-600">{sub.answer_text || '(File terlampir)'}</p>
                                    <div className="flex flex-wrap items-center gap-2 pt-2">
                                        <input
                                            type="number"
                                            placeholder="Skor"
                                            defaultValue={sub.score ?? ''}
                                            onChange={(e) => setScores({ ...scores, [sub.id]: e.target.value })}
                                            className="w-24 px-3 py-1.5 rounded-lg border border-slate-200 bg-white"
                                        />
                                        <input
                                            type="text"
                                            placeholder="Komentar / feedback tutor..."
                                            defaultValue={sub.tutor_feedback ?? ''}
                                            onChange={(e) => setFeedbacks({ ...feedbacks, [sub.id]: e.target.value })}
                                            className="flex-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => gradeSubmission(sub.id)}
                                            className="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-[#F96B27] text-white font-bold"
                                        >
                                            <CheckCircle2 className="w-3.5 h-3.5" />
                                            Simpan Nilai
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </StudentLayout>
    );
}
