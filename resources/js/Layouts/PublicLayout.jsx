import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { BookOpen, Calendar, Sparkles } from 'lucide-react';

export default function PublicLayout({ children }) {
    const { auth, flash } = usePage().props;

    const dashboardHref = auth?.user
        ? auth.user.role === 'admin'
            ? '/admin'
            : auth.user.role === 'tutor'
              ? '/tutor'
              : '/dashboard'
        : '/login';

    return (
        <div className="min-h-screen flex flex-col bg-[#FBF9F5] text-slate-900">
            <header className="sticky top-0 z-40 bg-[#FBF9F5]/90 backdrop-blur-md border-b border-orange-100/70">
                <div className="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                    <Link href="/" className="flex items-center gap-2.5 group">
                        <div className="w-9 h-9 rounded-2xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold shadow-sm group-hover:scale-105 transition">
                            C
                        </div>
                        <div>
                            <span className="font-extrabold text-lg tracking-tight text-slate-900">CStation</span>
                            <span className="ml-1 text-xs font-bold text-[#F96B27] uppercase tracking-wider">Learning</span>
                        </div>
                    </Link>

                    <nav className="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                        <Link href="/program" className="hover:text-[#F96B27] transition flex items-center gap-1.5">
                            <BookOpen className="w-4 h-4" />
                            Program
                        </Link>
                        <Link href="/jadwal" className="hover:text-[#F96B27] transition flex items-center gap-1.5">
                            <Calendar className="w-4 h-4" />
                            Jadwal Les (WITA)
                        </Link>
                        <a href="/#membership" className="hover:text-[#F96B27] transition flex items-center gap-1.5">
                            <Sparkles className="w-4 h-4" />
                            Membership
                        </a>
                    </nav>

                    <div className="flex items-center gap-3">
                        {auth?.user ? (
                            <Link
                                href={dashboardHref}
                                className="px-4 py-2 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold shadow-sm transition"
                            >
                                Buka Portal
                            </Link>
                        ) : (
                            <>
                                <Link href="/login" className="text-sm font-bold text-slate-700 hover:text-[#F96B27] px-3 py-2">
                                    Masuk
                                </Link>
                                <Link
                                    href="/register"
                                    className="px-4 py-2 rounded-full bg-[#F96B27] hover:bg-[#E55A17] text-white text-sm font-bold shadow-sm transition"
                                >
                                    Daftar Student
                                </Link>
                            </>
                        )}
                    </div>
                </div>
            </header>

            {flash?.success && (
                <div className="max-w-6xl mx-auto w-full px-4 sm:px-6 mt-4">
                    <div className="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                        {flash.success}
                    </div>
                </div>
            )}

            <main className="flex-1">{children}</main>

            {/* Lumpy-inspired Playful Colorful Footer */}
            <footer className="relative overflow-hidden bg-[#FFD93D] mt-20 pt-14 pb-12 border-t border-yellow-300">
                <div className="pointer-events-none absolute -bottom-10 -left-10 w-48 h-48 rounded-full bg-[#F472B6] opacity-80" />
                <div className="pointer-events-none absolute -bottom-12 right-12 w-64 h-36 rounded-t-full bg-[#8B5CF6] opacity-85" />
                <div className="pointer-events-none absolute top-6 right-1/4 w-6 h-6 rounded-full bg-[#F96B27]" />

                <div className="relative max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div>
                        <div className="font-extrabold text-2xl text-slate-900">CStation Learning</div>
                        <p className="text-sm font-medium text-slate-800 mt-1">
                            CStation Accounting · Your Accounting Specialist (Zona Waktu: WITA / Asia/Makassar)
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-6 text-sm font-bold text-slate-900">
                        <Link href="/program" className="hover:underline">Program</Link>
                        <Link href="/jadwal" className="hover:underline">Jadwal Tersedia</Link>
                        <Link href="/login" className="hover:underline">Portal Murid</Link>
                        <Link href="/register" className="hover:underline">Registrasi</Link>
                    </div>
                </div>
            </footer>
        </div>
    );
}
