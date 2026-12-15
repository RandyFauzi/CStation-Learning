<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TutorDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $tutor = $request->user();

        // Tutor only sees assigned enrollments & students.
        $enrollments = Enrollment::query()
            ->where('tutor_id', $tutor->id)
            ->with(['user:id,name,email', 'program:id,title', 'sessions'])
            ->latest()
            ->get()
            ->map(fn (Enrollment $e) => [
                'id' => $e->id,
                'student' => $e->user,
                'program' => $e->program,
                'class_type' => $e->class_type,
                'status' => $e->status,
                'access_expires_at_wita' => $e->access_expires_at?->timezone('Asia/Makassar')->format('d M Y'),
                'sessions' => $e->sessions,
            ]);

        $submissions = AssignmentSubmission::query()
            ->whereHas('assignment', fn ($q) => $q->where('tutor_id', $tutor->id))
            ->with(['assignment:id,title,max_score', 'student:id,name,email'])
            ->latest('submitted_at')
            ->get();

        return Inertia::render('Tutor/Dashboard', [
            'enrollments' => $enrollments,
            'submissions' => $submissions,
        ]);
    }

    public function updateSessionStatus(Request $request, ClassSession $session): RedirectResponse
    {
        $tutor = $request->user();
        abort_unless($session->tutor_id === $tutor->id || $session->enrollment->tutor_id === $tutor->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:scheduled,completed,cancelled,rescheduled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $session->update([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? $session->notes,
            'completed_at' => $data['status'] === 'completed' ? now() : $session->completed_at,
        ]);

        // Recalculate 1-calendar-month expiry from latest Completed session (Cancelled/Rescheduled ignored).
        $session->enrollment->recalculateExpiryFromSessions();

        AuditService::log(
            $tutor->id,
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
        $tutor = $request->user();
        abort_unless($submission->assignment->tutor_id === $tutor->id, 403);

        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:' . $submission->assignment->max_score],
            'status' => ['required', 'in:graded,revision_requested'],
            'tutor_feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'score' => $data['score'],
            'status' => $data['status'],
            'tutor_feedback' => $data['tutor_feedback'] ?? null,
            'graded_by' => $tutor->id,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Nilai dan feedback berhasil disimpan.');
    }
}
