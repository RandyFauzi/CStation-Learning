import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import PublicLayout from '../../Layouts/PublicLayout';

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post('/login');
    };

    const fillDemo = (email) => {
        setData({ email, password: 'password', remember: true });
    };

    return (
        <PublicLayout>
            <Head title="Masuk" />
            <div className="max-w-md mx-auto px-4 py-14">
                <div className="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
                    <h1 className="text-2xl font-extrabold text-slate-900">Masuk ke CStation</h1>
                    <p className="text-sm text-slate-500 mt-1">
                        Akses kelas les, video privat, tugas tutor, dan bank soal.
                    </p>

                    <form onSubmit={submit} className="mt-6 space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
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
                            <label className="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                className="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm"
                                required
                            />
                            {errors.password && <p className="text-xs text-red-600 mt-1">{errors.password}</p>}
                        </div>

                        <label className="flex items-center gap-2 text-xs text-slate-600">
                            <input
                                type="checkbox"
                                checked={data.remember}
                                onChange={(e) => setData('remember', e.target.checked)}
                                className="rounded border-slate-300 text-[#F96B27]"
                            />
                            Ingat saya di perangkat ini
                        </label>

                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition disabled:opacity-60"
                        >
                            {processing ? 'Memproses...' : 'Masuk'}
                        </button>
                    </form>

                    {/* Demo quick-fill */}
                    <div className="mt-6 pt-5 border-t border-slate-100">
                        <div className="text-xs font-bold text-slate-400 uppercase mb-2">Akun Demo (Testing)</div>
                        <div className="flex flex-wrap gap-2">
                            <button
                                type="button"
                                onClick={() => fillDemo('alexandra@cstation.id')}
                                className="px-2.5 py-1 rounded-lg bg-orange-50 text-[#F96B27] text-xs font-bold hover:bg-orange-100"
                            >
                                Student
                            </button>
                            <button
                                type="button"
                                onClick={() => fillDemo('tutor@cstation.id')}
                                className="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100"
                            >
                                Tutor
                            </button>
                            <button
                                type="button"
                                onClick={() => fillDemo('admin@cstation.id')}
                                className="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold hover:bg-emerald-100"
                            >
                                Admin
                            </button>
                        </div>
                    </div>

                    <p className="text-center text-xs text-slate-500 mt-6">
                        Belum punya akun?{' '}
                        <Link href="/register" className="text-[#F96B27] font-bold hover:underline">
                            Daftar sebagai Student
                        </Link>
                    </p>
                </div>
            </div>
        </PublicLayout>
    );
}
