import React from 'react';
import { Head } from '@inertiajs/react';
import { Calendar, Clock, MessageCircle } from 'lucide-react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Schedule({ slots = [] }) {
    return (
        <PublicLayout>
            <Head title="Jadwal Les Tersedia (WITA)" />
            <div className="max-w-5xl mx-auto px-4 sm:px-6 py-12">
                <div className="mb-8">
                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold mb-3">
                        <Clock className="w-3.5 h-3.5" />
                        Zona Waktu: WITA (Asia/Makassar)
                    </span>
                    <h1 className="text-3xl font-extrabold text-slate-900">Jadwal Les: Tersedia & Terisi</h1>
                    <p className="text-sm text-slate-600 mt-1">
                        Informasi ketersediaan slot jadwal les CStation. Klik tombol WhatsApp pada slot <strong>Tersedia</strong> untuk konsultasi & konfirmasi dengan Admin.
                    </p>
                </div>

                <div className="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                                <th className="py-3.5 px-5">Hari</th>
                                <th className="py-3.5 px-5">Jam (WITA)</th>
                                <th className="py-3.5 px-5">Program</th>
                                <th className="py-3.5 px-5">Status</th>
                                <th className="py-3.5 px-5 text-right">Aksi Calon Murid</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 text-sm">
                            {slots.length === 0 ? (
                                <tr>
                                    <td colSpan="5" className="py-8 text-center text-slate-500">
                                        Belum ada slot jadwal yang dipublikasikan.
                                    </td>
                                </tr>
                            ) : (
                                slots.map((slot) => (
                                    <tr key={slot.id} className="hover:bg-slate-50/50">
                                        <td className="py-4 px-5 font-bold text-slate-900 flex items-center gap-2">
                                            <Calendar className="w-4 h-4 text-[#F96B27]" />
                                            {slot.day_of_week}
                                        </td>
                                        <td className="py-4 px-5 font-medium text-slate-700">
                                            {slot.start_time} – {slot.end_time} WITA
                                        </td>
                                        <td className="py-4 px-5 text-slate-600">{slot.program_title}</td>
                                        <td className="py-4 px-5">
                                            {slot.status === 'available' ? (
                                                <span className="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                                                    Tersedia
                                                </span>
                                            ) : (
                                                <span className="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">
                                                    Terisi
                                                </span>
                                            )}
                                        </td>
                                        <td className="py-4 px-5 text-right">
                                            {slot.status === 'available' ? (
                                                slot.whatsapp_url ? (
                                                    <a
                                                        href={slot.whatsapp_url}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition"
                                                    >
                                                        <MessageCircle className="w-3.5 h-3.5" />
                                                        Hubungi WhatsApp
                                                    </a>
                                                ) : (
                                                    <span className="text-xs text-slate-400">
                                                        Nomor WA belum diatur Admin
                                                    </span>
                                                )
                                            ) : (
                                                <span className="text-xs text-slate-400">Tidak tersedia</span>
                                            )}
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </PublicLayout>
    );
}
