import React from 'react';
import { Head, router, useForm } from '@inertiajs/react';
import { Check, Settings, ShieldCheck, X } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function AdminDashboard({
    stats = {},
    programs = [],
    users = [],
    tutors = [],
    students = [],
    enrollments = [],
    scheduleSlots = [],
    pendingTransactions = [],
    settings = {},
    auditLogs = [],
}) {
    const settingForm = useForm({
        whatsapp_business_number: settings.whatsapp_business_number || '',
        bank_transfer_info: settings.bank_transfer_info || '',
        hero_title: settings.hero_title || '',
        hero_subtitle: settings.hero_subtitle || '',
    });

    const enrollForm = useForm({
        user_id: students[0]?.id || '',
        program_id: programs[0]?.id || '',
        tutor_id: tutors[0]?.id || '',
        class_type: 'private',
    });

    const slotForm = useForm({
        program_id: programs[0]?.id || '',
        day_of_week: 'Senin',
        start_time: '19:00',
        end_time: '20:30',
        class_mode: 'private',
        status: 'available',
    });

    return (
        <StudentLayout title="Admin Back-Office">
            <Head title="Admin Dashboard" />

            <div className="space-y-8">
                {/* Summary Stats */}
                <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    {[
                        { label: 'Students', val: stats.students },
                        { label: 'Tutors', val: stats.tutors },
                        { label: 'Programs', val: stats.programs },
                        { label: 'Enrollments', val: stats.active_enrollments },
                        { label: 'Memberships', val: stats.active_subscriptions },
                        { label: 'Pending Bayar', val: stats.pending_payments },
                    ].map((item) => (
                        <div key={item.label} className="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
                            <div className="text-xs font-semibold text-slate-500">{item.label}</div>
                            <div className="text-2xl font-extrabold text-slate-900 mt-1">{item.val ?? 0}</div>
                        </div>
                    ))}
                </div>

                {/* Payment Verification Queue */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h2 className="text-lg font-extrabold text-slate-900 mb-4">Verifikasi Pembayaran Membership</h2>
                    {pendingTransactions.length === 0 ? (
                        <p className="text-xs text-slate-500">Tidak ada transaksi pembayaran.</p>
                    ) : (
                        <div className="space-y-3">
                            {pendingTransactions.map((tx) => (
                                <div key={tx.id} className="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                                    <div>
                                        <div className="font-extrabold text-slate-900">
                                            {tx.transaction_code} · {tx.user?.name} ({tx.program?.title})
                                        </div>
                                        <div className="text-slate-500 mt-0.5">
                                            Rp {Number(tx.amount).toLocaleString('id-ID')} · Status: <strong>{tx.status}</strong>
                                        </div>
                                    </div>
                                    {tx.status === 'pending' && (
                                        <div className="flex gap-2">
                                            <button
                                                type="button"
                                                onClick={() => router.patch(`/admin/payments/${tx.id}/verify`, { decision: 'approved' })}
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold"
                                            >
                                                <Check className="w-3.5 h-3.5" />
                                                Setujui & Aktifkan
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => router.patch(`/admin/payments/${tx.id}/verify`, { decision: 'rejected' })}
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-600 text-white font-bold"
                                            >
                                                <X className="w-3.5 h-3.5" />
                                                Tolak
                                            </button>
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Enrollment & Schedule Management */}
                <div className="grid lg:grid-cols-2 gap-6">
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h3 className="text-base font-extrabold text-slate-900 mb-4">Daftarkan Murid ke Les (Enrollment)</h3>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                enrollForm.post('/admin/enrollments');
                            }}
                            className="space-y-3 text-xs"
                        >
                            <select
                                value={enrollForm.data.user_id}
                                onChange={(e) => enrollForm.setData('user_id', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            >
                                {students.map((s) => (
                                    <option key={s.id} value={s.id}>{s.name} ({s.email})</option>
                                ))}
                            </select>
                            <select
                                value={enrollForm.data.program_id}
                                onChange={(e) => enrollForm.setData('program_id', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            >
                                {programs.map((p) => (
                                    <option key={p.id} value={p.id}>{p.title}</option>
                                ))}
                            </select>
                            <select
                                value={enrollForm.data.tutor_id}
                                onChange={(e) => enrollForm.setData('tutor_id', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            >
                                <option value="">-- Pilih Tutor --</option>
                                {tutors.map((t) => (
                                    <option key={t.id} value={t.id}>{t.name}</option>
                                ))}
                            </select>
                            <button type="submit" className="px-4 py-2 rounded-xl bg-[#F96B27] text-white font-bold">
                                Buat Enrollment
                            </button>
                        </form>
                    </div>

                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h3 className="text-base font-extrabold text-slate-900 mb-4">Kelola Slot Jadwal Publik (WITA)</h3>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                slotForm.post('/admin/schedule-slots');
                            }}
                            className="grid grid-cols-2 gap-2.5 text-xs mb-4"
                        >
                            <select
                                value={slotForm.data.day_of_week}
                                onChange={(e) => slotForm.setData('day_of_week', e.target.value)}
                                className="px-3 py-2 rounded-xl border border-slate-200"
                            >
                                {['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'].map((d) => (
                                    <option key={d} value={d}>{d}</option>
                                ))}
                            </select>
                            <select
                                value={slotForm.data.status}
                                onChange={(e) => slotForm.setData('status', e.target.value)}
                                className="px-3 py-2 rounded-xl border border-slate-200"
                            >
                                <option value="available">Tersedia</option>
                                <option value="booked">Terisi</option>
                                <option value="closed">Tidak dibuka</option>
                            </select>
                            <input
                                type="time"
                                value={slotForm.data.start_time}
                                onChange={(e) => slotForm.setData('start_time', e.target.value)}
                                className="px-3 py-2 rounded-xl border border-slate-200"
                            />
                            <input
                                type="time"
                                value={slotForm.data.end_time}
                                onChange={(e) => slotForm.setData('end_time', e.target.value)}
                                className="px-3 py-2 rounded-xl border border-slate-200"
                            />
                            <button type="submit" className="col-span-2 py-2 rounded-xl bg-slate-900 text-white font-bold">
                                + Tambah Slot WITA
                            </button>
                        </form>

                        <div className="space-y-2 max-h-40 overflow-y-auto">
                            {scheduleSlots.map((slot) => (
                                <div key={slot.id} className="flex items-center justify-between text-xs p-2 rounded-xl bg-slate-50">
                                    <span>{slot.day_of_week} {slot.start_time?.slice(0, 5)} WITA</span>
                                    <button
                                        type="button"
                                        onClick={() =>
                                            router.patch(`/admin/schedule-slots/${slot.id}`, {
                                                status: slot.status === 'available' ? 'booked' : 'available',
                                            })
                                        }
                                        className="px-2 py-1 rounded bg-white border border-slate-200 font-bold"
                                    >
                                        {slot.status}
                                    </button>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Site Settings (WhatsApp Official Number & Bank Info) */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h3 className="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <Settings className="w-4 h-4 text-[#F96B27]" />
                        Pengaturan WhatsApp Bisnis, Rekening & Landing Page
                    </h3>
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            settingForm.post('/admin/settings');
                        }}
                        className="grid sm:grid-cols-2 gap-4 text-xs"
                    >
                        <div>
                            <label className="block font-bold text-slate-700 mb-1">Nomor WhatsApp Resmi (Format: 628xxxx)</label>
                            <input
                                type="text"
                                value={settingForm.data.whatsapp_business_number}
                                onChange={(e) => settingForm.setData('whatsapp_business_number', e.target.value)}
                                placeholder="6281234567890"
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-slate-700 mb-1">Info Rekening Transfer Manual</label>
                            <input
                                type="text"
                                value={settingForm.data.bank_transfer_info}
                                onChange={(e) => settingForm.setData('bank_transfer_info', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-slate-700 mb-1">Judul Hero Landing Page</label>
                            <input
                                type="text"
                                value={settingForm.data.hero_title}
                                onChange={(e) => settingForm.setData('hero_title', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            />
                        </div>
                        <div>
                            <label className="block font-bold text-slate-700 mb-1">Sub-judul Hero</label>
                            <input
                                type="text"
                                value={settingForm.data.hero_subtitle}
                                onChange={(e) => settingForm.setData('hero_subtitle', e.target.value)}
                                className="w-full px-3 py-2 rounded-xl border border-slate-200"
                            />
                        </div>
                        <div className="sm:col-span-2">
                            <button type="submit" className="px-5 py-2.5 rounded-xl bg-[#F96B27] text-white font-bold">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>

                {/* User Role & Audit Log */}
                <div className="grid lg:grid-cols-2 gap-6">
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h3 className="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                            <ShieldCheck className="w-4 h-4 text-emerald-600" />
                            Manajemen Role User
                        </h3>
                        <div className="space-y-2 max-h-64 overflow-y-auto">
                            {users.map((u) => (
                                <div key={u.id} className="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 text-xs">
                                    <div>
                                        <div className="font-bold text-slate-900">{u.name}</div>
                                        <div className="text-slate-500">{u.email}</div>
                                    </div>
                                    <select
                                        value={u.role}
                                        onChange={(e) =>
                                            router.patch(`/admin/users/${u.id}/role`, {
                                                role: e.target.value,
                                                is_active: u.is_active,
                                            })
                                        }
                                        className="px-2.5 py-1 rounded-lg border border-slate-200 bg-white font-bold"
                                    >
                                        <option value="student">student</option>
                                        <option value="tutor">tutor</option>
                                        <option value="admin">admin</option>
                                    </select>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h3 className="text-base font-extrabold text-slate-900 mb-4">Audit Log Terbaru</h3>
                        <div className="space-y-2 max-h-64 overflow-y-auto text-xs">
                            {auditLogs.map((log) => (
                                <div key={log.id} className="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <div className="font-bold text-slate-800">{log.action}</div>
                                    <div className="text-slate-500">
                                        Actor: {log.actor?.name || 'System'} · Target: {log.target_type} #{log.target_id}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
