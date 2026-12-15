@extends('layouts.public')

@section('title', 'Buat Password Baru - CStation Learning')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
        <h1 class="text-2xl font-extrabold text-slate-900">Buat Password Baru</h1>
        <p class="text-sm text-slate-500 mt-1">Silakan masukkan password baru untuk akun Anda.</p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
