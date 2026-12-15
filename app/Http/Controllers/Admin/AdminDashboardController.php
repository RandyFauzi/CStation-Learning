<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\MembershipPlan;
use App\Models\Module;
use App\Models\PaymentTransaction;
use App\Models\Program;
use App\Models\ProgramSubscription;
use App\Models\ScheduleSlot;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'students' => User::where('role', 'student')->count(),
                'tutors' => User::where('role', 'tutor')->count(),
                'programs' => Program::count(),
                'active_enrollments' => Enrollment::where('status', 'active')->count(),
                'active_subscriptions' => ProgramSubscription::where('status', 'active')->where('expires_at', '>=', now())->count(),
                'pending_payments' => PaymentTransaction::where('status', 'pending')->count(),
            ],
            'programs' => Program::with(['membershipPlans', 'courses.modules.lessons'])->orderBy('sort_order')->get(),
            'users' => User::select('id', 'name', 'email', 'role', 'is_active', 'created_at')->latest()->limit(50)->get(),
            'tutors' => User::where('role', 'tutor')->select('id', 'name', 'email')->get(),
            'students' => User::where('role', 'student')->select('id', 'name', 'email')->get(),
            'enrollments' => Enrollment::with(['user:id,name,email', 'program:id,title', 'tutor:id,name'])->latest()->limit(30)->get(),
            'scheduleSlots' => ScheduleSlot::with('program:id,title')->orderByRaw("CASE day_of_week WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 WHEN 'Minggu' THEN 7 ELSE 8 END")->orderBy('start_time')->get(),
            'pendingTransactions' => PaymentTransaction::with(['user:id,name,email', 'program:id,title', 'proofs', 'subscription.plan'])->latest()->limit(30)->get(),
            'settings' => [
                'whatsapp_business_number' => SiteSetting::getValue('whatsapp_business_number', ''),
                'bank_transfer_info' => SiteSetting::getValue('bank_transfer_info', ''),
                'hero_title' => SiteSetting::getValue('hero_title', ''),
                'hero_subtitle' => SiteSetting::getValue('hero_subtitle', ''),
            ],
            'auditLogs' => AuditLog::with('actor:id,name,role')->latest('created_at')->limit(20)->get(),
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,tutor,student'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldRole = $user->role;
        $user->update($data);

        AuditService::log(
            $request->user()->id,
            'user_role_updated',
            'User',
            $user->id,
            "Role changed {$oldRole} -> {$data['role']}",
            ['is_active' => $data['is_active']],
            $request
        );

        return back()->with('success', 'Role dan status user diperbarui.');
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:210', 'unique:programs,slug'],
            'category_label' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced,all_levels'],
            'session_count_info' => ['nullable', 'string', 'max:100'],
            'price_display' => ['nullable', 'string', 'max:120'],
            'plan_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,coming_soon,archived'],
        ]);

        $slug = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title']);
        if (Program::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        DB::transaction(function () use ($request, $data, $slug) {
            $planPrice = $data['plan_price'] ?? null;
            $priceDisplay = ($data['price_display'] ?? null) ?: ($planPrice ? 'Rp ' . number_format((float) $planPrice, 0, ',', '.') . '/bln' : 'Hubungi Admin');

            $program = Program::create([
                'title' => $data['title'],
                'slug' => $slug,
                'category_label' => $data['category_label'],
                'subtitle' => $data['subtitle'] ?? null,
                'description' => $data['description'] ?? null,
                'target_audience' => $data['target_audience'] ?? null,
                'level' => $data['level'] ?? 'all_levels',
                'session_count_info' => $data['session_count_info'] ?? null,
                'price_display' => $priceDisplay,
                'status' => $data['status'],
                'delivery_modes' => ['private', 'group', 'self_paced'],
                'sort_order' => (Program::max('sort_order') ?? 0) + 1,
            ]);

            if ($planPrice !== null && $planPrice !== '') {
                MembershipPlan::create([
                    'program_id' => $program->id,
                    'name' => 'Membership Mandiri ' . $program->title . ' (1 Bulan)',
                    'slug' => 'membership-' . $program->slug . '-1-bulan',
                    'description' => 'Akses penuh video rekaman, modul PDF, file latihan, dan bank soal untuk program ' . $program->title . ' selama 1 bulan.',
                    'price' => $planPrice,
                    'duration_months' => 1,
                    'is_active' => true,
                ]);
            }

            Course::create([
                'program_id' => $program->id,
                'title' => 'Kurikulum ' . $program->title,
                'slug' => 'kurikulum-' . $program->slug,
                'description' => $program->description ?? $program->subtitle,
                'is_sequential' => true,
                'status' => 'published',
                'sort_order' => 1,
            ]);

            AuditService::log($request->user()->id, 'program_created', 'Program', $program->id, null, ['title' => $program->title], $request);
        });

        return back()->with('success', 'Program baru berhasil ditambahkan.');
    }

    public function updateProgramStatus(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:191'],
            'slug' => ['sometimes', 'required', 'string', 'max:210', Rule::unique('programs', 'slug')->ignore($program->id)],
            'category_label' => ['sometimes', 'required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'level' => ['sometimes', 'in:beginner,intermediate,advanced,all_levels'],
            'session_count_info' => ['nullable', 'string', 'max:100'],
            'price_display' => ['nullable', 'string', 'max:120'],
            'plan_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,coming_soon,archived'],
        ]);

        DB::transaction(function () use ($request, $program, $data) {
            $planPrice = $data['plan_price'] ?? null;
            unset($data['plan_price']);

            if ($planPrice !== null && $planPrice !== '' && empty($data['price_display'])) {
                $data['price_display'] = 'Rp ' . number_format((float) $planPrice, 0, ',', '.') . '/bln';
            }

            $program->update($data);

            if ($planPrice !== null && $planPrice !== '') {
                $plan = $program->membershipPlans()->first();
                if ($plan) {
                    $plan->update(['price' => $planPrice]);
                } else {
                    MembershipPlan::create([
                        'program_id' => $program->id,
                        'name' => 'Membership Mandiri ' . $program->title . ' (1 Bulan)',
                        'slug' => 'membership-' . $program->slug . '-1-bulan',
                        'price' => $planPrice,
                        'duration_months' => 1,
                        'is_active' => true,
                    ]);
                }
            }

            AuditService::log($request->user()->id, 'program_updated', 'Program', $program->id, null, ['title' => $program->title], $request);
        });

        return back()->with('success', 'Program berhasil diperbarui.');
    }

    public function destroyProgram(Request $request, Program $program): RedirectResponse
    {
        AuditService::log($request->user()->id, 'program_deleted', 'Program', $program->id, 'Deleted from Admin panel', ['title' => $program->title], $request);
        $program->delete();

        return back()->with('success', 'Program berhasil dihapus.');
    }

    public function storeMeeting(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'article_body' => ['nullable', 'string'],
            'is_free_preview' => ['nullable', 'boolean'],
        ]);

        $course = $program->courses()->first() ?? Course::create([
            'program_id' => $program->id,
            'title' => 'Kurikulum ' . $program->title,
            'slug' => 'kurikulum-' . $program->slug,
            'is_sequential' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $nextOrder = ($course->modules()->max('sort_order') ?? 0) + 1;
        $module = Module::create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'sort_order' => $nextOrder,
            'is_published' => true,
        ]);

        Lesson::create([
            'module_id' => $module->id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(3)),
            'content_type' => 'video',
            'article_body' => $data['article_body'] ?? null,
            'duration_seconds' => 900,
            'sort_order' => 1,
            'is_free_preview' => (bool) ($data['is_free_preview'] ?? false),
            'is_published' => true,
        ]);

        return back()->with('success', 'Pertemuan baru berhasil ditambahkan ke silabus ' . $program->title . '.');
    }

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'program_id' => ['required', 'exists:programs,id'],
            'tutor_id' => ['nullable', 'exists:users,id'],
            'class_type' => ['required', 'in:private,group'],
        ]);

        $enrollment = Enrollment::create([
            ...$data,
            'status' => 'active',
            'started_at' => now(),
            'created_by' => $request->user()->id,
        ]);

        AuditService::log($request->user()->id, 'enrollment_created', 'Enrollment', $enrollment->id, null, $data, $request);

        return back()->with('success', 'Enrollment murid berhasil dibuat.');
    }

    public function extendEnrollment(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'manual_extension_until' => ['required', 'date'],
            'extension_reason' => ['required', 'string', 'max:500'],
        ]);

        $expiryUtc = Carbon::parse($data['manual_extension_until'], 'Asia/Makassar')->endOfDay()->utc();

        $enrollment->update([
            'manual_extension_until' => $expiryUtc,
            'extension_reason' => $data['extension_reason'],
        ]);

        AuditService::log(
            $request->user()->id,
            'enrollment_manual_extension',
            'Enrollment',
            $enrollment->id,
            $data['extension_reason'],
            ['manual_extension_until' => $expiryUtc->toIso8601String()],
            $request
        );

        return back()->with('success', 'Perpanjangan akses manual berhasil disimpan dan dicatat di audit log.');
    }

    public function storeScheduleSlot(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'day_of_week' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'class_mode' => ['required', 'in:private,group,general'],
            'status' => ['required', 'in:available,booked,closed'],
        ]);

        ScheduleSlot::create([
            ...$data,
            'timezone' => 'Asia/Makassar',
        ]);

        return back()->with('success', 'Slot jadwal WITA ditambahkan.');
    }

    public function updateScheduleSlotStatus(Request $request, ScheduleSlot $slot): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,booked,closed'],
        ]);

        $slot->update(['status' => $data['status']]);

        return back()->with('success', 'Status slot jadwal diperbarui.');
    }

    public function verifyPayment(Request $request, PaymentTransaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $transaction, $data) {
            $transaction->update([
                'status' => $data['decision'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'admin_notes' => $data['admin_notes'] ?? null,
            ]);

            if ($transaction->subscription) {
                if ($data['decision'] === 'approved') {
                    $months = max(1, (int) ($transaction->subscription->plan?->duration_months ?? 1));
                    $transaction->subscription->update([
                        'status' => 'active',
                        'starts_at' => now(),
                        'expires_at' => now()->addMonthsNoOverflow($months),
                    ]);
                } else {
                    $transaction->subscription->update([
                        'status' => 'cancelled',
                    ]);
                }
            }

            AuditService::log(
                $request->user()->id,
                'payment_' . $data['decision'],
                'PaymentTransaction',
                $transaction->id,
                $data['admin_notes'] ?? 'Manual verification',
                ['amount' => $transaction->amount],
                $request
            );
        });

        return back()->with('success', 'Status pembayaran berhasil diverifikasi.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'whatsapp_business_number' => ['nullable', 'string', 'max:30'],
            'bank_transfer_info' => ['nullable', 'string', 'max:500'],
            'hero_title' => ['nullable', 'string', 'max:191'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        SiteSetting::setValue('whatsapp_business_number', $data['whatsapp_business_number'] ?? '', 'contact');
        SiteSetting::setValue('bank_transfer_info', $data['bank_transfer_info'] ?? '', 'payment');
        SiteSetting::setValue('hero_title', $data['hero_title'] ?? '', 'cms');
        SiteSetting::setValue('hero_subtitle', $data['hero_subtitle'] ?? '', 'cms');

        AuditService::log($request->user()->id, 'site_settings_updated', 'SiteSetting', null, 'Admin updated settings', [], $request);

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
