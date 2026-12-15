<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\MembershipPlan;
use App\Models\PaymentProof;
use App\Models\PaymentTransaction;
use App\Models\Program;
use App\Models\ProgramSubscription;
use App\Models\QuestionBank;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\SiteSetting;
use App\Models\VideoBookmark;
use App\Services\ProgramAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StudentPortalController extends Controller
{
    public function dashboard(Request $request, ProgramAccessService $accessService): Response
    {
        $user = $request->user();

        $programs = Program::query()
            ->where('status', 'published')
            ->with([
                'courses.modules.lessons.video',
                'courses.modules.lessons.resources',
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Program $program) use ($user, $accessService) {
                $summary = $accessService->getAccessSummary($user, $program);
                $lessonIds = $program->courses->flatMap->modules->flatMap->lessons->pluck('id');
                $completedCount = LessonProgress::query()
                    ->where('user_id', $user->id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('is_completed', true)
                    ->count();

                return [
                    'id' => $program->id,
                    'title' => $program->title,
                    'slug' => $program->slug,
                    'category_label' => $program->category_label,
                    'total_lessons' => $lessonIds->count(),
                    'completed_lessons' => $completedCount,
                    'progress_percent' => $lessonIds->count() > 0 ? (int) round(($completedCount / $lessonIds->count()) * 100) : 0,
                    'access' => $summary,
                ];
            });

        // Continue Watching (latest watched lesson)
        $latestProgress = LessonProgress::query()
            ->where('user_id', $user->id)
            ->with(['lesson.module.course.program'])
            ->orderByDesc('last_watched_at')
            ->first();

        // Active Learning Path / Course for Right Panel
        $activeProgram = Program::query()
            ->where('status', 'published')
            ->with(['courses.modules.lessons.video', 'courses.modules.lessons.resources'])
            ->orderBy('sort_order')
            ->first();

        $activeCourse = $activeProgram?->courses->first();
        $moduleStatuses = $activeCourse ? $accessService->getModuleStatuses($user, $activeCourse) : [];

        // Featured lesson for player (either continue watching or first free preview)
        $featuredLesson = $latestProgress?->lesson
            ?? $activeCourse?->modules->first()?->lessons->first();

        $bookmarks = $featuredLesson
            ? VideoBookmark::query()
                ->where('user_id', $user->id)
                ->where('lesson_id', $featuredLesson->id)
                ->orderBy('timestamp_seconds')
                ->get()
            : collect();

        $recentProgress = LessonProgress::query()
            ->where('user_id', $user->id)
            ->with(['lesson.module.course.program'])
            ->orderByDesc('last_watched_at')
            ->limit(5)
            ->get();

        // Student Stats
        $totalWatchedSeconds = (int) LessonProgress::query()
            ->where('user_id', $user->id)
            ->sum('total_watched_seconds');

        $videosWatched = LessonProgress::query()
            ->where('user_id', $user->id)
            ->where('progress_percent', '>=', 10)
            ->count();

        $completedModulesCount = collect($moduleStatuses)->filter(fn ($s) => $s === 'completed')->count();

        return Inertia::render('Student/Dashboard', [
            'programs' => $programs,
            'continueWatching' => $latestProgress,
            'featuredLesson' => $featuredLesson ? [
                'id' => $featuredLesson->id,
                'title' => $featuredLesson->title,
                'slug' => $featuredLesson->slug,
                'duration_seconds' => $featuredLesson->duration_seconds,
                'module_title' => $featuredLesson->module?->title,
                'program_slug' => $featuredLesson->module?->course?->program?->slug,
                'program_title' => $featuredLesson->module?->course?->program?->title,
                'video_id' => $featuredLesson->video?->id,
                'last_watched_seconds' => $latestProgress?->last_watched_seconds ?? 0,
            ] : null,
            'bookmarks' => $bookmarks,
            'recentVideos' => $recentProgress,
            'activeCourse' => $activeCourse ? [
                'id' => $activeCourse->id,
                'title' => $activeCourse->title,
                'program_title' => $activeProgram?->title,
                'program_slug' => $activeProgram?->slug,
                'modules' => $activeCourse->modules->map(fn ($mod) => [
                    'id' => $mod->id,
                    'title' => $mod->title,
                    'status' => $moduleStatuses[$mod->id] ?? 'locked',
                    'first_lesson_slug' => $mod->lessons->first()?->slug,
                ]),
            ] : null,
            'stats' => [
                'videos_watched' => $videosWatched,
                'hours_learned' => round($totalWatchedSeconds / 3600, 1),
                'completed_modules' => $completedModulesCount,
                'total_modules' => count($moduleStatuses),
            ],
        ]);
    }

    public function library(Request $request, ProgramAccessService $accessService): Response
    {
        $user = $request->user();
        $programs = Program::query()
            ->where('status', 'published')
            ->with(['courses.modules.lessons'])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Program $program) use ($user, $accessService) {
                $summary = $accessService->getAccessSummary($user, $program);
                $firstLesson = $program->courses->first()?->modules->first()?->lessons->first();

                return [
                    'id' => $program->id,
                    'title' => $program->title,
                    'slug' => $program->slug,
                    'category_label' => $program->category_label,
                    'subtitle' => $program->subtitle,
                    'level' => $program->level,
                    'access' => $summary,
                    'first_lesson_slug' => $firstLesson?->slug,
                ];
            });

        return Inertia::render('Student/Library', [
            'programs' => $programs,
        ]);
    }

    public function learn(Request $request, Program $program, Lesson $lesson, ProgramAccessService $accessService): Response
    {
        $user = $request->user();
        $lesson->loadMissing(['module.course.program', 'video', 'resources']);

        abort_if($lesson->module->course->program_id !== $program->id, 404);

        $accessCheck = $accessService->canAccessLesson($user, $lesson);
        $course = $lesson->module->course->load(['modules.lessons']);
        $moduleStatuses = $accessService->getModuleStatuses($user, $course);

        $progress = LessonProgress::query()
            ->where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        $bookmarks = VideoBookmark::query()
            ->where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->orderBy('timestamp_seconds')
            ->get();

        return Inertia::render('Student/Learn', [
            'program' => $program,
            'course' => $course,
            'lesson' => $lesson,
            'accessCheck' => $accessCheck,
            'accessSummary' => $accessService->getAccessSummary($user, $program),
            'moduleStatuses' => $moduleStatuses,
            'progress' => $progress,
            'bookmarks' => $bookmarks,
        ]);
    }

    public function saveProgress(Request $request, Lesson $lesson, ProgramAccessService $accessService): RedirectResponse
    {
        $check = $accessService->canAccessLesson($request->user(), $lesson);
        abort_unless($check['allowed'], 403);

        $data = $request->validate([
            'last_watched_seconds' => ['required', 'integer', 'min:0'],
            'watched_delta_seconds' => ['nullable', 'integer', 'min:0', 'max:120'],
            'mark_completed' => ['nullable', 'boolean'],
        ]);

        $lesson->loadMissing('module.course');
        $duration = max(1, (int) $lesson->duration_seconds);
        $percent = min(100, (int) round(($data['last_watched_seconds'] / $duration) * 100));
        $isCompleted = (bool) ($data['mark_completed'] ?? false) || $percent >= 90;

        $progress = LessonProgress::firstOrNew([
            'user_id' => $request->user()->id,
            'lesson_id' => $lesson->id,
        ]);

        $progress->program_id = $lesson->module->course->program_id;
        $progress->last_watched_seconds = $data['last_watched_seconds'];
        $progress->total_watched_seconds = (int) $progress->total_watched_seconds + (int) ($data['watched_delta_seconds'] ?? 0);
        $progress->progress_percent = max((int) $progress->progress_percent, $isCompleted ? 100 : $percent);
        if ($isCompleted && ! $progress->is_completed) {
            $progress->is_completed = true;
            $progress->completed_at = now();
        }
        $progress->last_watched_at = now();
        $progress->save();

        return back();
    }

    public function storeBookmark(Request $request, Lesson $lesson, ProgramAccessService $accessService): RedirectResponse
    {
        $check = $accessService->canAccessLesson($request->user(), $lesson);
        abort_unless($check['allowed'], 403);

        $data = $request->validate([
            'timestamp_seconds' => ['required', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:191'],
            'tag_label' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        VideoBookmark::create([
            'user_id' => $request->user()->id,
            'lesson_id' => $lesson->id,
            'timestamp_seconds' => $data['timestamp_seconds'],
            'title' => $data['title'],
            'tag_label' => $data['tag_label'] ?? 'Key Concept',
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Bookmark timestamp disimpan.');
    }

    public function deleteBookmark(Request $request, VideoBookmark $bookmark): RedirectResponse
    {
        abort_unless($bookmark->user_id === $request->user()->id, 403);
        $bookmark->delete();

        return back()->with('success', 'Bookmark dihapus.');
    }

    public function bookmarks(Request $request): Response
    {
        $bookmarks = VideoBookmark::query()
            ->where('user_id', $request->user()->id)
            ->with(['lesson.module.course.program'])
            ->latest()
            ->get();

        return Inertia::render('Student/Bookmarks', [
            'bookmarks' => $bookmarks,
        ]);
    }

    public function downloads(Request $request, ProgramAccessService $accessService): Response
    {
        $user = $request->user();
        $resources = LearningResource::query()
            ->with(['lesson.module.course.program'])
            ->get()
            ->filter(fn (LearningResource $res) => $accessService->canAccessLesson($user, $res->lesson)['allowed'])
            ->values();

        return Inertia::render('Student/Downloads', [
            'resources' => $resources,
        ]);
    }

    public function memberships(Request $request, ProgramAccessService $accessService): Response
    {
        $user = $request->user();

        $plans = MembershipPlan::query()
            ->where('is_active', true)
            ->with('program:id,title,slug,category_label')
            ->get()
            ->map(function (MembershipPlan $plan) use ($user, $accessService) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'description' => $plan->description,
                    'price' => $plan->price,
                    'duration_months' => $plan->duration_months,
                    'program' => $plan->program,
                    'access' => $accessService->getAccessSummary($user, $plan->program),
                ];
            });

        $transactions = PaymentTransaction::query()
            ->where('user_id', $user->id)
            ->with(['program:id,title', 'proofs'])
            ->latest()
            ->get();

        return Inertia::render('Student/Memberships', [
            'plans' => $plans,
            'transactions' => $transactions,
            'bankTransferInfo' => SiteSetting::getValue('bank_transfer_info'),
            'mayarEnabled' => (bool) config('services.mayar.enabled', false),
        ]);
    }

    public function submitMembershipCheckout(Request $request, MembershipPlan $plan): RedirectResponse
    {
        abort_unless($plan->is_active, 404);

        $data = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_bank' => ['required', 'string', 'max:80'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $plan, $data) {
            $user = $request->user();

            $subscription = ProgramSubscription::create([
                'user_id' => $user->id,
                'program_id' => $plan->program_id,
                'membership_plan_id' => $plan->id,
                'status' => 'pending', // Pending until Admin verifies
            ]);

            $transaction = PaymentTransaction::create([
                'transaction_code' => 'CS-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'program_subscription_id' => $subscription->id,
                'program_id' => $plan->program_id,
                'amount' => $plan->price,
                'currency' => 'IDR',
                'payment_method' => 'manual_transfer',
                'status' => 'pending',
            ]);

            $path = $request->file('proof_file')->store('payment-proofs/' . $user->id, 'local');

            PaymentProof::create([
                'payment_transaction_id' => $transaction->id,
                'storage_disk' => 'local',
                'storage_key' => $path,
                'sender_name' => $data['sender_name'],
                'sender_bank' => $data['sender_bank'],
                'transferred_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin sebelum akses membership aktif.');
    }

    public function assessments(Request $request, ProgramAccessService $accessService): Response
    {
        $user = $request->user();

        $assignments = Assignment::query()
            ->where('is_published', true)
            ->with(['program:id,title', 'submissions' => fn ($q) => $q->where('user_id', $user->id)->latest()])
            ->get()
            ->filter(fn (Assignment $a) => $accessService->hasProgramAccess($user, $a->program))
            ->values();

        $questionBanks = QuestionBank::query()
            ->where('is_published', true)
            ->with([
                'program:id,title',
                'questions.options:id,question_id,option_text,sort_order',
                'attempts' => fn ($q) => $q->where('user_id', $user->id)->latest(),
            ])
            ->get()
            ->filter(fn (QuestionBank $qb) => $accessService->hasProgramAccess($user, $qb->program))
            ->values();

        return Inertia::render('Student/Assessments', [
            'assignments' => $assignments,
            'questionBanks' => $questionBanks,
        ]);
    }

    public function submitAssignment(Request $request, Assignment $assignment, ProgramAccessService $accessService): RedirectResponse
    {
        abort_unless($accessService->hasProgramAccess($request->user(), $assignment->program), 403);

        $data = $request->validate([
            'answer_text' => ['nullable', 'string'],
            'answer_file' => ['nullable', 'file', 'mimes:pdf,xlsx,xls,csv,doc,docx', 'max:10240'],
        ]);

        $fileKey = null;
        if ($request->hasFile('answer_file')) {
            $fileKey = $request->file('answer_file')->store('submissions/' . $request->user()->id, 'local');
        }

        AssignmentSubmission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $request->user()->id,
            'answer_text' => $data['answer_text'] ?? null,
            'answer_file_key' => $fileKey,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Jawaban tugas berhasil dikirim.');
    }

    public function submitQuizAttempt(Request $request, QuestionBank $questionBank, ProgramAccessService $accessService): RedirectResponse
    {
        abort_unless($accessService->hasProgramAccess($request->user(), $questionBank->program), 403);

        $data = $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $questionBank->load('questions.options');

        DB::transaction(function () use ($request, $questionBank, $data) {
            $totalScore = 0;
            $maxScore = $questionBank->questions->sum('points');
            $hasEssay = false;

            $attempt = QuizAttempt::create([
                'question_bank_id' => $questionBank->id,
                'user_id' => $request->user()->id,
                'max_score' => $maxScore,
                'status' => 'graded',
                'started_at' => now(),
                'submitted_at' => now(),
            ]);

            foreach ($questionBank->questions as $question) {
                $given = $data['answers'][$question->id] ?? null;
                $isCorrect = null;
                $awarded = 0;
                $selectedOptionId = null;
                $answerText = null;

                if (in_array($question->question_type, ['multiple_choice', 'true_false'], true)) {
                    $selectedOptionId = is_numeric($given) ? (int) $given : null;
                    $correctOpt = $question->options->firstWhere('is_correct', true);
                    $isCorrect = $correctOpt && $selectedOptionId === $correctOpt->id;
                    $awarded = $isCorrect ? (float) $question->points : 0;
                } elseif ($question->question_type === 'numeric') {
                    $answerText = (string) $given;
                    $numericGiven = is_numeric($given) ? (float) $given : null;
                    if ($numericGiven !== null && $question->numeric_answer !== null) {
                        $diff = abs($numericGiven - (float) $question->numeric_answer);
                        $isCorrect = $diff <= (float) $question->numeric_tolerance;
                        $awarded = $isCorrect ? (float) $question->points : 0;
                    } else {
                        $isCorrect = false;
                    }
                } else {
                    $hasEssay = true;
                    $answerText = (string) $given;
                }

                $totalScore += $awarded;

                QuizAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_id' => $selectedOptionId,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                    'points_awarded' => $awarded,
                ]);
            }

            $attempt->update([
                'score' => $totalScore,
                'status' => $hasEssay ? 'submitted' : 'graded',
            ]);
        });

        return back()->with('success', 'Percobaan bank soal disimpan dan langsung dinilai!');
    }
}
