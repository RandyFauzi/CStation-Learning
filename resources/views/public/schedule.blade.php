@extends('layouts.public')

@section('title', 'Jadwal Les Tersedia (WITA) - CStation Learning')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <div class="mb-8">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-[#F96B27] text-xs font-bold mb-3">
            🕒 Zona Waktu: WITA (Asia/Makassar)
        </span>
        <h1 class="text-3xl font-extrabold text-slate-900">Jadwal Les: Tersedia & Terisi</h1>
        <p class="text-sm text-slate-600 mt-1">
            Informasi ketersediaan slot jadwal les CStation. Klik tombol WhatsApp pada slot <strong>Tersedia</strong> untuk konsultasi & konfirmasi dengan Admin.
        </p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                    <th class="py-3.5 px-5">Hari</th>
                    <th class="py-3.5 px-5">Jam (WITA)</th>
                    <th class="py-3.5 px-5">Program</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi Calon Murid</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($slots as $slot)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-4 px-5 font-bold text-slate-900">{{ $slot['day_of_week'] }}</td>
                        <td class="py-4 px-5 font-medium text-slate-700">{{ $slot['start_time'] }} – {{ $slot['end_time'] }} WITA</td>
                        <td class="py-4 px-5 text-slate-600">{{ $slot['program_title'] }}</td>
                        <td class="py-4 px-5">
                            @if($slot['status'] === 'available')
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Tersedia</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">Terisi</span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-right">
                            @if($slot['status'] === 'available')
                                @if($slot['whatsapp_url'])
                                    <a href="{{ $slot['whatsapp_url'] }}" target="_blank" rel="noreferrer"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                        Hubungi WhatsApp
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Nomor WA belum diatur Admin</span>
                                @endif
                            @else
                                <span class="text-xs text-slate-400">Tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500">Belum ada slot jadwal yang dipublikasikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
