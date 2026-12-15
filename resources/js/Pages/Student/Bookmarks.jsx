import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { Bookmark, Trash2 } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

function formatSeconds(sec) {
    const m = Math.floor((sec || 0) / 60);
    const s = (sec || 0) % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}

export default function Bookmarks({ bookmarks = [] }) {
    return (
        <StudentLayout title="Timestamp Bookmarks">
            <Head title="Bookmarks" />
            <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h2 className="text-lg font-extrabold text-slate-900 mb-4">Semua Bookmark Video Anda</h2>
                {bookmarks.length === 0 ? (
                    <p className="text-sm text-slate-500">Belum ada bookmark tersimpan.</p>
                ) : (
                    <div className="space-y-3">
                        {bookmarks.map((bm) => (
                            <div key={bm.id} className="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <div>
                                    <div className="flex items-center gap-2">
                                        <Bookmark className="w-4 h-4 text-[#F96B27]" />
                                        <span className="font-mono text-xs font-bold text-[#F96B27]">
                                            {formatSeconds(bm.timestamp_seconds)}
                                        </span>
                                        <Link
                                            href={`/learn/${bm.lesson?.module?.course?.program?.slug}/${bm.lesson?.slug}?t=${bm.timestamp_seconds}`}
                                            className="text-sm font-bold text-slate-900 hover:text-[#F96B27]"
                                        >
                                            {bm.title}
                                        </Link>
                                    </div>
                                    <div className="text-xs text-slate-500 mt-1">
                                        {bm.lesson?.module?.course?.program?.title} · {bm.lesson?.title}
                                    </div>
                                </div>
                                <button
                                    onClick={() => router.delete(`/bookmarks/${bm.id}`)}
                                    className="p-2 text-slate-400 hover:text-red-500"
                                >
                                    <Trash2 className="w-4 h-4" />
                                </button>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
