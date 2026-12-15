<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\Program;
use App\Models\ScheduleSlot;
use App\Models\SiteSetting;
use App\Services\ProgramAccessService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(Request $request, WhatsAppService $whatsApp): Response
    {
        $programs = Program::query()
            ->whereIn('status', ['published', 'coming_soon'])
            ->with(['membershipPlans' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Program $program) => [
                'id' => $program->id,
                'title' => $program->title,
                'slug' => $program->slug,
                'category_label' => $program->category_label,
                'subtitle' => $program->subtitle,
                'level' => $program->level,
                'delivery_modes' => $program->delivery_modes ?? [],
                'price_display' => $program->price_display,
                'status' => $program->status,
                'whatsapp_url' => $whatsApp->buildProgramUrl($program, $request->user()?->name),
                'membership_plan' => $program->membershipPlans->first(),
            ]);

        return Inertia::render('Public/Home', [
            'programs' => $programs,
            'hero' => [
                'title' => SiteSetting::getValue('hero_title', 'Belajar Akuntansi & Pajak Tanpa Bingung.'),
                'subtitle' => SiteSetting::getValue('hero_subtitle', 'Les privat/kelompok bersama tutor praktisi atau belajar mandiri terstruktur dengan video, studi kasus Excel, dan bank soal.'),
            ],
        ]);
    }

    public function programs(Request $request, WhatsAppService $whatsApp): Response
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
            ->map(fn (Program $program) => [
                'id' => $program->id,
                'title' => $program->title,
                'slug' => $program->slug,
                'category_label' => $program->category_label,
                'subtitle' => $program->subtitle,
                'target_audience' => $program->target_audience,
                'level' => $program->level,
                'delivery_modes' => $program->delivery_modes ?? [],
                'session_count_info' => $program->session_count_info,
                'duration_info' => $program->duration_info,
                'price_display' => $program->price_display,
                'status' => $program->status,
                'whatsapp_url' => $whatsApp->buildProgramUrl($program, $request->user()?->name),
                'membership_plan' => $program->membershipPlans->first(),
            ]);

        return Inertia::render('Public/Programs', [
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
    ): Response {
        abort_if(in_array($program->status, ['draft', 'archived'], true), 404);

        $program->load([
            'courses' => fn ($q) => $q->where('status', 'published')->orderBy('sort_order'),
            'courses.modules' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order'),
            'courses.modules.lessons' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order'),
            'membershipPlans' => fn ($q) => $q->where('is_active', true),
        ]);

        $accessSummary = $accessService->getAccessSummary($request->user(), $program);

        return Inertia::render('Public/ProgramDetail', [
            'program' => $program,
            'accessSummary' => $accessSummary,
            'whatsappUrl' => $whatsApp->buildProgramUrl($program, $request->user()?->name),
        ]);
    }

    public function schedule(Request $request, WhatsAppService $whatsApp): Response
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

        return Inertia::render('Public/Schedule', [
            'slots' => $slots,
        ]);
    }
}
