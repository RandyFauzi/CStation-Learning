import React, { useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import {
    Bookmark,
    BookOpen,
    ClipboardCheck,
    CreditCard,
    Download,
    HelpCircle,
    LayoutDashboard,
    LogOut,
    Menu,
    Play,
    Search,
    ShieldCheck,
    Users,
    X,
} from 'lucide-react';

export default function StudentLayout({ children, continueWatching = null, title = 'Training Library' }) {
    const { auth, flash, url } = usePage().props;
    const currentPath = typeof window !== 'undefined' ? window.location.pathname : '';
    const [sidebarOpen, setSidebarOpen] = useState(false);

    const navItems = [
        { label: 'Dashboard', href: '/dashboard', icon: LayoutDashboard },
        { label: 'Library Program', href: '/library', icon: BookOpen },
        { label: 'Bookmarks', href: '/bookmarks', icon: Bookmark },
        { label: 'Downloads', href: '/downloads', icon: Download },
        { label: 'Tugas & Bank Soal', href: '/assessments', icon: ClipboardCheck },
        { label: 'Membership', href: '/memberships', icon: CreditCard },
    ];

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/logout');
    };

    return (
        <div className="min-h-screen bg-[#F7F6F2] text-slate-900 flex">
            {/* Mobile backdrop */}
            {sidebarOpen && (
                <div className="fixed inset-0 bg-black/30 z-40 lg:hidden" onClick={() => setSidebarOpen(false)} />
            )}

            {/* Left Sidebar (Training Library Reference) */}
            <aside
                className={`fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between p-4 transition-transform duration-200 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                }`}
            >
                <div className="space-y-6">
                    <div className="flex items-center justify-between px-2">
                        <Link href="/" className="flex items-center gap-2.5">
                            <div className="w-8 h-8 rounded-xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold">
                                C
                            </div>
                            <span className="font-extrabold text-base tracking-tight">CStation LMS</span>
                        </Link>
                        <button onClick={() => setSidebarOpen(false)} className="lg:hidden p-1 text-slate-500">
                            <X className="w-5 h-5" />
                        </button>
                    </div>

                    <nav className="space-y-1">
                        {navItems.map((item) => {
                            const Icon = item.icon;
                            const active = currentPath === item.href || currentPath.startsWith(item.href + '/');
                            return (
                                <Link
                                    key={item.href}
                                    href={item.href}
                                    className={`flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition ${
                                        active
                                            ? 'bg-orange-50 text-[#F96B27]'
                                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                                    }`}
                                >
                                    <Icon className="w-4 h-4" />
                                    {item.label}
                                </Link>
                            );
                        })}

                        {(auth?.user?.role === 'tutor' || auth?.user?.role === 'admin') && (
                            <Link
                                href="/tutor"
                                className="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-indigo-600 hover:bg-indigo-50 transition mt-3"
                            >
                                <Users className="w-4 h-4" />
                                Panel Tutor
                            </Link>
                        )}

                        {auth?.user?.role === 'admin' && (
                            <Link
                                href="/admin"
                                className="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition"
                            >
                                <ShieldCheck className="w-4 h-4" />
                                Panel Admin
                            </Link>
                        )}
                    </nav>

                    {/* Continue Watching Widget */}
                    {continueWatching?.lesson && (
                        <div className="bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5 space-y-2.5">
                            <div className="text-xs font-bold uppercase tracking-wider text-slate-500">
                                Continue Watching
                            </div>
                            <div className="text-sm font-bold text-slate-900 line-clamp-2">
                                {continueWatching.lesson.title}
                            </div>
                            <div className="text-xs text-slate-500">
                                {continueWatching.progress_percent}% selesai
                            </div>
                            <div className="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                <div
                                    className="bg-[#F96B27] h-full rounded-full"
                                    style={{ width: `${continueWatching.progress_percent}%` }}
                                />
                            </div>
                            <Link
                                href={`/learn/${continueWatching.lesson.module?.course?.program?.slug}/${continueWatching.lesson.slug}`}
                                className="w-full inline-flex items-center justify-center gap-1.5 py-2 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white text-xs font-bold transition"
                            >
                                <Play className="w-3.5 h-3.5 fill-current" />
                                Resume
                            </Link>
                        </div>
                    )}
                </div>

                {/* Need Help Card & Logout */}
                <div className="space-y-3 pt-4 border-t border-slate-100">
                    <div className="bg-orange-50/70 border border-orange-100 rounded-2xl p-3.5">
                        <div className="flex items-center gap-2 text-xs font-bold text-slate-800">
                            <HelpCircle className="w-4 h-4 text-[#F96B27]" />
                            Butuh Bantuan?
                        </div>
                        <p className="text-xs text-slate-600 mt-1">
                            Cek jadwal les atau hubungi admin CStation.
                        </p>
                        <Link
                            href="/jadwal"
                            className="mt-2.5 block text-center py-1.5 rounded-lg bg-white border border-orange-200 text-xs font-bold text-slate-800 hover:bg-orange-100/50 transition"
                        >
                            Lihat Jadwal & Kontak
                        </Link>
                    </div>

                    <button
                        onClick={handleLogout}
                        className="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-red-600 hover:bg-red-50 transition"
                    >
                        <LogOut className="w-4 h-4" />
                        Keluar ({auth?.user?.name})
                    </button>
                </div>
            </aside>

            {/* Main Content */}
            <div className="flex-1 flex flex-col min-w-0">
                <header className="h-16 bg-white/80 backdrop-blur border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between gap-4">
                    <div className="flex items-center gap-3">
                        <button onClick={() => setSidebarOpen(true)} className="lg:hidden p-2 rounded-lg hover:bg-slate-100">
                            <Menu className="w-5 h-5" />
                        </button>
                        <div>
                            <h1 className="font-extrabold text-lg text-slate-900 leading-tight">{title}</h1>
                            <p className="text-xs text-slate-500 hidden sm:block">Portal Belajar CStation Accounting</p>
                        </div>
                    </div>

                    <div className="hidden md:flex items-center bg-slate-100 rounded-full px-3.5 py-2 w-72">
                        <Search className="w-4 h-4 text-slate-400 mr-2" />
                        <input
                            type="text"
                            placeholder="Cari materi akuntansi..."
                            className="bg-transparent text-xs w-full focus:outline-none text-slate-700"
                            onKeyDown={(e) => {
                                if (e.key === 'Enter' && e.currentTarget.value.trim()) {
                                    router.get('/program', { q: e.currentTarget.value.trim() });
                                }
                            }}
                        />
                    </div>

                    <div className="flex items-center gap-3">
                        <div className="text-right hidden sm:block">
                            <div className="text-xs text-slate-500">Selamat datang,</div>
                            <div className="text-sm font-bold text-slate-900">{auth?.user?.name}</div>
                        </div>
                        <div className="w-9 h-9 rounded-full bg-orange-100 text-[#F96B27] font-extrabold flex items-center justify-center text-sm">
                            {auth?.user?.name?.charAt(0)?.toUpperCase() || 'S'}
                        </div>
                    </div>
                </header>

                <main className="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                    {flash?.success && (
                        <div className="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                            {flash.success}
                        </div>
                    )}
                    {flash?.error && (
                        <div className="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm font-medium">
                            {flash.error}
                        </div>
                    )}
                    {children}
                </main>
            </div>
        </div>
    );
}
