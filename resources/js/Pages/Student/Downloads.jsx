import React from 'react';
import { Head } from '@inertiajs/react';
import { Download, FileText } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function Downloads({ resources = [] }) {
    return (
        <StudentLayout title="Downloads Materi">
            <Head title="Downloads" />
            <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h2 className="text-lg font-extrabold text-slate-900 mb-1">Materi & File Pendukung</h2>
                <p className="text-xs text-slate-500 mb-5">
                    Hanya file dari program yang Anda miliki hak aksesnya yang dapat diunduh.
                </p>

                {resources.length === 0 ? (
                    <p className="text-sm text-slate-500">Belum ada file pendukung yang tersedia untuk akun Anda.</p>
                ) : (
                    <div className="space-y-3">
                        {resources.map((res) => (
                            <div key={res.id} className="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <div className="flex items-center gap-3">
                                    <div className="w-10 h-10 rounded-xl bg-orange-100 text-[#F96B27] flex items-center justify-center">
                                        <FileText className="w-5 h-5" />
                                    </div>
                                    <div>
                                        <div className="text-sm font-bold text-slate-900">{res.title}</div>
                                        <div className="text-xs text-slate-500">
                                            {res.lesson?.module?.course?.program?.title} · {res.file_type.toUpperCase()}
                                        </div>
                                    </div>
                                </div>

                                <a
                                    href={`/media/resources/${res.id}/download`}
                                    className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition"
                                >
                                    <Download className="w-4 h-4" />
                                    Unduh
                                </a>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
