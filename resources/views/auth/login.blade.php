@extends('layouts.public')

@section('title', 'Masuk - CStation Learning')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{ email: '{{ old('email') }}', password: '' }">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
        <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke CStation</h1>
        <p class="text-sm text-slate-500 mt-1">
            Akses kelas les, video privat, tugas tutor, dan bank soal.
        </p>

        <!-- Google OAuth Button -->
        <a href="{{ route('auth.google.redirect') }}"
           class="mt-6 w-full flex items-center justify-center gap-3 py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-bold text-slate-700 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            <span>Lanjutkan dengan Google</span>
        </a>

        <div class="my-5 flex items-center gap-3">
            <div class="h-px bg-slate-200 flex-1"></div>
            <span class="text-[11px] font-bold uppercase text-slate-400">atau masuk dengan email</span>
            <div class="h-px bg-slate-200 flex-1"></div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" x-model="email" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#F96B27] hover:underline">Lupa password?</a>
                </div>
                <input type="password" name="password" x-model="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#F96B27]" />
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100">
            <div class="text-xs font-bold text-slate-400 uppercase mb-2">Akun Demo (Testing)</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="email='alexandra@cstation.id'; password='password'" class="px-2.5 py-1 rounded-lg bg-orange-50 text-[#F96B27] text-xs font-bold hover:bg-orange-100">Student</button>
                <button type="button" @click="email='tutor@cstation.id'; password='password'" class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">Tutor</button>
                <button type="button" @click="email='admin@cstation.id'; password='password'" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold hover:bg-emerald-100">Admin</button>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#F96B27] font-bold hover:underline">Daftar sebagai Student</a>
        </p>
    </div>
</div>
@endsection
