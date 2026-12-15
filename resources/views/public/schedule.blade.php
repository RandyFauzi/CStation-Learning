@extends('layouts.public')

@section('title', 'Jadwal Les Tersedia - CStation Learning')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
    <div class="mb-8">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-xs font-bold mb-3">
            Zona Waktu: WITA (Asia/Makassar)
        </span>
        <h1 class="text-3xl font-extrabold text-[#201D29]">Jadwal Les: Tersedia &amp; Terisi</h1>
        <p class="text-sm text-slate-600 mt-1">
            Pilih slot <strong>Tersedia</strong> untuk konsultasi jadwal bersama Admin melalui WhatsApp.
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-[#EAE6F3] overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#FAF8F5] border-b border-[#EAE6F3] text-xs font-bold uppercase text-slate-500">
                    <th class="py-3.5 px-5">Hari</th>
                    <th class="py-3.5 px-5">Jam (WITA)</th>
                    <th class="py-3.5 px-5">Program</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EFFA] text-sm">
                @forelse($slots as $slot)
                    <tr class="hover:bg-[#FAF8F5]">
                        <td class="py-4 px-5 font-bold text-[#201D29]">{{ $slot['day_of_week'] }}</td>
                        <td class="py-4 px-5 font-medium text-slate-700">{{ $slot['start_time'] }} – {{ $slot['end_time'] }} WITA</td>
                        <td class="py-4 px-5 text-slate-600">{{ $slot['program_title'] }}</td>
                        <td class="py-4 px-5">
                            @if($slot['status'] === 'available')
                                <span class="px-3 py-1 rounded-full bg-[#F0E6FC] text-[#6B3FA0] text-xs font-bold">Tersedia</span>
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
                                    <span class="text-xs text-slate-400">Nomor WA belum diatur</span>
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
