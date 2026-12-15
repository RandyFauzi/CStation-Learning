import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/register');
    };

    return (
        <PublicLayout>
            <Head title="Daftar Akun Student" />
            <div className="max-w-md mx-auto px-4 py-12">
                <div className="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
                    <span className="inline-block px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold mb-3">
                        Registrasi Student
                    </span>
                    <h1 className="text-2xl font-extrabold text-slate-900">Buat Akun Belajar</h1>
                    <p className="text-sm text-slate-500 mt-1">
                        Pendaftaran publik otomatis membuat akun Student.
                    </p>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                                required
                            />
                            {errors.name && <p className="text-xs text-red-600 mt-1">{errors.name}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1">Email</label>
                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                                required
                            />
                            {errors.email && <p className="text-xs text-red-600 mt-1">{errors.email}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (Opsional)</label>
                            <input
                                type="text"
                                value={data.phone}
                                onChange={(e) => setData('phone', e.target.value)}
                                placeholder="08xxxxxxxxxx"
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1">Password</label>
                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                                required
                            />
                            {errors.password && <p className="text-xs text-red-600 mt-1">{errors.password}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password</label>
                            <input
                                type="password"
                                value={data.password_confirmation}
                                onChange={(e) => setData('password_confirmation', e.target.value)}
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                                required
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition disabled:opacity-60"
                        >
                            {processing ? 'Mendaftarkan...' : 'Daftar Sekarang'}
                        </button>
                    </form>

                    <p className="text-center text-xs text-slate-500 mt-6">
                        Sudah punya akun?{' '}
                        <Link href="/login" className="text-[#F96B27] font-bold hover:underline">
                            Masuk
                        </Link>
                    </p>
                </div>
            </div>
        </PublicLayout>
    );
}
