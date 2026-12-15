<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ScheduleSlot;
use App\Models\SiteSetting;
use App\Services\ProgramAccessService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(Request $request, WhatsAppService $whatsApp): View
    {
        $programs = Program::query()
            ->whereIn('status', ['published', 'coming_soon'])
            ->with(['membershipPlans' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Program $program) use ($request, $whatsApp) {
                $program->whatsapp_url = $whatsApp->buildProgramUrl($program, $request->user()?->name);
                return $program;
            });

        return view('public.home', [
            'programs' => $programs,
            'hero' => [
                'title' => SiteSetting::getValue('hero_title', 'Belajar Akuntansi & Pajak Tanpa Bingung.'),
                'subtitle' => SiteSetting::getValue('hero_subtitle', 'Les privat/kelompok bersama tutor praktisi atau belajar mandiri terstruktur dengan video, studi kasus Excel, dan bank soal.'),
            ],
        ]);
    }

    public function programs(Request $request, WhatsAppService $whatsApp): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $programs = Program::query()
            ->whereIn('status', ['published', 'coming_soon'])
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($category !== '', fn ($q) => $q->where('category_label', $category))
            ->with(['membershipPlans' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Program $program) use ($request, $whatsApp) {
                $program->whatsapp_url = $whatsApp->buildProgramUrl($program, $request->user()?->name);
                return $program;
            });

        return view('public.programs', [
            'programs' => $programs,
            'filters' => [
                'q' => $search,
                'category' => $category,
            ],
        ]);
    }

    public function showProgram(
        Request $request,
        Program $program,
        ProgramAccessService $accessService,
        WhatsAppService $whatsApp
    ): View {
        abort_if(in_array($program->status, ['draft', 'archived'], true), 404);

        $program->load([
            'courses' => fn ($q) => $q->where('status', 'published')->orderBy('sort_order'),
            'courses.modules' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order'),
            'courses.modules.lessons' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order'),
            'membershipPlans' => fn ($q) => $q->where('is_active', true),
        ]);

        return view('public.program-detail', [
            'program' => $program,
            'accessSummary' => $accessService->getAccessSummary($request->user(), $program),
            'whatsappUrl' => $whatsApp->buildProgramUrl($program, $request->user()?->name),
        ]);
    }

    public function schedule(Request $request, WhatsAppService $whatsApp): View
    {
        // Public schedule MUST NOT expose student personal data or private class details.
        $slots = ScheduleSlot::query()
            ->whereIn('status', ['available', 'booked'])
            ->with('program:id,title,slug')
            ->orderByRaw("CASE day_of_week WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 WHEN 'Minggu' THEN 7 ELSE 8 END")
            ->orderBy('start_time')
            ->get()
            ->map(fn (ScheduleSlot $slot) => [
                'id' => $slot->id,
                'day_of_week' => $slot->day_of_week,
                'start_time' => substr($slot->start_time, 0, 5),
                'end_time' => substr($slot->end_time, 0, 5),
                'timezone' => 'WITA',
                'class_mode' => $slot->class_mode,
                'status' => $slot->status,
                'program_title' => $slot->program?->title ?? 'Konsultasi / Les Umum',
                'whatsapp_url' => $slot->status === 'available'
                    ? $whatsApp->buildScheduleSlotUrl($slot, $request->user()?->name)
                    : null,
            ]);

        return view('public.schedule', [
            'slots' => $slots,
        ]);
    }
}
