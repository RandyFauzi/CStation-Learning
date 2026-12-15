@extends('layouts.student')

@section('title', 'Admin Back-Office - CStation Learning')
@section('page_title', 'Admin Back-Office')

@section('content')
<div class="space-y-6"
     x-data="{
         tab: 'overview',
         extendModalId: null,
         extendStudentName: '',
         programSearch: '',
         createProgramOpen: false,
         createTitle: '',
         createSlug: '',
         editProgram: null,
         syllabusProgram: null,
         openEditProgram(prog) { this.editProgram = prog; },
         openSyllabus(prog) { this.syllabusProgram = prog; }
     }"
     @keydown.escape.window="createProgramOpen = false; editProgram = null; syllabusProgram = null; extendModalId = null">

    <!-- Top Welcome Banner -->
    <div class="bg-gradient-to-r from-[#F0E6FC] via-[#F7F1FE] to-[#FFF7E2] rounded-2xl p-6 border border-[#E6D6FA] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-white text-[#6B3FA0] text-[11px] font-bold uppercase tracking-wider mb-2">
                CStation Control Center
            </span>
            <h2 class="text-2xl font-extrabold text-[#201D29] tracking-tight">Kelola Platform CStation Learning</h2>
            <p class="text-xs text-slate-600 mt-1">
                Verifikasi pembayaran membership, kelola enrollment &amp; jadwal, atur program, dan pantau audit log.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 rounded-xl bg-white hover:bg-[#FAF8F5] border border-[#EAE6F3] text-[#201D29] text-xs font-bold transition">
                ↗ Website Publik
            </a>
            <a href="{{ route('schedule.public') }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#9561D9] hover:bg-[#7E4BC4] text-white text-xs font-bold transition">
                📅 Kalender Jadwal
            </a>
        </div>
    </div>

    <!-- 6 KPI Cards with Icons -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach([
            ['label' => 'Students', 'val' => $stats['students'], 'bg' => 'bg-[#EFE5FD] text-[#6B3FA0]', 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>'],
            ['label' => 'Tutors', 'val' => $stats['tutors'], 'bg' => 'bg-indigo-50 text-indigo-600', 'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>'],
            ['label' => 'Programs', 'val' => $stats['programs'], 'bg' => 'bg-[#FCE7DF] text-[#9A3412]', 'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>'],
            ['label' => 'Enrollments', 'val' => $stats['active_enrollments'], 'bg' => 'bg-[#E0F4E5] text-[#166534]', 'icon' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
            ['label' => 'Memberships', 'val' => $stats['active_subscriptions'], 'bg' => 'bg-sky-50 text-sky-600', 'icon' => '<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>'],
            ['label' => 'Pending Bayar', 'val' => $stats['pending_payments'], 'bg' => 'bg-[#FFF3CD] text-[#854D0E]', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        ] as $kpi)
            <div class="bg-white rounded-2xl p-4 border border-[#E9E4EF] flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl {{ $kpi['bg'] }} flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        {!! $kpi['icon'] !!}
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-semibold text-slate-500 truncate">{{ $kpi['label'] }}</div>
                    <div class="text-xl font-extrabold text-[#201D29]">{{ $kpi['val'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 bg-white p-1.5 rounded-2xl border border-[#EAE6F3]">
        <button type="button" @click="tab = 'overview'"
            :class="tab === 'overview' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
            Verifikasi Pembayaran
            @if($stats['pending_payments'] > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#FFD45A] text-[#201D29] text-[10px]">{{ $stats['pending_payments'] }}</span>
            @endif
        </button>
        <button type="button" @click="tab = 'enrollments'"
            :class="tab === 'enrollments' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Enrollment &amp; Jadwal
        </button>
        <button type="button" @click="tab = 'programs'"
            :class="tab === 'programs' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Program &amp; Kurikulum
        </button>
        <button type="button" @click="tab = 'users'"
            :class="tab === 'users' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            User &amp; Role
        </button>
        <button type="button" @click="tab = 'settings'"
            :class="tab === 'settings' ? 'bg-[#9561D9] text-white' : 'text-slate-600 hover:bg-[#FAF8F5]'"
            class="px-4 py-2 rounded-xl text-xs font-bold transition">
            Pengaturan &amp; Audit Log
        </button>
    </div>

    @include('admin.partials.payments-tab')
    @include('admin.partials.enrollments-schedules-tab')
    @include('admin.partials.programs-tab')
    @include('admin.partials.users-tab')
    @include('admin.partials.settings-audit-tab')
</div>
@endsection
