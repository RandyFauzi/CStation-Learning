<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->unsignedInteger('last_watched_seconds')->default(0);
            $table->unsignedInteger('total_watched_seconds')->default(0);
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('last_watched_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'lesson_id'], 'uq_progress_user_lesson');
            $table->index(['user_id', 'program_id', 'is_completed'], 'idx_progress_user_prog');
            $table->index(['user_id', 'last_watched_at'], 'idx_progress_recent');
        });

        Schema::create('video_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->unsignedInteger('timestamp_seconds');
            $table->string('title', 191);
            $table->string('tag_label', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'lesson_id', 'timestamp_seconds'], 'idx_bookmarks_user_lesson');
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('module_id')->nullable()->constrained('modules')->nullOnDelete();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 191);
            $table->longText('instructions');
            $table->enum('answer_type', ['multiple_choice', 'true_false', 'numeric', 'short_answer', 'essay', 'file_upload'])->default('essay');
            $table->decimal('max_score', 6, 2)->default(100.00);
            $table->timestamp('due_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['program_id', 'is_published'], 'idx_assignments_prog');
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->longText('answer_text')->nullable();
            $table->string('answer_file_key', 500)->nullable();
            $table->enum('status', ['submitted', 'graded', 'revision_requested'])->default('submitted');
            $table->decimal('score', 6, 2)->nullable();
            $table->text('tutor_feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();

            $table->index(['assignment_id', 'user_id'], 'idx_sub_assign_user');
            $table->index('status', 'idx_sub_status');
        });

        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained('modules')->nullOnDelete();
            $table->string('title', 191);
            $table->string('topic', 120)->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['program_id', 'difficulty', 'is_published'], 'idx_qb_prog_diff');
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained('question_banks')->cascadeOnDelete();
            $table->enum('question_type', ['multiple_choice', 'true_false', 'numeric', 'essay'])->default('multiple_choice');
            $table->longText('question_text');
            $table->decimal('numeric_answer', 14, 4)->nullable();
            $table->decimal('numeric_tolerance', 10, 4)->default(0.0000);
            $table->text('explanation')->nullable();
            $table->decimal('points', 6, 2)->default(10.00);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('option_text', 500);
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained('question_banks')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('score', 6, 2)->default(0.00);
            $table->decimal('max_score', 6, 2)->default(0.00);
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('submitted');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'question_bank_id'], 'idx_attempts_user_qb');
        });

        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('selected_option_id')->nullable()->constrained('question_options')->nullOnDelete();
            $table->longText('answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->decimal('points_awarded', 6, 2)->default(0.00);
            $table->text('tutor_feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('question_banks');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('video_bookmarks');
        Schema::dropIfExists('lesson_progress');
    }
};
