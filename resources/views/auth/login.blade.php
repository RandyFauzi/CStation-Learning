@extends('layouts.public')

@section('title', 'Masuk - CStation Learning')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{ email: '{{ old('email') }}', password: '' }">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
        <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke CStation</h1>
        <p class="text-sm text-slate-500 mt-1">
            Akses kelas les, video privat, tugas tutor, dan bank soal.
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" x-model="email" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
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
