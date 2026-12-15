@extends('layouts.auth')

@section('title', 'Daftar - CStation Learning')

@section('content')
<div class="w-full max-w-4xl bg-white rounded-[2rem] shadow-xl shadow-orange-950/5 border border-orange-100/80 overflow-hidden grid lg:grid-cols-12"
     x-data="{ showPassword: false }">

    <!-- Left Visual Panel -->
    <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-[#F2EBFF] via-[#FBF9F5] to-[#FFF3E6] p-8 flex-col justify-between border-r border-orange-100/60">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group w-fit">
            <div class="w-9 h-9 rounded-2xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold shadow-sm group-hover:scale-105 transition">
                C
            </div>
            <span class="font-extrabold text-base tracking-tight text-slate-900">CStation</span>
        </a>

        <div class="my-auto flex flex-col items-center text-center py-6">
            <img src="{{ asset('images/3d-assets/webp/mascot-idea.webp') }}"
                 alt="CStation Mascot"
                 class="w-44 h-44 object-contain drop-shadow-xl" />
            <h2 class="mt-5 text-lg font-extrabold text-slate-900">
                Belajar Akuntansi Lebih Mudah
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Daftar gratis dan mulai kelas pertama Anda.
            </p>
        </div>

        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#F96B27] transition w-fit">
            &larr; Kembali ke Beranda
        </a>
    </div>

    <!-- Right Form Panel -->
    <div class="lg:col-span-7 p-6 sm:p-9 flex flex-col justify-center">
        <!-- Mobile Header -->
        <div class="flex items-center justify-between mb-4 lg:hidden">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-[#F96B27] text-white flex items-center justify-center font-extrabold text-sm">C</div>
                <span class="font-extrabold text-sm text-slate-900">CStation</span>
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-700">&larr; Beranda</a>
        </div>

        <div class="flex items-center gap-3 mb-4">
            <img src="{{ asset('images/3d-assets/webp/mascot-idea.webp') }}"
                 alt="CStation Mascot"
                 class="w-11 h-11 object-contain lg:hidden shrink-0 drop-shadow" />
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Buat Akun</h1>
        </div>

        <a href="{{ route('auth.google.redirect') }}"
           class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-xs sm:text-sm font-bold text-slate-700 transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            <span>Daftar dengan Google</span>
        </a>

        <div class="my-3.5 flex items-center gap-3">
            <div class="h-px bg-slate-200 flex-1"></div>
            <span class="text-[11px] font-semibold text-slate-400">atau</span>
            <div class="h-px bg-slate-200 flex-1"></div>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-3">
            @csrf
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#F96B27] focus:outline-none text-sm transition" />
                    @error('name') <p class="text-[11px] text-red-600 mt-0.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#F96B27] focus:outline-none text-sm transition" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#F96B27] focus:outline-none text-sm transition" />
                @error('email') <p class="text-[11px] text-red-600 mt-0.5">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Min. 8 karakter"
                            class="w-full pl-3.5 pr-9 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#F96B27] focus:outline-none text-sm transition" />
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-slate-600"
                            aria-label="Toggle Password">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password') <p class="text-[11px] text-red-600 mt-0.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password</label>
                    <input :type="showPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#F96B27] focus:outline-none text-sm transition" />
                </div>
            </div>

            <button type="submit"
                class="w-full py-2.5 sm:py-3 mt-1 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm shadow-sm shadow-orange-500/20 transition">
                Daftar
            </button>
        </form>

        <p class="mt-4 pt-3.5 border-t border-slate-100 text-xs text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#F96B27] font-bold hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
