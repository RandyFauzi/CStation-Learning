@extends('layouts.public')

@section('title', 'Lupa Password - CStation Learning')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-orange-100">
        <h1 class="text-2xl font-extrabold text-slate-900">Reset Password</h1>
        <p class="text-sm text-slate-500 mt-1">
            Masukkan alamat email Anda, kami akan mengirimkan tautan untuk membuat password baru.
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#F96B27] focus:outline-none text-sm" />
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#F96B27] hover:bg-[#E55A17] text-white font-bold text-sm transition">
                Kirim Tautan Reset Password
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">
            <a href="{{ route('login') }}" class="text-[#F96B27] font-bold hover:underline">&larr; Kembali ke halaman Masuk</a>
        </p>
    </div>
</div>
@endsection
