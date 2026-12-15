<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\Program;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');

        // Tutor strictly sees only assigned enrollments; Admin can inspect all tutor classes.
        $enrollments = Enrollment::query()
            ->when(! $isAdmin, fn ($q) => $q->where('tutor_id', $user->id))
            ->with(['user:id,name,email', 'program:id,title', 'tutor:id,name', 'sessions'])
            ->latest()
            ->get();

        $submissions = AssignmentSubmission::query()
            ->when(! $isAdmin, fn ($q) => $q->whereHas('assignment', fn ($sub) => $sub->where('tutor_id', $user->id)))
            ->with(['assignment:id,title,max_score', 'student:id,name,email'])
            ->latest('submitted_at')
            ->get();

        $programs = Program::where('status', 'published')->orderBy('sort_order')->get(['id', 'title']);

        $allSessions = $enrollments->flatMap->sessions;

        return view('tutor.dashboard', [
            'isAdmin' => $isAdmin,
            'enrollments' => $enrollments,
            'submissions' => $submissions,
            'programs' => $programs,
            'stats' => [
                'assigned_classes' => $enrollments->count(),
                'completed_sessions' => $allSessions->where('status', 'completed')->count(),
                'scheduled_sessions' => $allSessions->where('status', 'scheduled')->count(),
                'pending_submissions' => $submissions->where('status', 'submitted')->count(),
            ],
        ]);
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'title' => ['required', 'string', 'max:191'],
            'instructions' => ['required', 'string'],
            'answer_type' => ['required', 'in:multiple_choice,true_false,numeric,short_answer,essay,file_upload'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:1000'],
            'due_at' => ['nullable', 'date'],
        ]);

        Assignment::create([
            ...$data,
            'tutor_id' => $request->user()->id,
            'is_published' => true,
        ]);

        return back()->with('success', 'Tugas baru berhasil dipublikasikan untuk murid.');
    }

    public function updateSessionStatus(Request $request, ClassSession $session): RedirectResponse
    {
        $user = $request->user();
        abort_unless(
            $user->hasRole('admin') || $session->tutor_id === $user->id || $session->enrollment->tutor_id === $user->id,
            403
        );

        $data = $request->validate([
            'status' => ['required', 'in:scheduled,completed,cancelled,rescheduled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $session->update([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? $session->notes,
            'completed_at' => $data['status'] === 'completed' ? now() : $session->completed_at,
        ]);

        $session->enrollment->recalculateExpiryFromSessions();

        AuditService::log(
            $user->id,
            'class_session_status_updated',
            'ClassSession',
            $session->id,
            "Status changed to {$data['status']}",
            ['enrollment_id' => $session->enrollment_id],
            $request
        );

        return back()->with('success', 'Status sesi diperbarui & masa akses les dihitung ulang.');
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->hasRole('admin') || $submission->assignment->tutor_id === $user->id, 403);

        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:' . $submission->assignment->max_score],
            'status' => ['required', 'in:graded,revision_requested'],
            'tutor_feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'score' => $data['score'],
            'status' => $data['status'],
            'tutor_feedback' => $data['tutor_feedback'] ?? null,
            'graded_by' => $user->id,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Nilai dan feedback berhasil disimpan.');
    }
}
