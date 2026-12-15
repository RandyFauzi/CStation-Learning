import React, { useEffect, useRef, useState } from 'react';
import { Head, Link, router, useForm } from '@inertiajs/react';
import { Bookmark, CheckCircle2, Download, Lock, PlayCircle, Trash2 } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

function formatSeconds(sec) {
    const m = Math.floor((sec || 0) / 60);
    const s = (sec || 0) % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}

export default function Learn({
    program,
    course,
    lesson,
    accessCheck,
    accessSummary,
    moduleStatuses = {},
    progress,
    bookmarks = [],
}) {
    const videoRef = useRef(null);
    const [currentTime, setCurrentTime] = useState(progress?.last_watched_seconds || 0);
    const lastSavedRef = useRef(progress?.last_watched_seconds || 0);

    const { data, setData, post, reset, processing } = useForm({
        timestamp_seconds: 0,
        title: '',
        tag_label: 'Key Concept',
    });

    useEffect(() => {
        if (videoRef.current && progress?.last_watched_seconds > 0) {
            videoRef.current.currentTime = progress.last_watched_seconds;
        }
    }, [lesson.id]);

    const saveWatchProgress = (seconds, markCompleted = false) => {
        const delta = Math.max(0, Math.min(60, Math.floor(seconds - lastSavedRef.current)));
        lastSavedRef.current = seconds;
        router.post(
            `/lessons/${lesson.id}/progress`,
            {
                last_watched_seconds: Math.floor(seconds),
                watched_delta_seconds: delta,
                mark_completed: markCompleted,
            },
            { preserveScroll: true, preserveState: true }
        );
    };

    const handleAddBookmark = (e) => {
        e.preventDefault();
        post(`/lessons/${lesson.id}/bookmarks`, {
            preserveScroll: true,
            onSuccess: () => reset('title'),
        });
    };

    const seekTo = (sec) => {
        if (videoRef.current) {
            videoRef.current.currentTime = sec;
            videoRef.current.play();
        }
    };

    return (
        <StudentLayout title={`${program.title} — ${lesson.title}`}>
            <Head title={lesson.title} />

            <div className="grid grid-cols-1 xl:grid-cols-12 gap-6">
                <div className="xl:col-span-8 space-y-6">
                    {/* Video / Lock Gate */}
                    <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                        {!accessCheck.allowed ? (
                            <div className="aspect-video rounded-2xl bg-slate-900 text-white flex flex-col items-center justify-center p-8 text-center">
                                <Lock className="w-10 h-10 text-[#F96B27] mb-3" />
                                <h2 className="text-xl font-extrabold">Materi Terkunci</h2>
                                <p className="text-sm text-slate-300 mt-2 max-w-md">
                                    {accessCheck.reason === 'prerequisite_incomplete'
                                        ? 'Selesaikan modul sebelumnya terlebih dahulu untuk membuka materi ini.'
                                        : 'Anda memerlukan enrollment les aktif atau membership mandiri untuk program ini.'}
                                </p>
                                <div className="mt-5 flex gap-3">
                                    <Link
                                        href="/memberships"
                                        className="px-5 py-2.5 rounded-xl bg-[#F96B27] text-white text-xs font-bold"
                                    >
                                        Aktifkan Membership
                                    </Link>
                                    <Link
                                        href={`/program/${program.slug}`}
                                        className="px-5 py-2.5 rounded-xl bg-white/10 text-white text-xs font-bold"
                                    >
                                        Info Les Privat
                                    </Link>
                                </div>
                            </div>
                        ) : lesson.video ? (
                            <div>
                                <video
                                    ref={videoRef}
                                    controls
                                    controlsList="nodownload"
                                    className="w-full aspect-video rounded-2xl bg-black"
                                    src={`/media/videos/${lesson.video.id}/stream`}
                                    onTimeUpdate={(e) => {
                                        const t = Math.floor(e.currentTarget.currentTime);
                                        setCurrentTime(t);
                                        setData('timestamp_seconds', t);
                                        if (Math.abs(t - lastSavedRef.current) >= 15) {
                                            saveWatchProgress(t);
                                        }
                                    }}
                                    onEnded={(e) => saveWatchProgress(e.currentTarget.duration || currentTime, true)}
                                />
                                <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <h2 className="text-lg font-extrabold text-slate-900">{lesson.title}</h2>
                                        <p className="text-xs text-slate-500">
                                            Akses: {accessSummary?.source || (lesson.is_free_preview ? 'Free Preview' : 'Aktif')}
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => saveWatchProgress(currentTime, true)}
                                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition"
                                    >
                                        <CheckCircle2 className="w-4 h-4" />
                                        Tandai Selesai
                                    </button>
                                </div>
                            </div>
                        ) : (
                            <div className="p-6 bg-slate-50 rounded-2xl">
                                <h2 className="text-lg font-extrabold text-slate-900">{lesson.title}</h2>
                                <p className="text-sm text-slate-700 mt-3 whitespace-pre-line">{lesson.article_body}</p>
                            </div>
                        )}
                    </div>

                    {/* Timestamp Bookmarks */}
                    {accessCheck.allowed && (
                        <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                            <h3 className="font-extrabold text-base text-slate-900 mb-3 flex items-center gap-2">
                                <Bookmark className="w-4 h-4 text-[#F96B27]" />
                                Timestamp Bookmarks
                            </h3>

                            <form onSubmit={handleAddBookmark} className="flex flex-col sm:flex-row gap-2 mb-4">
                                <input
                                    type="text"
                                    value={data.title}
                                    onChange={(e) => setData('title', e.target.value)}
                                    placeholder={`Catatan di menit ${formatSeconds(currentTime)}...`}
                                    className="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-[#F96B27] focus:outline-none"
                                    required
                                />
                                <select
                                    value={data.tag_label}
                                    onChange={(e) => setData('tag_label', e.target.value)}
                                    className="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold"
                                >
                                    <option value="Key Concept">Key Concept</option>
                                    <option value="Introduction">Introduction</option>
                                    <option value="Rumus / Jurnal">Rumus / Jurnal</option>
                                    <option value="Penting">Penting</option>
                                </select>
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="px-4 py-2 rounded-xl bg-[#F96B27] text-white text-xs font-bold whitespace-nowrap"
                                >
                                    + Simpan ({formatSeconds(currentTime)})
                                </button>
                            </form>

                            <div className="space-y-2">
                                {bookmarks.map((bm) => (
                                    <div key={bm.id} className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                        <button
                                            type="button"
                                            onClick={() => seekTo(bm.timestamp_seconds)}
                                            className="flex items-center gap-3 text-left"
                                        >
                                            <span className="font-mono text-xs font-bold text-[#F96B27]">
                                                {formatSeconds(bm.timestamp_seconds)}
                                            </span>
                                            <span className="text-sm font-semibold text-slate-800">{bm.title}</span>
                                        </button>
                                        <div className="flex items-center gap-2">
                                            {bm.tag_label && (
                                                <span className="px-2.5 py-0.5 rounded-full bg-orange-100 text-[#F96B27] text-[11px] font-bold">
                                                    {bm.tag_label}
                                                </span>
                                            )}
                                            <button
                                                type="button"
                                                onClick={() => router.delete(`/bookmarks/${bm.id}`, { preserveScroll: true })}
                                                className="text-slate-400 hover:text-red-500 p-1"
                                            >
                                                <Trash2 className="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Protected Resources / Downloads */}
                    {accessCheck.allowed && lesson.resources?.length > 0 && (
                        <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                            <h3 className="font-extrabold text-base text-slate-900 mb-3">Materi Pendukung (Private)</h3>
                            <div className="space-y-2">
                                {lesson.resources.map((res) => (
                                    <a
                                        key={res.id}
                                        href={`/media/resources/${res.id}/download`}
                                        className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 hover:bg-orange-50 border border-slate-100 transition"
                                    >
                                        <span className="text-sm font-semibold text-slate-800">{res.title}</span>
                                        <span className="inline-flex items-center gap-1.5 text-xs font-bold text-[#F96B27]">
                                            <Download className="w-4 h-4" />
                                            Unduh ({res.file_type.toUpperCase()})
                                        </span>
                                    </a>
                                ))}
                            </div>
                        </div>
                    )}
                </div>

                {/* Right Course Curriculum Sidebar */}
                <div className="xl:col-span-4">
                    <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-4">
                        <h3 className="font-extrabold text-base text-slate-900">{course.title}</h3>
                        {course.modules?.map((mod) => {
                            const status = moduleStatuses[mod.id] || 'locked';
                            return (
                                <div key={mod.id} className="border border-slate-100 rounded-2xl p-3.5 bg-slate-50/50">
                                    <div className="flex items-center justify-between gap-2 mb-2">
                                        <span className="text-xs font-bold text-slate-800">{mod.title}</span>
                                        {status === 'completed' && <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />}
                                        {status === 'locked' && <Lock className="w-3.5 h-3.5 text-slate-400 shrink-0" />}
                                    </div>
                                    <div className="space-y-1.5">
                                        {mod.lessons?.map((l) => (
                                            <Link
                                                key={l.id}
                                                href={`/learn/${program.slug}/${l.slug}`}
                                                className={`flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold transition ${
                                                    l.id === lesson.id
                                                        ? 'bg-[#F96B27] text-white'
                                                        : 'bg-white text-slate-700 hover:bg-orange-50'
                                                }`}
                                            >
                                                <PlayCircle className="w-3.5 h-3.5 shrink-0" />
                                                <span className="truncate">{l.title}</span>
                                            </Link>
                                        ))}
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
