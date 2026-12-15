import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Award, Bookmark, CheckCircle2, Clock, Lock, Play, PlayCircle } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

function formatSeconds(sec) {
    const m = Math.floor((sec || 0) / 60);
    const s = (sec || 0) % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}

export default function Dashboard({
    programs = [],
    continueWatching = null,
    featuredLesson = null,
    bookmarks = [],
    recentVideos = [],
    activeCourse = null,
    stats = {},
}) {
    const progressPct =
        stats.total_modules > 0 ? Math.round((stats.completed_modules / stats.total_modules) * 100) : 0;

    return (
        <StudentLayout continueWatching={continueWatching} title="Training Library">
            <Head title="Student Dashboard - Training Library" />

            <div className="grid grid-cols-1 xl:grid-cols-12 gap-6">
                {/* Main Column (8 cols) */}
                <div className="xl:col-span-8 space-y-6">
                    {/* Featured Video Player Card */}
                    {featuredLesson && (
                        <div className="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-sm">
                            <div className="relative rounded-2xl overflow-hidden bg-slate-900 aspect-video flex items-center justify-center">
                                <div className="text-center text-white p-6 max-w-md">
                                    <span className="inline-block px-3 py-1 rounded-full bg-white/10 text-orange-300 text-xs font-bold mb-2">
                                        {featuredLesson.program_title} · {featuredLesson.module_title}
                                    </span>
                                    <h2 className="text-xl sm:text-2xl font-extrabold">{featuredLesson.title}</h2>
                                    <p className="text-xs text-slate-300 mt-2">
                                        Terakhir ditonton: {formatSeconds(featuredLesson.last_watched_seconds)} /{' '}
                                        {formatSeconds(featuredLesson.duration_seconds)}
                                    </p>
                                    <Link
                                        href={`/learn/${featuredLesson.program_slug}/${featuredLesson.slug}`}
                                        className="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold transition"
                                    >
                                        <Play className="w-4 h-4 fill-current" />
                                        Putar Video Materi
                                    </Link>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Timestamp Bookmarks Card */}
                    <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="font-extrabold text-base text-slate-900">Bookmarks</h3>
                            <Link href="/bookmarks" className="text-xs font-bold text-[#F96B27] hover:underline">
                                View all
                            </Link>
                        </div>

                        {bookmarks.length === 0 ? (
                            <p className="text-xs text-slate-500">
                                Belum ada timestamp bookmark pada materi ini. Tambahkan saat menonton video.
                            </p>
                        ) : (
                            <div className="space-y-2.5">
                                {bookmarks.map((bm) => (
                                    <Link
                                        key={bm.id}
                                        href={
                                            featuredLesson
                                                ? `/learn/${featuredLesson.program_slug}/${featuredLesson.slug}?t=${bm.timestamp_seconds}`
                                                : '/bookmarks'
                                        }
                                        className="flex items-center justify-between p-3 rounded-2xl bg-slate-50 hover:bg-orange-50/50 border border-slate-100 transition"
                                    >
                                        <div className="flex items-center gap-4">
                                            <span className="font-mono text-xs font-bold text-slate-500">
                                                {formatSeconds(bm.timestamp_seconds)}
                                            </span>
                                            <span className="text-sm font-semibold text-slate-800">{bm.title}</span>
                                        </div>
                                        {bm.tag_label && (
                                            <span className="px-2.5 py-1 rounded-full bg-orange-100 text-[#F96B27] text-[11px] font-bold">
                                                {bm.tag_label}
                                            </span>
                                        )}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Program Categories Grid */}
                    <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                        <h3 className="font-extrabold text-base text-slate-900 mb-4">Program CStation</h3>
                        <div className="grid sm:grid-cols-2 md:grid-cols-3 gap-3">
                            {programs.map((prog) => (
                                <Link
                                    key={prog.id}
                                    href={`/program/${prog.slug}`}
                                    className="p-3.5 rounded-2xl border border-slate-200/80 hover:border-orange-300 bg-slate-50/50 transition"
                                >
                                    <div className="flex items-center justify-between">
                                        <span className="text-[11px] font-bold text-[#F96B27]">{prog.category_label}</span>
                                        <span
                                            className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${
                                                prog.access?.has_access
                                                    ? 'bg-emerald-50 text-emerald-700'
                                                    : 'bg-slate-200 text-slate-600'
                                            }`}
                                        >
                                            {prog.access?.has_access ? 'Aktif' : 'Terkunci'}
                                        </span>
                                    </div>
                                    <div className="font-bold text-sm text-slate-900 mt-1.5">{prog.title}</div>
                                    <div className="text-xs text-slate-500 mt-1">{prog.total_lessons} materi</div>
                                </Link>
                            ))}
                        </div>
                    </div>

                    {/* Recent Videos */}
                    <div className="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="font-extrabold text-base text-slate-900">Recent Videos</h3>
                            <Link href="/library" className="text-xs font-bold text-[#F96B27] hover:underline">
                                View all
                            </Link>
                        </div>

                        {recentVideos.length === 0 ? (
                            <p className="text-xs text-slate-500">Mulai tonton video pertama Anda untuk melihat riwayat.</p>
                        ) : (
                            <div className="space-y-3">
                                {recentVideos.map((item) => (
                                    <Link
                                        key={item.id}
                                        href={`/learn/${item.lesson?.module?.course?.program?.slug}/${item.lesson?.slug}`}
                                        className="flex items-center justify-between gap-4 p-3 rounded-2xl hover:bg-slate-50 border border-slate-100 transition"
                                    >
                                        <div className="flex items-center gap-3 min-w-0">
                                            <div className="w-12 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                                                <PlayCircle className="w-4 h-4 text-[#F96B27]" />
                                            </div>
                                            <div className="min-w-0">
                                                <div className="text-sm font-bold text-slate-900 truncate">
                                                    {item.lesson?.title}
                                                </div>
                                                <div className="text-xs text-slate-500">
                                                    {formatSeconds(item.lesson?.duration_seconds)} ·{' '}
                                                    {item.lesson?.module?.course?.program?.title}
                                                </div>
                                            </div>
                                        </div>

                                        <div className="flex items-center gap-3 shrink-0">
                                            <span className="text-xs font-bold text-slate-600">{item.progress_percent}%</span>
                                            <div className="w-20 bg-slate-200 h-1.5 rounded-full overflow-hidden hidden sm:block">
                                                <div
                                                    className="bg-[#F96B27] h-full rounded-full"
                                                    style={{ width: `${item.progress_percent}%` }}
                                                />
                                            </div>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                {/* Right Panel (4 cols) - Learning Path Progress & Your Stats */}
                <div className="xl:col-span-4 space-y-6">
                    {activeCourse && (
                        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                            <h3 className="font-extrabold text-base text-slate-900">Learning Path Progress</h3>
                            <p className="text-xs text-slate-500 mt-0.5">{activeCourse.title}</p>

                            {/* Circular Progress */}
                            <div className="my-6 flex flex-col items-center">
                                <div className="w-28 h-28 rounded-full border-[8px] border-orange-100 flex items-center justify-center relative">
                                    <div
                                        className="absolute inset-0 rounded-full border-[8px] border-[#F96B27] border-t-transparent"
                                        style={{ transform: `rotate(${progressPct * 3.6}deg)` }}
                                    />
                                    <div className="text-center">
                                        <div className="text-2xl font-extrabold text-slate-900">{progressPct}%</div>
                                        <div className="text-[10px] font-semibold text-slate-400">Complete</div>
                                    </div>
                                </div>
                                <div className="text-xs text-slate-500 mt-3">
                                    {stats.completed_modules} of {stats.total_modules} modules completed
                                </div>
                            </div>

                            {featuredLesson && (
                                <Link
                                    href={`/learn/${featuredLesson.program_slug}/${featuredLesson.slug}`}
                                    className="w-full block text-center py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold transition mb-6"
                                >
                                    Continue Learning
                                </Link>
                            )}

                            {/* Path Modules List */}
                            <div className="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                                Path Modules
                            </div>
                            <div className="space-y-2.5">
                                {activeCourse.modules.map((mod) => (
                                    <div
                                        key={mod.id}
                                        className="flex items-center justify-between gap-2 text-xs py-1.5"
                                    >
                                        <span
                                            className={`font-semibold truncate ${
                                                mod.status === 'locked' ? 'text-slate-400' : 'text-slate-800'
                                            }`}
                                        >
                                            {mod.title}
                                        </span>
                                        {mod.status === 'completed' && (
                                            <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />
                                        )}
                                        {mod.status === 'in_progress' && (
                                            <span className="w-3.5 h-3.5 rounded-full border-2 border-[#F96B27] shrink-0" />
                                        )}
                                        {mod.status === 'locked' && (
                                            <Lock className="w-3.5 h-3.5 text-slate-400 shrink-0" />
                                        )}
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Your Stats Card */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h3 className="font-extrabold text-base text-slate-900 mb-4">Your Stats</h3>
                        <div className="space-y-3.5 text-sm">
                            <div className="flex items-center justify-between">
                                <span className="flex items-center gap-2 text-slate-600">
                                    <Bookmark className="w-4 h-4 text-[#F96B27]" />
                                    Videos Watched
                                </span>
                                <span className="font-extrabold text-slate-900">{stats.videos_watched ?? 0}</span>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className="flex items-center gap-2 text-slate-600">
                                    <Clock className="w-4 h-4 text-indigo-500" />
                                    Hours Learned
                                </span>
                                <span className="font-extrabold text-slate-900">{stats.hours_learned ?? 0}</span>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className="flex items-center gap-2 text-slate-600">
                                    <Award className="w-4 h-4 text-emerald-500" />
                                    Modules Completed
                                </span>
                                <span className="font-extrabold text-slate-900">{stats.completed_modules ?? 0}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
