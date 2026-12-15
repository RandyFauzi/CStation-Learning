import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import { CheckCircle2, ClipboardCheck, Send } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function Assessments({ assignments = [], questionBanks = [] }) {
    const [assignmentText, setAssignmentText] = useState({});
    const [assignmentFiles, setAssignmentFiles] = useState({});
    const [quizAnswers, setQuizAnswers] = useState({});

    const submitAssignment = (id) => {
        const formData = new FormData();
        if (assignmentText[id]) formData.append('answer_text', assignmentText[id]);
        if (assignmentFiles[id]) formData.append('answer_file', assignmentFiles[id]);
        router.post(`/assignments/${id}/submit`, formData);
    };

    const submitQuiz = (bankId) => {
        router.post(`/question-banks/${bankId}/attempt`, {
            answers: quizAnswers[bankId] || {},
        });
    };

    return (
        <StudentLayout title="Tugas Tutor & Bank Soal">
            <Head title="Tugas & Bank Soal" />

            <div className="space-y-8">
                {/* Assignments */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h2 className="text-lg font-extrabold text-slate-900 mb-4">Tugas dari Tutor</h2>
                    {assignments.length === 0 ? (
                        <p className="text-xs text-slate-500">Belum ada tugas aktif pada program Anda.</p>
                    ) : (
                        <div className="space-y-5">
                            {assignments.map((a) => {
                                const latestSub = a.submissions?.[0];
                                return (
                                    <div key={a.id} className="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                                        <div className="flex items-center justify-between">
                                            <span className="text-xs font-bold text-[#F96B27]">{a.program?.title}</span>
                                            <span className="text-xs font-semibold text-slate-500">Skor Maks: {a.max_score}</span>
                                        </div>
                                        <h3 className="font-extrabold text-base text-slate-900">{a.title}</h3>
                                        <p className="text-xs text-slate-600 whitespace-pre-line">{a.instructions}</p>

                                        {latestSub && (
                                            <div className="p-3 rounded-xl bg-white border border-slate-200 text-xs">
                                                <div className="font-bold text-slate-800">
                                                    Status: {latestSub.status} {latestSub.score !== null && `· Nilai: ${latestSub.score}`}
                                                </div>
                                                {latestSub.tutor_feedback && (
                                                    <div className="text-slate-600 mt-1">Feedback Tutor: {latestSub.tutor_feedback}</div>
                                                )}
                                            </div>
                                        )}

                                        <div className="space-y-2 pt-2">
                                            <textarea
                                                rows="2"
                                                placeholder="Tulis catatan atau jawaban..."
                                                value={assignmentText[a.id] || ''}
                                                onChange={(e) => setAssignmentText({ ...assignmentText, [a.id]: e.target.value })}
                                                className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white"
                                            />
                                            <div className="flex flex-wrap items-center justify-between gap-3">
                                                <input
                                                    type="file"
                                                    onChange={(e) => setAssignmentFiles({ ...assignmentFiles, [a.id]: e.target.files[0] })}
                                                    className="text-xs text-slate-600"
                                                />
                                                <button
                                                    type="button"
                                                    onClick={() => submitAssignment(a.id)}
                                                    className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F96B27] text-white text-xs font-bold"
                                                >
                                                    <Send className="w-3.5 h-3.5" />
                                                    Kirim Jawaban
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>

                {/* Question Banks (Unlimited Attempts + Live Scoring) */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h2 className="text-lg font-extrabold text-slate-900 mb-1">Bank Soal & Live Scoring</h2>
                    <p className="text-xs text-slate-500 mb-4">
                        Percobaan tidak terbatas (unlimited). Semua riwayat attempt dan skor tercatat otomatis.
                    </p>

                    {questionBanks.length === 0 ? (
                        <p className="text-xs text-slate-500">Belum ada bank soal tersedia untuk program Anda.</p>
                    ) : (
                        <div className="space-y-6">
                            {questionBanks.map((bank) => (
                                <div key={bank.id} className="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <span className="text-xs font-bold text-[#F96B27]">{bank.program?.title} · {bank.difficulty}</span>
                                            <h3 className="font-extrabold text-base text-slate-900">{bank.title}</h3>
                                        </div>
                                        {bank.attempts?.length > 0 && (
                                            <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                                                <CheckCircle2 className="w-3.5 h-3.5" />
                                                Skor Terakhir: {bank.attempts[0].score} / {bank.attempts[0].max_score}
                                            </span>
                                        )}
                                    </div>

                                    <div className="space-y-4">
                                        {bank.questions?.map((q, idx) => (
                                            <div key={q.id} className="bg-white p-4 rounded-xl border border-slate-200/70 space-y-2">
                                                <div className="text-xs font-bold text-slate-800">
                                                    {idx + 1}. {q.question_text} ({q.points} poin)
                                                </div>

                                                {q.options?.length > 0 ? (
                                                    <div className="space-y-1.5 pt-1">
                                                        {q.options.map((opt) => (
                                                            <label key={opt.id} className="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                                                <input
                                                                    type="radio"
                                                                    name={`q_${q.id}`}
                                                                    checked={quizAnswers[bank.id]?.[q.id] === opt.id}
                                                                    onChange={() =>
                                                                        setQuizAnswers({
                                                                            ...quizAnswers,
                                                                            [bank.id]: { ...(quizAnswers[bank.id] || {}), [q.id]: opt.id },
                                                                        })
                                                                    }
                                                                />
                                                                {opt.option_text}
                                                            </label>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <input
                                                        type="text"
                                                        placeholder={q.question_type === 'numeric' ? 'Masukkan angka penuh...' : 'Tulis jawaban...'}
                                                        value={quizAnswers[bank.id]?.[q.id] || ''}
                                                        onChange={(e) =>
                                                            setQuizAnswers({
                                                                ...quizAnswers,
                                                                [bank.id]: { ...(quizAnswers[bank.id] || {}), [q.id]: e.target.value },
                                                            })
                                                        }
                                                        className="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs"
                                                    />
                                                )}
                                            </div>
                                        ))}
                                    </div>

                                    <button
                                        type="button"
                                        onClick={() => submitQuiz(bank.id)}
                                        className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition"
                                    >
                                        <ClipboardCheck className="w-4 h-4" />
                                        Submit & Lihat Skor
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </StudentLayout>
    );
}
