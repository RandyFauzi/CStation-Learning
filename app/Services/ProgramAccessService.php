<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Program;
use App\Models\ProgramSubscription;
use App\Models\User;

class ProgramAccessService
{
    public function hasProgramAccess(?User $user, Program $program): bool
    {
        if (! $user || ! $user->is_active) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('tutor')) {
            $assigned = Enrollment::query()
                ->where('tutor_id', $user->id)
                ->where('program_id', $program->id)
                ->exists();

            if ($assigned) {
                return true;
            }
        }

        $hasValidEnrollment = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->get()
            ->contains(fn (Enrollment $enrollment) => $enrollment->hasValidAccess());

        if ($hasValidEnrollment) {
            return true;
        }

        return ProgramSubscription::query()
            ->where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->where('status', 'active')
            ->where('expires_at', '>=', now())
            ->exists();
    }

    /**
     * @return array{allowed: bool, reason: string}
     */
    public function canAccessLesson(?User $user, Lesson $lesson): array
    {
        if ($lesson->is_free_preview) {
            return ['allowed' => true, 'reason' => 'free_preview'];
        }

        if (! $user) {
            return ['allowed' => false, 'reason' => 'unauthenticated'];
        }

        $lesson->loadMissing('module.course.program');
        $course = $lesson->module->course;
        $program = $course->program;

        if (! $this->hasProgramAccess($user, $program)) {
            return ['allowed' => false, 'reason' => 'payment_required'];
        }

        if ($user->hasAnyRole(['admin', 'tutor']) || ! $course->is_sequential) {
            return ['allowed' => true, 'reason' => 'authorized'];
        }

        // Sequential prerequisite check: previous module must be completed
        $currentModule = $lesson->module;
        $previousModule = $course->modules()
            ->where('is_published', true)
            ->where('sort_order', '<', $currentModule->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if ($previousModule) {
            $prevLessonIds = $previousModule->lessons()->where('is_published', true)->pluck('id');
            if ($prevLessonIds->isNotEmpty()) {
                $completedCount = LessonProgress::query()
                    ->where('user_id', $user->id)
                    ->whereIn('lesson_id', $prevLessonIds)
                    ->where('is_completed', true)
                    ->count();

                if ($completedCount < $prevLessonIds->count()) {
                    return ['allowed' => false, 'reason' => 'prerequisite_incomplete'];
                }
            }
        }

        return ['allowed' => true, 'reason' => 'authorized'];
    }

    /**
     * Compute module statuses ('completed', 'in_progress', 'locked') for UI Path Modules.
     *
     * @return array<int, string>
     */
    public function getModuleStatuses(?User $user, Course $course): array
    {
        $course->loadMissing(['program', 'modules.lessons']);
        $hasAccess = $this->hasProgramAccess($user, $course->program);

        $completedLessonIds = $user
            ? LessonProgress::query()
                ->where('user_id', $user->id)
                ->where('program_id', $course->program_id)
                ->where('is_completed', true)
                ->pluck('lesson_id')
                ->all()
            : [];

        $startedLessonIds = $user
            ? LessonProgress::query()
                ->where('user_id', $user->id)
                ->where('program_id', $course->program_id)
                ->pluck('lesson_id')
                ->all()
            : [];

        $statuses = [];
        $previousCompleted = true;

        foreach ($course->modules->where('is_published', true)->sortBy('sort_order') as $module) {
            $lessonIds = $module->lessons->where('is_published', true)->pluck('id')->all();

            if (! $hasAccess) {
                $hasFreePreview = $module->lessons->where('is_free_preview', true)->isNotEmpty();
                $statuses[$module->id] = $hasFreePreview ? 'in_progress' : 'locked';
                $previousCompleted = false;
                continue;
            }

            if ($course->is_sequential && ! $previousCompleted && ! ($user?->hasAnyRole(['admin', 'tutor']))) {
                $statuses[$module->id] = 'locked';
                $previousCompleted = false;
                continue;
            }

            if (empty($lessonIds)) {
                $statuses[$module->id] = 'completed';
                continue;
            }

            $doneCount = count(array_intersect($lessonIds, $completedLessonIds));
            $startedCount = count(array_intersect($lessonIds, $startedLessonIds));

            if ($doneCount >= count($lessonIds)) {
                $statuses[$module->id] = 'completed';
                $previousCompleted = true;
            } elseif ($startedCount > 0 || $previousCompleted) {
                $statuses[$module->id] = 'in_progress';
                $previousCompleted = false;
            } else {
                $statuses[$module->id] = 'locked';
                $previousCompleted = false;
            }
        }

        return $statuses;
    }

    public function getAccessSummary(?User $user, Program $program): array
    {
        if (! $user) {
            return ['has_access' => false, 'source' => null, 'expires_at_wita' => null];
        }

        $enrollment = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->latest('id')
            ->first();

        $subscription = ProgramSubscription::query()
            ->where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->where('status', 'active')
            ->where('expires_at', '>=', now())
            ->latest('expires_at')
            ->first();

        $enrollValid = $enrollment?->hasValidAccess() ?? false;
        $subValid = $subscription?->isValid() ?? false;

        $expiresAt = null;
        if ($enrollValid && $enrollment) {
            $expiresAt = $enrollment->manual_extension_until ?? $enrollment->access_expires_at;
        }
        if ($subValid && $subscription) {
            if (! $expiresAt || $subscription->expires_at->greaterThan($expiresAt)) {
                $expiresAt = $subscription->expires_at;
            }
        }

        return [
            'has_access' => $enrollValid || $subValid,
            'source' => match (true) {
                $enrollValid && $subValid => 'Les & Membership',
                $enrollValid => 'Les Terdaftar',
                $subValid => 'Membership Mandiri',
                default => null,
            },
            'expires_at_wita' => $expiresAt?->timezone('Asia/Makassar')->format('d M Y, H:i') . ($expiresAt ? ' WITA' : ''),
        ];
    }
}
