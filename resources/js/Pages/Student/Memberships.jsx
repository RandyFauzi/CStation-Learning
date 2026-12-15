import React, { useState } from 'react';
import { Head, useForm } from '@inertiajs/react';
import { CheckCircle2, CreditCard, Upload } from 'lucide-react';
import StudentLayout from '../../Layouts/StudentLayout';

export default function Memberships({ plans = [], transactions = [], bankTransferInfo = '', mayarEnabled = false }) {
    const [selectedPlan, setSelectedPlan] = useState(null);
    const { data, setData, post, processing, reset, errors } = useForm({
        sender_name: '',
        sender_bank: '',
        proof_file: null,
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!selectedPlan) return;
        post(`/memberships/${selectedPlan.id}/checkout`, {
            forceFormData: true,
            onSuccess: () => {
                reset();
                setSelectedPlan(null);
            },
        });
    };

    return (
        <StudentLayout title="Membership Mandiri per Program">
            <Head title="Membership" />

            <div className="space-y-8">
                <div className="bg-orange-50 border border-orange-200 rounded-3xl p-5 text-sm text-slate-700">
                    <div className="font-extrabold text-slate-900">Info Pembayaran Manual & Mayar</div>
                    <p className="mt-1 text-xs">{bankTransferInfo}</p>
                    <p className="mt-1 text-xs text-slate-500">
                        Status awal transaksi adalah <strong>Pending</strong>. Akses membership aktif setelah Admin memverifikasi bukti transfer (tidak ada auto-renewal).
                        {mayarEnabled ? ' Integrasi Mayar aktif.' : ' (Integrasi otomatis Mayar disiapkan untuk fase berikutnya.)'}
                    </p>
                </div>

                {/* Plans Grid */}
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {plans.map((plan) => (
                        <div key={plan.id} className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                            <div>
                                <span className="px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold">
                                    {plan.program?.category_label}
                                </span>
                                <h3 className="text-lg font-extrabold text-slate-900 mt-3">{plan.name}</h3>
                                <p className="text-xs text-slate-500 mt-2">{plan.description}</p>
                                <div className="text-2xl font-extrabold text-slate-900 mt-4">
                                    Rp {Number(plan.price).toLocaleString('id-ID')}
                                    <span className="text-xs font-normal text-slate-500"> / {plan.duration_months} bln</span>
                                </div>
                            </div>

                            <div className="mt-6">
                                {plan.access?.has_access ? (
                                    <div className="p-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold flex items-center gap-2">
                                        <CheckCircle2 className="w-4 h-4" />
                                        Aktif ({plan.access.source})
                                    </div>
                                ) : (
                                    <button
                                        type="button"
                                        onClick={() => setSelectedPlan(plan)}
                                        className="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition"
                                    >
                                        <CreditCard className="w-4 h-4" />
                                        Pilih & Upload Bukti Transfer
                                    </button>
                                )}
                            </div>
                        </div>
                    ))}
                </div>

                {/* Checkout Modal / Drawer */}
                {selectedPlan && (
                    <div className="bg-white rounded-3xl p-6 border-2 border-[#F96B27] shadow-lg">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="text-lg font-extrabold text-slate-900">
                                Konfirmasi Pembayaran: {selectedPlan.name}
                            </h3>
                            <button onClick={() => setSelectedPlan(null)} className="text-xs font-bold text-slate-500">
                                Tutup
                            </button>
                        </div>

                        <form onSubmit={handleSubmit} className="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-700 mb-1">Nama Pengirim</label>
                                <input
                                    type="text"
                                    value={data.sender_name}
                                    onChange={(e) => setData('sender_name', e.target.value)}
                                    className="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm"
                                    required
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-700 mb-1">Bank / E-Wallet Pengirim</label>
                                <input
                                    type="text"
                                    value={data.sender_bank}
                                    onChange={(e) => setData('sender_bank', e.target.value)}
                                    placeholder="BCA / Mandiri / QRIS"
                                    className="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm"
                                    required
                                />
                            </div>
                            <div className="sm:col-span-2">
                                <label className="block text-xs font-bold text-slate-700 mb-1">Bukti Transfer (JPG/PNG/PDF, max 4MB)</label>
                                <input
                                    type="file"
                                    onChange={(e) => setData('proof_file', e.target.files[0])}
                                    className="w-full text-xs text-slate-600"
                                    required
                                />
                                {errors.proof_file && <p className="text-xs text-red-600 mt-1">{errors.proof_file}</p>}
                            </div>
                            <div className="sm:col-span-2">
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#F96B27] text-white text-xs font-bold"
                                >
                                    <Upload className="w-4 h-4" />
                                    {processing ? 'Mengirim...' : 'Kirim Bukti Pembayaran'}
                                </button>
                            </div>
                        </form>
                    </div>
                )}

                {/* Transaction History */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h3 className="text-base font-extrabold text-slate-900 mb-4">Riwayat Transaksi Membership</h3>
                    {transactions.length === 0 ? (
                        <p className="text-xs text-slate-500">Belum ada transaksi pembayaran.</p>
                    ) : (
                        <div className="space-y-3">
                            {transactions.map((tx) => (
                                <div key={tx.id} className="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-sm">
                                    <div>
                                        <div className="font-bold text-slate-900">
                                            {tx.transaction_code} · {tx.program?.title}
                                        </div>
                                        <div className="text-xs text-slate-500">
                                            Rp {Number(tx.amount).toLocaleString('id-ID')} ({tx.payment_method})
                                        </div>
                                    </div>
                                    <span
                                        className={`px-3 py-1 rounded-full text-xs font-bold uppercase ${
                                            tx.status === 'approved'
                                                ? 'bg-emerald-50 text-emerald-700'
                                                : tx.status === 'rejected'
                                                  ? 'bg-red-50 text-red-700'
                                                  : 'bg-amber-50 text-amber-700'
                                        }`}
                                    >
                                        {tx.status}
                                    </span>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </StudentLayout>
    );
}
