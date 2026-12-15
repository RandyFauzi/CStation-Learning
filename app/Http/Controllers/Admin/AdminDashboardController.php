<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Enrollment;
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
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'students' => User::where('role', 'student')->count(),
                'tutors' => User::where('role', 'tutor')->count(),
                'programs' => Program::count(),
                'active_enrollments' => Enrollment::where('status', 'active')->count(),
                'active_subscriptions' => ProgramSubscription::where('status', 'active')->where('expires_at', '>=', now())->count(),
                'pending_payments' => PaymentTransaction::where('status', 'pending')->count(),
            ],
            'programs' => Program::with('membershipPlans')->orderBy('sort_order')->get(),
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
            'slug' => ['required', 'string', 'max:210', 'unique:programs,slug'],
            'category_label' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'price_display' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:draft,published,coming_soon,archived'],
        ]);

        Program::create($data);

        return back()->with('success', 'Program baru berhasil ditambahkan.');
    }

    public function updateProgramStatus(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,published,coming_soon,archived'],
            'price_display' => ['nullable', 'string', 'max:120'],
        ]);

        $program->update($data);

        return back()->with('success', 'Status program diperbarui.');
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
